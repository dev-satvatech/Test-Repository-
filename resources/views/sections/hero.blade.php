<section class="hero" id="home" aria-labelledby="hero-title">
    <div class="hero__bg" aria-hidden="true">
        <div class="hero__grid"></div>
        <div class="hero__glow hero__glow--a" data-parallax="0.12"></div>
        <div class="hero__glow hero__glow--b" data-parallax="-0.08"></div>
    </div>

    <div class="container hero__inner">
        <div class="hero__heading">
            <p class="pill hero__pill" data-animate style="--d: 0">
                <span class="pill__dot" aria-hidden="true"></span>
                Booking new projects for Q1 2027
            </p>

            <h1 class="hero__title" id="hero-title">
                <span class="line"><span data-animate style="--d: 1">Designing digital</span></span>
                <span class="line"><span data-animate style="--d: 2">experiences that <em class="serif">move</em></span></span>
                <span class="line"><span data-animate style="--d: 3">businesses forward.</span></span>
            </h1>
        </div>

        <div class="hero__content">
            <p class="hero__lead" data-animate style="--d: 5">
                {{ $agency['name'] }} is an independent UX/UI studio. We partner with ambitious teams to design products,
                websites and brands that are clear to use, beautiful to look at and built to grow.
            </p>

            <div class="hero__actions" data-animate style="--d: 6">
                <a href="#contact" class="btn btn--primary btn--lg">
                    <span>Start a Project</span><x-icon name="arrow-right" :size="18" />
                </a>
                <a href="#work" class="btn btn--ghost btn--lg">
                    <span>Explore Our Work</span><x-icon name="arrow-down" :size="18" />
                </a>
            </div>

            <div class="hero__trust" data-animate style="--d: 7">
                <div class="avatar-stack" aria-hidden="true">
                    @foreach (array_slice($agency['testimonials'], 0, 4) as $person)
                        <span class="avatar avatar--sm avatar--{{ $loop->index % 4 }}">{{ collect(explode(' ', $person['name']))->map(fn ($p) => mb_substr($p, 0, 1))->take(2)->join('') }}</span>
                    @endforeach
                </div>
                <dl class="hero__stats">
                    @foreach ($agency['hero_stats'] as $stat)
                        <div class="hero__stat">
                            <dt class="visually-hidden">{{ $stat['label'] }}</dt>
                            <dd>
                                <strong><span data-counter="{{ $stat['value'] }}" data-decimals="{{ $stat['decimals'] }}">{{ $stat['value'] }}</span>{{ $stat['suffix'] }}</strong>
                                <span>{{ $stat['label'] }}</span>
                            </dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </div>

        {{-- Hero visual: layered UI mockup composition built in HTML/CSS --}}
        <div class="hero__visual" aria-hidden="true" data-animate style="--d: 3">
            <div class="mock mock--dashboard" data-parallax="0.04">
                <div class="mock__bar"><i></i><i></i><i></i><span>app.aurora.finance</span></div>
                <div class="mock__body">
                    <aside class="mock__side">
                        <b class="mock__logo"></b>
                        <i class="is-active"></i><i></i><i></i><i></i>
                    </aside>
                    <div class="mock__main">
                        <div class="mock__row">
                            <div>
                                <small>Total balance</small>
                                <strong>$48,295.<span>20</span></strong>
                            </div>
                            <span class="mock__badge">+12.4%</span>
                        </div>
                        <svg class="mock__chart" viewBox="0 0 300 110" preserveAspectRatio="none">
                            <defs>
                                <linearGradient id="heroChartFill" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0" stop-color="#5b4bff" stop-opacity=".35"/>
                                    <stop offset="1" stop-color="#5b4bff" stop-opacity="0"/>
                                </linearGradient>
                            </defs>
                            <path d="M0 88 C30 80 45 92 70 70 S110 40 135 52 175 78 200 50 240 16 265 26 290 20 300 12 V110 H0Z" fill="url(#heroChartFill)"/>
                            <path class="mock__line" d="M0 88 C30 80 45 92 70 70 S110 40 135 52 175 78 200 50 240 16 265 26 290 20 300 12" fill="none" stroke="#5b4bff" stroke-width="2.5" stroke-linecap="round"/>
                            <circle cx="265" cy="26" r="5" fill="#fff" stroke="#5b4bff" stroke-width="2.5"/>
                        </svg>
                        <div class="mock__tiles">
                            <div><small>Savings</small><b>$12.4k</b><em style="--w: 72%"></em></div>
                            <div><small>Invest</small><b>$8.9k</b><em style="--w: 48%"></em></div>
                            <div><small>Cards</small><b>3</b><em style="--w: 30%"></em></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mock mock--phone" data-parallax="0.1">
                <div class="mock__notch"></div>
                <small>Good morning, Sofia</small>
                <strong>Your week at a glance</strong>
                <div class="mock__ring">
                    <svg viewBox="0 0 80 80"><circle cx="40" cy="40" r="32" stroke="rgba(255,255,255,.12)" stroke-width="8" fill="none"/><circle class="mock__ring-progress" cx="40" cy="40" r="32" stroke="#c6f432" stroke-width="8" fill="none" stroke-linecap="round" stroke-dasharray="201" stroke-dashoffset="56" transform="rotate(-90 40 40)"/></svg>
                    <span>72%</span>
                </div>
                <ul>
                    <li><i style="--c: #ff8a5b"></i>Groceries<b>−$84</b></li>
                    <li><i style="--c: #5b4bff"></i>Salary<b>+$4,200</b></li>
                    <li><i style="--c: #2ec4b6"></i>Transport<b>−$22</b></li>
                </ul>
            </div>

            <div class="mock mock--palette" data-parallax="0.16">
                <span style="--c: #0d0d12"></span>
                <span style="--c: #5b4bff"></span>
                <span style="--c: #c6f432"></span>
                <span style="--c: #ff8a5b"></span>
                <small>Brand palette</small>
            </div>

            <div class="mock mock--type" data-parallax="-0.06">
                <span class="serif">Aa</span>
                <small>Instrument Serif<br>Inter Tight</small>
            </div>

            <div class="mock mock--cursor" data-parallax="0.2">
                <svg viewBox="0 0 24 24" width="22" height="22"><path d="M4 2l16 9-7 2-3 7z" fill="#5b4bff" stroke="#fff" stroke-width="1.5" stroke-linejoin="round"/></svg>
                <span>Ana · Designer</span>
            </div>
        </div>
    </div>

    <div class="hero__clients">
        <div class="container">
            <p class="hero__clients-label">Trusted by forward-thinking teams</p>
        </div>
        <div class="marquee" aria-label="Selected clients">
            <ul class="marquee__track" role="list">
                @foreach ($agency['clients'] as $client)
                    <li>{{ $client }}</li>
                @endforeach
                @foreach ($agency['clients'] as $client)
                    <li aria-hidden="true">{{ $client }}</li>
                @endforeach
            </ul>
        </div>
    </div>
</section>
