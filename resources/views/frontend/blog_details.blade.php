@extends('frontend.layouts.app')

@if($data['blog_details'])
    @section('meta_title', $data['blog_details']->meta_title)
    @section('meta_description', $data['blog_details']->meta_description)
    @section('meta_keywords', $data['blog_details']->meta_keywords)
    @section('meta_robots', 'index, follow')
@endif

@section('content')
@if($data['blog_details'])
@php $locale = app()->getLocale(); $cover = \App\Helpers\AppHelper::cmsMediaUrl('blogs', $data['blog_details']->image); @endphp

<section class="ar-cover">
    <div class="ar-cover__img inner_banner_blog" style="background-image:url({{ $cover }});"></div>
    <div class="ar-cover__veil"></div>
    <div class="ar-cover__content">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb ck-breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">{{ __('general.home') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ url('/blog') }}">{{ __('general.blog') }}</a></li>
                <li class="breadcrumb-item active">{{ $data['blog_details']->category_title }}</li>
            </ol>
        </nav>
<h1 data-reveal>{{ $data['blog_details']->title }}</h1>
    </div>
</section>

<section class="ar-sheet">
    <article class="blog_detail_page">
        <div class="ar-meta" data-reveal>
            <div class="blog_detail_page_date">
                <div class="date_icon_box"><i class="fa-light fa-calendar"></i></div>
                <div>
                    <h6 class="mb-0" style="font-size:.75rem;text-transform:uppercase;letter-spacing:.08em;color:var(--ck-mute)">{{ __('general.date') }}</h6>
                    <h5 class="fw-bold mb-0">{{ date('d M, Y', strtotime($data['blog_details']->date)) }}</h5>
                </div>
            </div>
            <div class="blog_detail_page_date">
                <div class="date_icon_box"><i class="fa-light fa-grid-2"></i></div>
                <div>
                    <h6 class="mb-0" style="font-size:.75rem;text-transform:uppercase;letter-spacing:.08em;color:var(--ck-mute)">{{ __('general.category') }}</h6>
                    <h5 class="fw-bold mb-0">{{ $data['blog_details']->category_title }}</h5>
                </div>
            </div>
            <div class="dropdown ms-auto">
                <button type="button" class="btn btn-primary dropdown-toggle share_btn" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fa-solid fa-share me-2"></i>{{ __('general.share') }}
                </button>
                <ul class="dropdown-menu">
                    <li><a type="button" class="dropdown-item" data-sharer="x" data-title="{{ $data['blog_details']->title }}" data-hashtags="{{ $data['blog_details']->meta_keywords }}" data-url="{{ url('/blog/' . \Illuminate\Support\Str::slug($data['blog_details']->category_title) . '/' . \Illuminate\Support\Str::slug($data['blog_details']->title)) }}"><i class="fa-brands fa-x-twitter me-2"></i> {{ __('general.twitter_x') }}</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a type="button" class="dropdown-item" data-sharer="facebook" data-hashtag="{{ $data['blog_details']->meta_keywords }}" data-url="{{ url('/blog/' . \Illuminate\Support\Str::slug($data['blog_details']->category_title) . '/' . \Illuminate\Support\Str::slug($data['blog_details']->title)) }}"><i class="fa-brands fa-facebook me-2"></i> {{ __('general.facebook') }}</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a type="button" class="dropdown-item" data-sharer="whatsapp" data-title="{{ $data['blog_details']->title }}" data-url="{{ url('/blog/' . \Illuminate\Support\Str::slug($data['blog_details']->category_title) . '/' . \Illuminate\Support\Str::slug($data['blog_details']->title)) }}"><i class="fa-brands fa-whatsapp me-2"></i> {{ __('general.whatsapp') }}</a></li>
                </ul>
            </div>
        </div>

        <div class="ck-prose ck-blog-detail__body" data-reveal>
            {!! \App\Helpers\AppHelper::rewriteCmsHtml($data['blog_details']->description) !!}
        </div>
    </article>

    @if(count($data['related_blogs']) > 0)
    <section class="mt-5 pt-4">
        <h4 class="fw-bold mb-4" style="font-family:var(--ck-font-d);font-size:2rem;color:var(--ck-espresso)">{{ __('general.related_blogs') }}</h4>
        <div class="mg-grid-alt">
            @foreach($data['related_blogs'] as $blog)
            <a href="{{ url(
                ($locale === 'ar' ? 'ar/' : 'en/') .
                'blog/' .
                ($locale === 'ar' ? str_replace(' ', '-', $blog->category_title) : \Illuminate\Support\Str::slug($blog->category_title)) .
                '/' .
                ($locale === 'ar' ? str_replace(' ', '-', $blog->custom_url) : \Illuminate\Support\Str::slug($blog->custom_url))
            ) }}" class="mg-card blog_card" data-reveal>
                <img src="{{ \App\Helpers\AppHelper::cmsMediaUrl('blogs', $blog->image) }}" alt="">
                <div class="mg-card__body blog_card_body">
                    <h6>{{ $blog->category_title }}</h6>
                    <h4>{{ $blog->title }}</h4>
                    <p>{{ $blog->short_description }}</p>
                </div>
            </a>
            @endforeach
        </div>
    </section>
    @endif
</section>
@endif
@endsection
