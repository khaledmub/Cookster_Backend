@extends('frontend.layouts.app')

@section('meta_title', $data['page']->meta_title)
@section('meta_description', $data['page']->meta_description)
@section('meta_keywords', $data['page']->meta_keywords)

@section('content')
@php
$settings = \App\Helpers\AppHelper::get_site_settings();
$pageImage = \App\Helpers\AppHelper::cmsMediaUrl('pages', $data['page']->image ?? null);
$visual = $pageImage ?: asset('assets/frontend/images/redesign/contact.jpg');
@endphp

<section id="contactus" class="ct-split contact_us">
    <div class="ct-split__visual">
        <img src="{{ $visual }}" alt="">
        <div class="ct-split__visual-copy">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb ck-breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">{{ __('general.home') }}</a></li>
                    <li class="breadcrumb-item active">{{ $data['page']->title }}</li>
                </ol>
            </nav>
<h1 data-reveal>{{ __('general.contact_hero') }}</h1>
            <p data-reveal style="color:rgba(255,255,255,.75);max-width:28rem">{{ __('general.contact_hero_lead') }}</p>

            <div class="contact_detail mt-4">
                @if(!empty($settings->phone))
                <a href="tel:{{ $settings->phone }}" class="ct-detail" style="color:#fff;border-color:rgba(255,255,255,.15)">
                    <span class="call_icon"><i class="fa-light fa-phone"></i></span>
                    <span class="call_btn_detail"><h5 class="mb-0">{{ $settings->phone }}</h5></span>
                </a>
                @endif
                @if(!empty($settings->email))
                <a href="mailto:{{ $settings->email }}" class="ct-detail" style="color:#fff;border-color:rgba(255,255,255,.15)">
                    <span class="call_icon"><i class="fa-light fa-envelope"></i></span>
                    <span class="call_btn_detail"><h5 class="mb-0">{{ $settings->email }}</h5></span>
                </a>
                @endif
                @if(!empty($settings->address))
                <div class="ct-detail" style="color:#fff;border-color:rgba(255,255,255,.15)">
                    <span class="call_icon"><i class="fa-light fa-location-dot"></i></span>
                    <span class="call_btn_detail"><h5 class="mb-0">{{ $settings->address }}</h5></span>
                </div>
                @endif
            </div>

            <div class="mt-4">
<div class="ct-social f_socail_icons">
                    @if(!empty($settings?->facebook))<a target="_blank" href="{{ $settings->facebook }}"><img src="{{ asset('assets/frontend/images/facebook.png') }}" alt=""></a>@endif
                    @if(!empty($settings?->instagram))<a target="_blank" href="{{ $settings->instagram }}"><img src="{{ asset('assets/frontend/images/instagram.png') }}" alt=""></a>@endif
                    @if(!empty($settings?->twitter))<a target="_blank" href="{{ $settings->twitter }}"><img src="{{ asset('assets/frontend/images/twitter.png') }}" alt=""></a>@endif
                    @if(!empty($settings?->tiktok))<a target="_blank" href="{{ $settings->tiktok }}"><img src="{{ asset('assets/frontend/images/tiktok.png') }}" alt=""></a>@endif
                </div>
            </div>
        </div>
    </div>

    <div class="ct-split__form contact_box">
        <h2 class="ck-display mb-2" style="font-size:clamp(1.8rem,3vw,2.4rem);color:var(--ck-espresso)">{{ __('general.text_17') }}</h2>
        <p class="ck-lead mb-4">{{ __('general.text_18') }}</p>
        <form id="contactForm" class="ck-contact__form">
            <div class="mb-3">
                <label for="contact_name" class="form-label">{{ __('general.name') }}</label>
                <input type="text" name="name" class="form-control" id="contact_name">
            </div>
            <div class="row g-3">
                <div class="col-sm-6">
                    <label for="contact_email" class="form-label">{{ __('general.email') }}</label>
                    <input type="text" name="email" class="form-control" id="contact_email">
                </div>
                <div class="col-sm-6">
                    <label for="contact_phone" class="form-label">{{ __('general.phone') }}</label>
                    <input type="text" name="phone" class="form-control" id="contact_phone">
                </div>
            </div>
            <div class="mb-3 mt-3">
                <label for="contact_message" class="form-label">{{ __('general.message') }}</label>
                <textarea name="message" class="form-control" id="contact_message" rows="5"></textarea>
            </div>
            <div class="text-end">
                <button id="contact_btn_submit" type="button" class="ck-btn ck-btn--ember btn-primary ck-btn--magnetic">{{ __('general.submit') }}</button>
            </div>
        </form>
    </div>
</section>
@endsection
