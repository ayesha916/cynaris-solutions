<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'My Portfolio CMS')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { box-sizing:border-box; }
        body { margin:0; background:#f4f5fb; font-family:Inter,Arial,sans-serif; }
        .topnav { background:#191c42; color:white; padding:20px 5%; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:15px; }
        .brand { font-size:23px; font-weight:800; letter-spacing:.3px; }
        .navlink { color:white; text-decoration:none; background:#5145bd; padding:11px 20px; border-radius:9px; font-weight:600; }
        .navlink:hover { background:#7765e8; }
        main { min-height:75vh; }
        .footer { background:#191c42; color:#c6c8df; text-align:center; padding:25px 15px; margin-top:45px; }
        .footer strong { color:white; }
            nav[role="navigation"] svg,
        .pagination svg {
            width: 18px !important;
            height: 18px !important;
            max-width: 18px !important;
            display: inline-block !important;
        }
        nav[role="navigation"] a {
            padding: 8px 12px;
        }
    </style>
</head>
<body>
    <nav class="topnav">
        <div class="brand">? My Portfolio CMS</div>
        <a class="navlink" href="{{ route('posts.index') }}">All Posts ?</a>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="footer">
        <strong>My Portfolio CMS</strong>
        <p>Creating ideas. Sharing stories. Building experiences.</p>
        <small>© {{ date('Y') }} My Portfolio CMS. Built with Laravel.</small>
    </footer>
</body>
</html>

