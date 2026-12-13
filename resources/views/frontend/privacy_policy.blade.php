@extends('frontend.layouts.app')

@section('meta_title', $data['page']->meta_title)
@section('meta_description', $data['page']->meta_description)
@section('meta_keywords', $data['page']->meta_keywords)

@section('content')
@php $pageImage = \App\Helpers\AppHelper::cmsMediaUrl('pages', $data['page']->image ?? null); @endphp

<section class="lg-hero">
    <div class="lg-hero__inner">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb ck-breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">{{ __('general.home') }}</a></li>
                <li class="breadcrumb-item active">{{ $data['page']->title }}</li>
            </ol>
        </nav>
<h1>{{ $data['page']->title }}</h1>
    </div>
</section>

<section class="ck-legal content_main_body">
    <div class="lg-layout lg-layout--solo" id="ckLegalLayout">
        {{-- Article first so the 1fr column always holds the text (RTL + LTR) --}}
        <article class="lg-body ck-legal__body ck-prose">
            {!! \App\Helpers\AppHelper::rewriteCmsHtml($data['page']->description) !!}
        </article>
        <nav class="lg-toc ck-legal__toc" id="ckLegalToc" hidden aria-label="{{ __('general.legal_on_this_page') }}">
            <h4>{{ __('general.legal_on_this_page') }}</h4>
        </nav>
    </div>
</section>
@endsection

@push('scripts')
<script>document.getElementById('ckReadProgress')?.removeAttribute('hidden');</script>
@endpush
