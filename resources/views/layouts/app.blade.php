<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>PT. TBB</title>
<link href="https://fonts.googleapis.com/css2?family=Asap+Condensed:wght@700&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/site.css') }}">
</head><body>
@include('partials.header')
<main>
@yield('content')
</main>
@include('partials.footer')
<div id="bar"></div><button id="up" type="button" aria-label="Back to top" hidden>↑</button>
<script src="{{ asset('js/site.js') }}"></script>
</body>
</html>
