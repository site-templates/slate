{{-- The long-form part of the about page. Sans body, serif subheads — the
     same pairing the rest of the site uses. --}}
<section class="mx-auto max-w-[40rem] px-6 pb-8 md:pb-10">
    @foreach ($about as $block)
        <div class="prose max-w-[66ch]">{!! $block->text !!}</div>
    @endforeach
</section>
