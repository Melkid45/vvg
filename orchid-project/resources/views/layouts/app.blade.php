<!doctype html>
<html lang="zxx">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1, maximum-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
    $currentSeo = $seoData ?? $seo ?? null;
    $defaultTitle = 'Web Development, Software Outsourcing & Design Services | VVG Agency';
    $defaultDescription = 'VVG provides web development, software outsourcing and design services for companies, startups and digital agencies. Dedicated development teams and hourly programming services.';
    $defaultKeywords = 'web development outsourcing, software development services, frontend development, backend development, custom web development, development team, programming services, mobile app development, web developers for hire';
    $defaultOgImage = asset('img/favicon.svg');
    @endphp
    <meta name="description" content="{{ $currentSeo->meta_description ?? $defaultDescription }}">
    <meta name="keywords" content="{{ $currentSeo->meta_keywords ?? $defaultKeywords }}">
    <meta name="author" content="XI ONE - Creative Agency | Digital content | Video Production">
    <meta name="robots" content="index, follow">
    <meta property="og:title" content="{{ $currentSeo->meta_title ?? $defaultTitle }}">
    <meta property="og:description" content="{{ $currentSeo->og_description ?? $currentSeo->meta_description ?? $defaultDescription }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $currentSeo->og_image_url ?? $defaultOgImage }}">
    <meta property="og:site_name" content="VVG Agency">
    <meta property="og:locale" content="ru_RU">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $currentSeo->meta_title ?? $defaultTitle }}">
    <meta name="twitter:description" content="{{ $currentSeo->og_description ?? $currentSeo->meta_description ?? $defaultDescription }}">
    <meta name="twitter:image" content="{{ $currentSeo->og_image_url ?? $defaultOgImage }}">
    <meta name="twitter:site" content="@yourusername">
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Manrope:wght@200;300;400;500;600;700;800&display=swap"
        rel="stylesheet" />
    <link rel="stylesheet" href="{{asset('css/vendors.css')}}" />
    <link rel="stylesheet" href="{{asset('css/main.css')}}" />
    <link rel="icon" type="image/png" href="{{ asset('img/favicon.svg') }}" />
    <meta name="msapplication-TileColor" content="#ffffff" />
    <meta name="theme-color" content="#ffffff" />
    <title>{{ $currentSeo->meta_title ?? $defaultTitle }}</title>
</head>

<body class="preloader-visible" data-barba="wrapper">
    <div class="preloader js-preloader">
        <div class="preloader__bg"></div>

        <div class="preloader__progress">
            <div class="preloader__progress__inner"></div>
            <img
                src="{{asset('img/loader.svg')}}"
                alt="preloader image"
                class="preloader__img" />
        </div>
    </div>

    <div class="cursor js-cursor">
        <div class="cursor__wrapper">
            <div class="cursor__follower js-follower"></div>
            <div class="cursor__label js-label"></div>
            <div class="cursor__icon js-icon"></div>
        </div>
    </div>

    <div class="barba-container" data-barba="container">
        <div data-cursor class="backButton js-backButton">
            <span class="backButton__bg"></span>
            <div class="backButton__icon__wrap">
                <i
                    class="backButton__button js-top-button"
                    data-feather="arrow-up"></i>
            </div>
        </div>
        <main class="bg-dark-1" id="main">
            {{-- Header --}}
            @include('partials.header')
            @yield('content')
            {{-- Footer --}}
            @include('partials.footer')
        </main>
    </div>
    {{-- Scripts --}}
    <script src="{{asset('js/vendors.js')}}"></script>
    <script src="{{asset('js/main.js')}}"></script>
</body>

</html>
