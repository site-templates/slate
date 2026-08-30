@props([
    'title' => 'Writing',
    'intro' => '',
    'showIntro' => '1',
])
{{-- Every inner page opens the same way: the title on the page's own column
     edge, one sentence under it, and nothing else above the content. --}}
<section class="mx-auto max-w-[40rem] px-6 pt-10 pb-8 md:pt-14 md:pb-10">
    <h1 class="display-page font-display font-normal text-balance">{{ $title }}</h1>
    @if ($showIntro)
        <p class="mt-4 max-w-[58ch] text-base text-pretty text-muted sm:mt-5">{{ $intro }}</p>
    @endif
</section>
