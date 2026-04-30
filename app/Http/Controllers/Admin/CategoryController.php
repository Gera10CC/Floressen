<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->latest()->paginate(20);
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'imagen' => 'nullable|image|max:10240',
        ]);

        $data = [
            'nombre' => $validated['nombre'],
            'descripcion' => $validated['descripcion'] ?? null,
        ];

        // Subir imagen a Cloudinary si existe
        if ($request->hasFile('imagen')) {
            $uploadedFileUrl = Cloudinary::uploadApi()->upload($request->file('imagen')->getRealPath(), [
                'folder' => 'glamaura/categories'
            ]);
            
            $data['imagen_cloudinary_url'] = $uploadedFileUrl['secure_url'];
            $data['imagen_cloudinary_public_id'] = $uploadedFileUrl['public_id'];
        }

        Category::create($data);

        return redirect()->route('admin.categories.index')->with('success', 'Categoría creada exitosamente.');
    }

    public function edit(Category $category)
    {
        $category->loadCount('products');
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'imagen' => 'nullable|image|max:10240',
        ]);

        $data = [
            'nombre' => $validated['nombre'],
            'descripcion' => $validated['descripcion'] ?? null,
        ];

        // Subir nueva imagen a Cloudinary si existe
        if ($request->hasFile('imagen')) {
            // Eliminar imagen anterior si existe
            if ($category->imagen_cloudinary_public_id) {
                try {
                    Cloudinary::uploadApi()->destroy($category->imagen_cloudinary_public_id);
                } catch (\Exception $e) {
                    // Ignorar si falla la eliminación
                }
            }

            $uploadedFileUrl = Cloudinary::uploadApi()->upload($request->file('imagen')->getRealPath(), [
                'folder' => 'glamaura/categories'
            ]);
            
            $data['imagen_cloudinary_url'] = $uploadedFileUrl['secure_url'];
            $data['imagen_cloudinary_public_id'] = $uploadedFileUrl['public_id'];
        }

        $category->update($data);

        return redirect()->route('admin.categories.index')->with('success', 'Categoría actualizada exitosamente.');
    }

    public function destroy(Category $category)
    {
        if ($category->products()->count() > 0) {
            return back()->with('error', 'No se puede eliminar una categoría con productos asociados.');
        }

        // Eliminar imagen de Cloudinary si existe
        if ($category->imagen_cloudinary_public_id) {
            try {
                Cloudinary::uploadApi()->destroy($category->imagen_cloudinary_public_id);
            } catch (\Exception $e) {
                // Ignorar si falla la eliminación
            }
        }

        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Categoría eliminada exitosamente.');
    }
}
