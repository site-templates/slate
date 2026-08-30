@props([
    'heading' => 'More writing',
    'items' => [],
    'current' => '',
])
{{-- Everything else in the collection, minus the essay you are reading. --}}
<section class="mx-auto max-w-[40rem] px-6 pt-8 pb-4 md:pt-10">
    <div class="pb-3">
        <h2 class="text-base font-medium text-accent sm:text-sm">{{ $heading }}</h2>
    </div>

    <ul role="list" class="border-t border-line">
        @foreach ($items as $entry)
            @if ($entry->slug != $current)
                <li class="border-b border-line">
                    <a href="{{ $entry->link }}" class="row flex flex-col gap-1 py-5 sm:flex-row sm:items-baseline sm:gap-6">
                        <div class="min-w-0 sm:flex-1">
                            <div class="row-title font-display text-lg text-pretty text-ink">{{ $entry->title }}</div>
                        </div>
                        <div class="row-meta shrink-0 text-base text-muted tabular-nums sm:text-sm">{{ $entry->dateFormatted }}</div>
                    </a>
                </li>
            @endif
        @endforeach
    </ul>
</section>
