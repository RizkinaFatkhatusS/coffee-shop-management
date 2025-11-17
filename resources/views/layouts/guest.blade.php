<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'BeanLab Coffee') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans text-gray-100 antialiased min-h-screen bg-cover bg-center bg-no-repeat relative"
    style="background-image: url('{{ asset('images/bakcroundUtama.jpeg') }}');">

        <div class="absolute inset-0 bg-black/60 backdrop-blur-lg"></div>

    
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 relative z-10">

 

            {{ $slot }}
        </div>
    </div>

</body>
</html>