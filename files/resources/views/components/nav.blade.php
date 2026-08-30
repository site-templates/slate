@props([
    'links' => [],
    'current' => '/',
    'name' => 'Elias Ward',
])
{{-- The bar is text and nothing else. Three short links fit at 320px, so
     there is no menu to open and no script to load. --}}
<header>
    <nav class="mx-auto flex max-w-[40rem] items-baseline justify-between gap-6 px-6 pt-8 pb-2 sm:pt-10" aria-label="Main">
        <a href="/" aria-label="Homepage" class="text-base font-medium text-ink hover:text-accent focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent">{{ $name }}</a>

        <ul role="list" class="flex items-baseline gap-5 text-base sm:gap-6 sm:text-sm">
            @foreach ($links as $link)
                <li>
                    @if ($link->url == $current)
                        <a href="{{ $link->url }}" aria-current="page" class="inline-block py-3 -my-3 text-ink underline decoration-highlight decoration-2 underline-offset-4 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent">{{ $link->text }}</a>
                    @endif
                    @if ($link->url != $current)
                        <a href="{{ $link->url }}" class="inline-block py-3 -my-3 text-muted hover:text-accent active:text-accent focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent">{{ $link->text }}</a>
                    @endif
                </li>
            @endforeach
        </ul>
    </nav>
</header>
