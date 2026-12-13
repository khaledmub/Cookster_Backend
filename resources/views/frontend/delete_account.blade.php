@extends('frontend.layouts.app')

@section('meta_title', __('general.delete_account'))
@section('meta_description', __('general.delete_account_meta'))
@section('meta_keywords', 'Cookster, delete account, account deletion')

@section('content')
<section class="dh-hero">
    <div class="dh-hero__inner">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb ck-breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">{{ __('general.home') }}</a></li>
                <li class="breadcrumb-item active">{{ __('general.delete_account') }}</li>
            </ol>
        </nav>
<h1 data-reveal>{{ __('general.manage_account') }}</h1>
        <p class="ck-lead" style="color:rgba(255,255,255,.72)" data-reveal>{{ __('general.delete_help_lead') }}</p>
    </div>
</section>

<section class="content_main_body" style="padding-bottom:4rem">
    <div class="dh-steps">
        <p class="ck-lead">{{ __('general.delete_account_intro') }}</p>

        <h2 class="mt-4 mb-3" style="font-family:var(--ck-font-d);color:var(--ck-espresso)">{{ __('general.delete_account_in_app_title') }}</h2>
        <div class="dh-step" data-reveal>
            <div class="dh-step__num">01</div>
            <div><h3 style="font-family:var(--ck-font-d);font-size:1.35rem">{{ __('general.step_label') }} 1</h3><p class="mb-0">{{ __('general.delete_account_step_1') }}</p></div>
        </div>
        <div class="dh-step" data-reveal>
            <div class="dh-step__num">02</div>
            <div><h3 style="font-family:var(--ck-font-d);font-size:1.35rem">{{ __('general.step_label') }} 2</h3><p class="mb-0">{{ __('general.delete_account_step_2') }}</p></div>
        </div>
        <div class="dh-step" data-reveal>
            <div class="dh-step__num">03</div>
            <div><h3 style="font-family:var(--ck-font-d);font-size:1.35rem">{{ __('general.step_label') }} 3</h3><p class="mb-0">{{ __('general.delete_account_step_3') }}</p></div>
        </div>
        <div class="dh-step" data-reveal>
            <div class="dh-step__num">04</div>
            <div><h3 style="font-family:var(--ck-font-d);font-size:1.35rem">{{ __('general.step_label') }} 4</h3><p class="mb-0">{{ __('general.delete_account_step_4') }}</p></div>
        </div>
    </div>

    <div class="dh-panel" data-reveal>
        <h2 style="font-family:var(--ck-font-d);font-size:1.6rem;color:var(--ck-espresso)">{{ __('general.delete_account_email_title') }}</h2>
        <p>
            {{ __('general.delete_account_email_body') }}
            @if(!empty($settings?->email))
            <a href="mailto:{{ $settings->email }}?subject={{ rawurlencode(__('general.delete_account_email_subject')) }}">{{ $settings->email }}</a>
            @endif
        </p>
        <p>{{ __('general.delete_account_email_include') }}</p>
        <ul>
            <li>{{ __('general.delete_account_email_item_1') }}</li>
            <li>{{ __('general.delete_account_email_item_2') }}</li>
            <li>{{ __('general.delete_account_email_item_3') }}</li>
        </ul>
    </div>

    <div class="dh-panel dh-panel--warn" data-reveal>
        <h2 style="font-family:var(--ck-font-d);font-size:1.6rem;color:var(--ck-espresso)">{{ __('general.delete_account_what_title') }}</h2>
        <p class="mb-0">{{ __('general.delete_account_what_body') }}</p>
    </div>

    <div class="dh-panel" data-reveal>
        <h2 style="font-family:var(--ck-font-d);font-size:1.6rem;color:var(--ck-espresso)">{{ __('general.need_help') }}</h2>
        <p class="mb-3">{{ __('general.contact_hero_lead') }}</p>
        <a href="{{ url('/contact_us') }}" class="ck-btn ck-btn--ink">{{ __('general.contact_us') }}</a>
    </div>
</section>
@endsection
