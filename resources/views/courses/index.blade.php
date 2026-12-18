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
        'mis' => __('site.courses.group_iso'),
        'kyc' => __('site.courses.group_kyc'),
        'pecb_skills' => __('site.courses.group_skills'),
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
            <form class="filter-form" id="catalogue-filters" method="GET" action="{{ route('courses.index') }}">
                <label>
                    <span>{{ __('site.courses.provider') }}</span>
                    <select name="provider">
                        <option value="">{{ __('site.courses.all') }}</option>
                        <option value="mis" @selected($provider === 'mis')>{{ __('site.courses.group_iso') }}</option>
                        <option value="kyc" @selected($provider === 'kyc')>{{ __('site.courses.group_kyc') }}</option>
                        <option value="pecb_skills" @selected($provider === 'pecb_skills')>{{ __('site.courses.group_skills') }}</option>
                    </select>
                </label>
                <label>
                    <span>{{ __('site.courses.area') }}</span>
                    <select name="category">
                        <option value="">{{ __('site.courses.all_areas') }}</option>
                        @foreach ($filters->groupBy('provider') as $groupProvider => $group)
                            @if ($provider === '')
                                <optgroup label="{{ $providerLabels[$groupProvider] ?? $groupProvider }}">
                            @endif
                            @foreach ($group as $filter)
                                <option value="{{ $filter->slug }}" data-provider="{{ $filter->provider }}" @selected($categorySlug === $filter->slug)>{{ $filter->tr('name') }}</option>
                            @endforeach
                            @if ($provider === '')
                                </optgroup>
                            @endif
                        @endforeach
                    </select>
                </label>
                <label>
                    <span>{{ __('site.courses.search') }}</span>
                    <input type="search" name="q" value="{{ $search }}" placeholder="{{ __('site.courses.search') }}">
                </label>
                <button class="btn green" type="submit">{{ __('site.courses.search_button') }}</button>
            </form>
        </div>
    </section>

    <section class="band">
        <div class="wrap catalog">
            @php
                $filtered = $provider !== '' || $categorySlug !== '' || $search !== '';
            @endphp
            @if ($listing)
                <div class="result-bar">
                    <p class="result-count">{{ trans_choice('site.courses.results', $courses->total(), ['count' => $courses->total()]) }}</p>
                    @if ($filtered)
                        <a href="{{ route('courses.index') }}">{{ __('site.courses.clear') }}</a>
                    @endif
                </div>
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
                    <div class="course-list">
                        @foreach ($courses as $course)
                            @include('partials.course-row', ['course' => $course, 'showCategory' => $activeCategory === null])
                        @endforeach
                    </div>
                    @include('partials.pagination', ['paginator' => $courses])
                @endif
            @else
                @if ($filtered)
                    <div class="result-bar">
                        <span></span>
                        <a href="{{ route('courses.index') }}">{{ __('site.courses.clear') }}</a>
                    </div>
                @endif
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

@push('scripts')
    <script>
        const catalogueFilters = document.getElementById('catalogue-filters');
        if (catalogueFilters) {
            const provider = catalogueFilters.querySelector('[name="provider"]');
            const category = catalogueFilters.querySelector('[name="category"]');
            catalogueFilters.addEventListener('submit', () => {
                [provider, category, catalogueFilters.querySelector('[name="q"]')].forEach((field) => {
                    if (field && field.value === '') {
                        field.disabled = true;
                    }
                });
            });
            provider.addEventListener('change', () => {
                category.value = '';
                catalogueFilters.requestSubmit();
            });
            category.addEventListener('change', () => {
                const selected = category.selectedOptions[0];
                if (selected && selected.dataset.provider && provider.value === '') {
                    provider.value = selected.dataset.provider;
                }
                catalogueFilters.requestSubmit();
            });
        }
    </script>
@endpush
