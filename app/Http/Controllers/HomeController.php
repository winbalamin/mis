<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use App\Models\Faq;
use App\Models\Pathway;
use App\Models\Post;
use App\Models\TrainingFormat;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('home', [
            'featured' => Course::query()->where('provider', 'mis')->where('is_featured', true)->with('category')->orderBy('name')->limit(2)->get(),
            'kycCourses' => Course::query()->where('provider', 'kyc')->orderByDesc('is_featured')->orderBy('sort_order')->limit(2)->get(),
            'skillCourses' => Course::query()->where('provider', 'pecb_skills')->where('is_featured', true)->orderBy('name')->limit(2)->get(),
            'categories' => Category::query()->where('provider', 'mis')->withCount('courses')->orderBy('sort_order')->get(),
            'pathways' => Pathway::query()->orderBy('sort_order')->get(),
            'formats' => TrainingFormat::query()->orderBy('sort_order')->get(),
            'faqs' => Faq::query()->orderBy('sort_order')->get(),
            'posts' => Post::query()->published()->latest('published_at')->limit(3)->get(),
            'courseCount' => Course::query()->count(),
            'kycCount' => Course::query()->where('provider', 'kyc')->count(),
            'skillCount' => Course::query()->where('provider', 'pecb_skills')->count(),
        ]);
    }
}
