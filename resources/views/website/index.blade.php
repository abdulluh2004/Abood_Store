<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    @include('website.layout.head')
</head>

<body class="d-flex flex-column min-vh-100">
    <!-- Navigation-->
    @include('website.layout.nav')
    <!-- main_header-->
    @include('website.layout.main_header')
    <!-- Sections-->
    @yield('messages')
    <main class="flex-fill">
        @yield('content')
    </main>
    <!-- Footer-->
    @include('website.layout.footer')
    <!-- Bootstrap core JS-->
    @include('website.layout.footer_scripts')
    <!--/ Core theme JS-->
</body>

</html>
