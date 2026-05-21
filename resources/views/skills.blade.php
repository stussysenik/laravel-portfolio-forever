<x-layouts.app title="Skills">
    <section class="max-w-4xl mx-auto px-6 py-16">
        <h1 class="text-3xl font-bold tracking-tight mb-2">Skills & Tools</h1>
        <p class="text-zinc-500 mb-10">What I work with and how well</p>

        <div class="space-y-12">
            @foreach($skillCategories as $cat)
                <div>
                    <h2 class="text-sm font-semibold uppercase tracking-widest text-zinc-400 mb-4">{{ $cat }}</h2>
                    <div class="space-y-3">
                        @foreach($skills as $skill)
                            @if($skill['category'] === $cat)
                                <div class="flex items-center gap-4">
                                    <span class="w-32 text-sm text-zinc-600 shrink-0">{{ $skill['name'] }}</span>
                                    <div class="flex-1 h-1.5 bg-zinc-100 rounded-full overflow-hidden">
                                        <div class="h-full bg-black rounded-full transition-all" style="width: {{ $skill['proficiency'] * 100 }}%"></div>
                                    </div>
                                    <span class="text-xs text-zinc-400 w-8 text-right">{{ $skill['years_used'] }}y</span>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-16">
            <h2 class="text-sm font-semibold uppercase tracking-widest text-zinc-400 mb-6">Tools & Technologies</h2>
            @php
                $toolCategories = collect($tools)->groupBy('category');
            @endphp
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($toolCategories as $cat => $items)
                    <div>
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-zinc-400 mb-3">{{ $cat }}</h3>
                        <div class="space-y-2">
                            @foreach($items as $tool)
                                <div class="flex items-center justify-between text-sm">
                                    @if(isset($tool['url']))
                                        <a href="{{ $tool['url'] }}" target="_blank" class="text-zinc-600 hover:text-black underline underline-offset-4">{{ $tool['name'] }}</a>
                                    @else
                                        <span class="text-zinc-600">{{ $tool['name'] }}</span>
                                    @endif
                                    <span class="text-xs text-zinc-400">{{ $tool['expertise'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.app>
