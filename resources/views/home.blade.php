@extends('layouts.site')

@section('title', config('mis.institute'))
@section('meta', __('site.home.lede'))

@section('content')
    <section class="hero">
        <div class="wrap hero-grid">
            <div>
                <span class="kicker">{{ __('site.home.kicker') }}</span>
                <h1>{{ __('site.home.title') }}</h1>
                <p class="lede">{{ __('site.home.lede') }}</p>
                <div class="hero-actions">
                    <a class="btn" href="{{ route('courses.index', ['provider' => 'mis']) }}">{{ __('site.home.explore') }}</a>
                    <a class="btn outline" href="{{ route('contact') }}">{{ __('site.home.request') }}</a>
                </div>
                <p class="hero-note">{{ __('site.home.note') }}</p>
            </div>
            <aside class="journey">
                <h2>{{ __('site.home.journey_title') }}</h2>
                <ol>
                    @foreach (trans('site.home.steps') as $index => $step)
                        <li><em>{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</em><div><strong>{{ $step[0] }}</strong><p>{{ $step[1] }}</p></div></li>
                    @endforeach
                </ol>
            </aside>
        </div>
    </section>

    <div class="wrap">
        <div class="stats">
            <article class="stat"><strong>{{ $courseCount }} {{ __('site.home.stats_programmes') }}</strong><span>{{ __('site.home.stats_programmes_text') }}</span></article>
            <article class="stat"><strong>{{ $kycCount }} {{ __('site.home.stats_kyc') }}</strong><span>{{ __('site.home.stats_kyc_text') }}</span></article>
            <article class="stat"><strong>{{ $skillCount }} {{ __('site.home.stats_skills') }}</strong><span>{{ __('site.home.stats_skills_text') }}</span></article>
            <article class="stat"><strong>{{ __('site.home.stats_local') }}</strong><span>{{ __('site.home.stats_local_text') }}</span></article>
        </div>
    </div>

    <section class="band">
        <div class="wrap">
            <div class="section-head">
                <span class="kicker">{{ __('site.home.offerings_kicker') }}</span>
                <h2>{{ __('site.home.offerings_title') }}</h2>
            </div>
            <div class="card-grid">
                <a class="card" href="{{ route('courses.index', ['provider' => 'mis']) }}">
                    <span class="tag">ISO</span>
                    <h3>{{ __('site.home.offer_iso_title') }}</h3>
                    <p>{{ __('site.home.offer_iso_text') }}</p>
                    <span class="more">{{ __('site.home.view_catalogue') }}</span>
                </a>
                <a class="card" href="{{ route('courses.index', ['provider' => 'kyc']) }}">
                    <span class="tag">KYC Lookup</span>
                    <h3>{{ __('site.home.offer_kyc_title') }}</h3>
                    <p>{{ __('site.home.offer_kyc_text') }}</p>
                    <span class="more">{{ __('site.home.view_catalogue') }}</span>
                </a>
                <a class="card" href="{{ route('courses.index', ['provider' => 'pecb_skills']) }}">
                    <span class="tag">PECB Skills</span>
                    <h3>{{ __('site.home.offer_skills_title') }}</h3>
                    <p>{{ __('site.home.offer_skills_text') }}</p>
                    <span class="more">{{ __('site.home.view_catalogue') }}</span>
                </a>
            </div>
        </div>
    </section>

    <section class="band mist">
        <div class="wrap">
            <div class="section-head">
                <span class="kicker">{{ __('site.home.kyc_kicker') }}</span>
                <h2>{{ __('site.home.kyc_title') }}</h2>
                <p class="lede">{{ __('site.home.kyc_text') }}</p>
            </div>
            <div class="card-grid">
                @foreach ($kycCourses as $course)
                    <a class="card" href="{{ route('courses.show', $course->slug) }}">
                        <span class="tag">{{ $course->priceLabel() }}</span>
                        <h3>{{ $course->tr('name') }}</h3>
                        <p>{{ $course->tr('summary') }}</p>
                        <span class="more">{{ __('site.home.view_course') }}</span>
                    </a>
                @endforeach
            </div>
            <p style="margin-top:18px"><a class="btn green" href="{{ route('courses.index', ['provider' => 'kyc']) }}">{{ __('site.home.all_kyc') }}</a></p>
        </div>
    </section>

    <section class="band">
        <div class="wrap">
            <div class="section-head">
                <span class="kicker">{{ __('site.home.skills_kicker') }}</span>
                <h2>{{ __('site.home.skills_title') }}</h2>
                <p class="lede">{{ __('site.home.skills_text') }}</p>
            </div>
            <div class="card-grid">
                @foreach ($skillCourses as $course)
                    <a class="card" href="{{ route('courses.show', $course->slug) }}">
                        <span class="tag">{{ $course->priceLabel() }}</span>
                        <h3>{{ $course->tr('name') }}</h3>
                        <p>{{ $course->tr('summary') }}</p>
                        <span class="more">{{ __('site.home.view_course') }}</span>
                    </a>
                @endforeach
            </div>
            <p style="margin-top:18px"><a class="btn green" href="{{ route('courses.index', ['provider' => 'pecb_skills']) }}">{{ __('site.home.all_skills') }}</a></p>
        </div>
    </section>

    <section class="band mist">
        <div class="wrap">
            <div class="section-head">
                <span class="kicker">{{ __('site.home.featured_kicker') }}</span>
                <h2>{{ __('site.home.featured_title') }}</h2>
                <p class="lede">{{ __('site.home.featured_text') }}</p>
            </div>
            <div class="card-grid">
                @foreach ($featured as $course)
                    <a class="card" href="{{ route('courses.show', $course->slug) }}">
                        @if ($course->standard_code)<span class="tag">{{ $course->standard_code }}</span>@endif
                        <h3>{{ $course->tr('name') }}</h3>
                        <p>{{ $course->tr('summary') }}</p>
                        <span class="more">{{ __('site.home.view_course') }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="band">
        <div class="wrap">
            <div class="section-head">
                <span class="kicker">{{ __('site.home.pathways_kicker') }}</span>
                <h2>{{ __('site.home.pathways_title') }}</h2>
                <p class="lede">{{ __('site.home.pathways_text') }}</p>
            </div>
            <div class="card-grid">
                @foreach ($pathways as $pathway)
                    <article class="pathway">
                        <p class="meta">{{ collect([$pathway->tr('duration'), $pathway->tr('certification')])->filter()->join(' · ') }}</p>
                        <h3>{{ $pathway->tr('name') }}</h3>
                        <p>{{ $pathway->tr('summary') }}</p>
                    </article>
                @endforeach
            </div>
            @php $offer = $pathways->first(fn ($pathway) => filled($pathway->highlight)); @endphp
            @if ($offer)
                <div class="offer">
                    <div>
                        <span class="kicker">{{ __('site.home.list_price') }}</span>
                        <h2>{{ $offer->tr('name') }}</h2>
                        <p>{{ $offer->tr('highlight') }}</p>
                    </div>
                    <a class="btn" href="{{ route('contact', ['program' => 'Lead Auditor Course']) }}">{{ __('site.nav.enquire') }}</a>
                </div>
            @endif
        </div>
    </section>

    <section class="band mist">
        <div class="wrap split">
            <div class="why-panel">
                <span class="kicker">{{ __('site.home.why_kicker') }}</span>
                <h2>{{ __('site.home.why_title') }}</h2>
                <p>{{ __('site.home.why_text') }}</p>
                <p style="margin-top:18px"><a class="btn" href="{{ route('contact') }}">{{ __('site.home.why_button') }}</a></p>
            </div>
            <div>
                <span class="kicker">{{ __('site.home.why_list_kicker') }}</span>
                <h2 style="margin:10px 0 18px">{{ __('site.home.why_list_title') }}</h2>
                <ul class="checklist">
                    @foreach (trans('site.home.why_list') as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    <section class="band">
        <div class="wrap">
            <div class="section-head">
                <span class="kicker">{{ __('site.home.areas_kicker') }}</span>
                <h2>{{ __('site.home.areas_title') }}</h2>
            </div>
            <div class="category-grid">
                @foreach ($categories as $category)
                    <a class="category-link" href="{{ route('courses.index', ['provider' => 'mis', 'category' => $category->slug]) }}">
                        <strong>{{ $category->tr('name') }}</strong>
                        <p>{{ $category->tr('summary') }}</p>
                        <span>{{ $category->courses_count }} {{ __('site.home.many_courses') }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="band mist">
        <div class="wrap">
            <div class="section-head">
                <span class="kicker">{{ __('site.home.formats_kicker') }}</span>
                <h2>{{ __('site.home.formats_title') }}</h2>
            </div>
            <div class="format-grid">
                @foreach ($formats as $format)
                    <article class="format">
                        <h3>{{ $format->tr('name') }}</h3>
                        <p>{{ $format->tr('summary') }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    @if ($posts->isNotEmpty())
        <section class="band">
            <div class="wrap">
                <div class="section-head">
                    <span class="kicker">{{ __('site.home.blog_kicker') }}</span>
                    <h2>{{ __('site.home.blog_title') }}</h2>
                </div>
                <div class="card-grid">
                    @foreach ($posts as $post)
                        <a class="card" href="{{ route('blog.show', $post->slug) }}">
                            <h3>{{ $post->tr('title') }}</h3>
                            <p>{{ $post->tr('excerpt') }}</p>
                            <span class="more">{{ __('site.home.read') }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="band mist" id="faq">
        <div class="wrap">
            <div class="section-head">
                <span class="kicker">{{ __('site.home.faq_kicker') }}</span>
                <h2>{{ __('site.home.faq_title') }}</h2>
            </div>
            <div class="faq">
                @foreach ($faqs as $faq)
                    <details>
                        <summary>{{ $faq->tr('question') }}</summary>
                        <p>{{ $faq->tr('answer') }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    <section class="band">
        <div class="wrap cta">
            <div>
                <span class="kicker">{{ __('site.home.cta_kicker') }}</span>
                <h2>{{ __('site.home.cta_title') }}</h2>
                <p class="lede">{{ __('site.home.cta_text') }}</p>
            </div>
            <a class="btn green" href="{{ route('contact') }}">{{ __('site.home.cta_button') }}</a>
        </div>
    </section>
@endsection
