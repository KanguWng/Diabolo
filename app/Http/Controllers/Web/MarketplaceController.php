<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MarketplaceController extends Controller
{  
    public function index()
    {
        $products = Product::with('images', 'user')->paginate(6);

        return view('pages.marketplace', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'condition' => 'required|string',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'images' => 'nullable|array',
            'images.*' => 'nullable|image|mimes:jpg,jpeg,png|max:8048'
        ]);

        $product = Product::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'condition' => $request->condition,
            'description' => $request->description,
            'price' => $request->price,
        ]);

        $files = $request->file('images');

        // Guardar imágenes
        if ($files) {
            if (!Storage::disk('public')->exists('products')) {
                Storage::disk('public')->makeDirectory('products');
            }

            if (!is_array($files)) {
                $files = [$files];
            }

            foreach ($files as $image) {
                $path = $image->store('products', 'public');

                ProductImage::create([
                    'product_id' => $product->id,
                    'image' => $path,
                ]);
            }
        }

        return redirect()->route('marketplace.index')
            ->with('success', 'Producto creado correctamente');
    }

    public function show($id)
    {
        $product = Product::with('images', 'user')->findOrFail($id);

        return view('pages.product-show', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::with('images')->findOrFail($id);

        if ($product->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'condition' => 'required|string',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'images' => 'nullable|array',
            'images.*' => 'nullable|image|mimes:jpg,jpeg,png|max:8048'
        ]);

        $product->update($request->only([
            'title',
            'subtitle',
            'condition',
            'description',
            'price'
        ]));

        if ($request->hasFile('images')) {
            foreach ($product->images as $oldImage) {
                Storage::disk('public')->delete($oldImage->image);
                $oldImage->delete();
            }

            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');

                ProductImage::create([
                    'product_id' => $product->id,
                    'image' => $path,
                ]);
            }
        }

        return redirect()->route('marketplace.show', $product->id)
            ->with('success', 'Producto actualizado');
    }

    public function destroy($id)
    {
        $product = Product::with('images')->findOrFail($id);

        if ($product->user_id !== Auth::id()) {
            abort(403);
        }

        // Borrar imágenes del storage
        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->image);
            $image->delete();
        }

        $product->delete();

        return redirect()->route('marketplace.index')
            ->with('success', 'Producto eliminado');
    }
}
