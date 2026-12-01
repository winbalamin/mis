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

        $categories = Category::query()
            ->when($provider !== '', fn ($query) => $query->where('provider', $provider))
            ->when($categorySlug !== '', fn ($query) => $query->where('slug', $categorySlug))
            ->with(['courses' => function ($query) use ($search) {
                if ($search === '') {
                    return;
                }

                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('standard_code', 'like', "%{$search}%")
                        ->orWhere('summary', 'like', "%{$search}%");
                });
            }])
            ->orderBy('sort_order')
            ->get()
            ->filter(fn (Category $category) => $search === '' || $category->courses->isNotEmpty())
            ->values();

        return view('courses.index', [
            'categories' => $categories,
            'filters' => Category::query()
                ->when($provider !== '', fn ($query) => $query->where('provider', $provider))
                ->orderBy('sort_order')
                ->get(),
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
