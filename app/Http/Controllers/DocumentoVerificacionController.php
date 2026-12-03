<?php

namespace App\Http\Controllers;

use App\Models\DocumentoVerificacion;
use App\Services\DocumentosSeguros;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Muestra la INE o la selfie (descifradas al momento).
 * Solo las puede ver la persona dueña del documento o un administrador.
 */
class DocumentoVerificacionController extends Controller
{
    public function ver(Request $request, string $archivo)
    {
        $archivo = basename($archivo);
        $usuario = $request->user();

        $doc = DocumentoVerificacion::where('archivo', DocumentosSeguros::urlDe($archivo))->first();
        $esAdmin = $usuario && $usuario->rol === 'admin';

        // Si no existe o no es suyo, se responde igual (404) para no dar pistas.
        if (! $doc || ! $usuario || (! $esAdmin && (int) $doc->usuario_id !== (int) $usuario->id)) {
            abort(404);
        }

        $bytes = DocumentosSeguros::leer($archivo);
        if ($bytes === null) {
            abort(404);
        }

        $mime = (new \finfo(FILEINFO_MIME_TYPE))->buffer($bytes);
        if (! in_array($mime, ['image/jpeg', 'image/png', 'image/webp', 'image/gif'], true)) {
            abort(404);
        }

        if ($esAdmin && (int) $doc->usuario_id !== (int) $usuario->id) {
            Log::info('Documento de verificación consultado por un administrador.', [
                'admin_id' => $usuario->id,
                'documento_id' => $doc->id,
                'usuario_id' => $doc->usuario_id,
                'tipo' => $doc->tipo_documento,
            ]);
        }

        return response($bytes, 200, [
            'Content-Type' => $mime,
            'Content-Length' => (string) strlen($bytes),
            'Content-Disposition' => 'inline; filename="documento"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store, max-age=0',
            'X-Robots-Tag' => 'noindex, nofollow',
        ]);
    }
}
