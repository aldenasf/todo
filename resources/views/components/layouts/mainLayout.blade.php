<!DOCTYPE html>
<html lang="en" class="h-full antialiased">
<head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-full flex-col bg-gray-800 text-white">
    <header>
        <x-navbar />
    </header>
    <main>
        {{ $slot }}
    </main>
</body>
</html>
