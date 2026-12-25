<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · Talangin</title>
    @vite(['resources/css/app.css'])
</head>
<body class="antialiased">
    @yield('content')
</body>
</html>
