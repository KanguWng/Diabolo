<?php

namespace App\Http\Controllers\Control;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Product;
use App\Models\JobOffer;
use App\Models\Comment;
use App\Models\User;

class AnaliticController extends Controller
{
    public function index()
    {
        // Totales generales
        $totalPosts    = Post::count();
        $totalSales    = Product::count();
        $totalJobs     = JobOffer::count();
        $totalComments = Comment::count();
        $totalUsers    = User::count();

        // Datos mensuales (últimos 12 meses)
        $monthly = $this->getDataByPeriod('month', 12);

        // Datos semanales (últimas 12 semanas)
        $weekly = $this->getDataByPeriod('week', 12);

        // Datos trimestrales (últimos 4 trimestres)
        $quarterly = $this->getDataByQuarter();

        return view('control.analitics', compact(
            'totalPosts',
            'totalSales',
            'totalJobs',
            'totalComments',
            'totalUsers',
            'monthly',
            'weekly',
            'quarterly'
        ));
    }

    private function getDataByPeriod(string $period, int $count): array
    {
        $labels   = [];
        $posts    = [];
        $sales    = [];
        $jobs     = [];
        $comments = [];
        $users    = [];

        for ($i = $count - 1; $i >= 0; $i--) {
            $start = now()->startOf($period)->sub($period . 's', $i);
            $end   = $start->copy()->endOf($period);

            $labels[]   = $period === 'week'
                ? 'S' . $start->weekOfYear
                : $start->translatedFormat('M');

            $posts[]    = Post::whereBetween('created_at',    [$start, $end])->count();
            $sales[]    = Product::whereBetween('created_at', [$start, $end])->count();
            $jobs[]     = JobOffer::whereBetween('created_at',[$start, $end])->count();
            $comments[] = Comment::whereBetween('created_at', [$start, $end])->count();
            $users[]    = User::whereBetween('created_at',    [$start, $end])->count();
        }

        return compact('labels', 'posts', 'sales', 'jobs', 'comments', 'users');
    }

    private function getDataByQuarter(): array
    {
        $labels   = [];
        $posts    = [];
        $sales    = [];
        $jobs     = [];
        $comments = [];
        $users    = [];

        for ($i = 3; $i >= 0; $i--) {
            $start = now()->startOfQuarter()->subQuarters($i);
            $end   = $start->copy()->endOfQuarter();
            $quarter = 'Q' . $start->quarter . ' ' . $start->year;

            $labels[]   = $quarter;
            $posts[]    = Post::whereBetween('created_at',    [$start, $end])->count();
            $sales[]    = Product::whereBetween('created_at', [$start, $end])->count();
            $jobs[]     = JobOffer::whereBetween('created_at',[$start, $end])->count();
            $comments[] = Comment::whereBetween('created_at', [$start, $end])->count();
            $users[]    = User::whereBetween('created_at',    [$start, $end])->count();
        }

        return compact('labels', 'posts', 'sales', 'jobs', 'comments', 'users');
    }
}