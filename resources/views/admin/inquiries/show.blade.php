@extends('layouts.site')

@section('title', $inquiry->full_name.' enquiry')

@section('content')
    <section class="page-hero">
        <div class="wrap">
            @php
                $returnQuery = array_filter(request()->only(['status', 'q', 'page']), fn ($value) => $value !== null && $value !== '');
            @endphp
            <p class="breadcrumb"><a href="{{ route('admin.dashboard', $returnQuery) }}">Enquiries</a> / {{ $inquiry->full_name }}</p>
            <h1>{{ $inquiry->full_name }}</h1>
            <p class="lede">Received {{ $inquiry->created_at->format('d M Y H:i') }}</p>
            @if (session('status'))
                <p class="alert" role="status" style="margin-top:16px">{{ session('status') }}</p>
            @endif
        </div>
    </section>
    <section class="band" style="padding-top:10px">
        <div class="wrap course-layout">
            <div>
                <dl class="detail-list">
                    <div><dt>Email</dt><dd><a href="mailto:{{ $inquiry->email }}">{{ $inquiry->email }}</a></dd></div>
                    <div><dt>Phone</dt><dd>{{ $inquiry->phone ?: '—' }}</dd></div>
                    <div><dt>Organisation</dt><dd>{{ $inquiry->organization ?: '—' }}</dd></div>
                    <div><dt>Job title</dt><dd>{{ $inquiry->job_title ?: '—' }}</dd></div>
                    <div><dt>Year of birth</dt><dd>{{ $inquiry->year_of_birth ?: '—' }}</dd></div>
                    <div><dt>Programme</dt><dd>{{ $inquiry->program_interest }}</dd></div>
                    <div><dt>Linked course</dt><dd>{{ $inquiry->course?->name ?: '—' }}</dd></div>
                    <div><dt>Format</dt><dd>{{ $inquiry->preferred_format }}</dd></div>
                    <div><dt>Language</dt><dd>{{ $inquiry->locale === 'my' ? 'Myanmar' : 'English' }}</dd></div>
                </dl>
                <h2>Message</h2>
                <div class="message">{{ $inquiry->message }}</div>
            </div>
            <aside class="panel">
                <h2>Status</h2>
                <p class="status {{ $inquiry->status }}">{{ $inquiry->status }}</p>
                <form class="form" method="POST" action="{{ route('admin.inquiries.update', $inquiry) }}" style="margin-top:14px">
                    @csrf
                    @method('PATCH')
                    @foreach (['status' => 'return_status', 'q' => 'return_q', 'page' => 'return_page'] as $queryKey => $field)
                        @if (request()->filled($queryKey))
                            <input type="hidden" name="{{ $field }}" value="{{ request($queryKey) }}">
                        @endif
                    @endforeach
                    <label>Update status
                        <select name="status">
                            @foreach (\App\Models\Inquiry::STATUSES as $status)
                                <option value="{{ $status }}" @selected($inquiry->status === $status)>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                    </label>
                    <button class="btn green" type="submit">Save status</button>
                </form>
            </aside>
        </div>
    </section>
@endsection
