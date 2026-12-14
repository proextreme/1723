<x-layout :title="$page->title" :dark-header="true">
    <article class="section legal legal--{{ $page->slug }}">
        <h1 class="legal__title">{{ $page->title }}</h1>
        <p class="legal__updated">Last Updated: {{ $page->updated_at->format('F j, Y') }}</p>

        <div class="legal__body">
            {!! \Illuminate\Support\Str::sanitizeHtml((string) $page->body_html) !!}
        </div>
    </article>
</x-layout>
