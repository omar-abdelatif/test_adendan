<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">
{{-- Font Awesome draws the share buttons that laravel-share prints. --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/aquawolf04/font-awesome-pro@5cd1511/css/all.css"/>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css">
<link rel="stylesheet" href="{{ asset('assets/frontend/css/lib/breaking-news-ticker.min.css') }}">
{{-- The site design (same identity as the mobile app), then the inner pages and Bootstrap theming. --}}
<link rel="stylesheet" href="{{ asset('assets/site/css/site.css') }}">
<link rel="stylesheet" href="{{ asset('assets/site/css/pages.css') }}">
@yield('site_styles')
