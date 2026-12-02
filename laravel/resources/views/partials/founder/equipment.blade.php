{{-- Equipment & capability. Shared by the founder page and the About page; content comes from the founder page's CMS fields. --}}
@php
    $list = static fn ($value): array => is_array($value) ? array_values($value) : [];
    $img = static fn (?string $path): ?string => ($path = trim((string) $path)) === '' ? null : asset($path);
    $rigImage = $img($equipmentRigImage ?? '');
@endphp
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
