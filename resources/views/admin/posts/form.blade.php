@extends('layouts.site')

@section('title', $post->exists ? 'Edit post' : 'New post')

@section('content')
    <section class="page-hero">
        <div class="wrap">
            <p class="breadcrumb"><a href="{{ route('admin.posts.index') }}">Blog posts</a></p>
            <h1>{{ $post->exists ? 'Edit post' : 'Write a post' }}</h1>
            @if (session('status'))<p class="alert" style="margin-top:14px">{{ session('status') }}</p>@endif
        </div>
    </section>
    <section class="band" style="padding-top:0">
        <div class="wrap">
            <form class="form" method="POST" action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}">
                @csrf
                @if ($post->exists) @method('PUT') @endif
                <div class="two">
                    <label>English title
                        <input name="title" value="{{ old('title', $post->title) }}" required>
                        @error('title')<span class="field-error">{{ $message }}</span>@enderror
                    </label>
                    <label>မြန်မာခေါင်းစဉ်
                        <input name="title_my" value="{{ old('title_my', $post->title_my) }}" required>
                        @error('title_my')<span class="field-error">{{ $message }}</span>@enderror
                    </label>
                </div>
                <div class="two">
                    <label>English excerpt
                        <textarea name="excerpt" rows="3" required>{{ old('excerpt', $post->excerpt) }}</textarea>
                        @error('excerpt')<span class="field-error">{{ $message }}</span>@enderror
                    </label>
                    <label>မြန်မာ အကျဉ်းချုပ်
                        <textarea name="excerpt_my" rows="3" required>{{ old('excerpt_my', $post->excerpt_my) }}</textarea>
                        @error('excerpt_my')<span class="field-error">{{ $message }}</span>@enderror
                    </label>
                </div>
                <label>English article
                    <textarea name="body" rows="12" required>{{ old('body', $post->body) }}</textarea>
                    @error('body')<span class="field-error">{{ $message }}</span>@enderror
                </label>
                <label>မြန်မာဆောင်းပါး
                    <textarea name="body_my" rows="12" required>{{ old('body_my', $post->body_my) }}</textarea>
                    @error('body_my')<span class="field-error">{{ $message }}</span>@enderror
                </label>
                <label class="check">
                    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $post->is_published))> Publish on the website
                </label>
                <button class="btn green" type="submit">Save post</button>
            </form>
        </div>
    </section>
@endsection
