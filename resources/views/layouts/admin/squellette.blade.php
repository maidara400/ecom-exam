<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title')</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
{{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous"> --}}
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

</head>
<body>

<!-- Overlay mobile -->
<div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

<!-- ═══════════ SIDEBAR ═══════════ -->
@include('layouts.admin.sidebar')

<!-- ═══════════ MAIN ═══════════ -->
<main class="main">

  <!-- Header -->
 @include('layouts.admin.header')

  <!-- Content -->
  <div class="content">
    @yield('content')
  </div>
</main>


<script src="{{ asset('js/admin.js') }}"></script>
</body>
</html>
