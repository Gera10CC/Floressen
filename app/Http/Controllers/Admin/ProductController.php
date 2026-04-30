<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with('category')->latest()->paginate(15);
        return view('admin.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'precio_venta' => 'required|numeric|min:0',
            'precio_encargo' => 'nullable|numeric|min:0',
            'precio_oferta' => 'nullable|numeric|min:0|lt:precio_venta',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'imagen_principal' => 'nullable|image|max:5120',
            'imagenes.*' => 'nullable|image|max:5120',
            'en_oferta' => 'nullable|boolean',
            'destacado' => 'nullable|boolean',
        ]);

        $validated['en_oferta'] = $request->has('en_oferta') ? true : false;
        $validated['destacado'] = $request->has('destacado') ? true : false;
        
        // Si está en oferta, el precio_oferta es requerido
        if ($validated['en_oferta'] && !$request->precio_oferta) {
            return redirect()->back()->withErrors(['precio_oferta' => 'El precio de oferta es requerido cuando el producto está marcado como oferta.'])->withInput();
        }
        
        // Si no está en oferta, limpiar precio_oferta
        if (!$validated['en_oferta']) {
            $validated['precio_oferta'] = null;
        }

        // Subir imagen principal a Cloudinary
        if ($request->hasFile('imagen_principal')) {
            $uploadedFileUrl = Cloudinary::uploadApi()->upload($request->file('imagen_principal')->getRealPath(), [
                'folder' => 'glamaura/products'
            ]);
            $validated['imagen_principal_cloudinary_id'] = $uploadedFileUrl['public_id'];
            $validated['imagen_principal_cloudinary_url'] = $uploadedFileUrl['secure_url'];
        }

        $product = Product::create($validated);

        // Subir imágenes adicionales a Cloudinary
        if ($request->hasFile('imagenes')) {
            foreach ($request->file('imagenes') as $index => $imagen) {
                $uploadedFileUrl = Cloudinary::uploadApi()->upload($imagen->getRealPath(), [
                    'folder' => 'glamaura/products'
                ]);
                
                ProductImage::create([
                    'product_id' => $product->id,
                    'cloudinary_public_id' => $uploadedFileUrl['public_id'],
                    'cloudinary_url' => $uploadedFileUrl['secure_url'],
                    'orden' => $index + 1,
                ]);
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Producto creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        $product->load('category', 'images');
        return view('admin.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $categories = Category::all();
        $product->load('images');
        return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'precio_venta' => 'required|numeric|min:0',
            'precio_encargo' => 'nullable|numeric|min:0',
            'precio_oferta' => 'nullable|numeric|min:0|lt:precio_venta',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'imagen_principal' => 'nullable|image|max:5120',
            'imagenes.*' => 'nullable|image|max:5120',
            'en_oferta' => 'nullable|boolean',
            'destacado' => 'nullable|boolean',
        ]);

        $validated['en_oferta'] = $request->has('en_oferta') ? true : false;
        $validated['destacado'] = $request->has('destacado') ? true : false;
        
        // Si está en oferta, el precio_oferta es requerido
        if ($validated['en_oferta'] && !$request->precio_oferta) {
            return redirect()->back()->withErrors(['precio_oferta' => 'El precio de oferta es requerido cuando el producto está marcado como oferta.'])->withInput();
        }
        
        // Si no está en oferta, limpiar precio_oferta
        if (!$validated['en_oferta']) {
            $validated['precio_oferta'] = null;
        }

        // Actualizar imagen principal si se sube una nueva
        if ($request->hasFile('imagen_principal')) {
            // Eliminar imagen anterior de Cloudinary si existe
            if ($product->imagen_principal_cloudinary_id) {
                Cloudinary::uploadApi()->destroy($product->imagen_principal_cloudinary_id);
            }

            $uploadedFileUrl = Cloudinary::uploadApi()->upload($request->file('imagen_principal')->getRealPath(), [
                'folder' => 'glamaura/products'
            ]);
            $validated['imagen_principal_cloudinary_id'] = $uploadedFileUrl['public_id'];
            $validated['imagen_principal_cloudinary_url'] = $uploadedFileUrl['secure_url'];
        }

        $product->update($validated);

        // Agregar nuevas imágenes adicionales si se suben
        if ($request->hasFile('imagenes')) {
            $currentMaxOrden = $product->images()->max('orden') ?? 0;
            foreach ($request->file('imagenes') as $index => $imagen) {
                $uploadedFileUrl = Cloudinary::uploadApi()->upload($imagen->getRealPath(), [
                    'folder' => 'glamaura/products'
                ]);
                
                ProductImage::create([
                    'product_id' => $product->id,
                    'cloudinary_public_id' => $uploadedFileUrl['public_id'],
                    'cloudinary_url' => $uploadedFileUrl['secure_url'],
                    'orden' => $currentMaxOrden + $index + 1,
                ]);
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Producto actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        // Eliminar imagen principal de Cloudinary
        if ($product->imagen_principal_cloudinary_id) {
            Cloudinary::uploadApi()->destroy($product->imagen_principal_cloudinary_id);
        }

        // Eliminar imágenes adicionales de Cloudinary
        foreach ($product->images as $image) {
            Cloudinary::uploadApi()->destroy($image->cloudinary_public_id);
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Producto eliminado exitosamente.');
    }

    /**
     * Eliminar una imagen adicional específica
     */
    public function deleteImage(ProductImage $image)
    {
        Cloudinary::uploadApi()->destroy($image->cloudinary_public_id);
        $image->delete();

        return back()->with('success', 'Imagen eliminada exitosamente.');
    }
}
