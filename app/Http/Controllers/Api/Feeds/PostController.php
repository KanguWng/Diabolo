<?php

namespace App\Http\Controllers\Api\Feeds;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\PostImage;
use App\Http\Resources\PostResource;
use App\Models\Like;
use App\Models\Comment;
use App\Http\Resources\CommentResource;
class PostController extends Controller
{
    // Listar todos los posts
   public function index()
{
    $posts = Post::with([
        'user',
        'images',
        'comments.user'
    ])->latest()->get();

    return PostResource::collection($posts);
}
    public function show($id)
{
    $post = Post::with([
        'user',
        'images',
        'comments.user'
    ])->findOrFail($id);

    return new PostResource($post);
}


    // Crear un nuevo post
    public function store(Request $request)
    {
        $request->validate([
            'images' => 'nullable|array',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:6048',
            'description' => 'nullable|string',
            'title' => 'nullable|string',
        ]);

        $post = Post::create([
            'user_id' => $request->user()->id,
            'description' => $request->description,
            'title' => $request->title,
        ]);

        $files = $request->file('images');

        if ($files) {
            if (!Storage::disk('public')->exists('posts')) {
                Storage::disk('public')->makeDirectory('posts');
            }

            if (!is_array($files)) {
                $files = [$files];
            }

            foreach ($files as $image) {
                $path = $image->store('posts', 'public');

                PostImage::create([
                    'post_id' => $post->id,
                    'image' => $path,
                ]);
            }
        }

        $post->load(['user', 'images']);

        return (new PostResource($post))
            ->response()
            ->setStatusCode(201);
    }
    // Actualizar un post
    public function update(Request $request, $id)
{
    $post = Post::findOrFail($id);

    if ($post->user_id !== $request->user()->id && $request->user()->role !== 'admin') {
        return response()->json(['message' => 'No autorizado'], 403);
    }

    $request->validate([
        'images' => 'nullable|array',
        'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:6048',
        'description' => 'nullable|string',
        'title' => 'nullable|string'
    ]);

    // ✅ actualizar datos básicos
    $post->update($request->only(['title', 'description']));

    // ✅ si hay imágenes nuevas
    if ($request->hasFile('images')) {

        // crear carpeta si no existe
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

    $post->load(['user', 'images']);

    return new PostResource($post);
}

    // Eliminar un post (solo del usuario propietario)
    public function destroy(Request $request, $id)
    {
        $post = Post::findOrFail($id);

        // Validar propietario
        if ($post->user_id !== $request->user()->id && $request->user()->role !== 'admin') {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        $post->delete();

        return response()->json(['message' => 'Post eliminado correctamente'], 200);
    }

    public function userPosts($userId)
    {
        $posts = Post::where('user_id', $userId)->get();
        return response()->json($posts, 200);
    }

    public function LikesOfPosts($postId)
    {
        $post = Post::findOrFail($postId);
        $likes = $post->likes()->count();

        return response()->json(['likes' => $likes], 200);
    }
    public function isLiked($postId)
    {
        $user = auth()->user();

        $liked = $user->likes()
            ->where('post_id', $postId)
            ->exists();

        return response()->json([
        'liked' => $liked
    ]);
    }

    public function LikeToggle($postId)
    {
        $user = auth()->user();

        $like = Like::where('user_id', $user->id)
            ->where('post_id', $postId)
            ->first();

        if ($like) {
            $like->delete();
            return response()->json(['message' => 'Like eliminado'], 200);
        } else {
            $like = Like::firstOrCreate([
                'user_id' => $user->id,
                'post_id' => $postId,
            ]);
            return response()->json(['message' => 'Like agregado'], 201);
        }
    }

    public function destroyComment($postId, $commentId)
    {
        $comment = Comment::where('id', $commentId)
            ->where('post_id', $postId)
            ->where('user_id', auth()->id())
            ->firstOrFail();
    
        if ($comment->user_id !== auth()->id()) {
            return response()->json([
                'message' => 'No autorizado'
            ], 403);
        }
    
        $comment->delete();
    
        return response()->json([
            'message' => 'Comentario eliminado'
        ]);
    }

    public function storeComment(Request $request, $postId)
{
    $validated = $request->validate([
        'content' => ['required', 'string', 'max:1000'],
    ]);

    $post = Post::findOrFail($postId);

    $comment = Comment::create([
        'post_id' => $post->id,
        'user_id' => $request->user()->id,
        'content' => trim($validated['content']),
    ]);

    $comment->load('user');

    return (new CommentResource($comment))
        ->response()
        ->setStatusCode(201);
}







}