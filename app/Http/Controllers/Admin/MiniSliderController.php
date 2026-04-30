<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MiniSlider;
use Illuminate\Http\Request;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;

class MiniSliderController extends Controller
{
    public function index()
    {
        $miniSliders = MiniSlider::ordenados()->get();
        return view('admin.mini-sliders.index', compact('miniSliders'));
    }

    public function create()
    {
        return view('admin.mini-sliders.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titulo' => 'nullable|string|max:255',
            'subtitulo' => 'nullable|string|max:255',
            'enlace' => 'nullable|string|max:255',
            'imagen' => 'required|image|max:5120',
            'orden' => 'nullable|integer|min:0',
            'activo' => 'nullable|boolean',
        ]);

        // Subir imagen a Cloudinary
        $uploadedFileUrl = Cloudinary::uploadApi()->upload($request->file('imagen')->getRealPath(), [
            'folder' => 'glamaura/mini-sliders'
        ]);

        MiniSlider::create([
            'titulo' => $validated['titulo'] ?? null,
            'subtitulo' => $validated['subtitulo'] ?? null,
            'cloudinary_public_id' => $uploadedFileUrl['public_id'],
            'cloudinary_url' => $uploadedFileUrl['secure_url'],
            'enlace' => $validated['enlace'] ?? null,
            'orden' => $validated['orden'] ?? 0,
            'activo' => $request->has('activo') ? true : false,
        ]);

        return redirect()->route('admin.mini-sliders.index')->with('success', 'Mini Slider creado exitosamente.');
    }

    public function edit(MiniSlider $miniSlider)
    {
        return view('admin.mini-sliders.edit', compact('miniSlider'));
    }

    public function update(Request $request, MiniSlider $miniSlider)
    {
        $validated = $request->validate([
            'titulo' => 'nullable|string|max:255',
            'subtitulo' => 'nullable|string|max:255',
            'enlace' => 'nullable|string|max:255',
            'imagen' => 'nullable|image|max:5120',
            'orden' => 'nullable|integer|min:0',
            'activo' => 'nullable|boolean',
        ]);

        // Si se sube una nueva imagen
        if ($request->hasFile('imagen')) {
            // Eliminar imagen anterior
            Cloudinary::uploadApi()->destroy($miniSlider->cloudinary_public_id);

            // Subir nueva imagen
            $uploadedFileUrl = Cloudinary::uploadApi()->upload($request->file('imagen')->getRealPath(), [
                'folder' => 'glamaura/mini-sliders'
            ]);

            $miniSlider->cloudinary_public_id = $uploadedFileUrl['public_id'];
            $miniSlider->cloudinary_url = $uploadedFileUrl['secure_url'];
        }

        $miniSlider->titulo = $validated['titulo'] ?? null;
        $miniSlider->subtitulo = $validated['subtitulo'] ?? null;
        $miniSlider->enlace = $validated['enlace'] ?? null;
        $miniSlider->orden = $validated['orden'] ?? 0;
        $miniSlider->activo = $request->has('activo') ? true : false;
        $miniSlider->save();

        return redirect()->route('admin.mini-sliders.index')->with('success', 'Mini Slider actualizado exitosamente.');
    }

    public function destroy(MiniSlider $miniSlider)
    {
        // Eliminar imagen de Cloudinary
        Cloudinary::uploadApi()->destroy($miniSlider->cloudinary_public_id);
        $miniSlider->delete();

        return redirect()->route('admin.mini-sliders.index')->with('success', 'Mini Slider eliminado exitosamente.');
    }
}
