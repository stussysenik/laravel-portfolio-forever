<x-layouts.app :title="$profile['name']">
    <section class="max-w-4xl mx-auto px-6 pt-24 pb-16">
        <p class="text-sm text-zinc-500 mb-4 tracking-wide uppercase">{{ $profile['taglines'][0]['text'] }}</p>
        <h1 class="text-4xl sm:text-5xl font-bold tracking-tight leading-tight max-w-2xl">
            {{ $profile['short_bio'] }}
        </h1>
        <p class="mt-6 text-zinc-500 text-lg max-w-xl">
            {{ $profile['location'] }} · {{ $profile['available'] ? 'Available for collaborations' : 'Currently unavailable' }}
        </p>
    </section>

    @if(count($featuredWorks) > 0)
    <section class="max-w-4xl mx-auto px-6 pb-16">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-sm font-semibold tracking-widest uppercase text-zinc-400">Featured Works</h2>
            <a href="{{ route('works.index') }}" class="text-sm text-zinc-500 hover:text-black transition">View all →</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($featuredWorks as $work)
                <a href="{{ route('works.show', $work->slug) }}" class="group block p-4 border border-zinc-200 rounded-lg hover:border-zinc-400 transition-all">
                    @if($work->featured)
                        <span class="inline-block w-2 h-2 rounded-full mb-3" style="background: {{ $featuredColors[$work->featured] ?? '#ccc' }}"></span>
                    @endif
                    <h3 class="font-semibold leading-snug group-hover:underline underline-offset-4">{{ $work->title }}</h3>
                    <p class="text-sm text-zinc-500 mt-1">{{ $work->category }}</p>
                    <p class="text-xs text-zinc-400 mt-2">{{ $work->formattedDate() }}</p>
                </a>
            @endforeach
        </div>
    </section>
    @endif

    <section class="max-w-4xl mx-auto px-6 pb-16">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-sm font-semibold tracking-widest uppercase text-zinc-400">Skills</h2>
            <a href="{{ route('skills') }}" class="text-sm text-zinc-500 hover:text-black transition">View all →</a>
        </div>
        <div class="flex flex-wrap gap-2">
            @foreach(array_slice($skills, 0, 8) as $skill)
                <span class="px-3 py-1.5 text-sm bg-zinc-100 rounded-full text-zinc-600">
                    {{ $skill['name'] }}
                </span>
            @endforeach
        </div>
    </section>
</x-layouts.app>
