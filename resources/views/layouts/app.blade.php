<!DOCTYPE html>
<html lang="id" class="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Portfolio Satrio')</title>
  <meta name="description" content="@yield('description', 'Portofolio Satrio Dwi Saipul Bagus, mahasiswa Teknik Informatika di bidang Web Development dan Data Analysis.')">
  <meta name="theme-color" content="#050510">

  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-ink text-gray-100"
  style="--contour-dark: url('{{ asset('images/contour-dark.svg') }}'); --contour-light: url('{{ asset('images/contour-light.svg') }}');"
  data-nav-active="@yield('nav_active')" data-nav-theme="@yield('nav_theme', 'dark')">

  @include('partials.navbar')

  @yield('content')

  @include('partials.footer')

</body>
</html>
