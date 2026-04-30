<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;

class SliderController extends Controller
{
    public function index()
    {
        $sliders = Slider::ordenado()->get();
        return view('admin.sliders.index', compact('sliders'));
    }

    public function create()
    {
        return view('admin.sliders.create');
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
            'folder' => 'glamaura/sliders'
        ]);

        Slider::create([
            'titulo' => $validated['titulo'] ?? null,
            'subtitulo' => $validated['subtitulo'] ?? null,
            'cloudinary_public_id' => $uploadedFileUrl['public_id'],
            'cloudinary_url' => $uploadedFileUrl['secure_url'],
            'enlace' => $validated['enlace'] ?? null,
            'orden' => $validated['orden'] ?? 0,
            'activo' => $request->has('activo') ? true : false,
        ]);

        return redirect()->route('admin.sliders.index')->with('success', 'Slider creado exitosamente.');
    }

    public function edit(Slider $slider)
    {
        return view('admin.sliders.edit', compact('slider'));
    }

    public function update(Request $request, Slider $slider)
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
            Cloudinary::uploadApi()->destroy($slider->cloudinary_public_id);

            // Subir nueva imagen
            $uploadedFileUrl = Cloudinary::uploadApi()->upload($request->file('imagen')->getRealPath(), [
                'folder' => 'glamaura/sliders'
            ]);

            $slider->cloudinary_public_id = $uploadedFileUrl['public_id'];
            $slider->cloudinary_url = $uploadedFileUrl['secure_url'];
        }

        $slider->titulo = $validated['titulo'] ?? null;
        $slider->subtitulo = $validated['subtitulo'] ?? null;
        $slider->enlace = $validated['enlace'] ?? null;
        $slider->orden = $validated['orden'] ?? 0;
        $slider->activo = $request->has('activo') ? true : false;
        $slider->save();

        return redirect()->route('admin.sliders.index')->with('success', 'Slider actualizado exitosamente.');
    }

    public function destroy(Slider $slider)
    {
        // Eliminar imagen de Cloudinary
        Cloudinary::uploadApi()->destroy($slider->cloudinary_public_id);
        $slider->delete();

        return redirect()->route('admin.sliders.index')->with('success', 'Slider eliminado exitosamente.');
    }
}
