@extends('layouts.site')

@section('title', 'Blog posts')

@section('content')
    <section class="page-hero">
        <div class="wrap">
            <span class="kicker">Administrator</span>
            <h1>Blog posts</h1>
            <p style="margin-top:16px"><a class="btn green" href="{{ route('admin.posts.create') }}">Write a post</a></p>
        </div>
    </section>
    <section class="band" style="padding-top:0">
        <div class="wrap">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>Updated</th><th>English title</th><th>Myanmar title</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($posts as $post)
                            <tr>
                                <td>{{ $post->updated_at->format('d M Y') }}</td>
                                <td><a href="{{ route('admin.posts.edit', $post) }}">{{ $post->title }}</a></td>
                                <td>{{ $post->title_my }}</td>
                                <td class="status {{ $post->is_published ? 'reviewed' : 'new' }}">{{ $post->is_published ? 'Published' : 'Draft' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4">No posts yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $posts->links() }}
        </div>
    </section>
@endsection
