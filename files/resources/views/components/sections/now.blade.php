@props([
    'heading' => 'Now',
    'note' => '',
    'showNote' => '1',
])
{{-- A dated rail: what the label names on the left, the current answer on
     the right. Rows here are not links, so they do not light up. --}}
<section class="mx-auto max-w-[40rem] px-6 py-8 md:py-10">
    <div class="flex items-baseline justify-between gap-6 pb-3">
        <h2 class="text-base font-medium text-accent sm:text-sm">{{ $heading }}</h2>
        @if ($showNote)
            <p class="text-base text-muted sm:text-sm">{{ $note }}</p>
        @endif
    </div>

    <dl class="border-t border-line">
        @foreach ($now as $item)
            <div class="flex flex-col gap-1 border-b border-line py-5 sm:flex-row sm:gap-6">
                <dt class="shrink-0 text-base text-muted sm:w-32 sm:text-sm">{{ $item->label }}</dt>
                <dd class="min-w-0 text-base text-pretty text-ink sm:flex-1 sm:text-sm">{{ $item->text }}</dd>
            </div>
        @endforeach
    </dl>
</section>
