<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Dashboard admin/editor dengan ringkasan data sesuai hak akses.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $stats = [
            'posts' => Post::query()->count(),
            'announcements' => Announcement::query()->count(),
        ];

        if ($user->isAdmin()) {
            $stats += [
                'products' => Product::query()->count(),
                'users' => User::query()->count(),
                'study_programs' => StudyProgram::query()->count(),
                'facilities' => Facility::query()->count(),
                'hero_slides' => HeroSlide::query()->count(),
                'testimonials' => Testimonial::query()->count(),
                'site_links' => SiteLink::query()->count(),
                'pages' => Page::query()->count(),
            ];
        }

        return view('admin.dashboard', [
            'user' => $user,
            'stats' => $stats,
        ]);
    }
}
