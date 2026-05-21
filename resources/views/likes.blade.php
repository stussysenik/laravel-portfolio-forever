<x-layouts.app title="Likes">
    <section class="max-w-4xl mx-auto px-6 py-16">
        <h1 class="text-3xl font-bold tracking-tight mb-2">Likes</h1>
        <p class="text-zinc-500 mb-10">Things that inspire and influence my work</p>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($likes as $group)
                <div>
                    <h2 class="text-sm font-semibold uppercase tracking-widest text-zinc-400 mb-4">{{ $group['title'] }}</h2>
                    <ul class="space-y-2">
                        @foreach($group['items'] as $item)
                            <li class="text-zinc-600 text-sm">{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </section>
</x-layouts.app>
