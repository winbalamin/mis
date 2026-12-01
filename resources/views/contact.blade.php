@extends('layouts.site')

@section('title', __('site.contact.kicker').' | '.config('mis.institute'))
@section('meta', __('site.contact.lede'))

@section('content')
    @php $labels = trans('site.program_labels'); @endphp
    <section class="page-hero">
        <div class="wrap">
            <span class="kicker">{{ __('site.contact.kicker') }}</span>
            <h1>{{ __('site.contact.title') }}</h1>
            <p class="lede">{{ __('site.contact.lede') }}</p>
        </div>
    </section>

    <section class="band">
        <div class="wrap contact-layout">
            <div>
                @if (session('status'))
                    <p class="alert" role="status">{{ session('status') }}</p>
                @endif
                <form class="form" method="POST" action="{{ route('inquiries.store') }}" style="margin-top:16px">
                    @csrf
                    <div class="hp" aria-hidden="true">
                        <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                    </div>
                    @if ($selectedCourse)
                        <input type="hidden" name="course_id" value="{{ old('course_id', $selectedCourse->id) }}">
                        <p class="alert">{{ __('site.contact.about', ['course' => $selectedCourse->tr('name')]) }}</p>
                    @endif

                    <div class="two">
                        <label>{{ __('site.contact.name') }} *
                            <input name="full_name" value="{{ old('full_name') }}" required autocomplete="name">
                            @error('full_name')<span class="field-error">{{ $message }}</span>@enderror
                        </label>
                        <label>{{ __('site.contact.email') }} *
                            <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
                            @error('email')<span class="field-error">{{ $message }}</span>@enderror
                        </label>
                    </div>
                    <div class="two">
                        <label>{{ __('site.contact.organization') }} <span class="optional">({{ __('site.contact.optional') }})</span>
                            <input name="organization" value="{{ old('organization') }}" autocomplete="organization">
                        </label>
                        <label>{{ __('site.contact.job') }} <span class="optional">({{ __('site.contact.optional') }})</span>
                            <input name="job_title" value="{{ old('job_title') }}">
                        </label>
                    </div>
                    <div class="two">
                        <label>{{ __('site.contact.phone') }} <span class="optional">({{ __('site.contact.optional') }})</span>
                            <input name="phone" value="{{ old('phone') }}" autocomplete="tel">
                        </label>
                        <label>{{ __('site.contact.birth') }} <span class="optional">({{ __('site.contact.optional') }})</span>
                            <input name="year_of_birth" value="{{ old('year_of_birth') }}" inputmode="numeric">
                            @error('year_of_birth')<span class="field-error">{{ $message }}</span>@enderror
                        </label>
                    </div>
                    <label>{{ __('site.contact.program') }} *
                        <select name="program_interest" required>
                            <option value="" disabled @selected(old('program_interest', $selectedCourse->name ?? '') === '')>{{ __('site.contact.select_program') }}</option>
                            @foreach ($programs as $program)
                                <option value="{{ $program }}" @selected(old('program_interest', $selectedCourse->name ?? request('program')) === $program)>
                                    {{ $labels[$program] ?? ($selectedCourse && $selectedCourse->name === $program ? $selectedCourse->tr('name') : $program) }}
                                </option>
                            @endforeach
                        </select>
                        @error('program_interest')<span class="field-error">{{ $message }}</span>@enderror
                    </label>
                    <label>{{ __('site.contact.format') }} *
                        <select name="preferred_format" required>
                            <option value="" disabled @selected(old('preferred_format') === null)>{{ __('site.contact.select_format') }}</option>
                            @foreach ($formats as $format)
                                <option value="{{ $format->name }}" @selected(old('preferred_format') === $format->name)>{{ $format->tr('name') }}</option>
                            @endforeach
                        </select>
                        @error('preferred_format')<span class="field-error">{{ $message }}</span>@enderror
                    </label>
                    <label>{{ __('site.contact.message') }} *
                        <textarea name="message" rows="6" required>{{ old('message') }}</textarea>
                        @error('message')<span class="field-error">{{ $message }}</span>@enderror
                    </label>
                    <button class="btn green" type="submit">{{ __('site.contact.send') }}</button>
                </form>
            </div>
            <aside class="panel">
                <h2>{{ config('mis.company') }}</h2>
                <p>{{ __('site.contact.partner') }}</p>
                <div class="detail-list">
                    <div><dt>{{ __('site.contact.email_label') }}</dt><dd><a href="mailto:{{ config('mis.email') }}">{{ config('mis.email') }}</a></dd></div>
                    <div>
                        <dt>{{ __('site.contact.phone_label') }}</dt>
                        <dd>
                            @foreach (config('mis.phones') as $phone)
                                <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}">{{ $phone }}</a>@if (! $loop->last)<br>@endif
                            @endforeach
                        </dd>
                    </div>
                    <div><dt>{{ __('site.contact.address_label') }}</dt><dd>{{ config('mis.address.'.app()->getLocale()) }}</dd></div>
                    <div><dt>{{ __('site.contact.website_label') }}</dt><dd>{{ config('mis.website') }}</dd></div>
                </div>
                <p>{{ __('site.contact.also') }}</p>
                <p style="margin-top:14px"><a class="btn outline-green" href="{{ config('mis.google_form') }}" target="_blank" rel="noopener">{{ __('site.contact.google') }}</a></p>
                <p class="note">{{ __('site.contact.stored') }}</p>
            </aside>
        </div>
    </section>
@endsection
