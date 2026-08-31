@props([
    'links' => [],
    'note' => '© 2026 Elias Ward',
])
{{-- A hairline, a line of small print, and the same links the home page ends
     on. Nothing here competes with the last paragraph above it. --}}
<footer class="mx-auto max-w-[40rem] px-6 pt-10 pb-16">
    <div class="flex flex-wrap items-baseline justify-between gap-x-6 gap-y-3 border-t border-line pt-6 text-base sm:text-sm">
        <p class="text-muted">{{ $note }}</p>
        <ul role="list" class="flex flex-wrap items-baseline gap-x-5 gap-y-2">
            @foreach ($links as $link)
                <li>
                    <a href="{{ $link->url }}" target="_blank" rel="noopener" class="inline-block py-3 -my-3 text-muted hover:text-accent active:text-accent focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent">{{ $link->text }}</a>
                </li>
            @endforeach
        </ul>
    </div>
</footer>
