<x-layouts.main title="Elias Ward — Designer and engineer" description="Elias Ward designs software and writes about the craft of it. Essays, projects, and what he is working on now." current="/">
    <x-sections.intro/>
    <x-sections.writing-list heading="Writing" showDescription="0" limit="5" linkLabel="All writing" linkUrl="/writing"/>
    <x-sections.projects-list heading="Projects" limit="4" linkLabel="All projects" linkUrl="/projects"/>
    <x-sections.elsewhere heading="Elsewhere" :links="$site->elsewhere"/>
</x-layouts.main>
