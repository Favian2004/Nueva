<?php

namespace App\Http\Controllers;

use App\Models\Calificacion;
use App\Models\Contratacion;
use App\Models\DocumentoVerificacion;
use App\Models\Localidad;
use App\Models\Servicio;
use App\Models\Usuario;
use App\Services\DocumentosSeguros;
use App\Services\EstadisticasPerfilService;
use App\Services\ModeracionService;
use App\Services\ValidadorDocumento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UsuarioProfileController extends Controller
{
    public function index(EstadisticasPerfilService $estadisticasPerfil)
    {
        $usuario = Usuario::with(['localidad.municipio', 'documentosVerificacion'])
            ->findOrFail(Auth::id());

        $misServiciosIds = Servicio::where('usuario_id', $usuario->id)->pluck('id');

        $serviciosPublicados = $misServiciosIds->count();

        $totalCalificaciones = Calificacion::whereIn('servicio_id', $misServiciosIds)->count();
        $calificacionPromedio = $totalCalificaciones
            ? round(Calificacion::whereIn('servicio_id', $misServiciosIds)->avg('estrellas'), 1)
            : null;

        $clientesAtendidos = Contratacion::whereIn('servicio_id', $misServiciosIds)
            ->where('estado', 'finalizado')
            ->distinct('contratante_id')
            ->count('contratante_id');

        $docIne = $usuario->documentosVerificacion->firstWhere('tipo_documento', 'ine');
        $docSelfie = $usuario->documentosVerificacion->firstWhere('tipo_documento', 'selfie');

        // TODO: cuando haya más de un municipio, filtrar por el municipio
        // que el usuario elija en vez de dejarlo fijo en Zacapoaxtla (id 1).
        $localidades = Localidad::where('municipio_id', 1)->orderBy('nombre')->get();

        return view('usuario.profile', [
            'usuario' => $usuario,
            'serviciosPublicados' => $serviciosPublicados,
            'calificacionPromedio' => $calificacionPromedio,
            'totalCalificaciones' => $totalCalificaciones,
            'clientesAtendidos' => $clientesAtendidos,
            'docIne' => $docIne,
            'docSelfie' => $docSelfie,
            'localidades' => $localidades,
            'estadisticas' => $estadisticasPerfil->para($usuario),
        ]);
    }

    public function update(Request $request, ModeracionService $moderacion, ValidadorDocumento $validador)
    {
        $usuario = Usuario::findOrFail(Auth::id());

        $request->validate([
            'nombre' => 'required|string|max:150',
            'email' => 'required|email|max:150|unique:usuarios,email,' . $usuario->id,
            'telefono' => 'nullable|digits:10',
            'descripcion' => 'nullable|string',
            'localidad_id' => 'required|exists:localidades,id',
            'foto' => 'nullable|image|max:4096',
        ], [
            'telefono.digits' => 'El teléfono debe tener exactamente 10 números (solo números, sin espacios).',
        ]);

        $revision = $moderacion->revisar(
            $request->input('nombre') . "\n" . $request->input('descripcion'),
            $request->file('foto')
        );
        if ($revision['flagged']) {
            return response()->json(['ok' => false, 'message' => $revision['mensaje']], 422);
        }

        // La foto de perfil debe ser una foto real de una persona (no logos, comida, objetos...).
        if ($respuesta = $validador->respuestaSiInvalidaImagen($request, ValidadorDocumento::PERFIL, 'foto')) {
            return $respuesta;
        }

        $usuario->nombre = $request->input('nombre');
        $usuario->email = $request->input('email');
        $usuario->telefono = $request->input('telefono');
        $usuario->descripcion = $request->input('descripcion');
        $usuario->localidad_id = $request->input('localidad_id');

        if ($request->hasFile('foto')) {
            $usuario->foto_perfil = '/storage/' . $request->file('foto')->store('perfiles', 'public');
        }

        $usuario->save();
        $usuario->load('localidad.municipio');

        // Si ya quedó completo, se quita el aviso "Completa tu perfil" de la campana.
        \App\Services\PerfilCompleto::sincronizar($usuario);

        return response()->json(['ok' => true, 'usuario' => $usuario]);
    }

    public function updatePassword(Request $request)
    {
        $usuario = Usuario::findOrFail(Auth::id());
        $tieneContrasenaYa = (bool) $usuario->password;

        $reglas = [
            'password_nueva' => 'required|string|min:8|confirmed',
        ];
        if ($tieneContrasenaYa) {
            $reglas['password_actual'] = 'required|string';
        }

        $request->validate($reglas);

        if ($tieneContrasenaYa && !Hash::check($request->input('password_actual'), $usuario->password)) {
            return response()->json(['ok' => false, 'message' => 'Tu contraseña actual no es correcta.'], 422);
        }

        $usuario->password = Hash::make($request->input('password_nueva'));
        $usuario->save();

        return response()->json(['ok' => true, 'creada' => !$tieneContrasenaYa]);
    }

    public function uploadDocumento(Request $request, $tipo, ModeracionService $moderacion, ValidadorDocumento $validador)
    {
        $request->validate([
            'archivo' => 'required|image|max:4096',
        ]);

        if (!in_array($tipo, ['ine', 'selfie'])) {
            return response()->json(['ok' => false, 'error' => 'Tipo de documento inválido.'], 422);
        }

        // Una vez enviado, el documento YA NO se puede cambiar (ni mientras está en revisión ni
        // después de aprobado). Solo si el administrador lo rechazó se permite subir otro.
        $existente = DocumentoVerificacion::where('usuario_id', Auth::id())
            ->where('tipo_documento', $tipo)
            ->whereNull('indice')
            ->first();
        if ($existente && in_array($existente->estado, ['pendiente', 'aprobado'], true)) {
            return response()->json([
                'ok' => false,
                'message' => $existente->estado === 'aprobado'
                    ? 'Este documento ya fue verificado y no se puede cambiar.'
                    : 'Este documento ya fue enviado y está en revisión, por eso no se puede cambiar. Si el administrador lo rechaza, podrás subir otro.',
            ], 403);
        }

        $revision = $moderacion->revisar(null, $request->file('archivo'));
        if ($revision['flagged']) {
            return response()->json(['ok' => false, 'message' => $revision['mensaje']], 422);
        }

        // Debe ser de verdad una INE (o una selfie con identificación). El otro documento
        // (INE <-> selfie) se pasa para detectar que no suban la misma foto dos veces.
        $otro = DocumentoVerificacion::where('usuario_id', Auth::id())
            ->where('tipo_documento', $tipo === 'ine' ? 'selfie' : 'ine')
            ->whereNull('indice')
            ->first();

        // El otro documento está cifrado: se saca una copia temporal solo para compararla y se borra al terminar.
        $otroTemporal = DocumentosSeguros::copiaTemporal($otro?->archivo);
        try {
            $respuesta = $validador->respuestaSiInvalidaImagen(
                $request,
                $tipo === 'ine' ? ValidadorDocumento::INE : ValidadorDocumento::SELFIE,
                'archivo',
                $otroTemporal ?? $otro?->archivo
            );
        } finally {
            DocumentosSeguros::borrarTemporal($otroTemporal);
        }
        if ($respuesta) {
            return $respuesta;
        }

        // El nombre original se conserva solo para mostrarlo en el perfil ("xxxx__mi-ine.jpg" -> "mi-ine.jpg").
        // La extensión se saca del CONTENIDO real de la imagen, nunca del nombre que manda el usuario.
        $archivo   = $request->file('archivo');
        $extension = strtolower((string) $archivo->extension());
        $extension = $extension === 'jpeg' ? 'jpg' : $extension;
        if (!in_array($extension, ['jpg', 'png', 'webp', 'gif'], true)) {
            $extension = 'jpg';
        }
        $limpio    = \Illuminate\Support\Str::limit(
            \Illuminate\Support\Str::slug(pathinfo($archivo->getClientOriginalName(), PATHINFO_FILENAME)),
            40,
            ''
        ) ?: $tipo;
        $nombre    = $limpio . '.' . $extension;
        $guardado  = \Illuminate\Support\Str::random(24) . '__' . $nombre;

        // Se guarda CIFRADO y en carpeta privada (no hay enlace público). Ver DocumentosSeguros.
        DocumentosSeguros::guardar($archivo->getRealPath(), $guardado);
        $ruta = DocumentosSeguros::urlDe($guardado);

        $archivoAnterior = $existente?->archivo; // solo existe si el admin lo había rechazado

        DocumentoVerificacion::updateOrCreate(
            ['usuario_id' => Auth::id(), 'tipo_documento' => $tipo, 'indice' => null],
            ['archivo' => $ruta, 'estado' => 'pendiente']
        );

        // El archivo rechazado que se reemplazó ya no sirve: se borra para no dejar copias.
        DocumentosSeguros::borrar($archivoAnterior);

        // Si la verificación estaba rechazada, al volver a subir un documento la cuenta
        // regresa a "pendiente" para que el administrador la vuelva a revisar.
        Usuario::where('id', Auth::id())
            ->where('verificacion_estado', 'rechazado')
            ->update(['verificacion_estado' => 'pendiente']);

        // Actualiza el aviso "Verifica tu cuenta" de la campana (se acorta o desaparece).
        \App\Services\PerfilCompleto::sincronizar(Usuario::find(Auth::id()));

        return response()->json(['ok' => true, 'nombre' => $nombre, 'url' => $ruta]);
    }
}
