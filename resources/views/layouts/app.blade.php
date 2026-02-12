<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', config('app.name'))</title>
        <meta name="description" content="@yield('meta_description', 'India’s Wild Wildlife Photography Community')">
        <meta name="keywords" content="@yield('meta_keywords', 'wildlife photography, nature photography')">

        <meta http-equiv="X-UA-Compatible" content="IE=edge" />

        <!-- App favicon -->
        <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('frontend/images/apple-touch-icon.png') }}">
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('frontend/images/favicon-32x32.png') }}">
        <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('frontend/images/favicon-16x16.png') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <link rel="stylesheet" href="{{ asset('frontend/css/bootstrap.min.css') }}">
        <link rel="stylesheet" href="{{ asset('frontend/css/all.min.css') }}">
        <link rel="stylesheet" href="{{ asset('frontend/css/fonts.css') }}">
        <link rel="stylesheet" href="{{ asset('frontend/css/fancybox.css') }}">
        <link rel="stylesheet" href="{{ asset('frontend/css/styles.css') }}">
    </head>
    <body>
        <div class="loading-state">
            <div class="loading"></div>
        </div>
        @include('layouts.header')

        <main class="main">
            @yield('content')
        </main>

        @include('layouts.footer')
        <script src="{{ asset('frontend/js/jquery.min.js')}}"></script>
        <script src="{{ asset('frontend/js/bootstrap.bundle.min.js')}}" defer="defer"></script>
        <script src="{{ asset('frontend/js/jquery.min.js')}}" defer="defer"></script>
        <script src="{{ asset('frontend/js/fancybox.umd.js')}}"></script>
        <script src="{{ asset('frontend/js/script.js')}}"></script>
        @yield('script')

    </body>
</html>
