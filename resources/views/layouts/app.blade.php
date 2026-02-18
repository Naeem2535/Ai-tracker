<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Website')</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ai-dashboard.css') }}">
</head>
<body>

    @yield('content')

    <script>
        window.TRACKING_CONFIG = {
            visitor_id: "{{ session('visitor_uuid') }}",
            track_url: "{{ url('/api/track') }}"
        };
    </script>

    <script src="{{ asset('js/tracker.js') }}"></script>
</body>
</html>
