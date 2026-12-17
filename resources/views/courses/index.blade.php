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
    $providerLabels = [
        'mis' => __('site.courses.iso'),
        'kyc' => __('site.courses.kyc'),
        'pecb_skills' => __('site.courses.skills'),
    ];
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
            <form class="search" method="GET" action="{{ route('courses.index') }}">
                @if ($provider)<input type="hidden" name="provider" value="{{ $provider }}">@endif
                <input type="search" name="q" value="{{ $search }}" placeholder="{{ __('site.courses.search') }}" aria-label="{{ __('site.courses.search') }}">
                <button class="btn green" type="submit">{{ __('site.courses.search_button') }}</button>
            </form>
            @if ($listing && $filters->count() > 1)
                <form class="area-filter" method="GET" action="{{ route('courses.index') }}">
                    @if ($provider)<input type="hidden" name="provider" value="{{ $provider }}">@endif
                    @if ($search)<input type="hidden" name="q" value="{{ $search }}">@endif
                    <label>
                        <span>{{ __('site.courses.area') }}</span>
                        <select name="category" aria-label="{{ __('site.courses.area') }}" onchange="this.form.requestSubmit()">
                            <option value="">{{ __('site.courses.all_areas') }}</option>
                            @foreach ($filters as $filter)
                                <option value="{{ $filter->slug }}" @selected($categorySlug === $filter->slug)>{{ $filter->tr('name') }}</option>
                            @endforeach
                        </select>
                    </label>
                </form>
            @endif
        </div>
    </section>

    <section class="band">
        <div class="wrap catalog">
            @if ($listing)
                @if ($activeCategory)
                    <div class="catalog-head">
                        <div>
                            <h2>{{ $activeCategory->tr('name') }}</h2>
                            @if ($activeCategory->tr('summary'))
                                <p class="lede">{{ $activeCategory->tr('summary') }}</p>
                            @endif
                        </div>
                    </div>
                @endif

                @if ($courses->isEmpty())
                    <p class="lede">{{ __('site.courses.empty') }} <a href="{{ route('courses.index', array_filter(['provider' => $provider])) }}">{{ __('site.courses.full') }}</a></p>
                @else
                    <p class="result-count">{{ __('site.courses.results', ['count' => $courses->total()]) }}</p>
                    <div class="course-list">
                        @foreach ($courses as $course)
                            @include('partials.course-row', ['course' => $course, 'showCategory' => $activeCategory === null])
                        @endforeach
                    </div>
                    @include('partials.pagination', ['paginator' => $courses])
                @endif
            @else
                <p class="lede">{{ __('site.courses.choose_area') }}</p>
                @foreach ($filters->groupBy('provider') as $groupProvider => $group)
                    <section>
                        @if ($provider === '')
                            <h2 class="catalog-label">{{ $providerLabels[$groupProvider] ?? $groupProvider }}</h2>
                        @endif
                        <div class="topic-grid">
                            @foreach ($group as $filter)
                                <a class="category-link" href="{{ route('courses.index', array_filter(['provider' => $provider !== '' ? $provider : $filter->provider, 'category' => $filter->slug])) }}">
                                    <strong>{{ $filter->tr('name') }}</strong>
                                    @if ($filter->tr('summary'))
                                        <p>{{ $filter->tr('summary') }}</p>
                                    @endif
                                    <span>{{ $filter->courses_count }} {{ $filter->courses_count === 1 ? __('site.home.one_course') : __('site.home.many_courses') }}</span>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endforeach
            @endif
        </div>
    </section>
@endsection
