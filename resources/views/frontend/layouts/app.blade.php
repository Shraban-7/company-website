<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" type="image/x-icon" href="/favicon.ico">

    @stack('meta')

    <title>@yield('title') | {{ env('APP_NAME') }}</title>

    <link rel="stylesheet" href="{{ asset('frontend/assets/css/style.css') }}" />
    <link rel="stylesheet" href="{{ asset('libs/swiper/swiper-bundle.min.css') }}" />    
    <link rel="stylesheet" href="{{ asset('libs/fontawesome6.3.0/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/animate.css') }}" />
    <link rel="stylesheet" href="{{ asset('libs/flowbite/2.3.0/flowbite.min.css') }}" />    
    <link rel="stylesheet" href="{{ asset('libs/toastr/toastr.css') }}" type="text/css">
    
    <script src="{{ asset('libs/jquery/jquery-3.7.1.js') }}"></script>
    <script src="{{ asset('libs/tailwindCSS/tailwindcss_3.4.5.js') }}"></script>
    <script src="{{ asset('libs/flowbite/2.3.0/flowbite.min.js') }}"></script>
    <script src="{{ asset('libs/swiper/swiper-bundle.min.js') }}"></script>

    <style>
        .hidden {
            display: none;
        }

        .blog_overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            display: none;
        }

        .blog_expanded-content {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: #fff;
            padding: 20px;
            z-index: 1001;
            display: none;
        }
    </style>
    <!-- <link href="https://unpkg.com/tailwindcss@^2/dist/tailwind.min.css" rel="stylesheet" />
    <link href="https://unpkg.com/@yaireo/tagify/dist/tagify.css" rel="stylesheet" type="text/css" /> -->

    @stack('header')
</head>

<body>
    @include('frontend.layouts.navbar')

    @yield('content')

    @include('frontend.layouts.footer')
    
    <script src="{{ asset('frontend/assets/js/wow.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/main.js') }}"></script>   
    <script src="{{ asset('libs/toastr/toastr.min.js') }}"></script>

    @stack('footerScripts')

</body>

</html>