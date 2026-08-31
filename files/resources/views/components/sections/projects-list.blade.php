@props([
    'heading' => 'Projects',
    'showHeading' => '1',
    'limit' => '4',
    'showLink' => '1',
    'linkLabel' => 'All projects',
    'linkUrl' => '/projects',
])
{{-- Same rows as the writing list, tuned for things rather than essays: the
     year sits where the date does, and anything hosted elsewhere says so. --}}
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
        @foreach ($projects as $entry)
            <li class="border-b border-line">
                <a href="{{ $entry->link }}" target="_blank" rel="noopener" class="row flex flex-col gap-1 py-5 sm:flex-row sm:items-baseline sm:gap-6">
                    <div class="min-w-0 sm:flex-1">
                        <div class="row-title font-display text-lg text-pretty text-ink">{{ $entry->name }}@if ($entry->external)<svg viewBox="0 0 16 16" class="link-arrow" aria-hidden="true"><path d="M4.22 11.78a.75.75 0 0 1 0-1.06L9.44 5.5H5.75a.75.75 0 0 1 0-1.5h5.5a.75.75 0 0 1 .75.75v5.5a.75.75 0 0 1-1.5 0V6.56l-5.22 5.22a.75.75 0 0 1-1.06 0Z"/></svg>@endif</div>
                        <div class="mt-1 max-w-[56ch] text-base text-pretty text-muted sm:text-sm">{{ $entry->description }}</div>
                    </div>
                    <div class="row-meta shrink-0 text-base text-muted tabular-nums sm:text-sm">{{ $entry->year }}</div>
                </a>
            </li>
            @break($loop->iteration == $limit)
        @endforeach
    </ul>
</section>
