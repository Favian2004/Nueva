<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Subcategoria;
use Illuminate\Http\Request;

class AdminCategoriaController extends Controller
{
    public function index()
    {
        $categorias = Categoria::orderBy('nombre')->get();
        $subcategorias = Subcategoria::with('categoria')->orderBy('nombre')->get();

        $categoriasJson = $categorias->map(fn($c) => [
            'id' => $c->id,
            'nombre' => $c->nombre,
        ]);

        $subcategoriasJson = $subcategorias->map(fn($s) => [
            'id' => $s->id,
            'nombre' => $s->nombre,
            'categoria_id' => $s->categoria_id,
        ]);

        return view('admin.categorias', [
            'categorias' => $categorias,
            'subcategorias' => $subcategorias,
            'categoriasJson' => $categoriasJson,
            'subcategoriasJson' => $subcategoriasJson,
        ]);
    }

    public function storeCategoria(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:150',
        ]);

        $nombre = trim($request->input('nombre'));

        if (Categoria::whereRaw('LOWER(nombre) = ?', [mb_strtolower($nombre)])->exists()) {
            return response()->json(['ok' => false, 'error' => 'Ya existe una categoría con ese nombre.'], 422);
        }

        $categoria = Categoria::create(['nombre' => $nombre]);

        return response()->json(['ok' => true, 'categoria' => ['id' => $categoria->id, 'nombre' => $categoria->nombre]]);
    }

    public function updateCategoria(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:150',
        ]);

        $categoria = Categoria::findOrFail($id);
        $nombre = trim($request->input('nombre'));

        $repetida = Categoria::where('id', '!=', $categoria->id)
            ->whereRaw('LOWER(nombre) = ?', [mb_strtolower($nombre)])
            ->exists();
        if ($repetida) {
            return response()->json(['ok' => false, 'error' => 'Ya existe una categoría con ese nombre.'], 422);
        }

        $categoria->nombre = $nombre;
        $categoria->save();

        return response()->json(['ok' => true, 'categoria' => ['id' => $categoria->id, 'nombre' => $categoria->nombre]]);
    }

    public function destroyCategoria($id)
    {
        $categoria = Categoria::findOrFail($id);
        $categoria->delete(); // borra en cascada sus subcategorías (definido en la base de datos)

        return response()->json(['ok' => true]);
    }

    public function storeSubcategoria(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:150',
            'categoria_id' => 'required|exists:categorias,id',
        ]);

        $nombre = trim($request->input('nombre'));
        $categoriaId = (int) $request->input('categoria_id');

        $repetida = Subcategoria::where('categoria_id', $categoriaId)
            ->whereRaw('LOWER(nombre) = ?', [mb_strtolower($nombre)])
            ->exists();
        if ($repetida) {
            return response()->json(['ok' => false, 'error' => 'Esa categoría ya tiene una subcategoría con ese nombre.'], 422);
        }

        $sub = Subcategoria::create(['nombre' => $nombre, 'categoria_id' => $categoriaId]);

        return response()->json(['ok' => true, 'subcategoria' => [
            'id' => $sub->id, 'nombre' => $sub->nombre, 'categoria_id' => $sub->categoria_id,
        ]]);
    }

    public function updateSubcategoria(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:150',
            'categoria_id' => 'nullable|exists:categorias,id',
        ]);

        $sub = Subcategoria::findOrFail($id);
        $nombre = trim($request->input('nombre'));
        $categoriaId = (int) ($request->input('categoria_id') ?: $sub->categoria_id);

        $repetida = Subcategoria::where('id', '!=', $sub->id)
            ->where('categoria_id', $categoriaId)
            ->whereRaw('LOWER(nombre) = ?', [mb_strtolower($nombre)])
            ->exists();
        if ($repetida) {
            return response()->json(['ok' => false, 'error' => 'Esa categoría ya tiene una subcategoría con ese nombre.'], 422);
        }

        $sub->nombre = $nombre;
        $sub->categoria_id = $categoriaId; // permite moverla a otra categoría
        $sub->save();

        return response()->json(['ok' => true, 'subcategoria' => [
            'id' => $sub->id, 'nombre' => $sub->nombre, 'categoria_id' => $sub->categoria_id,
        ]]);
    }

    public function destroySubcategoria($id)
    {
        $subcategoria = Subcategoria::findOrFail($id);
        $subcategoria->delete();

        return response()->json(['ok' => true]);
    }
}
