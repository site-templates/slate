@props([
    'title' => '',
    'dateFormatted' => '',
    'readTime' => '',
    'content' => '',
    'showMeta' => '1',
])
{{-- One essay. The title carries the page, the meta stays out of the way,
     and the body is a plain reading column. --}}
<article class="mx-auto max-w-[40rem] px-6 pt-10 pb-8 md:pt-14 md:pb-10">
    <h1 class="display-page font-display font-normal text-pretty">{{ $title }}</h1>

    @if ($showMeta)
        <p class="mt-4 flex flex-wrap items-baseline gap-x-3 text-base text-muted tabular-nums sm:text-sm">
            <span>{{ $dateFormatted }}</span>
            <span aria-hidden="true">/</span>
            <span>{{ $readTime }}</span>
        </p>
    @endif

    <div class="prose mt-8 max-w-[66ch] md:mt-10">{!! $content !!}</div>
</article>
