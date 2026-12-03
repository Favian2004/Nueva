<?php

namespace App\Services;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;

/**
 * Guarda los documentos de verificación (INE y selfie) CIFRADOS y en una carpeta PRIVADA.
 *
 *  - Se guardan en storage/app/private/documentos/<nombre>.enc (no hay enlace público).
 *  - El contenido se cifra con la APP_KEY (Crypt de Laravel, AES-256).
 *  - En la base de datos la columna "archivo" guarda /documento-verificacion/<nombre>,
 *    una ruta que pasa por DocumentoVerificacionController (solo el dueño o un admin).
 *  - Los documentos viejos (/storage/documentos/...) siguen funcionando hasta correr
 *    "php artisan documentos:cifrar".
 */
class DocumentosSeguros
{
    public const DISCO = 'local';
    public const CARPETA = 'documentos';
    public const PREFIJO = '/documento-verificacion/';

    public static function urlDe(string $nombre): string
    {
        return self::PREFIJO . $nombre;
    }

    /** Nombre del archivo si la ruta es del formato nuevo; null si es del formato viejo u otra cosa. */
    public static function nombreDe(?string $archivo): ?string
    {
        if (! $archivo || ! str_starts_with($archivo, self::PREFIJO)) {
            return null;
        }
        $nombre = substr($archivo, strlen(self::PREFIJO));

        return preg_match('/^[A-Za-z0-9_\-\.]+$/', $nombre) === 1 ? $nombre : null;
    }

    private static function rutaCifrada(string $nombre): string
    {
        return self::CARPETA . '/' . basename($nombre) . '.enc';
    }

    /** Cifra el archivo que está en $rutaOrigen y lo guarda en la carpeta privada. */
    public static function guardar(string $rutaOrigen, string $nombre): void
    {
        $bytes = file_get_contents($rutaOrigen);
        if ($bytes === false) {
            throw new \RuntimeException('No se pudo leer el archivo a cifrar.');
        }
        Storage::disk(self::DISCO)->put(self::rutaCifrada($nombre), Crypt::encryptString($bytes));
    }

    /** Devuelve el contenido ya descifrado, o null si no existe o no se puede descifrar. */
    public static function leer(string $nombre): ?string
    {
        $disco = Storage::disk(self::DISCO);
        $ruta = self::rutaCifrada($nombre);
        if (! $disco->exists($ruta)) {
            return null;
        }
        try {
            return Crypt::decryptString((string) $disco->get($ruta));
        } catch (DecryptException $e) {
            return null;
        }
    }

    /** Borra el archivo de un documento (formato nuevo o viejo). */
    public static function borrar(?string $archivo): void
    {
        if (! $archivo) {
            return;
        }
        if (($nombre = self::nombreDe($archivo)) !== null) {
            Storage::disk(self::DISCO)->delete(self::rutaCifrada($nombre));
        } elseif (str_starts_with($archivo, '/storage/documentos/')) {
            Storage::disk('public')->delete('documentos/' . basename($archivo));
        }
    }

    /**
     * Copia temporal DESCIFRADA de un documento, solo para compararla (por ejemplo, que la selfie
     * no sea la misma foto que la INE). Quien la use debe llamar a borrarTemporal() al terminar.
     * Devuelve null si el documento es del formato viejo (se compara directo) o no se puede leer.
     */
    public static function copiaTemporal(?string $archivo): ?string
    {
        $nombre = self::nombreDe($archivo);
        if ($nombre === null || ($bytes = self::leer($nombre)) === null) {
            return null;
        }
        $ruta = tempnam(sys_get_temp_dir(), 'docseg_');
        file_put_contents($ruta, $bytes);
        @chmod($ruta, 0600);

        return $ruta;
    }

    public static function borrarTemporal(?string $ruta): void
    {
        if ($ruta && str_starts_with(basename($ruta), 'docseg_') && is_file($ruta)) {
            @unlink($ruta);
        }
    }
}
