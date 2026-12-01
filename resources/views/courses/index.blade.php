@extends('layouts.site')

@php
    $heading = match ($provider) {
        'kyc' => __('site.courses.kyc_title'),
        'pecb_skills' => __('site.courses.skills_title'),
        'mis' => __('site.courses.iso_title'),
        default => __('site.courses.title'),
    };
    $intro = match ($provider) {
        'kyc' => __('site.courses.kyc_lede'),
        'pecb_skills' => __('site.courses.skills_lede'),
        'mis' => __('site.courses.iso_lede'),
        default => __('site.courses.lede'),
    };
@endphp

@section('title', $heading.' | '.config('mis.institute'))
@section('meta', $intro)

@section('content')
    <section class="page-hero">
        <div class="wrap">
            <span class="kicker">{{ __('site.courses.kicker') }}</span>
            <h1>{{ $heading }}</h1>
            <p class="lede">{{ $intro }}</p>
            <div class="filters">
                <a href="{{ route('courses.index') }}" @class(['active' => $provider === ''])>{{ __('site.courses.all') }}</a>
                <a href="{{ route('courses.index', ['provider' => 'mis']) }}" @class(['active' => $provider === 'mis'])>{{ __('site.courses.iso') }}</a>
                <a href="{{ route('courses.index', ['provider' => 'kyc']) }}" @class(['active' => $provider === 'kyc'])>{{ __('site.courses.kyc') }}</a>
                <a href="{{ route('courses.index', ['provider' => 'pecb_skills']) }}" @class(['active' => $provider === 'pecb_skills'])>{{ __('site.courses.skills') }}</a>
            </div>
            <form class="search" method="GET" action="{{ route('courses.index') }}" style="margin-top:8px; max-width:560px">
                @if ($provider)<input type="hidden" name="provider" value="{{ $provider }}">@endif
                @if ($categorySlug)<input type="hidden" name="category" value="{{ $categorySlug }}">@endif
                <input type="search" name="q" value="{{ $search }}" placeholder="{{ __('site.courses.search') }}" aria-label="{{ __('site.courses.search') }}">
                <button class="btn green" type="submit">{{ __('site.courses.search_button') }}</button>
            </form>
            @if ($filters->isNotEmpty())
                <div class="filters">
                    <a href="{{ route('courses.index', array_filter(['provider' => $provider, 'q' => $search])) }}" @class(['active' => $categorySlug === ''])>{{ __('site.courses.all_areas') }}</a>
                    @foreach ($filters as $filter)
                        <a href="{{ route('courses.index', array_filter(['provider' => $provider, 'category' => $filter->slug, 'q' => $search])) }}" @class(['active' => $categorySlug === $filter->slug])>{{ $filter->tr('name') }}</a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="band">
        <div class="wrap catalog">
            @forelse ($categories as $category)
                <section>
                    <div class="catalog-head">
                        <div>
                            <h2>{{ $category->tr('name') }}</h2>
                            <p class="lede">{{ $category->tr('summary') }}</p>
                        </div>
                    </div>
                    <div class="card-grid">
                        @foreach ($category->courses as $course)
                            <a class="card" href="{{ route('courses.show', $course->slug) }}">
                                <span class="tag">{{ $course->priceLabel() ?: $course->standard_code }}</span>
                                <h3>{{ $course->tr('name') }}</h3>
                                <p>{{ $course->tr('summary') }}</p>
                                <span class="more">{{ __('site.courses.details') }}</span>
                            </a>
                        @endforeach
                    </div>
                </section>
            @empty
                <p class="lede">{{ __('site.courses.empty') }} <a href="{{ route('courses.index') }}">{{ __('site.courses.full') }}</a></p>
            @endforelse
        </div>
    </section>
@endsection
