@php
$settings = \App\Helpers\AppHelper::get_site_settings();
$app_store_link = $settings?->app_store_link ?? '#';
$play_store_link = $settings?->play_store_link ?? '#';
$works = \App\Helpers\AppHelper::get_works();
$isHome = request()->is('/') || request()->is('home');
$locale = app()->getLocale();
$transparentHeader = $isHome
    || request()->is('about_us')
    || request()->is('blog')
    || request()->is('blog/*')
    || request()->is('*/blog/*')
    || request()->is('contact_us')
    || request()->is('delete-account')
    || request()->is('delete_account');
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @if($locale === 'ar')
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/bootstrap.rtl.min.css') }}">
    @else
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/bootstrap.min.css') }}">
    @endif
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/swiper-bundle.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/main.css') }}?v={{ filemtime(public_path('assets/frontend/css/main.css')) }}">
    @if($locale === 'ar')
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/rtl.css') }}?v={{ filemtime(public_path('assets/frontend/css/rtl.css')) }}">
    @else
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/ltr.css') }}?v={{ filemtime(public_path('assets/frontend/css/ltr.css')) }}">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,500&family=IBM+Plex+Sans+Arabic:wght@300;400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ asset('assets/frontend/images/favicon.ico') }}">

    <title>@yield('meta_title', 'Cookster')</title>
    <meta name="description" content="@yield('meta_description', 'Cookster')">
    <meta name="keywords" content="@yield('meta_keywords', 'Cookster')">
    <meta name="robots" content="@yield('meta_robots', 'index, follow')">
    <link rel="canonical" href="{{ url()->current() }}">
    @stack('head')
</head>
<body class="{{ $isHome ? 'page-home' : 'page-inner' }} @yield('body_class')" dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}">
    <div class="ck-page-transition" aria-hidden="true"><span></span><span></span></div>
    <div class="lg-progress" id="ckReadProgress" hidden></div>

    <input type="hidden" id="baseurl" value="{{ rtrim(config('app.url'), '/') }}/">
    <input type="hidden" id="language" value="{{ $locale }}">
    <input type="hidden" id="pageName" value="{{ Route::currentRouteName() }}">
    <input type="hidden" id="success_translated_text" value="{{ __('general.success') }}">
    <input type="hidden" id="error_translated_text" value="{{ __('general.error') }}">
    <input type="hidden" id="ok_translated_text" value="{{ __('general.ok') }}">
    <input type="hidden" id="please_fill_all_the_fields_translated_text" value="{{ __('general.please_fill_all_the_fields') }}">

    <a id="back_to_top_btn" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ __('general.text_16') }}"></a>

    <div class="modal fade" id="downloadappModal" tabindex="-1" aria-labelledby="downloadappModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="qr_popup">
                        <div class="logo"><img src="{{ asset('assets/frontend/images/logo_icon_y.svg') }}" alt=""></div>
                        <h3>{{ __('general.text_8') }}</h3>
                        <div class="row g-4">
                            <div class="col-sm-6">
                                <div class="qr">
                                    <h6 class="mb-4">{{ __('general.text_9') }}</h6>
                                    <img src="{{ asset('assets/frontend/images/app_store_qr.svg') }}" alt="">
                                </div>
                                <div class="storebtns mt-4 justify-content-center">
                                    <a target="_blank" href="{{ $app_store_link }}"><img src="{{ asset('assets/frontend/images/appstore_btn.png') }}" alt="App Store"></a>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="qr">
                                    <h6 class="mb-4">{{ __('general.text_10') }}</h6>
                                    <img src="{{ asset('assets/frontend/images/play_store_qr.svg') }}" alt="">
                                </div>
                                <div class="storebtns mt-4 justify-content-center">
                                    <a target="_blank" href="{{ $play_store_link }}"><img src="{{ asset('assets/frontend/images/playstore_btn.png') }}" alt="Google Play"></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <header class="ck-header {{ $transparentHeader ? 'is-transparent' : '' }}">
        <div class="ck-header__bar">
            <a class="ck-header__logo" href="{{ url('/') }}">
                <img src="{{ asset('assets/frontend/images/logo.svg') }}" alt="Cookster">
            </a>
            <nav class="ck-header__nav" aria-label="Primary">
                <ul class="ck-header__list">
                    <li><a class="ck-header__link {{ $isHome ? 'is-active' : '' }}" href="{{ url('/') }}">{{ __('general.home') }}</a></li>
                    <li><a class="ck-header__link {{ request()->is('about_us') ? 'is-active' : '' }}" href="{{ url('/about_us') }}">{{ __('general.about_us') }}</a></li>
                    <li><a class="ck-header__link {{ request()->is('blog') || request()->is('blog/*') ? 'is-active' : '' }}" href="{{ url('/blog') }}">{{ __('general.blog') }}</a></li>
                    <li><a class="ck-header__link {{ request()->is('contact_us') ? 'is-active' : '' }}" href="{{ url('/contact_us') }}">{{ __('general.contact_us') }}</a></li>
                </ul>
            </nav>
            <div class="ck-header__actions">
                @if($locale === 'ar')
                <a href="{{ url('change/lang?lang=en') }}" class="ck-header__lang lang_btn"><img src="{{ asset('assets/frontend/images/english_flag.png') }}" alt="">{{ __('general.english') }}</a>
                @else
                <a href="{{ url('change/lang?lang=ar') }}" class="ck-header__lang lang_btn"><img src="{{ asset('assets/frontend/images/saudi_flag.png') }}" alt="">{{ __('general.arabic') }}</a>
                @endif
                <button type="button" class="ck-btn ck-btn--ember ck-header__cta ck-btn--magnetic" data-bs-toggle="modal" data-bs-target="#downloadappModal">{{ __('general.download_app') }}</button>
                <button type="button" class="ck-header__toggle" id="ckNavToggle" aria-expanded="false" aria-controls="ckMobileNav">
                    <span></span><span></span><span></span>
                </button>
            </div>
        </div>
    </header>

    <div class="ck-mobile-nav" id="ckMobileNav" aria-hidden="true">
        <button type="button" class="ck-btn ck-btn--ghost" id="ckNavClose" style="align-self:flex-end;color:#fff;border-color:rgba(255,255,255,.3)">×</button>
        <a href="{{ url('/') }}" class="{{ $isHome ? 'is-active' : '' }}">{{ __('general.home') }}</a>
        <a href="{{ url('/about_us') }}">{{ __('general.about_us') }}</a>
        <a href="{{ url('/blog') }}">{{ __('general.blog') }}</a>
        <a href="{{ url('/contact_us') }}">{{ __('general.contact_us') }}</a>
        <div class="mt-4">
            <button type="button" class="ck-btn ck-btn--ember" data-bs-toggle="modal" data-bs-target="#downloadappModal">{{ __('general.download_app') }}</button>
        </div>
    </div>

    <main class="ck-main">
        @yield('content')
    </main>

    @if($isHome)
    <section class="ck-how" id="how_works">
        <div class="ck-how__intro">
            <div>
<h2 class="ck-how__title">{{ __('general.text_12') }}</h2>
                <p class="ck-lead mb-0">{{ __('general.text_13') }}</p>
            </div>
            <div class="storebtns">
                <a target="_blank" href="{{ $app_store_link }}"><img src="{{ asset('assets/frontend/images/appstore_btn.png') }}" alt=""></a>
                <a target="_blank" href="{{ $play_store_link }}"><img src="{{ asset('assets/frontend/images/playstore_btn.png') }}" alt=""></a>
            </div>
        </div>
        <div class="ck-how__grid">
            @foreach($works as $work)
            <article class="ck-how__step" data-reveal>
                <div class="ck-how__step-num">{{ $work->number }}</div>
                <h3 class="ck-how__step-title">{{ $work->title }}</h3>
                <div class="ck-how__step-body">{!! $work->description !!}</div>
            </article>
            @endforeach
        </div>
    </section>
    @endif

    <footer class="ck-footer footer">
        <div class="ck-footer__inner">
            <div class="ck-footer__top title">
                <div class="ck-footer__brand title_left">
                    <div class="footer_logo">
                        <a href="{{ url('/') }}"><img src="{{ asset('assets/frontend/images/logo_icon.png') }}" alt="Cookster"></a>
                    </div>
                    <h6>{{ __('general.text_14') }}</h6>
                </div>
                <div class="storebtns title_right">
                    <a target="_blank" href="{{ $app_store_link }}"><img src="{{ asset('assets/frontend/images/appstore_btn.png') }}" alt=""></a>
                    <a target="_blank" href="{{ $play_store_link }}"><img src="{{ asset('assets/frontend/images/playstore_btn.png') }}" alt=""></a>
                </div>
            </div>
            <div class="footer_body">
                <div class="row g-4">
                    <div class="col-6 col-lg-3">
                        <h4>{{ __('general.text_15') }}</h4>
                        <ul>
                            <li><a href="{{ url('/') }}">{{ __('general.home') }}</a></li>
                            <li><a href="{{ url('/about_us') }}">{{ __('general.about_us') }}</a></li>
                            <li><a href="{{ url('/blog') }}">{{ __('general.blog') }}</a></li>
                        </ul>
                    </div>
                    <div class="col-6 col-lg-3">
                        <h4>{{ __('general.registration') }}</h4>
                        <ul>
                            <li><a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#downloadappModal">{{ __('general.text_2') }}</a></li>
                            <li><a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#downloadappModal">{{ __('general.text_4') }}</a></li>
                            <li><a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#downloadappModal">{{ __('general.text_19') }}</a></li>
                        </ul>
                    </div>
                    <div class="col-6 col-lg-3">
                        <h4>{{ __('general.support') }}</h4>
                        <ul>
                            <li><a href="{{ url('/terms_of_use') }}">{{ __('general.terms_of_use') }}</a></li>
                            <li><a href="{{ url('/contact_us') }}">{{ __('general.contact_us') }}</a></li>
                            <li><a href="{{ url('/privacy_policy') }}">{{ __('general.privacy_policy') }}</a></li>
                            <li><a href="{{ url('/delete-account') }}">{{ __('general.delete_account') }}</a></li>
                        </ul>
                    </div>
                    <div class="col-6 col-lg-3">
                        <h4>{{ __('general.social_links') }}</h4>
                        <div class="f_socail_icons">
                            @if(!empty($settings?->facebook))<a target="_blank" href="{{ $settings->facebook }}"><img src="{{ asset('assets/frontend/images/facebook.png') }}" alt=""></a>@endif
                            @if(!empty($settings?->twitter))<a target="_blank" href="{{ $settings->twitter }}"><img src="{{ asset('assets/frontend/images/twitter.png') }}" alt=""></a>@endif
                            @if(!empty($settings?->instagram))<a target="_blank" href="{{ $settings->instagram }}"><img src="{{ asset('assets/frontend/images/instagram.png') }}" alt=""></a>@endif
                            @if(!empty($settings?->linkedin))<a target="_blank" href="{{ $settings->linkedin }}"><img src="{{ asset('assets/frontend/images/linkedin.png') }}" alt=""></a>@endif
                            @if(!empty($settings?->tiktok))<a target="_blank" href="{{ $settings->tiktok }}"><img src="{{ asset('assets/frontend/images/tiktok.png') }}" alt=""></a>@endif
                            @if(!empty($settings?->snapchat))<a target="_blank" href="{{ $settings->snapchat }}"><img src="{{ asset('assets/frontend/images/snapchat.png') }}" alt=""></a>@endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="ck-footer__bottom footer_bottom">
            <div class="ck-footer__inner">
                <div class="row">
                    <div class="col-md-6"><p class="mb-md-0">© {{ date('Y') }}. {{ __('general.all_rights_reserved') }}</p></div>
                    <div class="col-md-6 text-md-end">
                        <p class="mb-0 ck-footer__powered">
                            {{ __('general.powered_by') }}
                            <a class="ck-footer__powered-link" target="_blank" rel="noopener noreferrer" href="https://mubreq.com" aria-label="Mubreq">
                                <img class="ck-footer__powered-logo" src="{{ asset('assets/frontend/images/mubreq-logo.png') }}" alt="مبرق">
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="{{ asset('assets/frontend/js/jquery-3.6.3.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/sweetalert.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/sharer.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/lenis@1.1.13/dist/lenis.min.js"></script>
    <script src="{{ asset('assets/frontend/js/motion.js') }}?v={{ filemtime(public_path('assets/frontend/js/motion.js')) }}"></script>
    <script src="{{ asset('assets/frontend/js/custom.js') }}?v={{ filemtime(public_path('assets/frontend/js/custom.js')) }}"></script>
    @stack('scripts')
</body>
</html>
