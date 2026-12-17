@php
    $code = $course->standard_code;
    $label = $course->priceLabel() ?: (($code && $code !== 'PECB Skills') ? $code : null);
@endphp
<a class="course-row" href="{{ route('courses.show', $course->slug) }}">
    <span class="course-row-main">
        @if ($label)
            <span class="tag">{{ $label }}</span>
        @endif
        <strong>{{ $course->tr('name') }}</strong>
        @if (! empty($showCategory) && $course->category)
            <em>{{ $course->category->tr('name') }}</em>
        @endif
    </span>
    <span class="more">{{ $more ?? __('site.courses.details') }}</span>
</a>
