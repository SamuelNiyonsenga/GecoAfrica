@if (count($coreTeam) || count($supportingTeam))
    @php
        $teamCount = count($coreTeam) + count($supportingTeam);
    @endphp
    <section class="section about-team-section" id="our-team" aria-labelledby="about-team-title">
        <div class="site-container">
            <div class="section-heading about-team-heading">
                <div>
                    <p class="eyebrow"><span class="eyebrow-line"></span> The people behind the work</p>
                    <h2 id="about-team-title">Good work starts with <em>good people.</em></h2>
                </div>
                <div class="about-team-intro">
                    <p class="heading-aside">Meet the engineers, technicians and specialists who bring knowledge and care to every project.</p>
                    <span class="about-team-total"><strong>{{ str_pad((string) $teamCount, 2, '0', STR_PAD_LEFT) }}</strong> people making progress</span>
                </div>
            </div>

            @foreach (['Core team' => $coreTeam, 'Supporting team' => $supportingTeam] as $groupTitle => $members)
                @if (count($members))
                    <section class="about-team-group" aria-labelledby="team-{{ \Illuminate\Support\Str::slug($groupTitle) }}">
                        <div class="about-team-group-heading">
                            <h3 class="about-team-group-title" id="team-{{ \Illuminate\Support\Str::slug($groupTitle) }}">{{ $groupTitle }}</h3>
                            <span>{{ str_pad((string) count($members), 2, '0', STR_PAD_LEFT) }} {{ count($members) === 1 ? 'member' : 'members' }}</span>
                        </div>
                        <div class="about-team-grid">
                            @foreach ($members as $member)
                                @php
                                    $memberName = trim((string) (($member['shortName'] ?? '') ?: ($member['name'] ?? '')));
                                    $hasImage = !empty($member['image']) && ($member['hasImage'] ?? true);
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
                                <article class="about-team-card" data-reveal style="--team-delay: {{ min($loop->index, 5) * 90 }}ms">
                                    <div @class(['about-team-portrait', 'has-photo' => $hasImage])>
                                        @if ($hasImage)
                                            <img src="{{ asset(ltrim($member['image'], '/')) }}" alt="{{ $member['alt'] ?? $memberName }}" loading="lazy" decoding="async">
                                        @else
                                            <span aria-hidden="true">{{ $initials }}</span>
                                        @endif
                                    </div>
                                    <div class="about-team-card-body">
                                        <div class="about-team-card-meta">
                                            @if (!empty($member['role']))<span class="about-team-role">{{ $member['role'] }}</span>@endif
                                            <span class="about-team-photo-index" aria-hidden="true">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                        </div>
                                        <h4>{{ $memberName }}</h4>
                                        @if (!empty($member['qualification']))<p class="about-team-qualification">{{ $member['qualification'] }}</p>@endif
                                        @if (!empty($member['bio']))<p class="about-team-bio">{{ $member['bio'] }}</p>@endif
                                        @if (count($expertise))
                                            <ul class="about-team-expertise" aria-label="Areas of expertise">
                                                @foreach ($expertise as $area)
                                                    <li>{{ $area }}</li>
                                                @endforeach
                                            </ul>
                                        @endif
                                        @if (!empty($member['profile']) || !empty($member['focus']) || !empty($member['experience']))
                                            <details class="about-team-more">
                                                <summary>More about {{ $memberName }} <span aria-hidden="true">+</span></summary>
                                                <div class="about-team-more-content">
                                                    @if (!empty($member['profile']))<p>{{ $member['profile'] }}</p>@endif
                                                    @if (!empty($member['focus']))<p><strong>Professional focus</strong>{{ $member['focus'] }}</p>@endif
                                                    @if (!empty($member['experience']))<p><strong>Experience</strong>{{ $member['experience'] }}</p>@endif
                                                </div>
                                            </details>
                                        @endif
                                        @if (!empty($member['cv']) || count($socialLinks))
                                            <div class="about-team-links">
                                                @if (!empty($member['cv']))
                                                    <a href="{{ asset(ltrim($member['cv'], '/')) }}" target="_blank" rel="noopener">View CV <span aria-hidden="true">↗</span></a>
                                                @endif
                                                @foreach ($socialLinks as $link)
                                                    <a href="{{ $link['url'] }}" target="_blank" rel="noopener">{{ $link['label'] }} <span aria-hidden="true">↗</span></a>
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
