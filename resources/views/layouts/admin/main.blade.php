<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>@yield('title')</title>
  <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet">
</head>
<body>

<div class="drawer lg:drawer-open min-h-screen">
  <input id="drawer" type="checkbox" class="drawer-toggle">

  <div class="drawer-content flex flex-col">
    @include('layouts.admin.component.header')

    <main class="flex-1 p-6 bg-base-100">
      @yield('content')
    </main>

    @include('layouts.admin.component.footer')
  </div>

  @include('layouts.admin.component.sidebar')
</div>

<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</body>
</html>
