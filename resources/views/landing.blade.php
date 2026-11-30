@php
    // Built frontend lives in public/js/landing-page-builder/<build>/; current.txt names the active build.
    $build = trim(@file_get_contents(public_path('js/landing-page-builder/current.txt')) ?: '');
    $base = asset('js/landing-page-builder');
@endphp
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <link rel="icon" type="image/svg+xml" href="{{ $base }}/vite.svg" />
    <title>Landing Page Builder</title>
    <script type="module" crossorigin src="{{ $base }}/{{ $build }}/index.js"></script>
    <link rel="stylesheet" crossorigin href="{{ $base }}/{{ $build }}/style.css">
  </head>
  <body>
    <div id="root"></div>
  </body>
</html>
