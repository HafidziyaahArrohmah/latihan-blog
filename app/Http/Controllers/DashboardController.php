<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // Total post user
        $publishedCount = Post::where('user_id', $userId)->count();

        // Post yang dipublish bulan ini (menggunakan created_at)
        $publishedThisMonth = Post::where('user_id', $userId)
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();

        // post terakhir user
        $lastPost = Post::where('user_id', $userId)
            ->latest('created_at')
            ->first();

        // distribusi kategori user
        $categories = Post::where('user_id', $userId)
            ->with('category')
            ->get()
            ->groupBy(fn($post) => $post->category?->name ?? 'Tanpa Kategori')
            ->map->count();

        // aktivitas 7 hari terakhir user
        $weekPosts = Post::where('user_id', $userId)
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->get()
            ->groupBy(fn($post) => $post->created_at->format('d M'));

        $chartLabels = $weekPosts->keys();
        $chartData   = $weekPosts->map(fn($posts) => $posts->count());

        return view('dashboard.index', compact(
            'publishedCount',
            'publishedThisMonth',
            'lastPost',
            'categories',
            'chartLabels',
            'chartData'
        ));
    }
}
