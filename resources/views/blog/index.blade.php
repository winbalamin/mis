@extends('layouts.site')

@section('title', __('site.blog.title').' | '.config('mis.institute'))
@section('meta', __('site.blog.lede'))

@section('content')
    <section class="page-hero">
        <div class="wrap">
            <span class="kicker">{{ __('site.blog.kicker') }}</span>
            <h1>{{ __('site.blog.title') }}</h1>
            <p class="lede">{{ __('site.blog.lede') }}</p>
        </div>
    </section>
    <section class="band">
        <div class="wrap">
            <div class="card-grid">
                @foreach ($posts as $post)
                    <a class="card" href="{{ route('blog.show', $post->slug) }}">
                        <span class="tag">{{ $post->published_at?->format('d M Y') }}</span>
                        <h3>{{ $post->tr('title') }}</h3>
                        <p>{{ $post->tr('excerpt') }}</p>
                        <span class="more">{{ __('site.blog.read') }}</span>
                    </a>
                @endforeach
            </div>
            {{ $posts->links() }}
        </div>
    </section>
@endsection
