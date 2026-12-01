@extends('layouts.site')

@section('title', $post->tr('title').' | '.config('mis.institute'))
@section('meta', $post->tr('excerpt'))

@section('content')
    <section class="page-hero">
        <div class="wrap">
            <p class="breadcrumb"><a href="{{ route('blog.index') }}">{{ __('site.blog.back') }}</a></p>
            <span class="kicker">{{ $post->published_at?->format('d M Y') }}</span>
            <h1>{{ $post->tr('title') }}</h1>
            <p class="lede">{{ $post->tr('excerpt') }}</p>
        </div>
    </section>
    <section class="band" style="padding-top:10px">
        <div class="wrap course-layout">
            <article class="prose">
                @foreach (preg_split("/\r\n|\n|\r/", $post->tr('body')) as $paragraph)
                    @if (trim($paragraph) !== '')
                        <p>{{ $paragraph }}</p>
                    @endif
                @endforeach
            </article>
            @if ($others->isNotEmpty())
                <aside>
                    <h2>{{ __('site.blog.more') }}</h2>
                    <div class="faq" style="margin-top:12px">
                        @foreach ($others as $other)
                            <a class="format" href="{{ route('blog.show', $other->slug) }}">
                                <h3>{{ $other->tr('title') }}</h3>
                                <p>{{ $other->tr('excerpt') }}</p>
                            </a>
                        @endforeach
                    </div>
                </aside>
            @endif
        </div>
    </section>
@endsection
