@if (count($coreTeam) || count($supportingTeam))
    <section class="section about-team-section" id="our-team">
        <div class="site-container">
            <div class="section-heading about-team-heading">
                <div>
                    <p class="eyebrow"><span class="eyebrow-line"></span> The people behind our work</p>
                    <h2>Meet the <em>GECO Africa team.</em></h2>
                </div>
                <p class="heading-aside">Our core team and supporting specialists bring engineering, technical and operational experience to every project.</p>
            </div>

            @foreach (['Core team' => $coreTeam, 'Supporting team' => $supportingTeam] as $groupTitle => $members)
                @if (count($members))
                    <section class="about-team-group" aria-labelledby="team-{{ \Illuminate\Support\Str::slug($groupTitle) }}">
                        <h3 class="about-team-group-title" id="team-{{ \Illuminate\Support\Str::slug($groupTitle) }}">{{ $groupTitle }}</h3>
                        <div class="about-team-grid">
                            @foreach ($members as $member)
                                @php
                                    $memberName = trim((string) (($member['shortName'] ?? '') ?: ($member['name'] ?? '')));
                                    $initials = $member['initials'] ?? collect(preg_split('/\s+/', $memberName, -1, PREG_SPLIT_NO_EMPTY))
                                        ->take(2)
                                        ->map(static fn (string $word): string => mb_substr($word, 0, 1))
                                        ->implode('');
                                    $expertise = is_array($member['expertise'] ?? null) ? $member['expertise'] : [];
                                    $socialLinks = array_values(array_filter(
                                        is_array($member['socialLinks'] ?? null) ? $member['socialLinks'] : [],
                                        static function ($link): bool {
                                            if (!is_array($link)) {
                                                return false;
                                            }
                                            $url = trim((string) ($link['url'] ?? ''));
                                            return !empty($link['label'])
                                                && filter_var($url, FILTER_VALIDATE_URL) !== false
                                                && in_array(strtolower((string) parse_url($url, PHP_URL_SCHEME)), ['http', 'https'], true);
                                        }
                                    ));
                                @endphp
                                <article class="about-team-card">
                                    <div class="about-team-portrait">
                                        @if (!empty($member['image']) && ($member['hasImage'] ?? true))
                                            <img src="{{ asset(ltrim($member['image'], '/')) }}" alt="{{ $member['alt'] ?? $memberName }}" loading="lazy" decoding="async">
                                        @else
                                            <span aria-hidden="true">{{ $initials }}</span>
                                        @endif
                                    </div>
                                    <div class="about-team-card-body">
                                        @if (!empty($member['role']))<p class="about-team-role">{{ $member['role'] }}</p>@endif
                                        <h4>{{ $memberName }}</h4>
                                        @if (!empty($member['qualification']))<p class="about-team-qualification">{{ $member['qualification'] }}</p>@endif
                                        @if (!empty($member['bio']))<p class="about-team-bio">{{ $member['bio'] }}</p>@endif
                                        @if (!empty($member['experience']))<p class="about-team-experience">{{ $member['experience'] }}</p>@endif
                                        @if (count($expertise))
                                            <ul class="about-team-expertise" aria-label="Areas of expertise">
                                                @foreach ($expertise as $area)
                                                    <li>{{ $area }}</li>
                                                @endforeach
                                            </ul>
                                        @endif
                                        @if (!empty($member['cv']) || count($socialLinks))
                                            <div class="about-team-links">
                                                @if (!empty($member['cv']))
                                                    <a href="{{ asset(ltrim($member['cv'], '/')) }}" target="_blank" rel="noopener">View CV <span aria-hidden="true">↗</span></a>
                                                @endif
                                                @foreach ($socialLinks as $link)
                                                    @if (is_array($link) && !empty($link['label']) && !empty($link['url']))
                                                        <a href="{{ $link['url'] }}" target="_blank" rel="noopener">{{ $link['label'] }} <span aria-hidden="true">↗</span></a>
                                                    @endif
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </section>
                @endif
            @endforeach
        </div>
    </section>
@endif
