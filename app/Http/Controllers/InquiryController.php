<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Inquiry;
use App\Models\TrainingFormat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InquiryController extends Controller
{
    public function create(Request $request): View
    {
        $selectedCourse = null;
        if ($request->filled('course')) {
            $selectedCourse = Course::query()->where('slug', $request->string('course'))->first();
        } elseif (old('course_id')) {
            $selectedCourse = Course::query()->find(old('course_id'));
        }

        $programs = config('mis.enquiry_programs');
        if ($selectedCourse && old('program_interest') && old('program_interest') !== $selectedCourse->name) {
            $selectedCourse = null;
        }

        if ($selectedCourse && ! in_array($selectedCourse->name, $programs, true)) {
            array_splice($programs, count($programs) - 1, 0, [$selectedCourse->name]);
        }

        return view('contact', [
            'formats' => TrainingFormat::query()->orderBy('sort_order')->get(),
            'programs' => $programs,
            'selectedCourse' => $selectedCourse,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if ($request->filled('website')) {
            return redirect()->route('contact')->with('status', __('site.contact.thanks'));
        }

        $formats = TrainingFormat::query()->pluck('name')->all();
        $programs = config('mis.enquiry_programs');
        $course = $request->filled('course_id')
            ? Course::query()->find($request->input('course_id'))
            : null;

        if ($course && $request->input('program_interest') !== $course->name) {
            $course = null;
        }

        if ($course && ! in_array($course->name, $programs, true)) {
            $programs[] = $course->name;
        }

        $request->merge(['course_id' => $course?->id]);

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'organization' => ['nullable', 'string', 'max:160'],
            'job_title' => ['nullable', 'string', 'max:160'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'course_id' => ['nullable', 'integer', 'exists:courses,id'],
            'program_interest' => ['required', 'string', Rule::in($programs)],
            'preferred_format' => ['required', 'string', Rule::in([...$formats, 'Not sure yet'])],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ]);

        Inquiry::query()->create([
            ...$validated,
            'course_id' => $course?->id,
            'status' => 'new',
            'locale' => app()->getLocale(),
        ]);

        return redirect()
            ->route('contact')
            ->with('status', __('site.contact.thanks'));
    }
}
