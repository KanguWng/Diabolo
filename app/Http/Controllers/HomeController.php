<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\JobOffer;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('q');
        $sort = $request->input('sort', 'recent'); // default recent
        $authUser = auth()->user();

        // Filtrar y ordenar posts
        $posts = \App\Models\Post::with(['user', 'comments', 'likes'])
            ->when($query, function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                ->orWhere('description', 'like', "%{$query}%");
            });

        // Aplicar orden
        switch ($sort) {
            case 'oldest':
                $posts->orderBy('created_at', 'asc');
                break;
            case 'asc':
                $posts->orderBy('title', 'asc');
                break;
            case 'desc':
                $posts->orderBy('title', 'desc');
                break;
            case 'recent':
            default:
                $posts->orderBy('created_at', 'desc');
                break;
        }

        $posts = $posts->get();

        // Filtrar y ordenar jobs
        $jobs = \App\Models\JobOffer::with('user')
            ->when($query, function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                ->orWhere('description', 'like', "%{$query}%")
                ->orWhere('location', 'like', "%{$query}%")
                ->orWhere('formation', 'like', "%{$query}%")
                ->orWhere('abilities', 'like', "%{$query}%");
            });

        // Aplicar orden a jobs
        switch ($sort) {
            case 'oldest':
                $jobs->orderBy('created_at', 'asc');
                break;
            case 'asc':
                $jobs->orderBy('title', 'asc');
                break;
            case 'desc':
                $jobs->orderBy('title', 'desc');
                break;
            case 'recent':
            default:
                $jobs->orderBy('created_at', 'desc');
                break;
        }

        $jobs = $jobs->get();

        return view('profile', compact('authUser', 'posts', 'jobs'));
    }
}
