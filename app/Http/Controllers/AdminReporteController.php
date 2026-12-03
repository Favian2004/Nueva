<?php

namespace App\Http\Controllers;

use App\Models\Reporte;
use App\Models\Servicio;
use App\Models\Usuario;
use App\Models\Vacante;
use Illuminate\Http\Request;

class AdminReporteController extends Controller
{
    public function index()
    {
        $reportes = Reporte::with(['usuarioReporta', 'usuarioReportado'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Trae la publicación reportada (servicio o vacante) para que el admin pueda validar el reporte
        $servicios = Servicio::with(['categoria'])
            ->whereIn('id', $reportes->where('tipo_objeto', 'servicio')->pluck('objeto_id'))
            ->get()->keyBy('id');
        $vacantes = Vacante::with(['categoria'])
            ->whereIn('id', $reportes->where('tipo_objeto', 'vacante')->pluck('objeto_id'))
            ->get()->keyBy('id');

        foreach ($reportes as $r) {
            $o = $r->tipo_objeto === 'servicio' ? $servicios->get($r->objeto_id) : $vacantes->get($r->objeto_id);
            $r->publicacion_reportada = $o ? [
                'titulo' => $o->titulo,
                'descripcion' => $o->descripcion,
                'ubicacion' => $o->ubicacion,
                'categoria' => $o->categoria->nombre ?? null,
                'precio' => $r->tipo_objeto === 'servicio' ? $o->precio : trim(($o->salario ?? '') . ' ' . ($o->tipo_pago ? '(' . $o->tipo_pago . ')' : '')),
                'telefono' => $o->telefono,
                'whatsapp' => $o->whatsapp,
                'imagen' => $o->imagen,
                'estado' => $o->estado,
                'fecha' => optional($o->created_at)->format('d/m/Y'),
            ] : null;
        }

        return view('admin.reportes', [
            'reportes' => $reportes,
        ]);
    }

    public function cambiarEstado(Request $request, $id)
    {
        $request->validate([
            'estado' => 'required|in:pendiente,revisado,resuelto,descartado',
        ]);

        $reporte = Reporte::findOrFail($id);
        $reporte->estado = $request->input('estado');
        $reporte->save();

        return response()->json(['ok' => true]);
    }

    public function suspenderUsuario($id)
    {
        $reporte = Reporte::findOrFail($id);

        if (!$reporte->usuario_reportado_id) {
            return response()->json(['ok' => false, 'error' => 'Este reporte no está asociado a un usuario.'], 422);
        }

        $usuario = Usuario::findOrFail($reporte->usuario_reportado_id);
        $usuario->estado = 'suspendido';
        $usuario->motivo_suspension = 'Suspendido por reporte: ' . $reporte->motivo;
        $usuario->save();

        $reporte->estado = 'resuelto';
        $reporte->save();

        return response()->json(['ok' => true, 'usuario_nombre' => $usuario->nombre]);
    }
}
