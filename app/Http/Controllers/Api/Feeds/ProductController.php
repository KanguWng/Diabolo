<?php
namespace App\Http\Controllers\Api\Feeds;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Http\Controllers\Controller; 
use App\Http\Resources\ProductResource;
use App\Models\ProductImage;

class ProductController extends Controller
{

    // Listar todos los posts
    public function index()
    {
        $product = Product::with(['user', 'images'])->latest()->get();

        return ProductResource::collection($product);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'condition' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'images' => 'nullable|array',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $product = Product::create([
            'user_id' => $request->user()->id,
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'condition' => $request->condition,
            'description' => $request->description,
            'price' => $request->price,
        ]);

        $files = $request->file('images');

        if ($files) {
            if (!Storage::disk('public')->exists('products')) {
                Storage::disk('public')->makeDirectory('products');
            }

            if (!is_array($files)) {
                $files = [$files];
            }

            foreach ($files as $image) {
                $path = $image->store('products', 'public');

                $product->images()->create([
                    'image' => $path,
                ]);
            }
        }

        $product->load('user', 'images');


        return (new ProductResource($product))
            ->response()
            ->setStatusCode(201);
    }

    public function show($id)
    {
        return response()->json(Product::findOrFail($id), 200);
    }


    public function update(Request $request, $id)
    {
        $product = Product::with('images')->findOrFail($id);

        if ($product->user_id !== $request->user()->id && $request->user()->role !== 'admin') {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'condition' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'price' => 'sometimes|required|numeric',
            'images' => 'nullable|array',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $data = $request->only([
            'title',
            'subtitle',
            'condition',
            'description',
            'price',
        ]);

        $product->update($data);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');

                $product->images()->create([
                    'image' => $path,
                ]);
            }
        }

        $product->load('user', 'images');

        return new ProductResource($product);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $user = request()->user();

        if (!$user) {
            return response()->json(['message' => 'No autenticado'], 401);
        }

        $product = Product::findOrFail($id);

        if ($product->user_id !== $user->id && $user->role !== 'admin') {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        $product->delete();

        return response()->json(['message' => 'Producto eliminado']);
    }

    public function productStatus($id)
    {
        $product = Product::findOrFail($id);

        $product->status = false;
        $product->save();

        $product->load('user', 'images');

        return response()->json([
            'message' => 'Producto marcado como vendido',
            'data' => new ProductResource($product),
        ], 200);
    }
    
    public function deleteImage ($id)
    {
        $image = ProductImage::findOrFail($id);

        if ($image->product->user_id !== request()->user()->id && request()->user()->role !== 'admin') {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        if (Storage::disk('public')->exists($image->image)) {
            Storage::disk('public')->delete($image->image);
        }

        $image->delete();

        return response()->json(['message' => 'Imagen eliminada']);
    }
}
