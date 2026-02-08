<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'My Staff System')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Prompt', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 font-sans antialiased min-h-screen">

    <nav class="bg-white border-b border-gray-200 p-4 mb-8 shadow-sm">
        <div class="container mx-auto flex justify-between items-center">
            <a href="/" class="font-bold text-2xl text-blue-600 flex items-center gap-2">
                <span class="material-symbols-outlined text-3xl">groups</span>
                My Staff System
            </a>
            <div class="flex gap-4">
                <a href="{{ route('tag.index') }}" class="text-gray-600 hover:text-blue-600 font-medium transition">Tags</a>
                </div>
        </div>
    </nav>

    <main class="container mx-auto px-4 pb-20">
        @if (session('success'))
            <div class="max-w-4xl mx-auto mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 shadow-sm flex items-center justify-between" role="alert">
                <div class="flex items-center">
                    <span class="material-symbols-outlined mr-2">check_circle</span>
                    <p class="font-bold">{{ session('success') }}</p>
                </div>
                <button onclick="this.parentElement.remove()" class="text-green-700 font-bold">✕</button>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="text-center py-6 text-gray-400 text-sm mt-auto">
        &copy; 2026 My Staff System | Community & Tag Management
    </footer>

</body>
</html>