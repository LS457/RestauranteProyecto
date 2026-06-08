<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body style="background:#FAFAF7;" class="text-gray-900 antialiased">

    <div class="min-h-screen flex flex-col justify-center items-center">


        <div class="w-full sm:max-w-md mt-6 px-8 py-6 bg-white shadow-lg overflow-hidden sm:rounded-2xl"
             style="border-top:6px solid #3A5A40;">

            {{ $slot }}

        </div>

    </div>

</body>
</html>