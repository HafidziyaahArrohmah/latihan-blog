<?php

namespace App\Http\Controllers;

use App\Models\category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use \Cviebrock\EloquentSluggable\Services\SlugService;
use Illuminate\Support\Str;

class AdminCategoryController extends Controller
{
    use AuthorizesRequests, ValidatesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $this->authorize('admin');

        return view('dashboard.categories.index', [
            'categories' => Category::all()
        ]);

        // $title = '';

        // if (request('category')) {
        //     $category = Category::firstWhere('slug', request('category'));
        //     $title = ' in ' . $category->name;
        // }

        // return view('posts', [
        //     "title" => "All Posts" . $title,
        //     "active" => 'posts',
        //     "posts" => Category::latest()->filter(request(['search', 'category']))->paginate(7)->withQueryString()
        // ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateData = $request->validate([
            'name' => 'required|max:255',
            'slug' => 'required|unique:categories',
        ]);

        // $validateData['user_id'] = Auth::id();

        Category::create($validateData);

        return redirect('/dashboard/categories')->with('success', 'New Category has been added!');
    }

    /**
     * Display the specified resource.
     */
    public function show(category $category)
    {
        // return view('dashboard.categories.show', [
        //     'categories' => $category
        // ]);

        return view('dashboard.categories.show', [
            'title' => 'Posts in ' . $category->name,
            'category' => $category,
            'posts' => $category->post()->latest()->paginate(7)
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(category $category)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, category $category)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(category $category)
    {
        // Category::destroy($category->id);

        // return redirect('/dashboard/categories')->with('success', 'Category has been deleted!');

        if ($category->post()->count() > 0) {
            // Hapus semua post yang terkait dengan kategori ini
            foreach ($category->post as $post) {
                $post->delete();
            }
        }

        // Setelah semua post dihapus, hapus kategori
        $category->delete();

        return redirect('/dashboard/categories')->with('success', 'Category and related posts have been deleted!');
    }
    public function checkSlug(Request $request)
    {
        $slug = SlugService::createSlug(Category::class, 'slug', $request->name);

        return response()->json(['slug' => $slug]);
    }
    public function showPost(Category $category, Post $post)
    {
        return view('dashboard.categories.post-detail', [
            'category' => $category,
            'post' => $post
        ]);
    }
}
