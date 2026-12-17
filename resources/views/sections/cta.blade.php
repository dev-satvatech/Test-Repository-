<section class="cta" aria-labelledby="cta-title">
    <div class="container">
        <div class="cta__panel" data-reveal>
            <div class="cta__bg" aria-hidden="true">
                <span class="cta__orb cta__orb--a" data-parallax="0.1"></span>
                <span class="cta__orb cta__orb--b" data-parallax="-0.1"></span>
                <span class="cta__rings"></span>
            </div>
            <p class="eyebrow eyebrow--light"><span>06</span> Let's collaborate</p>
            <h2 class="cta__title" id="cta-title">Have a great idea?<br><em class="serif">Let's make it happen.</em></h2>
            <p class="cta__text">
                Tell us where you want to go. We'll come back within one business day with thoughts, a rough plan and an
                honest estimate. No hard sell, ever.
            </p>
            <div class="cta__actions">
                <a href="#contact" class="btn btn--accent btn--lg"><span>Start Your Project</span><x-icon name="arrow-right" :size="18" /></a>
                <a href="mailto:{{ $agency['contact']['email'] }}" class="cta__mail">
                    <x-icon name="mail" :size="18" />{{ $agency['contact']['email'] }}
                </a>
            </div>
        </div>
    </div>
</section>
