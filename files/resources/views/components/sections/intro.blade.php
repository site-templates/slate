@props([
    'avatar' => '/images/avatar.jpg',
    'avatarAlt' => 'Elias Ward',
    'greeting' => 'Hello, I am Elias Ward.',
    'showPortrait' => '1',
])
{{-- The portrait sits inside the opening sentence, on the baseline, sized to
     the line it lives in. The paragraphs under it are the same size and the
     same voice — this block is a short letter, not a headline. --}}
<section class="mx-auto max-w-[40rem] px-6 pt-10 pb-12 md:pt-14 md:pb-16">
    <p class="statement font-display text-pretty">
        @if ($showPortrait)
            <img src="{{ $avatar }}" alt="{{ $avatarAlt }}" width="256" height="256" class="portrait">
        @endif
        {{ $greeting }}
    </p>

    @foreach ($intro as $paragraph)
        <div class="statement-body mt-6 font-display text-pretty">{!! $paragraph->text !!}</div>
    @endforeach
</section>
