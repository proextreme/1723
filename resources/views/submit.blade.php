@php
    $emailLink = \App\Models\SiteLink::query()->where('key', 'email')->where('is_active', true)->value('url');
@endphp

<x-layout title="Submit Your Work" description="Submit creative work for editorial review or choose a commercial publishing route with 17:23 MAG.">
    <div class="submit-page">
        {{-- Hero --}}
        <section class="submit-hero">
            <img class="submit-hero__img" src="{{ asset('images/submit/hero.jpg') }}" alt="" decoding="async" fetchpriority="high">
            <h1 class="submit-hero__title">
                <span>Submit</span> <span>Your Work</span>
            </h1>
            <p class="submit-hero__tag">Enter 17:23 <span>Be Seen</span></p>
        </section>

        {{-- Intro statement --}}
        <section class="submit-intro">
            <p class="submit-intro__text">Submit creative work for editorial review or choose a commercial publishing route with 17:23 MAG</p>
        </section>

        {{-- Routes --}}
        <section class="submit-routes">

            <article class="submit-route submit-route--editorial">
                <div class="submit-route__visual">
                    <img src="{{ asset('images/submit/editorial-mob.jpg') }}" alt="" loading="lazy" decoding="async">
                    <h2 class="submit-route__title">Editorial Submission</h2>
                </div>
                <p class="submit-route__text">Publishing opportunities for photographers, stylists, artists and creative teams through fashion editorials, photography, beauty, styling, art projects and creative collaborations across the print, digital and social platforms of 17:23 MAG.</p>
                <x-cta-button :href="$emailLink ?? route('partnerships')" class="submit-route__button">Submit Your Work</x-cta-button>
            </article>

            <article class="submit-route submit-route--advertorial">
                <div class="submit-route__visual">
                    <img src="{{ asset('images/submit/advertorial-mob.jpg') }}" alt="" loading="lazy" decoding="async">
                    <h2 class="submit-route__title">Advertorial Placement</h2>
                </div>
                <p class="submit-route__text">Commercial publishing opportunities including advertorials, cover features, interviews and custom projects for fashion brands, agencies, designers and creative teams.</p>
                <x-cta-button :href="route('partnerships')" class="submit-route__button">View Placement Options</x-cta-button>
                <p class="submit-route__note">Final placement and format are determined by the editorial team</p>
            </article>
        </section>
    </div>
</x-layout>
