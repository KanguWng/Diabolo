<?php

namespace App\Http\Controllers\Control;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\PostImage;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $field = $request->get('field', 'id');
        $direction = $request->get('direction', 'desc');
        $search = $request->get('search');

        $allowedFields = ['id', 'title', 'user_id', 'created_at'];
        if (!in_array($field, $allowedFields)) {
            $field = 'id';
        }

        $posts = Post::query()
            ->when($search, fn($q) => $q->where('title', 'like', "%{$search}%"))
            ->orderBy($field, $direction)
            ->paginate(10);

        return view('control.posts', compact('posts'));
    }
    public function create()
    {
        return view('control.create.createPost');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
         // Validación
        $validated = $request->validate([
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:6048',
            'description' => 'required|string',
            'title' => 'required|string',
        ]);

        // Preparar datos
        $data = [
            'user_id' => auth()->id(),
            'title' => $validated['title'],
            'description' => $validated['description'],
        ];

        // Si hay imagen, guardarla
        if ($request->hasFile('images')) {
            // Crear la carpeta 'posts' si no existe
            if (!Storage::disk('public')->exists('posts')) {
                Storage::disk('public')->makeDirectory('posts');
            }

            foreach ($request->file('images') as $image) {
                $path = $image->store('posts', 'public');

                PostImage::create([
                    'post_id' => $post->id,
                    'image' => $path,
                ]);
            }
        }

        // Crear el post
        $post = Post::create($data);        

        return redirect()->route('admin.posts.index')->with('success', 'Post creado correctamente.');
        }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $post = Post::findOrFail($id);
        return view('control.show.showPost', compact('post'));
    }
    public function edit($id)
    {
        $post = Post::findOrFail($id);
        return view('control.edit.editPost', compact('post'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpg,jpeg,png|max:6048',
        ]);

        $post->update([
            'title' => $request->title,
            'description' => $request->description,
        ]);

        if ($request->hasFile('images')) {

            foreach ($post->images as $img) {
                Storage::disk('public')->delete($img->image);

                $img->delete();
            }

            foreach ($request->file('images') as $image) {
                $post->images()->create([
                    'image' => $image->store('posts', 'public'),
                ]);
            }
        }

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Post actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        $post->delete();

        return redirect()->route('admin.posts.index')->with('success', 'Post eliminado correctamente.');
    }

    public function deleteImage($id)
    {
        $image = PostImage::findOrFail($id);

        if (Storage::disk('public')->exists($image->image)) {
            Storage::disk('public')->delete($image->image);
        }

        $image->delete();

        return redirect()->back()->with('success', 'Imagen eliminada correctamente.');
    }

}
