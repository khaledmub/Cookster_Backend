@extends('frontend.layouts.app')

@if($data['category_details'])
    @section('meta_title', $data['category_details']->meta_title)
    @section('meta_description', $data['category_details']->meta_description)
    @section('meta_keywords', $data['category_details']->meta_keywords)
@else
    @section('meta_title', $data['page']->meta_title)
    @section('meta_description', $data['page']->meta_description)
    @section('meta_keywords', $data['page']->meta_keywords)
@endif

@section('content')
@php
$locale = app()->getLocale();
$blogUrl = function ($blog) use ($locale) {
    return url(
        ($locale === 'ar' ? 'ar/' : 'en/') .
        'blog/' .
        ($locale === 'ar' ? str_replace(' ', '-', $blog->category_title) : \Illuminate\Support\Str::slug($blog->category_title)) .
        '/' .
        ($locale === 'ar' ? str_replace(' ', '-', $blog->custom_url) : \Illuminate\Support\Str::slug($blog->custom_url))
    );
};
@endphp

<section class="mg-hero">
    <div class="mg-hero__inner">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb ck-breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">{{ __('general.home') }}</a></li>
                <li class="breadcrumb-item active">{{ __('general.blog') }}</li>
            </ol>
        </nav>
<h1 data-reveal>{{ __('general.blog_magazine') }}</h1>
        <p class="ck-lead" style="color:rgba(255,255,255,.65)" data-reveal>{{ __('general.blog_magazine_lead') }}</p>
    </div>
</section>

@if(count($data['blogs']) > 0)
@php $featured = $data['blogs']->first(); $rest = $data['blogs']->slice(1); @endphp
<a href="{{ $blogUrl($featured) }}" class="mg-feature">
    <div class="mg-feature__media">
        <img src="{{ \App\Helpers\AppHelper::cmsMediaUrl('blogs', $featured->image) }}" alt="{{ $featured->title }}">
    </div>
    <div class="mg-feature__body" data-reveal>
<h2>{{ $featured->title }}</h2>
        <p style="color:rgba(255,255,255,.7)">{{ $featured->short_description }}</p>
        <span class="mt-3" style="opacity:.7">{{ date('d M, Y', strtotime($featured->date)) }}</span>
    </div>
</a>
@endif

<section class="mg-cats">
    <div class="mg-cats__row">
<a href="{{ url('/blog') }}" class="mg-cat {{ $data['category_details'] ? '' : 'is-active' }}">{{ __('general.all_blogs') }}</a>
        @foreach($data['blogcategories'] as $category)
        <a href="{{ url('/blog/' . \Illuminate\Support\Str::slug($category->title)) }}" class="mg-cat {{ $data['category_details'] && $data['category_details']->id == $category->id ? 'is-active' : '' }}">{{ $category->title }}</a>
        @endforeach
    </div>
</section>

<section class="mg-latest">
    @if(count($data['blogs']) > 0)
        @if($rest->count() > 0)
        <h3 class="mb-4" style="font-family:var(--ck-font-d);font-size:clamp(1.8rem,3vw,2.4rem);color:var(--ck-espresso)">{{ __('general.featured_stories') }}</h3>
        <div class="mg-grid-alt">
            @foreach($rest->take(2) as $blog)
            <a href="{{ $blogUrl($blog) }}" class="mg-card" data-reveal>
                <img src="{{ \App\Helpers\AppHelper::cmsMediaUrl('blogs', $blog->image) }}" alt="">
                <div class="mg-card__body">
                    <div class="mg-row__meta">{{ $blog->category_title }}</div>
                    <h3 style="font-size:1.5rem;margin:.35rem 0">{{ $blog->title }}</h3>
                    <p style="opacity:.8;margin:0">{{ \Illuminate\Support\Str::limit($blog->short_description, 110) }}</p>
                </div>
            </a>
            @endforeach
        </div>

        <h3 class="mb-2 mt-4" style="font-family:var(--ck-font-d);font-size:clamp(1.8rem,3vw,2.4rem);color:var(--ck-espresso)">{{ __('general.latest_articles') }}</h3>
        <div class="mg-list">
            @foreach($rest->slice(2) as $blog)
            <a href="{{ $blogUrl($blog) }}" class="mg-row" data-reveal>
                <div class="mg-row__thumb"><img src="{{ \App\Helpers\AppHelper::cmsMediaUrl('blogs', $blog->image) }}" alt=""></div>
                <div>
                    <div class="mg-row__meta">{{ $blog->category_title }}</div>
                    <h3>{{ $blog->title }}</h3>
                    <p class="mb-0" style="color:var(--ck-mute)">{{ \Illuminate\Support\Str::limit($blog->short_description, 140) }}</p>
                </div>
                <div class="mg-row__date">{{ date('d M Y', strtotime($blog->date)) }}</div>
            </a>
            @endforeach
            {{-- If only featured exists, still show empty state gracefully --}}
            @if($rest->slice(2)->count() === 0 && $rest->count() <= 2)
                {{-- featured + up to 2 stories already rendered --}}
            @endif
        </div>
        @endif
        <div class="mt-5">{{ $data['blogs']->links('vendor.pagination.bootstrap-5') }}</div>
    @else
        <p>{{ __('general.no_blogs_found') }}</p>
    @endif

    <div class="mt-5 p-4 p-lg-5" style="border-radius:22px;background:var(--ck-ink);color:#fff" data-reveal>
        <h3 style="font-family:var(--ck-font-d);font-size:clamp(1.8rem,3vw,2.6rem)">{{ __('general.cta_next_story') }}</h3>
        <p style="opacity:.7">{{ __('general.cta_next_story_lead') }}</p>
        <button type="button" class="ck-btn ck-btn--ember" data-bs-toggle="modal" data-bs-target="#downloadappModal">{{ __('general.download_app') }}</button>
    </div>
</section>
@endsection
