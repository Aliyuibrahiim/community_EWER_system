<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Community EWER System' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 text-slate-900 antialiased flex flex-col justify-center py-10 px-4">
    <div class="sm:mx-auto sm:w-full sm:max-w-md text-center mb-6">
        <div
            class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-emerald-700 text-white font-bold text-lg shadow">
            EW
        </div>
        <h1 class="mt-3 text-2xl font-bold tracking-tight text-slate-900">
            Community EWER System
        </h1>
        <p class="mt-1 text-sm text-slate-600">
            Community-Based Early Warning &amp; Response Platform
        </p>
    </div>

    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-white py-8 px-6 shadow-sm border border-slate-200 rounded-xl sm:px-8">
            {{ $slot }}
        </div>
    </div>
</body>

</html>
