<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>
</head>
<body>

    @include('partials.header')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

</body>
</html>