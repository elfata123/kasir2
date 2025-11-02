<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="CoolAdmin Template">
    <title>@yield('title', 'Dashboard')</title>

    {{-- CSS --}}
    <link href="{{ asset('CoolAdmin/css/font-face.css') }}" rel="stylesheet">
    <link href="{{ asset('CoolAdmin/vendor/fontawesome-7.0.1/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('CoolAdmin/vendor/mdi-font/css/material-design-iconic-font.min.css') }}" rel="stylesheet">
    <link href="{{ asset('CoolAdmin/vendor/bootstrap-5.3.8.min.css') }}" rel="stylesheet">
    <link href="{{ asset('CoolAdmin/vendor/css-hamburgers/hamburgers.min.css') }}" rel="stylesheet">
    <link href="{{ asset('CoolAdmin/vendor/perfect-scrollbar/perfect-scrollbar-1.5.6.css') }}" rel="stylesheet">
    <link href="{{ asset('CoolAdmin/css/theme.css') }}" rel="stylesheet">
</head>

<body>
    <div class="page-wrapper">
        @include('admin.layout.sidebar')

        <div class="page-container">
            @include('admin.layout.header')

            <main class="main-content">
                <div class="section__content section__content--p30">
                    <div class="container-fluid">
                        @yield('content')
                    </div>
                </div>
            </main>

            @include('admin.layout.footer')
        </div>
    </div>

    {{-- JS --}}
    <script src="{{ asset('CoolAdmin/vendor/bootstrap-5.3.8.bundle.min.js') }}"></script>
    <script src="{{ asset('CoolAdmin/vendor/perfect-scrollbar/perfect-scrollbar-1.5.6.min.js') }}"></script>
    <script src="{{ asset('CoolAdmin/vendor/chartjs/chart.umd.js-4.5.0.min.js') }}"></script>
    <script src="{{ asset('CoolAdmin/js/main-vanilla.js') }}"></script>

</body>
</html>
