{{-- Partners & clients. Shared by the founder page and the About page; content comes from the founder page's CMS fields. --}}
@php
    $list = static fn ($value): array => is_array($value) ? array_values($value) : [];
    $img = static fn (?string $path): ?string => ($path = trim((string) $path)) === '' ? null : asset($path);
@endphp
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
