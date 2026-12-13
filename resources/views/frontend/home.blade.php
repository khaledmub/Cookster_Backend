@extends('frontend.layouts.app')

@section('meta_title', $data['page']->meta_title ?? 'Cookster')
@section('meta_description', $data['page']->meta_description ?? 'Welcome to Cookster')
@section('meta_keywords', $data['page']->meta_keywords ?? 'food, recipes')

@section('content')
@php
$settings = \App\Helpers\AppHelper::get_site_settings();
$about = $data['about'] ?? null;
$aboutImage = $about ? \App\Helpers\AppHelper::cmsMediaUrl('pages', $about->image ?? null) : null;
$img = fn ($name) => asset('assets/frontend/images/redesign/'.$name.'.jpg');
$banner = $data['banners']->first() ?? null;
$works = \App\Helpers\AppHelper::get_works();
$journeyImgs = ['kitchen', 'cook', 'phonebg', 'share'];
@endphp

{{-- 1. Food Universe --}}
<section class="fu-hero" id="food-universe">
    <div class="fu-hero__stage">
        <div class="fu-hero__shot fu-hero__shot--main" data-parallax="-40">
            <img src="{{ $img('hero1') }}" alt="">
        </div>
        <div class="fu-hero__veil"></div>
        {{-- Decorative icons: inline-end side (left in RTL, right in LTR) --}}
        <ul class="fu-hero__icons" aria-hidden="true">
            <li class="fu-hero__icon fu-hero__icon--a" data-tip="{{ __('general.hero_icon_cook') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20h6M7 20V9"/><path d="M14 20h6"/><path d="M17 20V4l3 2"/><path d="M14 8h6"/></svg>
            </li>
            <li class="fu-hero__icon fu-hero__icon--b" data-tip="{{ __('general.hero_icon_stove') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="8" width="18" height="12" rx="2"/><circle cx="8" cy="14" r="1.5"/><circle cx="16" cy="14" r="1.5"/><path d="M8 5c0-1 .8-2 2-2s2 1 2 2"/><path d="M14 5c0-1 .8-2 2-2s2 1 2 2"/></svg>
            </li>
            <li class="fu-hero__icon fu-hero__icon--c" data-tip="{{ __('general.hero_icon_bowl') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M4 11h16a8 8 0 0 1-16 0Z"/><path d="M12 3v3"/><path d="M8 5.5c1 .8 2 .8 3 0"/><path d="M13 5.5c1 .8 2 .8 3 0"/></svg>
            </li>
            <li class="fu-hero__icon fu-hero__icon--d" data-tip="{{ __('general.hero_icon_blend') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M8 4h8l1 5H7L8 4Z"/><path d="M7 9h10v7a4 4 0 0 1-4 4h-2a4 4 0 0 1-4-4V9Z"/><path d="M9 13h6"/></svg>
            </li>
            <li class="fu-hero__icon fu-hero__icon--e" data-tip="{{ __('general.hero_icon_drink') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8h12l-1.2 10.2A2 2 0 0 1 14.8 20H9.2a2 2 0 0 1-2-1.8L6 8Z"/><path d="M6 8c2-2 4-3 6-1"/><path d="M15 4c1.2 1 2 2.2 1.5 3.5"/></svg>
            </li>
            <li class="fu-hero__icon fu-hero__icon--f" data-tip="{{ __('general.hero_icon_spice') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3c2 3 5 5 5 9a5 5 0 0 1-10 0c0-4 3-6 5-9Z"/><path d="M10 14c.5 1 1.5 2 2 3"/></svg>
            </li>
        </ul>
    </div>
    <div class="fu-hero__content">
        <div class="fu-hero__copy">
            {{-- Two balanced lines via .line blocks (works RTL + LTR) --}}
            <h1 class="fu-hero__title">
                <span class="line">{{ __('general.hero_manifesto_l1') }}</span>
                <span class="line">{{ __('general.hero_manifesto_l2') }}</span>
            </h1>
            <p class="fu-hero__sub">{{ $banner->sub_title ?? __('general.hero_sub') }}</p>
            <div class="fu-hero__actions">
                <a href="#discover" class="ck-btn ck-btn--ember ck-btn--magnetic">{{ __('general.explore_cookster') }}</a>
                <button type="button" class="ck-btn ck-btn--ghost ck-btn--magnetic" data-bs-toggle="modal" data-bs-target="#downloadappModal">{{ __('general.download_app') }}</button>
                <div class="storebtns">
                    <a target="_blank" href="{{ $settings->app_store_link }}"><img src="{{ asset('assets/frontend/images/appstore_btn.png') }}" alt=""></a>
                    <a target="_blank" href="{{ $settings->play_store_link }}"><img src="{{ asset('assets/frontend/images/playstore_btn.png') }}" alt=""></a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 2. Discover the Taste --}}
@php
    $discoverSlides = ['vert1','phonebg','vert2','vert3','vert4','grid1','grid2','grid3','grid4','grid5','grid6','kitchen','restaurant','cook'];
    $discoverTitle = __('general.discover_taste');
    $discoverAccent = __('general.discover_taste_accent');
    if ($discoverAccent !== '' && str_contains($discoverTitle, $discoverAccent)) {
        $discoverTitleHtml = e(str_replace($discoverAccent, '%%ACCENT%%', $discoverTitle));
        $discoverTitleHtml = str_replace('%%ACCENT%%', '<span class="fu-discover__accent">'.e($discoverAccent).'</span>', $discoverTitleHtml);
    } else {
        $discoverTitleHtml = e($discoverTitle);
    }
@endphp
<section class="fu-discover" id="discover" data-discover-section>
    <div class="fu-discover__layout">
        {{-- Text column (inline-start → right in RTL, left in LTR) --}}
        <div class="fu-discover__copy" data-discover-reveal="copy">
            <h2 class="fu-discover__title">{!! $discoverTitleHtml !!}</h2>
            <p class="fu-discover__lead">{{ __('general.discover_taste_lead') }}</p>
            <div class="fu-discover__cta">
                <button type="button" class="fu-discover__btn" data-bs-toggle="modal" data-bs-target="#downloadappModal">
                    <span>{{ __('general.download_app') }}</span>
                    <i class="fa-solid fa-arrow-down" aria-hidden="true"></i>
                </button>
                <div class="fu-discover__stores storebtns">
                    <a target="_blank" href="{{ $settings->app_store_link }}" aria-label="App Store">
                        <img src="{{ asset('assets/frontend/images/appstore_btn.png') }}" alt="App Store">
                    </a>
                    <a target="_blank" href="{{ $settings->play_store_link }}" aria-label="Google Play">
                        <img src="{{ asset('assets/frontend/images/playstore_btn.png') }}" alt="Google Play">
                    </a>
                </div>
            </div>
        </div>

        {{-- Phone column (inline-end → left in RTL, right in LTR) --}}
        <div class="fu-discover__stage" data-discover-reveal="device">
            <div class="fu-discover__blob" aria-hidden="true"></div>

            <aside class="fu-discover__float fu-discover__float--likes" data-discover-float>
                <i class="fa-solid fa-heart" aria-hidden="true"></i>
                <span>{{ __('general.discover_badge_likes') }}</span>
            </aside>
            <aside class="fu-discover__float fu-discover__float--kitchen" data-discover-float>
                <i class="fa-solid fa-utensils" aria-hidden="true"></i>
                <span>{{ __('general.discover_badge_kitchen') }}</span>
            </aside>

            <div class="fu-device" aria-hidden="false">
                <span class="fu-device__btn fu-device__btn--silent" aria-hidden="true"></span>
                <span class="fu-device__btn fu-device__btn--volup" aria-hidden="true"></span>
                <span class="fu-device__btn fu-device__btn--voldown" aria-hidden="true"></span>
                <span class="fu-device__btn fu-device__btn--power" aria-hidden="true"></span>
                <div class="fu-device__bezel">
                    <div class="fu-device__island" aria-hidden="true">
                        <span class="fu-device__cam"></span>
                        <span class="fu-device__speaker"></span>
                    </div>

                    <div class="fu-discover-slider" data-discover-slider role="region" aria-roledescription="carousel" aria-label="{{ __('general.discover_slider_label') }}">
                        <div class="fu-discover-slider__track" data-discover-track aria-live="polite">
                            @foreach($discoverSlides as $i => $slide)
                            <figure class="fu-discover-slider__slide{{ $i === 0 ? ' is-active' : '' }}" data-discover-slide @if($i !== 0) aria-hidden="true" @endif>
                                <img src="{{ $img($slide) }}" alt="" loading="{{ $i === 0 ? 'eager' : 'lazy' }}">
                            </figure>
                            @endforeach
                        </div>
                        <nav class="fu-discover-dots" data-discover-dots aria-label="{{ __('general.discover_slider_label') }}"></nav>
                    </div>

                    <div class="fu-device__ui" aria-hidden="true">
                        <span><i class="fa-solid fa-heart"></i></span>
                        <span><i class="fa-solid fa-comment"></i></span>
                        <span><i class="fa-solid fa-share"></i></span>
                    </div>
                    <div class="fu-device__home" aria-hidden="true"></div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 3. Three Worlds --}}
<section class="fu-worlds" id="worlds">
    <div class="fu-worlds__head">
<h2 class="fu-worlds__title" data-reveal>{{ __('general.three_worlds') }}</h2>
        <p class="ck-lead" style="color:rgba(255,255,255,.65)" data-reveal>{{ __('general.three_worlds_lead') }}</p>
    </div>

    <article class="fu-world">
        <div class="fu-world__media"><img src="{{ $img('personal') }}" alt=""></div>
        <div class="fu-world__body" data-reveal>
            <div class="fu-world__tag">{{ __('general.world_personal_tag') }}</div>
            <h3>{{ __('general.text_2') }}</h3>
            <p>{{ __('general.text_3') }}</p>
            <a href="javascript:void(0)" class="ck-btn ck-btn--ember" data-bs-toggle="modal" data-bs-target="#downloadappModal">{{ __('general.text_2') }}</a>
        </div>
    </article>

    <article class="fu-world">
        <div class="fu-world__media"><img src="{{ $img('business') }}" alt=""></div>
        <div class="fu-world__body" data-reveal>
            <div class="fu-world__tag">{{ __('general.world_business_tag') }}</div>
            <h3>{{ __('general.text_4') }}</h3>
            <p>{{ __('general.text_5') }}</p>
            <a href="javascript:void(0)" class="ck-btn ck-btn--ember" data-bs-toggle="modal" data-bs-target="#downloadappModal">{{ __('general.text_4') }}</a>
        </div>
    </article>

    <article class="fu-world">
        <div class="fu-world__media"><img src="{{ $img('sponsored') }}" alt=""></div>
        <div class="fu-world__body" data-reveal>
            <div class="fu-world__tag">{{ __('general.world_sponsored_tag') }}</div>
            <h3>{{ __('general.text_19') }}</h3>
            <p>{{ __('general.text_20') }}</p>
            <a href="javascript:void(0)" class="ck-btn ck-btn--ember" data-bs-toggle="modal" data-bs-target="#downloadappModal">{{ __('general.text_19') }}</a>
        </div>
    </article>
</section>

{{-- 4. Kitchen to Screen (uses real works) --}}
<section class="fu-journey" id="journey">
    <div class="fu-journey__head">
<h2 class="fu-journey__title" data-reveal>{{ __('general.kitchen_to_screen') }}</h2>
        <p class="ck-lead" data-reveal>{{ __('general.kitchen_to_screen_lead') }}</p>
    </div>
    <div class="fu-journey__carousel">
        <button type="button" class="fu-journey__nav fu-journey__nav--prev" data-journey-prev aria-label="{{ __('general.journey_prev') }}">
            <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
        </button>
        <div class="fu-journey__pin" data-journey-scroller data-lenis-prevent tabindex="0" role="region" aria-label="{{ __('general.kitchen_to_screen') }}">
            <div class="fu-journey__track" id="ckJourneyTrack">
                @foreach($works as $index => $work)
                <article class="fu-journey__card">
                    <img src="{{ $img($journeyImgs[$index % count($journeyImgs)]) }}" alt="">
                    <div class="fu-journey__card-body">
                        <div class="fu-journey__num">{{ $work->number }}</div>
                        <h3>{{ $work->title }}</h3>
                        <div>{!! $work->description !!}</div>
                    </div>
                </article>
                @endforeach
            </div>
        </div>
        <button type="button" class="fu-journey__nav fu-journey__nav--next" data-journey-next aria-label="{{ __('general.journey_next') }}">
            <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
        </button>
    </div>
</section>

{{-- 5. Food Has No Borders --}}
<section class="fu-borders" id="borders">
    <div class="fu-borders__head">
<h2 class="fu-borders__title" data-reveal>{{ __('general.food_no_borders') }}</h2>
        <p class="ck-lead" style="color:rgba(255,255,255,.65)" data-reveal>{{ __('general.food_no_borders_lead') }}</p>
    </div>
    <div class="fu-mosaic">
        @foreach(['grid1','grid2','grid3','grid4','grid5','grid6'] as $g)
        <div class="fu-mosaic__item" data-reveal="clip"><img src="{{ $img($g) }}" alt=""></div>
        @endforeach
    </div>
</section>

{{-- 6. Community --}}
<section class="fu-people" id="people">
    <div class="fu-people__head">
<h2 class="fu-people__title" data-reveal>{{ __('general.people_behind') }}</h2>
        <p class="ck-lead" data-reveal>{{ __('general.people_behind_lead') }}</p>
    </div>
    <div class="fu-people__grid">
        <div class="fu-people__card" data-reveal><img src="{{ $img('community1') }}" alt=""><span>{{ __('general.world_personal_tag') }}</span></div>
        <div class="fu-people__card" data-reveal><img src="{{ $img('cook') }}" alt=""><span>{{ __('general.text_6') }}</span></div>
        <div class="fu-people__card" data-reveal><img src="{{ $img('restaurant') }}" alt=""><span>{{ __('general.world_business_tag') }}</span></div>
    </div>
    @if($about)
    <div class="container mt-5 pt-4" data-reveal>
        <div class="row align-items-center g-4">
            @if($aboutImage)
            <div class="col-lg-5"><img src="{{ $aboutImage }}" alt="{{ $about->title }}" style="border-radius:22px;width:100%;aspect-ratio:4/5;object-fit:cover"></div>
            @endif
            <div class="col-lg-7">
@if(!empty($about->sub_title))<h3 class="ck-display" style="font-size:clamp(1.8rem,3vw,2.6rem);color:var(--ck-espresso)">{{ $about->sub_title }}</h3>@endif
                @if(!empty($about->short_description))
                <p class="ck-lead">{{ $about->short_description }}</p>
                @endif
                <a href="{{ url('/about_us') }}" class="ck-btn ck-btn--ink">{{ __('general.read_more') }}</a>
            </div>
        </div>
    </div>
    @endif
</section>

{{-- 7. CTA --}}
<section class="fu-cta" id="download">
    <div class="fu-cta__bg"><img src="{{ $img('hero2') }}" alt=""></div>
    <div class="fu-cta__veil"></div>
    <div class="fu-cta__inner">
        <div data-reveal>
<h2 class="fu-cta__title">{{ __('general.cta_next_story') }}</h2>
            <p class="ck-lead" style="color:rgba(255,255,255,.72)">{{ __('general.cta_next_story_lead') }}</p>
            <div class="storebtns mt-4">
                <a target="_blank" href="{{ $settings->app_store_link }}"><img src="{{ asset('assets/frontend/images/appstore_btn.png') }}" alt=""></a>
                <a target="_blank" href="{{ $settings->play_store_link }}"><img src="{{ asset('assets/frontend/images/playstore_btn.png') }}" alt=""></a>
            </div>
            <button type="button" class="ck-btn ck-btn--ember mt-3 ck-btn--magnetic" data-bs-toggle="modal" data-bs-target="#downloadappModal">{{ __('general.text_8') }}</button>
        </div>
        <div class="fu-cta__mock" data-reveal="scale">
            <img src="{{ asset('assets/frontend/images/mobapp_mockup.png') }}" alt="Cookster app">
        </div>
    </div>
</section>
@endsection
