<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? ($profile['name'] ?? 'Portfolio') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    @vite(['resources/css/app.css'])
</head>
<body class="bg-zinc-50 text-zinc-900 antialiased min-h-screen flex flex-col">

    <header class="border-b border-zinc-200 bg-white/80 backdrop-blur sticky top-0 z-50">
        <nav class="max-w-4xl mx-auto px-6 py-4 flex items-center justify-between">
            <a href="{{ route('home') }}" class="font-semibold text-lg tracking-tight hover:opacity-70 transition">
                {{ $profile['name'] ?? 'Portfolio' }}
            </a>
            <div class="flex items-center gap-6 text-sm">
                <a href="{{ route('works.index') }}" class="hover:underline underline-offset-4 {{ request()->routeIs('works.*') ? 'text-black font-medium' : 'text-zinc-500' }}">Works</a>
                <a href="{{ route('skills') }}" class="hover:underline underline-offset-4 {{ request()->routeIs('skills') ? 'text-black font-medium' : 'text-zinc-500' }}">Skills</a>
                <a href="{{ route('likes') }}" class="hover:underline underline-offset-4 {{ request()->routeIs('likes') ? 'text-black font-medium' : 'text-zinc-500' }}">Likes</a>
                <a href="{{ route('page', 'about') }}" class="hover:underline underline-offset-4 {{ request()->is('about') ? 'text-black font-medium' : 'text-zinc-500' }}">About</a>
            </div>
        </nav>
    </header>

    <main class="flex-1">
        {{ $slot }}
    </main>

    <footer class="border-t border-zinc-200 py-8 mt-16">
        <div class="max-w-4xl mx-auto px-6 text-sm text-zinc-400 flex justify-between">
            <span>{{ $profile['edition'] ?? '01' }}</span>
            <div class="flex gap-4">
                @foreach(($profile['social'] ?? []) as $link)
                    <a href="{{ $link['url'] }}" target="_blank" rel="noopener" class="hover:text-zinc-600 transition">{{ $link['label'] }}</a>
                @endforeach
            </div>
        </div>
    </footer>
</body>
</html>
