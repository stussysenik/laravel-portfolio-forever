<x-layouts.app :title="$page->title">
    <article class="max-w-2xl mx-auto px-6 py-16">
        <h1 class="text-3xl font-bold tracking-tight mb-8">{{ $page->title }}</h1>
        <div class="prose prose-zinc max-w-none
            prose-headings:font-semibold prose-headings:tracking-tight
            prose-h2:text-xl prose-h2:mt-10 prose-h2:mb-4
            prose-h3:text-lg prose-h3:mt-8 prose-h3:mb-3
            prose-p:leading-relaxed prose-p:text-zinc-600
            prose-a:text-black prose-a:underline prose-a:underline-offset-4
            prose-strong:text-zinc-900
            prose-code:text-sm prose-code:bg-zinc-100 prose-code:px-1.5 prose-code:py-0.5 prose-code:rounded
            prose-li:text-zinc-600
        ">
            {!! $page->content !!}
        </div>
    </article>
</x-layouts.app>
