<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardStatistikController extends Controller
{
    // public function index()
    // {
    //     // 1. Jumlah postingan semua user
    //     $publishedCount = Post::count();

    //     // 2. Distribusi kategori semua postingan
    //     $categories = Post::with('category')
    //         ->get()
    //         ->groupBy(fn($post) => $post->category?->name ?? 'Tanpa Kategori')
    //         ->map->count();

    //     // 3. Posting terakhir dari semua user
    //     $lastPost = Post::latest('created_at')->first();

    //     // 4. Aktivitas mingguan semua postingan
    //     $weekPosts = Post::where('created_at', '>=', now()->subDays(6)->startOfDay())
    //         ->get()
    //         ->groupBy(fn($post) => $post->created_at->format('d M'));

    //     $chartLabels = $weekPosts->keys();
    //     $chartData   = $weekPosts->map(fn($posts) => $posts->count());

    //     return view('dashboard.statistik.index', compact('publishedCount', 'categories', 'lastPost', 'chartLabels', 'chartData'));
    // }

    public function index()
    {
        // 1. Jumlah postingan semua user
        $publishedCount = Post::count();

        // 2. Distribusi kategori semua postingan
        $categories = Post::with('category')
            ->get()
            ->groupBy(fn($post) => $post->category?->name ?? 'Tanpa Kategori')
            ->map->count();

        // 3. Posting terakhir dari semua user
        $lastPost = Post::with('author')
            ->latest('created_at')
            ->first();

        // 4. Aktivitas mingguan semua postingan
        $weekPosts = Post::where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->get()
            ->groupBy(fn($post) => $post->created_at->format('d M'));

        $chartLabels = $weekPosts->keys();
        $chartData   = $weekPosts->map(fn($posts) => $posts->count());

        // 5. Total User / Author yang aktif menulis
        $totalAuthors = User::whereHas('posts')->count();

        // 6. Total Admin
        $totalAdmins = User::where('is_admin', 1)->count();

        return view('dashboard.statistik.index', compact(
            'publishedCount',
            'categories',
            'lastPost',
            'chartLabels',
            'chartData',
            'totalAuthors',
            'totalAdmins'
        ));
    }
}
