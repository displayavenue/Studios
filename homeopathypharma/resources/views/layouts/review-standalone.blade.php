<!DOCTYPE html>
<html lang="en-IN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Share your review — '.$settings->brandName())</title>
    <meta name="description" content="@yield('meta_description', 'Share your experience with '.$settings->brandName().'.')">
    <meta name="robots" content="noindex,nofollow">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet">
    @php
        $hpCacheToken = $settings->frontendCacheToken();
        $hpCssApp = public_path('css/app.css');
        $hpCssStore = public_path('css/storefront.css');
        $hpCssAppV = (is_file($hpCssApp) ? filemtime($hpCssApp) : time()).'-'.$hpCacheToken;
        $hpCssStoreV = (is_file($hpCssStore) ? filemtime($hpCssStore) : time()).'-'.$hpCacheToken;
    @endphp
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ $hpCssAppV }}">
    <link rel="stylesheet" href="{{ asset('css/storefront.css') }}?v={{ $hpCssStoreV }}">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
</head>
<body class="hp-review-standalone">
    <main id="main" class="hp-review-standalone__main">
        @yield('content')
    </main>
    @stack('scripts')
</body>
</html>
