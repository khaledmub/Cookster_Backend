@extends('frontend.layouts.app')

@section('meta_title', $data['page']->meta_title)
@section('meta_description', $data['page']->meta_description)
@section('meta_keywords', $data['page']->meta_keywords)

@section('content')
@php
$pageImage = \App\Helpers\AppHelper::cmsMediaUrl('pages', $data['page']->image ?? null);
$img = fn ($n) => asset('assets/frontend/images/redesign/'.$n.'.jpg');
$heroSrc = $pageImage ?: $img('about');
@endphp

<section class="ab-hero">
    <div class="ab-hero__bg" data-parallax="-50"><img src="{{ $heroSrc }}" alt=""></div>
    <div class="ab-hero__veil"></div>
    <div class="ab-hero__content">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb ck-breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">{{ __('general.home') }}</a></li>
                <li class="breadcrumb-item active">{{ $data['page']->title }}</li>
            </ol>
        </nav>
<h1 data-reveal>{{ $data['page']->title }}</h1>
    </div>
</section>

<section class="ab-chapter">
    <div class="ab-chapter__inner">
        <div class="ab-chapter__grid">
            <aside class="ab-chapter__media" data-reveal>
                <img src="{{ $pageImage ?: $img('kitchen') }}" alt="{{ $data['page']->title }}">
            </aside>
            <article data-reveal>
@if(!empty($data['page']->sub_title))
                <h2>{{ $data['page']->sub_title }}</h2>
                @else
                <h2>{{ __('general.about_vision') }}</h2>
                @endif
                <div class="ck-prose ck-story__body">
                    {!! \App\Helpers\AppHelper::rewriteCmsHtml($data['page']->description) !!}
                </div>
            </article>
        </div>
    </div>
</section>

<section class="ab-chapter ab-chapter--dark">
    <div class="ab-chapter__inner">
<h2 data-reveal>{{ __('general.three_worlds') }}</h2>
        <p class="ck-lead" style="color:rgba(255,255,255,.65)" data-reveal>{{ __('general.three_worlds_lead') }}</p>
        <div class="ab-ecosystem" data-reveal>
            <div class="ab-eco-node">
                <strong>{{ __('general.world_personal_tag') }}</strong>
                <p class="mb-3">{{ __('general.text_3') }}</p>
                <a href="javascript:void(0)" class="ck-btn ck-btn--ember" data-bs-toggle="modal" data-bs-target="#downloadappModal">{{ __('general.text_2') }}</a>
            </div>
            <div class="ab-eco-node">
                <strong>{{ __('general.world_business_tag') }}</strong>
                <p class="mb-3">{{ __('general.text_5') }}</p>
                <a href="javascript:void(0)" class="ck-btn ck-btn--ember" data-bs-toggle="modal" data-bs-target="#downloadappModal">{{ __('general.text_4') }}</a>
            </div>
            <div class="ab-eco-node">
                <strong>{{ __('general.world_sponsored_tag') }}</strong>
                <p class="mb-3">{{ __('general.text_20') }}</p>
                <a href="javascript:void(0)" class="ck-btn ck-btn--ember" data-bs-toggle="modal" data-bs-target="#downloadappModal">{{ __('general.text_19') }}</a>
            </div>
        </div>
    </div>
</section>

<section class="ab-chapter">
    <div class="ab-chapter__inner">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6" data-reveal>
<h2>{{ __('general.people_behind') }}</h2>
                <p class="ck-lead">{{ __('general.people_behind_lead') }}</p>
            </div>
            <div class="col-lg-6">
                <div class="row g-3">
                    <div class="col-6" data-reveal><img src="{{ $img('community1') }}" alt="" style="border-radius:18px;aspect-ratio:1;object-fit:cover;width:100%"></div>
                    <div class="col-6" data-reveal><img src="{{ $img('restaurant') }}" alt="" style="border-radius:18px;aspect-ratio:1;object-fit:cover;width:100%;margin-top:2rem"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="fu-cta" style="min-height:60vh">
    <div class="fu-cta__bg"><img src="{{ $img('hero3') }}" alt=""></div>
    <div class="fu-cta__veil"></div>
    <div class="fu-cta__inner" style="grid-template-columns:1fr">
        <div data-reveal>
<h2 class="fu-cta__title">{{ __('general.cta_next_story') }}</h2>
            <button type="button" class="ck-btn ck-btn--ember ck-btn--magnetic" data-bs-toggle="modal" data-bs-target="#downloadappModal">{{ __('general.download_app') }}</button>
        </div>
    </div>
</section>
@endsection
