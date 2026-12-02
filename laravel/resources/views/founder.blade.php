@extends('layouts.site')

@php
    $list = static fn ($value): array => is_array($value) ? array_values($value) : [];
    $link = static fn (?string $url, string $fallback = '/contact'): string => ($url = trim((string) $url)) === '' ? url($fallback) : (preg_match('#^(https?:|mailto:|tel:|\#)#i', $url) ? $url : url($url));
    $img = static fn (?string $path): ?string => ($path = trim((string) $path)) === '' ? null : asset($path);
    $portrait = $img($introPortrait ?? '') ?? asset('images/team/jean-kizito.png');
    $rigImage = $img($equipmentRigImage ?? '');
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
                <a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span><a href="{{ route('team') }}">Team</a><span aria-hidden="true">/</span><span aria-current="page">{{ $introFirstName ?? 'Jean Kizito' }}</span>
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
                    <p class="fd-log-legend" aria-hidden="true"><span></span> Each layer is one chapter of his record, newest at the surface.</p>
                </div>

                <ol class="fd-log">
                    @foreach ($list($careerItems) as $item)
                        <li class="fd-log-layer fd-log-layer-{{ ($loop->index % 5) + 1 }}" data-reveal>
                            <div class="fd-log-depth" aria-hidden="true"><span>{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span></div>
                            <div class="fd-log-band" aria-hidden="true"></div>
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
                    <a class="fd-text-link fd-text-link-light" href="{{ route('projects') }}">All GECO projects <span aria-hidden="true">→</span></a>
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

    {{-- ============ Equipment ============ --}}
    <section class="section fd-equipment" id="equipment">
        <div class="site-container">
            <div class="section-heading">
                <div>
                    <p class="eyebrow"><span class="eyebrow-line"></span> {{ $equipmentEyebrow ?? '' }}</p>
                    <h2>{{ $equipmentHeading ?? '' }} <em>{{ $equipmentAccentHeading ?? '' }}</em></h2>
                </div>
                @if (!empty($equipmentIntro))<p class="heading-aside">{{ $equipmentIntro }}</p>@endif
            </div>

            @if (!empty($equipmentRigTitle))
                <article class="fd-rig" data-reveal>
                    @if ($rigImage)
                        <div class="fd-rig-photo">
                            <img src="{{ $rigImage }}" width="1430" height="1073" alt="{{ $equipmentRigImageAlt ?? '' }}" loading="lazy" decoding="async">
                            <span class="fd-rig-badge">Partner fleet</span>
                        </div>
                    @endif
                    <div class="fd-rig-sheet">
                        <p class="fd-rig-kicker">Specification sheet</p>
                        <h3>{{ $equipmentRigTitle }}</h3>
                        @if (!empty($equipmentRigProvider))<p class="fd-rig-provider">{{ $equipmentRigProvider }}</p>@endif
                        @if (!empty($equipmentRigText))<p class="fd-rig-text">{{ $equipmentRigText }}</p>@endif
                        @if (count($list($equipmentRigSpecs ?? [])))
                            <dl class="fd-spec-table">
                                @foreach ($list($equipmentRigSpecs) as $spec)
                                    <div><dt>{{ $spec['label'] ?? '' }}</dt><dd>{{ $spec['value'] ?? '' }}</dd></div>
                                @endforeach
                            </dl>
                            <p class="fd-spec-note">Depths are rated capacities for straight, vertical holes; actual depth depends on ground conditions.</p>
                        @endif
                    </div>
                </article>
            @endif

            @if (count($list($equipmentOwned ?? [])))
                <h3 class="fd-subheading"><span>Owned &amp; operated by GECO Africa</span></h3>
                <div class="fd-equipment-grid">
                    @foreach ($list($equipmentOwned) as $equipment)
                        @php $equipmentImage = $img($equipment['image'] ?? ''); @endphp
                        <article class="fd-equipment-card" data-reveal>
                            @if ($equipmentImage)
                                <div class="fd-equipment-photo">
                                    <img src="{{ $equipmentImage }}" width="800" height="560" alt="{{ $equipment['imageAlt'] ?? '' }}" loading="lazy" decoding="async">
                                </div>
                            @else
                                <div class="fd-equipment-photo fd-equipment-photo-blank" aria-hidden="true">
                                    <span>{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                </div>
                            @endif
                            <div class="fd-equipment-body">
                                <h4>{{ $equipment['title'] ?? '' }}</h4>
                                <p>{{ $equipment['text'] ?? '' }}</p>
                                @if (count($list($equipment['specs'] ?? [])))
                                    <ul>
                                        @foreach ($list($equipment['specs']) as $spec)<li>{{ $spec }}</li>@endforeach
                                    </ul>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif

            @if (count($list($equipmentGallery ?? [])))
                <div class="fd-gallery" aria-label="Equipment in the field">
                    @foreach ($list($equipmentGallery) as $photo)
                        @if ($src = $img($photo['image'] ?? ''))
                            <figure data-reveal>
                                <img src="{{ $src }}" width="800" height="600" alt="{{ $photo['alt'] ?? '' }}" loading="lazy" decoding="async">
                                @if (!empty($photo['caption']))<figcaption>{{ $photo['caption'] }}</figcaption>@endif
                            </figure>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- ============ Partners & clients ============ --}}
    <section class="section fd-partners" id="partners">
        <div class="site-container">
            <div class="section-heading">
                <div>
                    <p class="eyebrow"><span class="eyebrow-line"></span> {{ $partnerNetworkEyebrow ?? '' }}</p>
                    <h2>{{ $partnerNetworkHeading ?? '' }} <em>{{ $partnerNetworkAccentHeading ?? '' }}</em></h2>
                </div>
                @if (!empty($partnerNetworkIntro))<p class="heading-aside">{{ $partnerNetworkIntro }}</p>@endif
            </div>

            @if (count($list($partners ?? [])))
                <ul class="fd-partner-logos" aria-label="GECO Africa partners">
                    @foreach ($list($partners) as $partner)
                        <li data-reveal>
                            @php $partnerUrl = trim((string) ($partner['website'] ?? '')); @endphp
                            @if ($partnerUrl !== '')<a href="{{ $partnerUrl }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $partner['name'] ?? 'Partner' }} official website (opens in a new tab)">@else<div>@endif
                                <span class="fd-partner-logo"><img src="{{ asset($partner['image'] ?? 'images/placeholder.svg') }}" width="300" height="190" alt="{{ $partner['alt'] ?? ($partner['name'] ?? '') }}" loading="lazy" decoding="async"></span>
                                <span class="fd-partner-name">{{ $partner['name'] ?? '' }}</span>
                                @if (!empty($partner['category']))<small>{{ $partner['category'] }}</small>@endif
                            @if ($partnerUrl !== '')</a>@else</div>@endif
                        </li>
                    @endforeach
                </ul>
            @endif

            @if (count($list($partnerNetworkGroups ?? [])))
                <div class="fd-network">
                    @foreach ($list($partnerNetworkGroups) as $group)
                        <div class="fd-network-group" data-reveal>
                            <h3>{{ $group['label'] ?? '' }}</h3>
                            <ul>
                                @foreach ($list($group['names'] ?? []) as $name)<li>{{ $name }}</li>@endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>
            @endif

            <p class="fd-partners-more"><a class="text-link" href="{{ route('partners') }}">Read about our partners <span aria-hidden="true">→</span></a></p>
        </div>
    </section>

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
