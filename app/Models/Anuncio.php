<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anuncio extends Model
{
    use HasFactory;

    protected $table = 'anuncios';


        protected $fillable = [
        'creado_por',
        'municipio_id',
        'posicion',
        'orden',
        'estado',
        'link_externo',
        'eslogan',
    ];


    public function creador()
    {
        return $this->belongsTo(Usuario::class, 'creado_por');
    }

    public function municipio()
    {
        return $this->belongsTo(Municipio::class);
    }

    // Imágenes que SÍ se muestran en el sitio: se excluyen automáticamente las de anuncios pagados
    // cuyo plan ya venció. Todo el sitio público usa esta relación, así que al vencer dejan de verse solas.
    public function imagenes()
    {
        return $this->todasLasImagenes()->vigentes();
    }

    // Todas las imágenes, incluso las vencidas (la usa el panel de admin).
    public function todasLasImagenes()
    {
        return $this->hasMany(AnuncioImagen::class)->orderBy('orden');
    }
}
