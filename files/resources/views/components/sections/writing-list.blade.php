@props([
    'heading' => 'Writing',
    'showHeading' => '1',
    'showDescription' => '1',
    'limit' => '4',
    'showLink' => '1',
    'linkLabel' => 'All writing',
    'linkUrl' => '/writing',
])
{{-- The list grammar the whole site runs on: a label, then rows that light
     their own hairline under the cursor. --}}
<section class="mx-auto max-w-[40rem] px-6 py-8 md:py-10">
    @if ($showHeading)
        <div class="flex items-baseline justify-between gap-6 pb-3">
            <h2 class="text-base font-medium text-accent sm:text-sm">{{ $heading }}</h2>
            @if ($showLink)
                <a href="{{ $linkUrl }}" class="text-base text-muted hover:text-accent active:text-accent focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent sm:text-sm">{{ $linkLabel }}</a>
            @endif
        </div>
    @endif

    <ul role="list" class="border-t border-line">
        @foreach ($writing as $entry)
            <li class="border-b border-line">
                <a href="{{ $entry->link }}" class="row flex flex-col gap-1 py-5 sm:flex-row sm:items-baseline sm:gap-6">
                    <div class="min-w-0 sm:flex-1">
                        <div class="row-title font-display text-lg text-pretty text-ink">{{ $entry->title }}</div>
                        @if ($showDescription)
                            <div class="mt-1 max-w-[56ch] text-base text-pretty text-muted sm:text-sm">{{ $entry->description }}</div>
                        @endif
                    </div>
                    <div class="row-meta shrink-0 text-base text-muted tabular-nums sm:text-sm">{{ $entry->dateFormatted }}</div>
                </a>
            </li>
            @break($loop->iteration == $limit)
        @endforeach
    </ul>
</section>
