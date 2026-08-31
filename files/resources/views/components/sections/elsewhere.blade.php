@props([
    'heading' => 'Elsewhere',
    'showHeading' => '1',
    'links' => [],
])
{{-- No rows, no rules — just the places to find the same person. The list
     wraps rather than scrolls, so it survives a narrow phone. --}}
<section class="mx-auto max-w-[40rem] px-6 py-8 md:py-10">
    @if ($showHeading)
        <div class="pb-3">
            <h2 class="text-base font-medium text-accent sm:text-sm">{{ $heading }}</h2>
        </div>
    @endif

    <ul role="list" class="flex flex-wrap gap-x-6 gap-y-3 border-t border-line pt-5">
        @foreach ($links as $link)
            <li class="text-base sm:text-sm">
                <a href="{{ $link->url }}" target="_blank" rel="noopener" class="inline-link inline-block py-3 -my-3">{{ $link->text }}</a>
            </li>
        @endforeach
    </ul>
</section>
