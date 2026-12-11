<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title : config('app.name', 'Alineas Studio') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/alineas-icon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans text-gray-900 antialiased">

    @include('layouts.customer-navbar')

    <div class="min-h-screen bg-white">
        {{ $slot }}
    </div>
</body>

</html>
