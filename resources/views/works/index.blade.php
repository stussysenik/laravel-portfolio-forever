<x-layouts.app title="Works">
    <section class="max-w-4xl mx-auto px-6 py-16">
        <h1 class="text-3xl font-bold tracking-tight mb-2">Works</h1>
        <p class="text-zinc-500 mb-10">{{ count($works) }} projects across {{ count($categories) }} categories</p>

        <div class="flex flex-wrap gap-2 mb-10">
            @foreach($categories as $cat => $count)
                <a href="?category={{ urlencode($cat) }}" class="px-3 py-1.5 text-sm border rounded-full transition
                    {{ request('category') === $cat ? 'bg-black text-white border-black' : 'border-zinc-200 text-zinc-600 hover:border-zinc-400' }}">
                    {{ $cat }} <span class="opacity-50">({{ $count }})</span>
                </a>
            @endforeach
            @if(request('category'))
                <a href="{{ route('works.index') }}" class="px-3 py-1.5 text-sm text-zinc-400 hover:text-black">Clear ×</a>
            @endif
        </div>

        @php
            $displayWorks = request('category')
                ? collect($works)->filter(fn($w) => $w->category === request('category'))
                : collect($works);
        @endphp

        <div class="space-y-3">
            @foreach($displayWorks as $work)
                <a href="{{ route('works.show', $work->slug) }}" class="group flex items-start justify-between p-4 border border-zinc-200 rounded-lg hover:border-zinc-400 transition-all">
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-3">
                            @if($work->featured)
                                <span class="shrink-0 w-2 h-2 rounded-full" style="background: {{ $featuredColors[$work->featured] ?? '#ccc' }}"></span>
                            @endif
                            <h3 class="font-semibold truncate group-hover:underline underline-offset-4">{{ $work->title }}</h3>
                        </div>
                        <div class="flex flex-wrap gap-2 mt-2 ml-5">
                            @foreach($work->links as $link)
                                <span class="text-xs text-zinc-400 hover:text-black cursor-pointer" onclick="event.stopPropagation(); window.open('{{ $link['url'] }}', '_blank')">
                                    ↗ {{ $link['label'] }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                    <div class="text-right shrink-0 ml-4">
                        <p class="text-sm text-zinc-400">{{ $work->formattedDate() }}</p>
                        <p class="text-xs text-zinc-400 mt-1">{{ $work->category }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </section>
</x-layouts.app>
