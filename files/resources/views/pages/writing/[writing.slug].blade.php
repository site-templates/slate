<x-layouts.main :title="$writing->title" :description="$writing->description" current="/writing">
    <x-sections.entry
        :title="$writing->title"
        :dateFormatted="$writing->dateFormatted"
        :readTime="$writing->readTime"
        :content="$writing->content"
    />
    <x-sections.more-writing :items="$entries" :current="$writing->slug"/>
</x-layouts.main>
