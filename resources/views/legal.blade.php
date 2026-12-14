<x-layout :title="$page->title">
    <article class="section legal">
        <h1 class="legal__title">{{ $page->title }}</h1>

        <div class="legal__body">
            {!! \Illuminate\Support\Str::sanitizeHtml((string) $page->body_html) !!}
        </div>
    </article>
</x-layout>
