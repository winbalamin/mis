@extends('layouts.site')

@section('title', 'Enquiries')

@section('content')
    <section class="page-hero">
        <div class="wrap">
            <span class="kicker">Administrator</span>
            <h1>Course enquiries</h1>
            <p class="lede">Messages sent from the website contact form.</p>
            <div class="counts">
                <a @class(['btn small', 'green' => $status === '', 'outline-green' => $status !== '']) href="{{ route('admin.dashboard', array_filter(['q' => $search ?: null])) }}">All ({{ $counts['all'] }})</a>
                <a @class(['btn small', 'green' => $status === 'new', 'outline-green' => $status !== 'new']) href="{{ route('admin.dashboard', array_filter(['status' => 'new', 'q' => $search ?: null])) }}">New ({{ $counts['new'] }})</a>
                <a @class(['btn small', 'green' => $status === 'reviewed', 'outline-green' => $status !== 'reviewed']) href="{{ route('admin.dashboard', array_filter(['status' => 'reviewed', 'q' => $search ?: null])) }}">Reviewed ({{ $counts['reviewed'] }})</a>
                <a @class(['btn small', 'green' => $status === 'closed', 'outline-green' => $status !== 'closed']) href="{{ route('admin.dashboard', array_filter(['status' => 'closed', 'q' => $search ?: null])) }}">Closed ({{ $counts['closed'] }})</a>
            </div>
            <form class="search admin-search" method="GET" action="{{ route('admin.dashboard') }}">
                @if ($status !== '')<input type="hidden" name="status" value="{{ $status }}">@endif
                <input type="search" name="q" value="{{ $search }}" placeholder="Search name, email, or programme" aria-label="Search name, email, or programme">
                <button class="btn green" type="submit">Search</button>
            </form>
        </div>
    </section>
    <section class="band" style="padding-top:0">
        <div class="wrap">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Received</th>
                            <th>Name</th>
                            <th>Programme</th>
                            <th>Format</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($inquiries as $inquiry)
                            @php
                                $returnQuery = array_filter([
                                    'status' => $status !== '' ? $status : null,
                                    'q' => $search !== '' ? $search : null,
                                    'page' => $inquiries->currentPage() > 1 ? $inquiries->currentPage() : null,
                                ]);
                            @endphp
                            <tr>
                                <td>{{ $inquiry->created_at->format('d M Y H:i') }}</td>
                                <td><a href="{{ route('admin.inquiries.show', ['inquiry' => $inquiry] + $returnQuery) }}">{{ $inquiry->full_name }}</a><br><span class="note">{{ $inquiry->email }}</span></td>
                                <td>{{ $inquiry->program_interest }}</td>
                                <td>{{ $inquiry->preferred_format }}</td>
                                <td class="status {{ $inquiry->status }}">{{ $inquiry->status }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5">No enquiries in this view yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $inquiries->links() }}
        </div>
    </section>
@endsection
