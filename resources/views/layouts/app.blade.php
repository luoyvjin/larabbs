<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'LaraBBS') - {{ nova_get_setting('site_name', 'Laravel 进阶教程') }}</title>
    <meta name="description" content="@yield('description', nova_get_setting('seo_description', 'LaraBBS 爱好者社区。'))" />
    <meta name="keywords" content="@yield('keyword', nova_get_setting('seo_keyword', 'LaraBBS,社区,论坛,开发者论坛'))" />

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    @yield('styles')
</head>

<body>
    <div id="app" class="{{ route_class() }}-page">

        @include('layouts._header')

        <div class="container">
            @include('shared._messages')
            @yield('content')
        </div>

        @include('layouts._footer')
    </div>

    @yield('scripts')
</body>

</html>
