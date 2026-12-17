<section class="section about" id="about" aria-labelledby="about-title">
    <div class="container">
        <div class="section-head section-head--split">
            <div>
                <p class="eyebrow" data-reveal><span>01</span> About the studio</p>
                <h2 class="section-title" id="about-title" data-reveal>
                    We design with <em class="serif">intention</em>, so every pixel earns its place.
                </h2>
            </div>
            <p class="section-lead" data-reveal>
                Founded in 2014, {{ $agency['name'] }} is a team of 24 designers, strategists and researchers. We believe great
                digital experiences sit where business goals, human needs and visual craft meet.
            </p>
        </div>

        <div class="about__grid">
            <figure class="about__visual" data-reveal>
                <img src="{{ asset('images/about-studio.svg') }}" alt="Illustration of the Formline studio workspace with design boards, wireframes and a team collaborating" width="720" height="820" loading="lazy" decoding="async">
                <figcaption class="about__caption">
                    <x-icon name="sparkles" :size="18" />
                    <span>Awwwards Site of the Day ×6</span>
                </figcaption>
            </figure>

            <div class="about__content">
                <div class="about__block" data-reveal>
                    <h3>Our vision</h3>
                    <p>
                        A digital world that feels simpler, kinder and more human. We help companies get there by turning
                        complexity into clarity, one interface at a time.
                    </p>
                </div>
                <div class="about__block" data-reveal>
                    <h3>Our philosophy</h3>
                    <p>
                        Form follows understanding. We research before we sketch, prototype before we polish, and measure
                        after we launch. Minimal where it helps focus, expressive where it builds emotion.
                    </p>
                </div>

                <ul class="strengths" role="list">
                    @foreach ($agency['strengths'] as $strength)
                        <li class="strengths__item" data-reveal style="--d: {{ $loop->index }}">
                            <span class="strengths__check"><x-icon name="check" :size="16" :stroke="2.5" /></span>
                            <div>
                                <h4>{{ $strength['title'] }}</h4>
                                <p>{{ $strength['text'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <dl class="stats">
            @foreach ($agency['about_stats'] as $stat)
                <div class="stats__item" data-reveal style="--d: {{ $loop->index }}">
                    <dt>{{ $stat['label'] }}</dt>
                    <dd><span data-counter="{{ $stat['value'] }}">{{ $stat['value'] }}</span>{{ $stat['suffix'] }}</dd>
                </div>
            @endforeach
        </dl>
    </div>
</section>
