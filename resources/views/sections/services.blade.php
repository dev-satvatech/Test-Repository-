<section class="section section--dark services" id="services" aria-labelledby="services-title">
    <div class="services__glow" aria-hidden="true" data-parallax="0.08"></div>
    <div class="container">
        <div class="section-head section-head--split">
            <div>
                <p class="eyebrow eyebrow--light" data-reveal><span>02</span> What we do</p>
                <h2 class="section-title" id="services-title" data-reveal>
                    End-to-end design for products that <em class="serif">matter</em>.
                </h2>
            </div>
            <p class="section-lead" data-reveal>
                From the first workshop to the final pixel, we cover every layer of the experience. Engage us for a single
                discipline or the whole journey.
            </p>
        </div>

        <ul class="services__grid" role="list">
            @foreach ($agency['services'] as $service)
                <li class="service-card" data-reveal style="--d: {{ $loop->index % 3 }}" data-tilt>
                    <span class="service-card__index">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <span class="service-card__icon"><x-icon :name="$service['icon']" :size="26" /></span>
                    <h3 class="service-card__title">{{ $service['title'] }}</h3>
                    <p class="service-card__text">{{ $service['text'] }}</p>
                    <ul class="service-card__tags" role="list">
                        @foreach ($service['tags'] as $tag)
                            <li>{{ $tag }}</li>
                        @endforeach
                    </ul>
                    <a href="#contact" class="service-card__link" aria-label="Start a {{ $service['title'] }} project">
                        <x-icon name="arrow-up-right" :size="20" />
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</section>
