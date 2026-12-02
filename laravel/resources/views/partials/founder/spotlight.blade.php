{{-- Founder spotlight for the About page. Content comes from the founder page's CMS fields. --}}
@php
    $list = static fn ($value): array => is_array($value) ? array_values($value) : [];
    $spotlightPortrait = ($path = trim((string) ($introPortrait ?? ''))) === '' ? asset('images/team/jean-kizito.png') : asset($path);
    $spotlightStory = array_slice($list($storyParagraphs ?? []), 0, 2);
@endphp
<section class="section fd-spotlight" id="our-founder">
    <div class="site-container fd-spotlight-grid">
        <figure class="fd-portrait fd-spotlight-portrait" data-reveal>
            <div class="fd-portrait-frame">
                <img src="{{ $spotlightPortrait }}" width="309" height="356" alt="{{ $introPortraitAlt ?? '' }}" loading="lazy" decoding="async">
            </div>
            <figcaption>
                <span>Founder</span>
                <strong>GECO Africa Ltd</strong>
                <small>Kigali · Since 2007</small>
            </figcaption>
        </figure>

        <div class="fd-spotlight-copy">
            <p class="eyebrow"><span class="eyebrow-line"></span> Our founder</p>
            <h2 class="fd-h2">
                @if (!empty($introTitlePrefix)){{ $introTitlePrefix }} @endif{{ $introFirstName ?? '' }}
                <em>{{ $introSurname ?? '' }}</em>
            </h2>
            @if (!empty($introRole))<p class="fd-spotlight-role">{{ $introRole }} · Founder &amp; Managing Director</p>@endif

            @foreach ($spotlightStory as $paragraph)
                <p class="fd-spotlight-text">{{ $paragraph }}</p>
            @endforeach

            @if (count($list($introCredentials ?? [])))
                <ul class="fd-spotlight-badges" aria-label="Professional credentials">
                    @foreach ($list($introCredentials) as $credential)<li>{{ $credential }}</li>@endforeach
                </ul>
            @endif

            <a class="button button-dark" href="{{ route('founder') }}">Read his full profile <span aria-hidden="true">→</span></a>
        </div>
    </div>

    @if (count($list($statsItems ?? [])))
        <div class="site-container">
            <div class="fd-spotlight-stats">
                @foreach ($list($statsItems) as $stat)
                    <div class="fd-stat" data-reveal>
                        <strong>{{ $stat['value'] ?? '' }}</strong>
                        <p>{{ $stat['label'] ?? '' }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</section>
