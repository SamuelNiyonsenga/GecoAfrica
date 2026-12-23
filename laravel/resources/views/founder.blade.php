@extends('layouts.site')

@php
    $list = static fn ($value): array => is_array($value) ? array_values($value) : [];
    $link = static fn (?string $url, string $fallback = '/contact'): string => ($url = trim((string) $url)) === '' ? url($fallback) : (preg_match('#^(https?:|mailto:|tel:|\#)#i', $url) ? $url : url($url));
    $img = static fn (?string $path): ?string => ($path = trim((string) $path)) === '' ? null : asset($path);
    $portrait = $img($introPortrait ?? '') ?? asset('images/team/jean-kizito.png');
@endphp

@push('head')
    <link rel="stylesheet" href="{{ asset('css/founder.css') }}?v={{ filemtime(public_path('css/founder.css')) }}">
@endpush

@section('content')
<main id="main-content" class="founder-page">

    {{-- ============ Introduction ============ --}}
    <section class="fd-hero">
        <div class="fd-hero-strata" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i></div>
        <div class="site-container">
            <nav class="breadcrumbs fd-breadcrumbs" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span><a href="{{ route('about') }}">About</a><span aria-hidden="true">/</span><span aria-current="page">{{ $introFirstName ?? 'Jean Kizito' }}</span>
            </nav>

            <div class="fd-hero-grid">
                <div class="fd-hero-copy">
                    <p class="eyebrow eyebrow-light"><span class="eyebrow-line"></span> {{ $introEyebrow ?? '' }}</p>
                    <h1 class="fd-name">
                        @if (!empty($introTitlePrefix))<span class="fd-name-prefix">{{ $introTitlePrefix }}</span>@endif
                        <span class="fd-name-first">{{ $introFirstName ?? '' }}</span>
                        <em class="fd-name-last">{{ $introSurname ?? '' }}</em>
                    </h1>
                    @if (!empty($introRole))<p class="fd-role">{{ $introRole }}</p>@endif
                    <p class="fd-lede">{{ $introLede ?? '' }}</p>
                    <div class="hero-actions">
                        <a class="button button-bright" href="{{ $link($introPrimaryLinkUrl ?? '') }}">{{ $introPrimaryLinkLabel ?? 'Discuss a project' }} <span aria-hidden="true">→</span></a>
                        <a class="fd-text-link" href="#career">{{ $introSecondaryLinkLabel ?? 'Explore his career' }} <span aria-hidden="true">↓</span></a>
                    </div>
                </div>

                <figure class="fd-portrait">
                    <div class="fd-portrait-frame">
                        <img src="{{ $portrait }}" width="309" height="356" alt="{{ $introPortraitAlt ?? '' }}" fetchpriority="high" decoding="async">
                    </div>
                    <figcaption>
                        <span>Founder</span>
                        <strong>GECO Africa Ltd</strong>
                        <small>Kigali · Since 2007</small>
                    </figcaption>
                </figure>
            </div>

            @if (count($list($introCredentials ?? [])))
                <ul class="fd-credential-badges" aria-label="Professional credentials">
                    @foreach ($list($introCredentials) as $credential)
                        <li>{{ $credential }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>

    {{-- ============ Key figures ============ --}}
    @if (count($list($statsItems ?? [])))
        <section class="fd-stats" aria-label="Key figures">
            <div class="site-container fd-stats-grid">
                @foreach ($list($statsItems) as $stat)
                    <div class="fd-stat" data-reveal>
                        <span class="fd-stat-index" aria-hidden="true">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <strong>{{ $stat['value'] ?? '' }}</strong>
                        <p>{{ $stat['label'] ?? '' }}</p>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- ============ Story ============ --}}
    <section class="section fd-story" id="story">
        <div class="site-container fd-story-grid">
            <div class="fd-story-aside">
                <p class="eyebrow"><span class="eyebrow-line"></span> {{ $storyEyebrow ?? '' }}</p>
                <h2 class="fd-h2">{{ $storyHeading ?? '' }} <em>{{ $storyAccentHeading ?? '' }}</em></h2>
                @if (!empty($storyQuote))
                    <blockquote class="fd-quote">
                        <p>“{{ $storyQuote }}”</p>
                        @if (!empty($storyQuoteSource))<footer>{{ $storyQuoteSource }}</footer>@endif
                    </blockquote>
                @endif
            </div>
            <div class="fd-story-body" data-reveal>
                @foreach ($list($storyParagraphs ?? []) as $paragraph)
                    <p @class(['fd-story-first' => $loop->first])>{{ $paragraph }}</p>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============ Expertise ============ --}}
    @if (count($list($expertiseAreas ?? [])))
        <section class="section fd-expertise" id="expertise">
            <div class="site-container">
                <div class="section-heading">
                    <div>
                        <p class="eyebrow"><span class="eyebrow-line"></span> {{ $expertiseEyebrow ?? '' }}</p>
                        <h2>{{ $expertiseHeading ?? '' }} <em>{{ $expertiseAccentHeading ?? '' }}</em></h2>
                    </div>
                    @if (!empty($expertiseIntro))<p class="heading-aside">{{ $expertiseIntro }}</p>@endif
                </div>

                <div class="fd-expertise-grid">
                    @foreach ($list($expertiseAreas) as $area)
                        <article class="fd-expertise-card" data-reveal>
                            <span class="fd-card-index" aria-hidden="true">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <h3>{{ $area['title'] ?? '' }}</h3>
                            <p>{{ $area['text'] ?? '' }}</p>
                            @if (count($list($area['tags'] ?? [])))
                                <ul class="fd-tags" aria-label="Key skills">
                                    @foreach ($list($area['tags']) as $tag)<li>{{ $tag }}</li>@endforeach
                                </ul>
                            @endif
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ============ Career: drawn as a borehole log ============ --}}
    @if (count($list($careerItems ?? [])))
        <section class="section fd-career" id="career">
            <div class="site-container fd-career-grid">
                <div class="fd-career-heading">
                    <p class="eyebrow"><span class="eyebrow-line"></span> {{ $careerEyebrow ?? '' }}</p>
                    <h2 class="fd-h2">{{ $careerHeading ?? '' }} <em>{{ $careerAccentHeading ?? '' }}</em></h2>
                    @if (!empty($careerIntro))<p>{{ $careerIntro }}</p>@endif
                    <p class="fd-log-legend" aria-hidden="true"><span></span> Read it like a borehole log: newest layer at the surface.</p>
                </div>

                <ol class="fd-log">
                    @foreach ($list($careerItems) as $item)
                        <li @class(['fd-log-layer', 'fd-log-layer-'.(($loop->index % 5) + 1), 'fd-log-left' => $loop->odd, 'fd-log-right' => $loop->even]) data-reveal>
                            <div class="fd-log-band" aria-hidden="true"></div>
                            <div class="fd-log-depth" aria-hidden="true"><span>{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span></div>
                            <p class="fd-log-side" aria-hidden="true">{{ $item['period'] ?? '' }}</p>
                            <div class="fd-log-content">
                                <p class="fd-log-period">{{ $item['period'] ?? '' }}</p>
                                <h3>{{ $item['role'] ?? '' }}</h3>
                                <p class="fd-log-project">{{ $item['project'] ?? '' }}</p>
                                @if (!empty($item['organisation']))<p class="fd-log-org">{{ $item['organisation'] }}</p>@endif
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>
    @endif

    {{-- ============ Landmark projects ============ --}}
    @if (count($list($landmarkProjects ?? [])))
        <section class="section fd-landmarks" id="landmarks">
            <div class="site-container">
                <div class="section-heading">
                    <div>
                        <p class="eyebrow eyebrow-light"><span class="eyebrow-line"></span> {{ $landmarkEyebrow ?? '' }}</p>
                        <h2>{{ $landmarkHeading ?? '' }} <em>{{ $landmarkAccentHeading ?? '' }}</em></h2>
                    </div>
                    <a class="fd-text-link fd-text-link-light" href="{{ route('projects') }}">All GECO Africa projects <span aria-hidden="true">→</span></a>
                </div>
                <ul class="fd-landmark-grid">
                    @foreach ($list($landmarkProjects) as $project)
                        <li class="fd-landmark" data-reveal>
                            <span class="fd-landmark-cat">{{ $project['category'] ?? '' }}</span>
                            <strong>{{ $project['name'] ?? '' }}</strong>
                            <small>{{ $project['detail'] ?? '' }}</small>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    @include('partials.founder.equipment')

    @include('partials.founder.partners')

    {{-- ============ Credentials ============ --}}
    <section class="section fd-credentials" id="credentials">
        <div class="site-container fd-credentials-grid">
            <div>
                <p class="eyebrow"><span class="eyebrow-line"></span> {{ $credentialsEyebrow ?? '' }}</p>
                <h2 class="fd-h2">{{ $credentialsHeading ?? '' }} <em>{{ $credentialsAccentHeading ?? '' }}</em></h2>
                @if (count($list($credentialsLanguages ?? [])))
                    <div class="fd-languages">
                        <p class="fd-languages-label">Working languages</p>
                        <ul>
                            @foreach ($list($credentialsLanguages) as $language)
                                <li><strong>{{ $language['language'] ?? '' }}</strong><span>{{ $language['level'] ?? '' }}</span></li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
            <ol class="fd-credential-list">
                @foreach ($list($credentialsItems ?? []) as $credential)
                    <li data-reveal>
                        <span class="fd-credential-year">{{ $credential['year'] ?? '' }}</span>
                        <div>
                            <h3>{{ $credential['title'] ?? '' }}</h3>
                            <p>{{ $credential['detail'] ?? '' }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- ============ Closing call to action ============ --}}
    <section class="fd-cta">
        <div class="site-container fd-cta-inner">
            <div>
                <p class="eyebrow eyebrow-light"><span class="eyebrow-line"></span> {{ $ctaEyebrow ?? '' }}</p>
                <h2>{{ $ctaHeading ?? '' }} <em>{{ $ctaAccentHeading ?? '' }}</em></h2>
            </div>
            <div>
                @if (!empty($ctaText))<p>{{ $ctaText }}</p>@endif
                <a class="button button-bright" href="{{ $link($ctaLinkUrl ?? '') }}">{{ $ctaLinkLabel ?? 'Contact GECO Africa' }} <span aria-hidden="true">↗</span></a>
                <a class="fd-cta-phone" href="tel:{{ preg_replace('/[^0-9+]/', '', $sitePrimaryPhone) }}">{{ $sitePrimaryPhone }}</a>
            </div>
        </div>
    </section>
</main>
@endsection
