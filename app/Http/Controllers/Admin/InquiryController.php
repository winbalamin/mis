<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InquiryController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', '');
        $search = trim((string) $request->query('q', ''));
        $like = '%'.addcslashes($search, '%_\\').'%';

        $inquiries = Inquiry::query()
            ->with('course')
            ->when(in_array($status, Inquiry::STATUSES, true), fn ($query) => $query->where('status', $status))
            ->when($search !== '', function ($query) use ($like) {
                $query->where(function ($query) use ($like) {
                    $query->where('full_name', 'like', $like)
                        ->orWhere('email', 'like', $like)
                        ->orWhere('program_interest', 'like', $like);
                });
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.inquiries.index', [
            'inquiries' => $inquiries,
            'status' => $status,
            'search' => $search,
            'counts' => [
                'all' => Inquiry::query()->count(),
                'new' => Inquiry::query()->where('status', 'new')->count(),
                'reviewed' => Inquiry::query()->where('status', 'reviewed')->count(),
                'closed' => Inquiry::query()->where('status', 'closed')->count(),
            ],
        ]);
    }

    public function show(Inquiry $inquiry): View
    {
        $inquiry->load('course');

        return view('admin.inquiries.show', [
            'inquiry' => $inquiry,
        ]);
    }

    public function update(Request $request, Inquiry $inquiry): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(Inquiry::STATUSES)],
        ]);

        $inquiry->update($validated);

        $return = array_filter([
            'status' => $request->input('return_status'),
            'q' => $request->input('return_q'),
            'page' => $request->input('return_page'),
        ], fn ($value) => $value !== null && $value !== '');

        return redirect()
            ->route('admin.inquiries.show', ['inquiry' => $inquiry] + $return)
            ->with('status', 'Enquiry status updated.');
    }
}
