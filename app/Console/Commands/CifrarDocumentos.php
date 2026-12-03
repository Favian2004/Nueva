<?php

namespace App\Console\Commands;

use App\Models\DocumentoVerificacion;
use App\Services\DocumentosSeguros;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class CifrarDocumentos extends Command
{
    protected $signature = 'documentos:cifrar
        {--dry-run : Solo muestra lo que haría, sin cambiar nada}
        {--yes : No preguntar si ya hiciste respaldo}
        {--borrar-originales : Borra la copia pública de los documentos que ya quedaron cifrados}
        {--borrar-huerfanos : Borra los archivos públicos de documentos que ya no usa ningún registro}';

    protected $description = 'Pasa la INE y la selfie de storage/app/public/documentos a la carpeta privada, cifradas.';

    public function handle(): int
    {
        $simulacro = (bool) $this->option('dry-run');
        $publico = Storage::disk('public');

        if (! $simulacro && ! $this->option('yes') && ! $this->confirm('¿Ya hiciste respaldo de la base de datos y de storage/app/public/documentos?', false)) {
            $this->warn('Cancelado. Haz el respaldo y vuelve a correrlo.');
            return self::FAILURE;
        }

        // 1) Cifrar los documentos que siguen en la carpeta pública.
        $pendientes = DocumentoVerificacion::where('archivo', 'like', '/storage/documentos/%')->get();
        $this->info($pendientes->count() . ' documento(s) por cifrar.');
        $cifrados = 0;
        $errores = 0;

        foreach ($pendientes as $doc) {
            $nombre = basename((string) $doc->archivo);
            if (preg_match('/^[A-Za-z0-9_\-\.]+$/', $nombre) !== 1 || ! $publico->exists('documentos/' . $nombre)) {
                $this->warn("  #{$doc->id}: no se encontró el archivo ({$nombre}). Se deja igual.");
                $errores++;
                continue;
            }
            if ($simulacro) {
                $this->line("  #{$doc->id}: se cifraría {$nombre}");
                continue;
            }

            $origen = $publico->path('documentos/' . $nombre);
            DocumentosSeguros::guardar($origen, $nombre);

            // Comprueba que lo cifrado se puede descifrar y es idéntico antes de tocar la base de datos.
            if (DocumentosSeguros::leer($nombre) !== file_get_contents($origen)) {
                $this->error("  #{$doc->id}: la copia cifrada no coincide. NO se cambió nada de este documento.");
                DocumentosSeguros::borrar(DocumentosSeguros::urlDe($nombre));
                $errores++;
                continue;
            }

            $doc->archivo = DocumentosSeguros::urlDe($nombre);
            $doc->save();
            $cifrados++;
            $this->line("  #{$doc->id}: cifrado ✔ {$nombre}");
        }

        // 2) Borrar las copias públicas que ya están cifradas (solo con --borrar-originales).
        if ($this->option('borrar-originales')) {
            $borrados = 0;
            foreach (DocumentoVerificacion::where('archivo', 'like', DocumentosSeguros::PREFIJO . '%')->get() as $doc) {
                $nombre = DocumentosSeguros::nombreDe($doc->archivo);
                if ($nombre && $publico->exists('documentos/' . $nombre) && DocumentosSeguros::leer($nombre) !== null) {
                    if (! $simulacro) {
                        $publico->delete('documentos/' . $nombre);
                    }
                    $borrados++;
                }
            }
            $this->info(($simulacro ? 'Se borrarían ' : 'Borradas ') . "{$borrados} copia(s) pública(s).");
        }

        // 3) Archivos que quedaron en la carpeta pública sin ningún registro (subidas reemplazadas).
        $usados = DocumentoVerificacion::pluck('archivo')->map(fn ($a) => basename((string) $a))->flip();
        $huerfanos = collect($publico->files('documentos'))->reject(fn ($f) => $usados->has(basename($f)))->values();
        if ($huerfanos->count()) {
            if ($this->option('borrar-huerfanos') && ! $simulacro) {
                $huerfanos->each(fn ($f) => $publico->delete($f));
                $this->info("Borrados {$huerfanos->count()} archivo(s) huérfano(s) de la carpeta pública.");
            } else {
                $this->warn("Hay {$huerfanos->count()} archivo(s) en la carpeta pública que ningún registro usa (siguen abiertos con su enlace). Para borrarlos: php artisan documentos:cifrar --borrar-huerfanos");
            }
        }

        $this->newLine();
        $this->info($simulacro ? 'Ensayo terminado: no se cambió nada.' : "Listo. Cifrados: {$cifrados}. Con problemas: {$errores}.");

        return $errores ? self::FAILURE : self::SUCCESS;
    }
}
