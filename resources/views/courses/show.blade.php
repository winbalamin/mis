@extends('layouts.site')

@section('title', $course->tr('name').' | '.config('mis.institute'))
@section('meta', $course->tr('summary'))

@section('content')
    <section class="page-hero">
        <div class="wrap">
            <p class="breadcrumb">
                <a href="{{ route('courses.index', ['provider' => $course->provider]) }}">{{ __('site.show.courses') }}</a>
                / <a href="{{ route('courses.index', ['provider' => $course->provider, 'category' => $course->category->slug]) }}">{{ $course->category->tr('name') }}</a>
            </p>
            <span class="tag">{{ $course->standard_code }}</span>
            <h1>{{ $course->tr('name') }}</h1>
            <dl class="facts">
                @if ($course->lessons || $course->duration_hours)
                    <div>
                        <dt>{{ __('site.show.duration') }}</dt>
                        <dd>{{ collect([
                            $course->lessons ? __('site.show.lessons', ['count' => $course->lessons]) : null,
                            $course->duration_hours ? __('site.show.hours', ['hours' => rtrim(rtrim(number_format((float) $course->duration_hours, 1), '0'), '.')]) : null,
                        ])->filter()->join(' · ') }}</dd>
                    </div>
                @endif
                @if ($formats->isNotEmpty())
                    <div>
                        <dt>{{ __('site.show.format') }}</dt>
                        <dd>{{ $formats->map(fn ($format) => $format->tr('name'))->join(' · ') }}</dd>
                    </div>
                @endif
                @if ($course->tr('summary'))
                    <div>
                        <dt>{{ __('site.show.for') }}</dt>
                        <dd>{{ $course->tr('summary') }}</dd>
                    </div>
                @endif
            </dl>
            <p class="fact-action"><a class="btn green" href="{{ route('contact', ['course' => $course->slug]) }}">{{ __('site.show.enquire_course') }}</a></p>
        </div>
    </section>

    <section class="band">
        <div class="wrap course-layout">
            <div>
                <h2>{{ __('site.show.what') }}</h2>
                <p class="lede" style="margin-top:12px">
                    @if ($course->provider === 'kyc')
                        {{ __('site.show.kyc_body') }}
                    @elseif ($course->provider === 'pecb_skills')
                        {{ __('site.show.skills_body') }}
                    @else
                        {{ __('site.show.mis_body', ['category' => $course->category->tr('name'), 'company' => config('mis.company')]) }}
                    @endif
                </p>

                <h2 style="margin-top:32px">{{ __('site.show.delivery') }}</h2>
                <div class="card-grid" style="margin-top:14px">
                    @foreach ($formats as $format)
                        <article class="format">
                            <h3>{{ $format->tr('name') }}</h3>
                            <p>{{ $format->tr('summary') }}</p>
                        </article>
                    @endforeach
                </div>

                @if ($related->isNotEmpty())
                    <h2 style="margin-top:36px">{{ __('site.show.related') }}</h2>
                    <div class="card-grid" style="margin-top:14px">
                        @foreach ($related as $item)
                            <a class="card" href="{{ route('courses.show', $item->slug) }}">
                                <h3>{{ $item->tr('name') }}</h3>
                                <p>{{ $item->tr('summary') }}</p>
                                <span class="more">{{ __('site.courses.details') }}</span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
            <aside class="panel">
                <h2>{{ __('site.show.ask') }}</h2>
                <p>{{ __('site.show.ask_text') }}</p>
                <p style="margin-top:16px"><a class="btn green" href="{{ route('contact', ['course' => $course->slug]) }}">{{ __('site.show.enquire_course') }}</a></p>
                @if ($course->provider === 'mis')
                    <p class="note">{{ __('site.show.note') }}</p>
                @endif
                @if ($course->source_url)
                    <p class="note"><a href="{{ $course->source_url }}" target="_blank" rel="noopener">{{ $course->provider === 'kyc' ? __('site.show.source_kyc') : __('site.show.source_skills') }}</a></p>
                @endif
            </aside>
        </div>
    </section>
@endsection
