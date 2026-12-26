<?php

namespace App\Http\Controllers;

use App\Data\PortalData;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Str;

class PortalController extends Controller
{
    public function home(): View
    {
        $profile = PortalData::profile();
        $programs = PortalData::studyPrograms();
        $facilities = PortalData::facilities();

        // Produk unggulan diambil dari database: utamakan yang tersedia & berstok.
        $featuredProducts = Product::query()
            ->available()
            ->orderBy('name')
            ->limit(3)
            ->get();

        if ($featuredProducts->count() < 3) {
            $featuredProducts = $featuredProducts->concat(
                Product::query()
                    ->whereNotIn('id', $featuredProducts->modelKeys())
                    ->orderBy('name')
                    ->limit(3 - $featuredProducts->count())
                    ->get()
            );
        }

        return view('pages.home', [
            'campus' => PortalData::campus(),
            'heroSlides' => PortalData::heroSlides(),
            'profile' => $profile,
            'testimonials' => PortalData::testimonials(),
            'latestNews' => array_slice(PortalData::news(), 0, 3),
            'latestAnnouncements' => PortalData::announcements(),
            'featuredPrograms' => array_slice($programs, 0, 4),
            'totalPrograms' => count($programs),
            'facilities' => $facilities,
            'featuredFacility' => $facilities[0],
            'otherFacilities' => array_slice($facilities, 1),
            'featuredProducts' => $featuredProducts,
        ]);
    }

    public function profile(): View
    {
        $programs = PortalData::studyPrograms();

        return view('pages.profile', [
            'campus' => PortalData::campus(),
            'profile' => PortalData::profile(),
            'totalPrograms' => count($programs),
        ]);
    }

    public function studyPrograms(): View
    {
        return view('pages.study-programs', [
            'campus' => PortalData::campus(),
            'programs' => PortalData::studyPrograms(),
        ]);
    }

    public function facilities(): View
    {
        return view('pages.facilities', [
            'campus' => PortalData::campus(),
            'facilities' => PortalData::facilities(),
        ]);
    }

    public function newsIndex(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $category = (string) $request->query('kategori', 'Semua');
        $categories = PortalData::newsCategories();

        if (! in_array($category, $categories, true)) {
            $category = 'Semua';
        }

        $filtered = array_values(array_filter(
            PortalData::news(),
            function (array $item) use ($query, $category): bool {
                $matchesCategory = $category === 'Semua' || $item['category'] === $category;
                $haystack = implode(' ', [
                    $item['title'],
                    $item['category'],
                    $item['excerpt'],
                    implode(' ', $item['body']),
                ]);

                return $matchesCategory && $this->matchesTerms($haystack, $query);
            }
        ));

        $perPage = 4;
        $page = Paginator::resolveCurrentPage('page');
        $news = new LengthAwarePaginator(
            array_slice($filtered, ($page - 1) * $perPage, $perPage),
            count($filtered),
            $perPage,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        return view('pages.news-index', [
            'campus' => PortalData::campus(),
            'news' => $news,
            'featuredNews' => $filtered[0] ?? null,
            'totalResults' => count($filtered),
            'categories' => $categories,
            'activeCategory' => $category,
            'searchQuery' => $query,
        ]);
    }

    public function newsShow(string $slug): View
    {
        $allNews = PortalData::news();
        $news = collect($allNews)->firstWhere('slug', $slug);

        abort_if($news === null, 404);

        $related = array_values(array_filter(
            $allNews,
            fn (array $item): bool => $item['slug'] !== $news['slug']
        ));

        return view('pages.news-show', [
            'campus' => PortalData::campus(),
            'news' => $news,
            'relatedNews' => array_slice($related, 0, 3),
            'categories' => PortalData::newsCategories(),
        ]);
    }

    public function announcementsIndex(): View
    {
        return view('pages.announcements-index', [
            'campus' => PortalData::campus(),
            'announcements' => PortalData::announcements(),
        ]);
    }

    public function announcementsShow(string $slug): View
    {
        $allAnnouncements = PortalData::announcements();
        $announcement = collect($allAnnouncements)->firstWhere('slug', $slug);

        abort_if($announcement === null, 404);

        $related = array_values(array_filter(
            $allAnnouncements,
            fn (array $item): bool => $item['slug'] !== $announcement['slug']
        ));

        return view('pages.announcements-show', [
            'campus' => PortalData::campus(),
            'announcement' => $announcement,
            'relatedAnnouncements' => $related,
        ]);
    }

    public function productsIndex(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $category = (string) $request->query('kategori', 'Semua');
        $categories = ['Semua', ...Product::CATEGORIES];

        if (! in_array($category, $categories, true)) {
            $category = 'Semua';
        }

        $products = Product::query()
            ->when($query !== '', function ($builder) use ($query): void {
                $term = '%'.$query.'%';

                $builder->where(function ($inner) use ($term): void {
                    $inner->whereLike('name', $term)
                        ->orWhereLike('category', $term)
                        ->orWhereLike('description', $term)
                        ->orWhereLike('unit', $term);
                });
            })
            ->when($category !== 'Semua', fn ($builder) => $builder->where('category', $category))
            ->orderBy('name')
            ->paginate(6)
            ->withQueryString();

        return view('pages.products-index', [
            'campus' => PortalData::campus(),
            'products' => $products,
            'totalResults' => $products->total(),
            'totalProducts' => Product::query()->count(),
            'categories' => $categories,
            'activeCategory' => $category,
            'searchQuery' => $query,
        ]);
    }

    public function productsShow(string $slug): View
    {
        $product = Product::query()->where('slug', $slug)->firstOrFail();

        return view('pages.products-show', [
            'campus' => PortalData::campus(),
            'product' => $product,
        ]);
    }

    /**
     * Cocokkan semua kata kunci pencarian pada teks (tidak peka huruf besar/kecil).
     */
    private function matchesTerms(string $haystack, string $query): bool
    {
        $query = Str::lower(trim($query));

        if ($query === '') {
            return true;
        }

        $haystack = Str::lower($haystack);

        foreach (preg_split('/\s+/', $query) ?: [] as $term) {
            if ($term !== '' && ! Str::contains($haystack, $term)) {
                return false;
            }
        }

        return true;
    }
}
