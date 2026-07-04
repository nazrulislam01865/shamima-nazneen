<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $siteSettings->seo_title ?: $siteSettings->site_name)</title>
    <meta name="description" content="@yield('meta_description', $siteSettings->seo_description)">
    @if($siteSettings->favicon_url)
        <link rel="icon" href="{{ $siteSettings->favicon_url }}">
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @php
        $pageCssFile = 'assets/css/'.trim($__env->yieldContent('page_css', 'home')).'.css';
        $pageCssVersion = is_file(public_path($pageCssFile)) ? filemtime(public_path($pageCssFile)) : time();
        $overrideCssVersion = is_file(public_path('assets/css/site-overrides.css')) ? filemtime(public_path('assets/css/site-overrides.css')) : time();
        $siteJsVersion = is_file(public_path('assets/js/site.js')) ? filemtime(public_path('assets/js/site.js')) : time();
    @endphp
    <link rel="stylesheet" href="{{ asset($pageCssFile) }}?v={{ $pageCssVersion }}">
    <link rel="stylesheet" href="{{ asset('assets/css/site-overrides.css') }}?v={{ $overrideCssVersion }}">
    @stack('styles')
</head>
<body data-image-fallback-text="{{ $siteSettings->image_fallback_text ?: 'Image is not available.' }}">
    <div class="page-transition-loader" id="pageTransitionLoader" aria-hidden="true">
        <div class="page-transition-loader-content">
            <div class="page-transition-loader-mark" aria-hidden="true">
                <div class="page-transition-loader-ring"></div>
                <div class="page-transition-loader-dot"></div>
            </div>
            <p class="page-transition-loader-title">Loading</p>
            <p class="page-transition-loader-text">Please wait a moment</p>
        </div>
    </div>

    @include('frontend.partials.header')

    @if(session('success'))
        <div class="site-flash site-flash-success" role="status">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="site-flash site-flash-error validation-summary" role="alert" data-error-summary>
            <strong>Please correct the highlighted information.</strong>
            <p>Click an item below to go directly to the field that needs attention.</p>
            <ul>
                @foreach($errors->getMessages() as $field => $messages)
                    @php $fieldId = preg_replace('/[^A-Za-z0-9_-]+/', '_', $field); @endphp
                    @foreach($messages as $message)
                        <li><a href="#{{ $fieldId }}" data-error-link data-error-field="{{ $field }}">{{ $message }}</a></li>
                    @endforeach
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')

    @include('frontend.partials.footer')

    <script src="{{ asset('assets/js/site.js') }}?v={{ $siteJsVersion }}" defer></script>
    @stack('scripts')
</body>
</html>
