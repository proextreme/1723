<x-layout title="Print Editions" description="Browse the print editions of 17:23 MAG featuring fashion editorials, interviews, cover stories and creative photography from artists around the world.">
    <div class="print-page">
        {{-- Intro --}}
        <section class="print-intro">
            <div class="print-intro__head">
                <h1 class="print-intro__title">Print Editions</h1>
                <p class="print-intro__lead">In a fast digital world, print becomes a form of quiet luxury</p>
            </div>
            <p class="print-intro__body">Browse the print editions of 17:23 MAG featuring fashion editorials, interviews, cover stories and creative photography from artists around the world.</p>
        </section>

        {{-- Current issue --}}
        @if ($current)
            <section class="print-current" aria-labelledby="print-current-title">
                <div class="print-current__cover">
                    <x-media-image :media="$current->coverMedia" :alt="'17:23 Magazine '.$current->issueLabel().' cover'" label="Cover coming soon" />
                </div>

                <div class="print-current__copy">
                    <div class="print-current__heading">
                        <p class="print-current__eyebrow">Current Issue</p>
                        <h2 id="print-current-title" class="print-current__title">
                            <span class="print-current__brand">17:23 Magazine</span> <span>{{ $current->issueLabel() }}</span>
                        </h2>
                    </div>

                    <div class="print-current__actions">
                        <div class="print-current__buttons">
                            <x-cta-button :href="$current->magcloud_url">Buy Print</x-cta-button>
                            <a class="btn btn--outline" href="{{ $current->magcloud_url }}" target="_blank" rel="noopener">View Print</a>
                        </div>
                        <p class="print-current__note">Printed and fulfilled via MagCloud</p>
                    </div>
                </div>
            </section>
        @endif

        {{-- Selected issues --}}
        @if ($issues->isNotEmpty())
            <section class="print-issues" aria-labelledby="print-issues-title">
                <h2 id="print-issues-title" class="print-issues__title">Selected Issues</h2>

                <div class="slider slider--light print-issues__slider" data-slider>
                    <button type="button" class="slider__arrow slider__arrow--prev" data-slider-prev aria-label="Previous issues">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg>
                    </button>

                    <div class="slider__viewport" data-slider-viewport>
                        <ul class="slider__track" data-slider-track>
                            @foreach ($issues as $issue)
                                <li class="slider__slide issue">
                                    <a class="issue__cover" href="{{ $issue->magcloud_url }}" target="_blank" rel="noopener"
                                       aria-label="View issue {{ $issue->issueLabel() }}">
                                        <x-media-image :media="$issue->coverMedia" :alt="'17:23 Magazine '.$issue->issueLabel().' cover'" label="Cover coming soon" />
                                    </a>
                                    <p class="issue__label">{{ $issue->issueLabel() }}</p>
                                    <a class="btn btn--dark btn--outline-dark issue__button" href="{{ $issue->magcloud_url }}" target="_blank" rel="noopener">View Issue</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <button type="button" class="slider__arrow slider__arrow--next" data-slider-next aria-label="Next issues">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </section>
        @endif
    </div>
</x-layout>
