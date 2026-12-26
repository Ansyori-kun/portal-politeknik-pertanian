<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    /**
     * Daftar pengumuman untuk dikelola admin dan editor.
     */
    public function index(): View
    {
        Gate::authorize('viewAny', Announcement::class);

        $announcements = Announcement::query()
            ->with('user')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(10);

        return view('admin.announcements.index', ['announcements' => $announcements]);
    }
}
