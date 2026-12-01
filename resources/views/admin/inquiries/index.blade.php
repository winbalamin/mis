@extends('layouts.site')

@section('title', 'Enquiries')

@section('content')
    <section class="page-hero">
        <div class="wrap">
            <span class="kicker">Administrator</span>
            <h1>Course enquiries</h1>
            <p class="lede">Messages sent from the website contact form.</p>
            <div class="counts">
                <a class="btn small outline-green" href="{{ route('admin.dashboard') }}">All ({{ $counts['all'] }})</a>
                <a class="btn small outline-green" href="{{ route('admin.dashboard', ['status' => 'new']) }}">New ({{ $counts['new'] }})</a>
                <a class="btn small outline-green" href="{{ route('admin.dashboard', ['status' => 'reviewed']) }}">Reviewed ({{ $counts['reviewed'] }})</a>
                <a class="btn small outline-green" href="{{ route('admin.dashboard', ['status' => 'closed']) }}">Closed ({{ $counts['closed'] }})</a>
            </div>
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
                            <tr>
                                <td>{{ $inquiry->created_at->format('d M Y H:i') }}</td>
                                <td><a href="{{ route('admin.inquiries.show', $inquiry) }}">{{ $inquiry->full_name }}</a><br><span class="note">{{ $inquiry->email }}</span></td>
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
