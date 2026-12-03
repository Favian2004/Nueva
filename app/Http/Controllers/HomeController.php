<?php

namespace App\Http\Controllers;

use App\Models\Anuncio;
use App\Models\Servicio;
use App\Models\Vacante;
use App\Models\Localidad;
use App\Services\BusquedaTolerante;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    // TODO: cuando haya más de un municipio, esto debe depender de la
    // ubicación del visitante en vez de estar fijo en Zacapoaxtla (id 1).
    private function anunciosDelMunicipio()
    {
        $anuncios = Anuncio::with('imagenes.solicitud')
            ->where('municipio_id', 1)
            ->where('estado', 'activo')
            ->orderBy('orden')
            ->get();

        return [
            'anunciosIzquierda' => $anuncios->where('posicion', 'izquierda')->values(),
            'anunciosDerecha' => $anuncios->where('posicion', 'derecha')->values(),
        ];
    }

    // Contador de visitas "reales":
    //  - no cuenta bots, rastreadores, previsualizaciones de enlaces ni monitores;
    //  - no cuenta a los administradores ni las IPs de VISITAS_IGNORAR_IPS (.env, separadas por coma);
    //  - cuenta como máximo 1 vez por persona cada día (cookie "sz_v" de 2 años; si no acepta
    //    cookies, se identifica por IP + navegador);
    //  - recargar o navegar dentro del sitio NUNCA suma.
    private function contarVisita(Request $request)
    {
        try {
            if ($this->debeContarVisita($request)) {
                $hoy = now()->toDateString();
                $id = (string) $request->cookie('sz_v');
                $tieneCookie = preg_match('/^[a-f0-9]{32}$/', $id) === 1;
                if (!$tieneCookie) {
                    $id = bin2hex(random_bytes(16));
                    \Illuminate\Support\Facades\Cookie::queue('sz_v', $id, 60 * 24 * 730);
                }
                $huellaIp = hash('sha256', $request->ip() . '|' . substr((string) $request->userAgent(), 0, 200));

                // ¿ya se contó hoy a esta persona?
                $yaContada = DB::table('visitas_registro')->where('fecha', $hoy)
                    ->where($tieneCookie ? 'huella' : 'huella_ip', $tieneCookie ? $id : $huellaIp)
                    ->exists();

                if (!$yaContada) {
                    $nueva = DB::table('visitas_registro')->insertOrIgnore([
                        'fecha' => $hoy, 'huella' => $id, 'huella_ip' => $huellaIp, 'created_at' => now(),
                    ]);
                    if ($nueva) {
                        DB::table('visitas_contador')->where('id', 1)->increment('total');
                    }
                }
            }
        } catch (\Throwable $e) {
            // Si la tabla aún no existe o falla algo, la página sigue funcionando.
            report($e);
        }

        return DB::table('visitas_contador')->where('id', 1)->value('total') ?? 0;
    }

    private function debeContarVisita(Request $request): bool
    {
        if (!$request->isMethod('GET') || $request->ajax()) return false;
        if (strtolower((string) $request->header('Purpose')) === 'prefetch'
            || strtolower((string) $request->header('Sec-Purpose')) !== '' ) return false;

        $ua = strtolower((string) $request->userAgent());
        if ($ua === '' || strlen($ua) < 20) return false;
        if (preg_match('/bot|crawl|spider|slurp|scan|monitor|uptime|probe|fetch|preview|facebookexternalhit|facebot|whatsapp|headless|lighthouse|pagespeed|gtmetrix|pingdom|curl|wget|python|java\/|okhttp|go-http|axios|libwww|httpclient|postman|scrapy|semrush|ahrefs|mj12/', $ua)) {
            return false;
        }

        $ignoradas = array_filter(array_map('trim', explode(',', (string) env('VISITAS_IGNORAR_IPS', ''))));
        if (in_array($request->ip(), $ignoradas, true)) return false;

        $u = auth()->user();
        if ($u && in_array(strtolower((string) ($u->rol ?? $u->role ?? $u->tipo ?? '')), ['admin', 'administrador'], true)) return false;

        return true;
    }

    // Busca por palabras sueltas (no la frase completa exacta), sin importar
    // mayúsculas ni acentos, y perdonando faltas de ortografía de quien publicó
    // ("Plomerro", "Electrisista"...). Revisa los campos indicados.
    private function aplicarBusqueda($query, string $texto, array $campos)
    {
        $modelo = $query->getModel();
        $candidatos = $modelo->newQuery()->get(array_merge(['id'], $campos));

        return $query->whereIn(
            $modelo->getTable() . '.id',
            BusquedaTolerante::ids($candidatos, $texto, $campos)
        );
    }

    public function index(Request $request)
    {
        $q = $request->input('q');
        $qVacante = $request->input('q_vacante');
        $categoriaId = $request->input('categoria_id');
        $localidadId = $request->input('localidad_id');
        $localidadVacanteId = $request->input('localidad_vacante_id');
        $categoriaVacanteId = $request->input('categoria_vacante_id');
        $hayFiltros = $q || $categoriaId || $localidadId;
        $hayFiltrosVacante = $qVacante || $localidadVacanteId || $categoriaVacanteId;

        $categorias = \App\Models\Categoria::withCount(['servicios' => function ($query) {
            $query->where('estado', 'activo');
        }])->orderBy('nombre')->get();

        // Cuántos empleos abiertos hay por categoría (para el panel de categorías del celular)
        $conteoVacantes = Vacante::abiertas()
            ->whereNotNull('categoria_id')
            ->selectRaw('categoria_id, COUNT(*) as total')
            ->groupBy('categoria_id')
            ->pluck('total', 'categoria_id');

        $localidades = Localidad::where('municipio_id', 1)->orderBy('nombre')->get();

        $servicios = Servicio::with('usuario')
            ->withAvg('calificaciones', 'estrellas')
            ->withCount('calificaciones')
            ->where('estado', 'activo')
            ->when($q, fn($query) => $this->aplicarBusqueda($query, $q, ['titulo', 'descripcion']))
            ->when($categoriaId, fn($query) => $query->where('categoria_id', $categoriaId))
            ->when($localidadId, fn($query) => $query->whereHas('usuario', function ($sub) use ($localidadId) {
                $sub->where('localidad_id', $localidadId);
            }))
            ->latest()
            ->get();

        $vacantes = Vacante::abiertas()
            ->with('empleador')
            ->when($categoriaVacanteId, fn($query) => $query->where('categoria_id', $categoriaVacanteId))
            ->when($qVacante, fn($query) => $this->aplicarBusqueda($query, $qVacante, ['titulo', 'descripcion', 'ubicacion']))
            ->when($localidadVacanteId, function ($query) use ($localidadVacanteId, $localidades) {
                $nombreLocalidad = optional($localidades->firstWhere('id', $localidadVacanteId))->nombre;
                if ($nombreLocalidad) {
                    $query->whereRaw('LOWER(ubicacion) LIKE ?', ['%' . mb_strtolower($nombreLocalidad) . '%']);
                }
            })
            ->latest()
            ->get();

        return view('index', array_merge($this->anunciosDelMunicipio(), [
            'servicios' => $servicios,
            'vacantes' => $vacantes,
            'categorias' => $categorias,
            'localidades' => $localidades,
            'q' => $q,
            'qVacante' => $qVacante,
            'categoriaId' => $categoriaId,
            'localidadId' => $localidadId,
            'localidadVacanteId' => $localidadVacanteId,
            'categoriaVacanteId' => $categoriaVacanteId,
            'conteoVacantes' => $conteoVacantes,
            'totalVisitas' => $this->contarVisita($request),
        ]));
    }

    public function acceso()
    {
        return view('acceso', $this->anunciosDelMunicipio());
    }

    // Vista pública de un servicio: cualquiera puede verla, sin necesidad
    // de tener cuenta. Solo muestra información básica; para contactar
    // hay que registrarse primero.
    public function verServicioPublico($id)
    {
        $servicio = Servicio::with('usuario')
            ->withAvg('calificaciones', 'estrellas')
            ->withCount('calificaciones')
            ->where('estado', 'activo')
            ->findOrFail($id);

        $categorias = \App\Models\Categoria::all();

        return view('servicio_publico', array_merge($this->anunciosDelMunicipio(), [
            'servicio' => $servicio,
            'categorias' => $categorias,
        ]));
    }

    // Igual que arriba, pero para una vacante.
    public function verVacantePublica($id)
    {
        $vacante = Vacante::abiertas()->findOrFail($id);

        return view('vacante_publica', array_merge($this->anunciosDelMunicipio(), [
            'vacante' => $vacante,
        ]));
    }

    public function acercaDe()
    {
        $testimonios = \App\Models\Testimonio::with('usuario')
            ->where('estado', 'aprobado')
            ->latest()
            ->take(6)
            ->get();

        $miTestimonio = null;
        if (auth()->check()) {
            $miTestimonio = \App\Models\Testimonio::where('usuario_id', auth()->id())->first();
        }

        return view('acerca_de', array_merge($this->anunciosDelMunicipio(), [
            'testimonios' => $testimonios,
            'miTestimonio' => $miTestimonio,
        ]));
    }

    public function servicioCliente()
    {
        return view('servicio_cliente', $this->anunciosDelMunicipio());
    }

    public function terminos()
    {
        return view('terminos', $this->anunciosDelMunicipio());
    }

     public function privacidad()
    {
    return view('privacidad', $this->anunciosDelMunicipio());
    }

    // Sirve archivos de storage directo (por si el hosting no sigue el
    // enlace simbólico public_html/storage -> Laravel/storage/app/public).
    // Reemplaza a la ruta de closure anterior, que impedía cachear rutas
    // (php artisan route:cache no soporta closures).
    public function servirStorage($path)
    {
        $rutaCompleta = storage_path('app/public/' . $path);

        if (!file_exists($rutaCompleta)) {
            abort(404);
        }

        return response()->file($rutaCompleta);
    }

    // TEMPORAL: solo para probar si el correo funciona. Bórrala después.
    public function pruebaCorreo()
    {
        try {
            $solicitud = \App\Models\SolicitudAnuncio::first();

            if (!$solicitud) {
                return 'No hay ninguna solicitud en la base de datos para probar con datos reales.';
            }

            \Illuminate\Support\Facades\Mail::to('sinteczatedemo@gmail.com')
                ->send(new \App\Mail\AnuncioActivado($solicitud, now()->toDateString(), now()->addDays(15)->toDateString()));

            return 'OK: el correo (con la plantilla AnuncioActivado) se mandó sin errores. Revisa sinteczatedemo@gmail.com.';
        } catch (\Exception $e) {
            return 'ERROR: ' . $e->getMessage() . ' — en el archivo ' . $e->getFile() . ' línea ' . $e->getLine();
        }
    }
}
