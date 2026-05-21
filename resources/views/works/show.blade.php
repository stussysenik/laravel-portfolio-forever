<x-layouts.app :title="$work->title . ' — Works'">
    <article class="max-w-2xl mx-auto px-6 py-16">
        <a href="{{ route('works.index') }}" class="text-sm text-zinc-400 hover:text-black transition mb-8 inline-block">← Back to works</a>

        @if($work->featured)
            <div class="flex items-center gap-3 mb-6">
                <span class="w-3 h-3 rounded-full" style="background: {{ $featuredColors[$work->featured] ?? '#ccc' }}"></span>
                <span class="text-xs uppercase tracking-widest text-zinc-400">{{ $work->category }}</span>
            </div>
        @endif

        <h1 class="text-3xl font-bold tracking-tight mb-4">{{ $work->title }}</h1>

        <div class="flex items-center gap-4 text-sm text-zinc-500 mb-8">
            <span>{{ $work->formattedDate() }}</span>
            <span>·</span>
            <span>{{ $work->category }}</span>
        </div>

        @if($work->description)
            <p class="text-lg text-zinc-600 leading-relaxed mb-8">{{ $work->description }}</p>
        @endif

        @if(count($work->links) > 0)
            <div class="flex flex-wrap gap-3 mb-8">
                @foreach($work->links as $link)
                    <a href="{{ $link['url'] }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1 px-4 py-2 bg-black text-white text-sm rounded-full hover:bg-zinc-800 transition">
                        {{ $link['label'] }} ↗
                    </a>
                @endforeach
            </div>
        @endif

        @if(count($work->tools ?? []) > 0)
            <div class="border-t border-zinc-200 pt-6">
                <h3 class="text-sm font-semibold uppercase tracking-widest text-zinc-400 mb-3">Tools</h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($work->tools as $tool)
                        <span class="px-3 py-1 text-sm bg-zinc-100 rounded-full text-zinc-600">{{ $tool }}</span>
                    @endforeach
                </div>
            </div>
        @endif

        @if(count($work->media ?? []) > 0)
            <div class="border-t border-zinc-200 pt-6 mt-6">
                <h3 class="text-sm font-semibold uppercase tracking-widest text-zinc-400 mb-4">Media</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach($work->media as $media)
                        @if($media['type'] === 'image')
                            <img src="{{ $media['url'] }}" alt="" class="rounded-lg w-full" loading="lazy">
                        @elseif(in_array($media['type'], ['video', 'youtube', 'vimeo']))
                            <div class="aspect-video rounded-lg overflow-hidden bg-zinc-100">
                                @if($media['type'] === 'youtube')
                                    @php
                                        preg_match('/[\\?\\&]v=([^\\?\\&]+)/', $media['url'], $matches);
                                        $ytId = $matches[1] ?? '';
                                    @endphp
                                    @if($ytId)
                                        <iframe src="https://www.youtube.com/embed/{{ $ytId }}" class="w-full h-full" allowfullscreen></iframe>
                                    @endif
                                @elseif($media['type'] === 'vimeo')
                                    @php
                                        $vimeoId = basename(parse_url($media['url'], PHP_URL_PATH));
                                    @endphp
                                    <iframe src="https://player.vimeo.com/video/{{ $vimeoId }}" class="w-full h-full" allowfullscreen></iframe>
                                @else
                                    <video src="{{ $media['url'] }}" controls class="w-full h-full object-cover"></video>
                                @endif
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        @endif
    </article>
</x-layouts.app>
