<?php

namespace App\Http\Controllers\Control;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;
use App\Models\ProductImage;
use App\Models\User;
use Illuminate\Support\Facades\Auth;


class MarketplaceController extends Controller
{
    public function index(Request $request)
    {
      $query = Product::query();

      if ($request->filled('search')) {
          $query->where('title', 'like', '%' . $request->search . '%');
      }

      if ($request->filled('condition')) {
          $query->where('condition', $request->condition);
      }
      if ($request->filled('order')) {
          if ($request->order === 'price_asc') {
              $query->orderBy('price', 'asc');
          }

          if ($request->order === 'price_desc') {
              $query->orderBy('price', 'desc');
          }
      } else {
          $query->latest();
      }
      $allProducts = $query->get();
      
      $stats = [
        'total' => $allProducts->count(),
        'valor_total' => $allProducts->sum('price'),
        'nuevos' => $allProducts->where('condition', 'Nuevo')->count(),
        'usados' => $allProducts->where('condition', 'Usado')->count(),
      ];

      $products = $query->paginate(5)->withQueryString();

      return view('control.marketplace', compact('products', 'stats'));
    }
    public function destroy($id)
    {
        $products = Product::findOrFail($id);

        $products->delete();

        return redirect()->route('admin.marketplace.index')->with('success', 'Producto eliminado correctamente');
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('control.show.showProduct', compact('product'));
    }
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $users = User::all();
        return view('control.edit.editProduct', compact('product', 'users'));
    }
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'title'       => 'required|string|max:255',
            'subtitle'    => 'nullable|string|max:255',
            'price'       => 'required|numeric|min:0',
            'condition'   => 'required|string|in:Nuevo,Como nuevo,Usado',
            'description' => 'required|string',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:8048',
        ]);

        if ($request->hasFile('images')) {
            if (!Storage::disk('public')->exists('products')) {
                Storage::disk('public')->makeDirectory('products');
            }

            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');

                ProductImage::create([
                    'product_id' => $product->id,
                    'image' => $path,
                ]);
            }
        }

        $product->update([
            'user_id' => $request->user_id,
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'price' => $request->price,
            'condition' => $request->condition,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.marketplace.index', $product)->with('success', 'Producto actualizado correctamente');
    }
    public function create()
    {
        return view('control.create.createMarket');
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
            'images.*' => 'image|mimes:jpg,jpeg,png|max:8048'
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
            foreach ($files as $image) {
                $path = $image->store('products', 'public');

                ProductImage::create([
                    'product_id' => $product->id,
                    'image' => $path,
                ]);
            }
        }

        return redirect()->route('admin.marketplace.index')
            ->with('success', 'Producto creado correctamente');
    }
    
    public function deleteImage($id)
    {
        $image = ProductImage::findOrFail($id);

        if (Storage::disk('public')->exists($image->image)) {
            Storage::disk('public')->delete($image->image);
        }

        $image->delete();

        return redirect()->back()->with('success', 'Imagen eliminada correctamente.');
    }
}
