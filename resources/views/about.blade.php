@extends('layouts.site')

@section('title', __('site.about.kicker').' | '.config('mis.institute'))
@section('meta', __('site.about.lede'))

@section('content')
    <section class="page-hero">
        <div class="wrap">
            <span class="kicker">{{ __('site.about.kicker') }}</span>
            <h1>{{ __('site.about.title') }}</h1>
            <p class="lede">{{ __('site.about.lede') }}</p>
        </div>
    </section>

    <section class="band">
        <div class="wrap vision">
            <article>
                <span class="kicker">{{ __('site.about.vision_kicker') }}</span>
                <h2>{{ __('site.about.vision_title') }}</h2>
                <p>{{ __('site.about.vision') }}</p>
            </article>
            <article>
                <span class="kicker">{{ __('site.about.mission_kicker') }}</span>
                <h2>{{ __('site.about.mission_title') }}</h2>
                <p>{{ __('site.about.mission') }}</p>
            </article>
        </div>
    </section>

    <section class="band mist">
        <div class="wrap about-grid">
            <div>
                <span class="kicker">{{ __('site.about.what_kicker') }}</span>
                <h2 style="margin:8px 0 14px">{{ __('site.about.what_title') }}</h2>
                <p class="lede">{{ __('site.about.what') }}</p>
                <p style="margin-top:18px"><a class="btn green" href="{{ route('courses.index') }}">{{ __('site.about.browse') }}</a></p>
            </div>
            <div class="panel">
                <h2>{{ __('site.about.who_title') }}</h2>
                <div class="audience">
                    @foreach (trans('site.about.who') as $person)
                        <div><strong>{{ $person[0] }}</strong><span>{{ $person[1] }}</span></div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="band">
        <div class="wrap">
            <div class="section-head">
                <span class="kicker">{{ __('site.about.path_kicker') }}</span>
                <h2>{{ __('site.about.path_title') }}</h2>
            </div>
            <div class="card-grid">
                @foreach ($pathways as $pathway)
                    <article class="pathway">
                        <p class="meta">{{ collect([$pathway->tr('duration'), $pathway->tr('certification')])->filter()->join(' · ') }}</p>
                        <h3>{{ $pathway->tr('name') }}</h3>
                        <p>{{ $pathway->tr('summary') }}</p>
                        @if ($pathway->highlight)<p><strong>{{ $pathway->tr('highlight') }}</strong></p>@endif
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="band" id="registration">
        <div class="wrap certificate">
            <a href="{{ asset(config('mis.certificate')) }}" target="_blank" rel="noopener">
                <img src="{{ asset(config('mis.certificate_image')) }}" alt="{{ __('site.about.certificate_alt') }}">
            </a>
            <div>
                <span class="kicker">{{ __('site.about.registration_kicker') }}</span>
                <h2>{{ __('site.about.registration_title') }}</h2>
                <p class="lede">{{ __('site.about.registration_body') }}</p>
                <div class="detail-list">
                    <div><dt>{{ __('site.about.registration_no') }}</dt><dd>{{ config('mis.registration_no') }}</dd></div>
                    <div><dt>{{ __('site.contact.address_label') }}</dt><dd>{{ config('mis.address.'.app()->getLocale()) }}</dd></div>
                    <div>
                        <dt>{{ __('site.contact.phone_label') }}</dt>
                        <dd>
                            @foreach (config('mis.phones') as $phone)
                                <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}">{{ $phone }}</a>@if (! $loop->last)<br>@endif
                            @endforeach
                        </dd>
                    </div>
                </div>
                <p><a class="btn outline-green" href="{{ asset(config('mis.certificate')) }}" target="_blank" rel="noopener">{{ __('site.about.view_certificate') }}</a></p>
            </div>
        </div>
    </section>

    <section class="band mist">
        <div class="wrap split">
            <div>
                <span class="kicker">{{ __('site.about.delivery_kicker') }}</span>
                <h2 style="margin:8px 0 16px">{{ __('site.about.delivery_title') }}</h2>
                <div class="faq">
                    @foreach ($formats as $format)
                        <article class="format">
                            <h3>{{ $format->tr('name') }}</h3>
                            <p>{{ $format->tr('summary') }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
            <div>
                <span class="kicker">{{ __('site.about.why_kicker') }}</span>
                <h2 style="margin:8px 0 16px">{{ __('site.about.why_title') }}</h2>
                <ul class="checklist">
                    @foreach (trans('site.about.why') as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>
@endsection
