<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SiagaManado') }}</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="min-h-screen bg-[#f4f7fb] text-slate-800 antialiased">
        <div class="min-h-screen flex flex-col items-center justify-center px-4 py-10">
            <div class="mb-6 text-center">
                <a href="{{ route('home') }}" class="text-2xl font-extrabold text-[#163672]">SiagaManado</a>
                <p class="mt-1 text-sm text-slate-500">Tanggap, Selamat, Bersama</p>
            </div>

            <div class="w-full max-w-md rounded-2xl bg-white px-6 py-7 shadow-lg sm:px-8">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
