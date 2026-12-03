<?php

namespace App\Http\Controllers;

use App\Models\Anuncio;
use App\Models\Municipio;
use App\Models\Localidad;
use Illuminate\Http\Request;

class AdminMunicipioController extends Controller
{
    public function index()
    {
        $municipios = Municipio::withCount('localidades')->orderBy('nombre')->get();
        $localidades = Localidad::with('municipio')->withCount('usuarios')->orderBy('nombre')->get();

        $municipiosJson = $municipios->map(fn($m) => [
            'id' => $m->id,
            'nombre' => $m->nombre,
            'localidades_count' => $m->localidades_count,
        ]);

        $localidadesJson = $localidades->map(fn($l) => [
            'id' => $l->id,
            'nombre' => $l->nombre,
            'municipio_id' => $l->municipio_id,
            'usuarios_count' => $l->usuarios_count,
        ]);

        return view('admin.municipios', [
            'municipios' => $municipios,
            'localidades' => $localidades,
            'municipiosJson' => $municipiosJson,
            'localidadesJson' => $localidadesJson,
        ]);
    }

    public function storeMunicipio(Request $request)
    {
        $request->validate(['nombre' => 'required|string|max:150']);
        $nombre = trim($request->input('nombre'));

        if (Municipio::whereRaw('LOWER(nombre) = ?', [mb_strtolower($nombre)])->exists()) {
            return response()->json(['ok' => false, 'error' => 'Ya existe un municipio con ese nombre.'], 422);
        }

        $m = Municipio::create(['nombre' => $nombre]);

        return response()->json(['ok' => true, 'municipio' => ['id' => $m->id, 'nombre' => $m->nombre]]);
    }

    public function updateMunicipio(Request $request, $id)
    {
        $request->validate(['nombre' => 'required|string|max:150']);
        $m = Municipio::findOrFail($id);
        $nombre = trim($request->input('nombre'));

        $repetido = Municipio::where('id', '!=', $m->id)->whereRaw('LOWER(nombre) = ?', [mb_strtolower($nombre)])->exists();
        if ($repetido) {
            return response()->json(['ok' => false, 'error' => 'Ya existe un municipio con ese nombre.'], 422);
        }

        $m->nombre = $nombre;
        $m->save();

        return response()->json(['ok' => true, 'municipio' => ['id' => $m->id, 'nombre' => $m->nombre]]);
    }

    public function destroyMunicipio($id)
    {
        $municipio = Municipio::findOrFail($id);

        // Protección: no borrar un municipio que ya está en uso (se perderían usuarios o anuncios en cascada)
        $usuarios = Localidad::where('municipio_id', $municipio->id)->withCount('usuarios')->get()->sum('usuarios_count');
        if ($usuarios > 0) {
            return response()->json(['ok' => false, 'error' => "No se puede eliminar: hay {$usuarios} usuario(s) registrados en sus localidades."], 422);
        }
        if (Anuncio::where('municipio_id', $municipio->id)->exists()) {
            return response()->json(['ok' => false, 'error' => 'No se puede eliminar: este municipio tiene espacios de anuncios.'], 422);
        }

        $municipio->delete(); // borra en cascada sus localidades (definido en la base de datos)

        return response()->json(['ok' => true]);
    }

    public function storeLocalidad(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:150',
            'municipio_id' => 'required|exists:municipios,id',
        ]);
        $nombre = trim($request->input('nombre'));
        $municipioId = (int) $request->input('municipio_id');

        $repetida = Localidad::where('municipio_id', $municipioId)->whereRaw('LOWER(nombre) = ?', [mb_strtolower($nombre)])->exists();
        if ($repetida) {
            return response()->json(['ok' => false, 'error' => 'Ese municipio ya tiene una localidad con ese nombre.'], 422);
        }

        $l = Localidad::create(['nombre' => $nombre, 'municipio_id' => $municipioId]);

        return response()->json(['ok' => true, 'localidad' => [
            'id' => $l->id, 'nombre' => $l->nombre, 'municipio_id' => $l->municipio_id, 'usuarios_count' => 0,
        ]]);
    }

    public function updateLocalidad(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:150',
            'municipio_id' => 'nullable|exists:municipios,id',
        ]);
        $l = Localidad::withCount('usuarios')->findOrFail($id);
        $nombre = trim($request->input('nombre'));
        $municipioId = (int) ($request->input('municipio_id') ?: $l->municipio_id);

        $repetida = Localidad::where('id', '!=', $l->id)->where('municipio_id', $municipioId)
            ->whereRaw('LOWER(nombre) = ?', [mb_strtolower($nombre)])->exists();
        if ($repetida) {
            return response()->json(['ok' => false, 'error' => 'Ese municipio ya tiene una localidad con ese nombre.'], 422);
        }

        $l->nombre = $nombre;
        $l->municipio_id = $municipioId; // permite moverla a otro municipio
        $l->save();

        return response()->json(['ok' => true, 'localidad' => [
            'id' => $l->id, 'nombre' => $l->nombre, 'municipio_id' => $l->municipio_id, 'usuarios_count' => $l->usuarios_count,
        ]]);
    }

    public function destroyLocalidad($id)
    {
        $localidad = Localidad::withCount('usuarios')->findOrFail($id);

        if ($localidad->usuarios_count > 0) {
            return response()->json(['ok' => false, 'error' => "No se puede eliminar: {$localidad->usuarios_count} usuario(s) viven en esta localidad."], 422);
        }

        $localidad->delete();

        return response()->json(['ok' => true]);
    }
}
