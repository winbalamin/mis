<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use App\Models\TrainingFormat;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $categorySlug = (string) $request->query('category', '');
        $provider = (string) $request->query('provider', '');
        if (! in_array($provider, ['mis', 'kyc', 'pecb_skills'], true)) {
            $provider = '';
        }

        $filters = Category::query()
            ->when($provider !== '', fn ($query) => $query->where('provider', $provider))
            ->withCount('courses')
            ->orderByRaw("CASE provider WHEN 'mis' THEN 1 WHEN 'kyc' THEN 2 WHEN 'pecb_skills' THEN 3 ELSE 4 END")
            ->orderBy('sort_order')
            ->get()
            ->filter(fn (Category $category) => $category->courses_count > 0)
            ->values();

        $listing = $categorySlug !== '' || $search !== '' || $filters->count() <= 1;
        $activeCategory = $filters->firstWhere('slug', $categorySlug);

        $courses = null;
        if ($listing) {
            $courses = Course::query()
                ->with('category')
                ->when($provider !== '', fn ($query) => $query->where('provider', $provider))
                ->when($activeCategory, fn ($query) => $query->where('category_id', $activeCategory->id))
                ->when($search !== '', function ($query) use ($search) {
                    $query->where(function ($query) use ($search) {
                        $query->where('name', 'like', "%{$search}%")
                            ->orWhere('name_my', 'like', "%{$search}%")
                            ->orWhere('standard_code', 'like', "%{$search}%")
                            ->orWhere('summary', 'like', "%{$search}%");
                    });
                })
                ->orderBy('sort_order')
                ->orderBy('name')
                ->paginate(12)
                ->withQueryString();
        }

        return view('courses.index', [
            'filters' => $filters,
            'courses' => $courses,
            'listing' => $listing,
            'activeCategory' => $activeCategory,
            'search' => $search,
            'categorySlug' => $categorySlug,
            'provider' => $provider,
        ]);
    }

    public function show(string $locale, string $slug): View
    {
        $course = Course::query()->where('slug', $slug)->with('category')->firstOrFail();

        $related = Course::query()
            ->where('category_id', $course->category_id)
            ->whereKeyNot($course->id)
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->limit(3)
            ->get();

        return view('courses.show', [
            'course' => $course,
            'related' => $related,
            'formats' => TrainingFormat::query()->orderBy('sort_order')->get(),
        ]);
    }
}
