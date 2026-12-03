<?php

namespace App\Http\Controllers;

use App\Models\Anuncio;
use App\Models\AnuncioImagen;
use App\Models\Municipio;
use App\Models\PagoAnuncio;
use App\Models\SolicitudAnuncio;
use Illuminate\Http\Request;

class AdminAnuncioController extends Controller
{
    public function index()
    {
        $municipios = Municipio::orderBy('nombre')->get();

        $anuncios = Anuncio::with(['todasLasImagenes.solicitud.pagos'])
            ->orderBy('posicion')
            ->orderBy('orden')
            ->get()
            ->map(fn($a) => [
                'id' => $a->id,
                'municipio_id' => $a->municipio_id,
                'posicion' => $a->posicion,
                'orden' => $a->orden,
                'estado' => $a->estado,
                'imagenes' => $a->todasLasImagenes->map(fn($i) => self::imagenArray($i))->values(),
            ]);

        return view('admin.anuncios', [
            'municipios' => $municipios,
            'anuncios' => $anuncios,
            'estadisticas' => $this->estadisticas(),
        ]);
    }

    // Convierte la duración elegida (7 días, 1 mes, 1 año, personalizada...) en fecha de vencimiento. null = no vence.
    private static function calcularVencimiento(?string $duracion, $dias = null): ?\Illuminate\Support\Carbon
    {
        $hoy = now()->startOfDay();

        return match ($duracion) {
            '7d' => $hoy->copy()->addDays(7),
            '15d' => $hoy->copy()->addDays(15),
            '1m' => $hoy->copy()->addMonthNoOverflow(),
            '3m' => $hoy->copy()->addMonthsNoOverflow(3),
            '6m' => $hoy->copy()->addMonthsNoOverflow(6),
            '1a' => $hoy->copy()->addYear(),
            'custom' => $hoy->copy()->addDays(max(1, (int) $dias)),
            default => null, // 'ninguna'
        };
    }

    private const DURACIONES = 'ninguna,7d,15d,1m,3m,6m,1a,custom';

    // Datos completos de una imagen: quién la publicó, cuánto pagó, cuándo se publicó y cuándo vence.
    public static function imagenArray(AnuncioImagen $img): array
    {
        $sol = $img->solicitud;

        if ($sol) {
            $pago = $sol->pagos->where('estado', 'aprobado')->sortByDesc('fecha_vencimiento_anuncio')->first();
            $vence = $pago?->fecha_vencimiento_anuncio;
            $pagoArr = $pago ? [
                'monto' => (float) $pago->monto,
                'fecha_pago' => optional($pago->fecha_pago)->toDateString(),
                'inicio' => optional($pago->fecha_inicio_anuncio)->toDateString(),
                'vence' => optional($vence)->toDateString(),
                'directo' => $pago->mp_payment_id === 'ADMIN-DIRECTO',
            ] : null;
            $solArr = [
                'id' => $sol->id,
                'negocio' => $sol->nombre_negocio,
                'encargado' => $sol->nombre_encargado,
                'telefono' => $sol->telefono,
                'whatsapp' => $sol->whatsapp,
                'email' => $sol->email,
                'direccion' => $sol->direccion,
                'plan' => $sol->plan,
            ];
            $negocio = $sol->nombre_negocio;
            $origen = 'negocio';
        } else {
            // Imagen subida por el admin desde el panel
            $vence = $img->fecha_vencimiento;
            $pagoArr = [
                'monto' => $img->monto !== null ? (float) $img->monto : null,
                'fecha_pago' => null,
                'inicio' => optional($img->fecha_inicio ?? $img->created_at)->toDateString(),
                'vence' => optional($vence)->toDateString(),
                'directo' => true,
                'admin' => true,
            ];
            $solArr = null;
            $negocio = $img->nombre_negocio ?: 'Subida por el admin';
            $origen = 'admin';
        }

        $dias = $vence ? (int) now()->startOfDay()->diffInDays($vence->copy()->startOfDay(), false) : null;

        if ($dias === null) {
            $vigencia = 'sin_vencimiento';
        } elseif ($dias < 0) {
            $vigencia = 'vencido';
        } elseif ($dias <= 7) {
            $vigencia = 'por_vencer';
        } else {
            $vigencia = 'vigente';
        }

        return [
            'id' => $img->id,
            'imagen' => $img->imagen,
            'orden' => $img->orden,
            'eslogan' => $img->eslogan,
            'origen' => $origen,
            'negocio' => $negocio,
            'publicado_el' => optional($img->created_at)->toDateString(),
            'solicitud' => $solArr,
            'pago' => $pagoArr,
            'dias_restantes' => $dias,
            'vigencia' => $vigencia,
        ];
    }

    // Números para que el admin vea cómo va el negocio: cuántos publican por día / mes y cuánto entra.
    private function estadisticas(): array
    {
        $hoy = now()->startOfDay();

        // Cada publicación (pagada por Mercado Pago, directa, o subida por el admin) se vuelve un renglón igual
        $eventos = PagoAnuncio::where('estado', 'aprobado')->get()->map(fn($p) => [
            'inicio' => $p->fecha_inicio_anuncio?->copy()->startOfDay(),
            'pago' => ($p->fecha_pago ?? $p->created_at)?->copy()->startOfDay(),
            'monto' => (float) $p->monto,
            'plan' => $p->plan,
        ]);

        $deAdmin = AnuncioImagen::whereNull('solicitud_anuncio_id')->get()->map(fn($i) => [
            'inicio' => ($i->fecha_inicio ?? $i->created_at)?->copy()->startOfDay(),
            'pago' => ($i->fecha_inicio ?? $i->created_at)?->copy()->startOfDay(),
            'monto' => (float) ($i->monto ?? 0),
            'plan' => 'admin',
        ]);

        $todos = $eventos->concat($deAdmin);
        $publicados = $todos->filter(fn($e) => $e['inicio'] !== null);

        $porDia = [];
        for ($i = 29; $i >= 0; $i--) {
            $d = $hoy->copy()->subDays($i);
            $porDia[] = [
                'fecha' => $d->toDateString(),
                'publicados' => $publicados->filter(fn($e) => $e['inicio']->isSameDay($d))->count(),
            ];
        }

        $enMes = fn($lista, $campo, $ym) => $lista->filter(fn($e) => $e[$campo] && $e[$campo]->format('Y-m') === $ym);

        $porMes = [];
        for ($i = 5; $i >= 0; $i--) {
            $m = $hoy->copy()->startOfMonth()->subMonthsNoOverflow($i)->format('Y-m');
            $porMes[] = [
                'mes' => $m,
                'publicados' => $enMes($publicados, 'inicio', $m)->count(),
                'ingresos' => (float) $enMes($todos, 'pago', $m)->sum('monto'),
            ];
        }

        $mesActual = $hoy->format('Y-m');
        $mesPasado = $hoy->copy()->startOfMonth()->subMonthNoOverflow()->format('Y-m');

        return [
            'publicados_hoy' => $publicados->filter(fn($e) => $e['inicio']->isSameDay($hoy))->count(),
            'publicados_mes' => $enMes($publicados, 'inicio', $mesActual)->count(),
            'publicados_mes_pasado' => $enMes($publicados, 'inicio', $mesPasado)->count(),
            'ingresos_mes' => (float) $enMes($todos, 'pago', $mesActual)->sum('monto'),
            'ingresos_mes_pasado' => (float) $enMes($todos, 'pago', $mesPasado)->sum('monto'),
            'ingresos_total' => (float) $todos->sum('monto'),
            'pagados_sin_activar' => SolicitudAnuncio::where('estado', 'pagado')->count(),
            'por_plan' => $todos->groupBy('plan')->map->count(),
            'por_dia' => $porDia,
            'por_mes' => $porMes,
        ];
    }

    public function toggle($id)
    {
        $anuncio = Anuncio::findOrFail($id);
        $anuncio->estado = $anuncio->estado === 'activo' ? 'inactivo' : 'activo';
        $anuncio->save();

        return response()->json(['ok' => true]);
    }

    public function storeImagen(Request $request, $id)
    {
        $anuncio = Anuncio::with('todasLasImagenes')->findOrFail($id);

        if ($anuncio->todasLasImagenes->count() >= 15) {
            return response()->json(['ok' => false, 'error' => 'Este espacio ya tiene el máximo de 15 imágenes.'], 422);
        }

        $request->validate([
            'imagen' => 'required|image|max:4096',
            'duracion' => 'required|in:' . self::DURACIONES,
            'dias' => 'required_if:duracion,custom|nullable|integer|min:1|max:1830',
            'nombre_negocio' => 'nullable|string|max:150',
            'monto' => 'nullable|numeric|min:0|max:99999999',
        ], [
            'duracion.required' => 'Elige por cuánto tiempo se va a mostrar.',
            'dias.required_if' => 'Escribe cuántos días.',
        ]);

        $ruta = $request->file('imagen')->store('anuncios', 'public');

        $nuevaImagen = AnuncioImagen::create([
            'anuncio_id' => $anuncio->id,
            'imagen' => '/storage/' . $ruta,
            'orden' => $anuncio->todasLasImagenes->count() + 1,
            'nombre_negocio' => $request->input('nombre_negocio'),
            'monto' => $request->filled('monto') ? $request->input('monto') : null,
            'fecha_inicio' => now()->toDateString(),
            'fecha_vencimiento' => self::calcularVencimiento($request->input('duracion'), $request->input('dias'))?->toDateString(),
        ]);

        return response()->json(['ok' => true, 'imagen' => self::imagenArray($nuevaImagen->load('solicitud.pagos'))]);
    }

    // Cambia la vigencia de una imagen subida por el admin (cuenta desde hoy). También sirve para renovarla.
    public function actualizarVigencia(Request $request, $id)
    {
        $imagen = AnuncioImagen::findOrFail($id);

        if ($imagen->solicitud_anuncio_id) {
            return response()->json(['ok' => false, 'error' => 'La vigencia de un negocio que pagó depende de su pago; se renueva desde Pagos de anuncios.'], 422);
        }

        $request->validate([
            'duracion' => 'required|in:' . self::DURACIONES,
            'dias' => 'required_if:duracion,custom|nullable|integer|min:1|max:1830',
            'nombre_negocio' => 'nullable|string|max:150',
            'monto' => 'nullable|numeric|min:0|max:99999999',
        ]);

        $imagen->fecha_inicio = now()->toDateString();
        $imagen->fecha_vencimiento = self::calcularVencimiento($request->input('duracion'), $request->input('dias'))?->toDateString();
        if ($request->has('nombre_negocio')) {
            $imagen->nombre_negocio = $request->input('nombre_negocio') ?: null;
        }
        if ($request->filled('monto')) {
            $imagen->monto = $request->input('monto');
        }
        $imagen->save();

        return response()->json(['ok' => true, 'imagen' => self::imagenArray($imagen->load('solicitud.pagos'))]);
    }

    public function destroyImagen($id)
    {
        $imagen = AnuncioImagen::findOrFail($id);
        $imagen->delete();

        return response()->json(['ok' => true]);
    }
}
