<section class="section testimonials" id="testimonials" aria-labelledby="testimonials-title">
    <div class="container">
        <div class="section-head section-head--split">
            <div>
                <p class="eyebrow" data-reveal><span>05</span> Client stories</p>
                <h2 class="section-title" id="testimonials-title" data-reveal>
                    Kind words from <em class="serif">people</em> we've built with.
                </h2>
            </div>
            <div class="slider-controls" data-reveal>
                <button type="button" class="icon-btn" data-slider-prev aria-label="Previous testimonial" aria-controls="testimonial-track">
                    <x-icon name="chevron-left" :size="20" />
                </button>
                <button type="button" class="icon-btn" data-slider-next aria-label="Next testimonial" aria-controls="testimonial-track">
                    <x-icon name="chevron-right" :size="20" />
                </button>
            </div>
        </div>
    </div>

    <div class="slider" data-slider data-reveal>
        <ul class="slider__track" id="testimonial-track" role="list" tabindex="0" aria-label="Testimonials, scroll horizontally" aria-roledescription="carousel" data-slider-track>
            @foreach ($agency['testimonials'] as $t)
                <li class="testimonial" aria-roledescription="slide" aria-label="{{ $loop->iteration }} of {{ $loop->count }}">
                    <figure>
                        <div class="testimonial__top">
                            <div class="stars" role="img" aria-label="Rated {{ $t['rating'] }} out of 5">
                                @for ($i = 1; $i <= 5; $i++)
                                    @php $fill = $t['rating'] >= $i ? 'full' : ($t['rating'] >= $i - 0.5 ? 'half' : 'empty'); @endphp
                                    <svg class="star star--{{ $fill }}" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true">
                                        <defs><linearGradient id="half-{{ $loop->index }}-{{ $i }}"><stop offset="50%" stop-color="currentColor"/><stop offset="50%" stop-color="transparent"/></linearGradient></defs>
                                        <path d="M11.48 3.5a.56.56 0 0 1 1.04 0l2.13 5.11a.56.56 0 0 0 .48.35l5.52.44c.5.04.7.66.32.99l-4.2 3.6a.56.56 0 0 0-.18.56l1.28 5.39a.56.56 0 0 1-.84.61l-4.73-2.89a.56.56 0 0 0-.59 0l-4.72 2.89a.56.56 0 0 1-.84-.61l1.28-5.39a.56.56 0 0 0-.18-.56l-4.2-3.6a.56.56 0 0 1 .32-.99l5.52-.44a.56.56 0 0 0 .48-.35z"
                                              fill="{{ $fill === 'full' ? 'currentColor' : ($fill === 'half' ? 'url(#half-'.$loop->index.'-'.$i.')' : 'none') }}" stroke="currentColor" stroke-width="1.5"/>
                                    </svg>
                                @endfor
                            </div>
                            <x-icon name="quote" :size="28" class="testimonial__quote-icon" />
                        </div>
                        <blockquote class="testimonial__quote">
                            <p>{{ $t['quote'] }}</p>
                        </blockquote>
                        <figcaption class="testimonial__author">
                            @if ($t['avatar'])
                                <img class="avatar" src="{{ asset($t['avatar']) }}" alt="{{ $t['name'] }}" width="48" height="48" loading="lazy">
                            @else
                                <span class="avatar avatar--{{ $loop->index % 4 }}" aria-hidden="true">{{ collect(explode(' ', $t['name']))->map(fn ($p) => mb_substr($p, 0, 1))->take(2)->join('') }}</span>
                            @endif
                            <span>
                                <strong>{{ $t['name'] }}</strong>
                                <small>{{ $t['role'] }}, {{ $t['company'] }}</small>
                            </span>
                        </figcaption>
                    </figure>
                </li>
            @endforeach
        </ul>
        <div class="container">
            <div class="slider__dots" role="group" aria-label="Choose testimonial" data-slider-dots>
                @foreach ($agency['testimonials'] as $t)
                    <button type="button" class="slider__dot {{ $loop->first ? 'is-active' : '' }}" aria-label="Show testimonial from {{ $t['name'] }}" aria-current="{{ $loop->first ? 'true' : 'false' }}" data-slider-dot="{{ $loop->index }}"></button>
                @endforeach
            </div>
        </div>
    </div>
</section>
