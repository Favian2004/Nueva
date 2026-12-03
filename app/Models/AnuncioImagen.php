<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnuncioImagen extends Model
{
    use HasFactory;

    protected $table = 'anuncio_imagenes';

    const UPDATED_AT = null;

        protected $fillable = [
        'anuncio_id',
        'imagen',
        'orden',
        'eslogan',
        'link_externo',
        'link_ubicacion',
        'solicitud_anuncio_id',
        'nombre_negocio',
        'monto',
        'fecha_inicio',
        'fecha_vencimiento',
    ];

    protected function casts(): array
    {
        return [
            'fecha_inicio' => 'date',
            'fecha_vencimiento' => 'date',
            'monto' => 'decimal:2',
        ];
    }

    // Vigentes:
    //  - las subidas por el admin: sin fecha de vencimiento, o con fecha que todavía no pasa;
    //  - las de negocios que pagaron: sin fecha registrada, o con fecha que todavía no pasa.
    // (el último día cuenta como vigente)
    public function scopeVigentes($query)
    {
        $hoy = now()->toDateString();

        return $query->where(function ($q) use ($hoy) {
            $q->where(function ($a) use ($hoy) {
                $a->whereNull('solicitud_anuncio_id')
                  ->where(function ($f) use ($hoy) {
                      $f->whereNull('fecha_vencimiento')->orWhereDate('fecha_vencimiento', '>=', $hoy);
                  });
            })->orWhere(function ($b) use ($hoy) {
                $b->whereNotNull('solicitud_anuncio_id')
                  ->where(function ($c) use ($hoy) {
                      $c->whereDoesntHave('solicitud.pagos', function ($p) {
                          $p->where('estado', 'aprobado')->whereNotNull('fecha_vencimiento_anuncio');
                      })->orWhereHas('solicitud.pagos', function ($p) use ($hoy) {
                          $p->where('estado', 'aprobado')->whereDate('fecha_vencimiento_anuncio', '>=', $hoy);
                      });
                  });
            });
        });
    }

    public function anuncio()
    {
        return $this->belongsTo(Anuncio::class);
    }

    public function solicitud()
    {
        return $this->belongsTo(SolicitudAnuncio::class, 'solicitud_anuncio_id');
    }
}
