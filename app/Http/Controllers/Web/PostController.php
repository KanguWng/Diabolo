<?php
namespace App\Http\Controllers\Web;
use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\PostImage;


class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with('user')->get();
        return view('post.index', compact('posts'));
    }


    public function delete($id)
    {
        $post = Post::findOrFail($id);
        if (auth()->user()->id === $post->user_id || auth()->user()->role === 'admin') {
            $post->delete();
            return redirect()->route('post.index')->with('success', 'Post eliminado correctamente');
        }
        return redirect()->route('post.index')->with('error', 'No tienes permiso para eliminar este post');
    }

    public function create(Request $request)
    {
        return view('pages.createPost');
    }
    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);

        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'images' => 'nullable|array',
            'images.*'       => 'image|mimes:jpg,jpeg,png|max:6048',
        ]);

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

        $post->update([
            'title'       => $request->title,
            'description' => $request->description,
            'images'       => $path,
        ]);
    }

    public function edit($id)
    {
        $post = Post::findOrFail($id);
        return view('pages.editPost', compact('post'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'description' => 'required|string',
            'title' => 'required|string',
        ]);

        $post = Post::create([
            'user_id' => auth()->id(),
            'title' => $validated['title'],
            'description' => $validated['description'],
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('posts', 'public');

                PostImage::create([
                    'post_id' => $post->id,
                    'image' => $path,
                ]);
            }
        }
        $post = Post::create([
            'user_id' => auth()->id(),
            'title' => $validated['title'],
            'description' => $validated['description'],
        ]); 

        return redirect()->route('profile')
            ->with('success', 'Post creado correctamente');
    }
    
    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        $post->delete();
        return redirect()->route('profile')->with('success', 'Post de trabajo eliminado correctamente.');
    }


}