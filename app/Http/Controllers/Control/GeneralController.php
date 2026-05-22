<?php

namespace App\Http\Controllers\Control;

use App\Models\Post;
use App\Models\User;
use App\Models\JobOffer;
use App\Models\Product;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


class GeneralController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalPosts = Post::count();
        $totalProducts = Product::count();

        $latestPosts = Post::with('user')
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($post) {
                return [
                    'type' => 'post',
                    'id' => $post->id,
                    'title' => $post->description ?: 'Post sin descripción',
                    'author' => $post->user->username ?? 'Usuario desconocido',
                    'created_at' => $post->created_at,
                ];
            });

        $latestProducts = Product::with('user')
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($product) {
                return [
                    'type' => 'product',
                    'id' => $product->id,
                    'title' => $product->title ?: 'Producto sin título',
                    'author' => $product->user->username ?? 'Usuario desconocido',
                    'created_at' => $product->created_at,
                ];
            });

  

        $latestJobs = JobOffer::with('user')
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($job) {
                return [
                    'type' => 'job',
                    'id' => $job->id,
                    'title' => $job->title ?: 'Oferta de trabajo sin título',
                    'author' => $job->user->username ?? 'Usuario desconocido',
                    'created_at' => $job->created_at,
                ];
            });
        
            $latestFeeds = $latestPosts
            ->concat($latestProducts)
            ->concat($latestJobs)
            ->sortByDesc('created_at')
            ->take(8)
            ->values();


        return view('control.general', compact(
            'totalUsers',
            'totalPosts',
            'totalProducts',
            'latestFeeds',
            'latestJobs'
        ));
    }

    public function logoutAdmin(Request $request) {
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
