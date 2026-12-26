<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PostController extends Controller
{
    /**
     * Daftar berita untuk dikelola admin dan editor.
     */
    public function index(): View
    {
        Gate::authorize('viewAny', Post::class);

        $posts = Post::query()
            ->with('user')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(10);

        return view('admin.posts.index', ['posts' => $posts]);
    }
}
