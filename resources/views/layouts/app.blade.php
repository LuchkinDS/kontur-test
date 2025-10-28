<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Laravel') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body class="bg-gray-50 min-h-screen font-sans text-gray-900">

<header class="bg-white shadow">
    <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
        <a href="{{ url('/') }}" class="text-xl font-bold">{{ config('app.name', 'Laravel') }}</a>
        <nav>
            <a href="{{ route('contact.create') }}" class="text-gray-700 hover:text-gray-900 ml-4">Контакты</a>
        </nav>
    </div>
</header>

<main class="max-w-3xl mx-auto p-4">
    @yield('content')
</main>

</body>
</html>
