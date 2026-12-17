<header class="site-header" data-header>
    <div class="container site-header__inner">
        @include('partials.logo')

        <nav class="nav" id="primary-nav" aria-label="Primary" data-nav>
            <ul class="nav__list" role="list">
                @foreach ($agency['navigation'] as $index => $item)
                    <li style="--i: {{ $index }}">
                        <a class="nav__link" href="#{{ $item['target'] }}" data-nav-link>{{ $item['label'] }}</a>
                    </li>
                @endforeach
            </ul>
            <div class="nav__mobile-footer">
                <a href="mailto:{{ $agency['contact']['email'] }}" class="nav__mobile-email">{{ $agency['contact']['email'] }}</a>
                <a href="#contact" class="btn btn--accent btn--block" data-nav-link>
                    <span>Let's Talk</span><x-icon name="arrow-up-right" :size="18" />
                </a>
            </div>
        </nav>

        <div class="site-header__actions">
            <a href="#contact" class="btn btn--primary btn--sm site-header__cta">
                <span>Let's Talk</span><x-icon name="arrow-up-right" :size="16" />
            </a>
            <button class="hamburger" type="button" aria-controls="primary-nav" aria-expanded="false" aria-label="Open menu" data-nav-toggle>
                <span class="hamburger__line"></span>
                <span class="hamburger__line"></span>
            </button>
        </div>
    </div>
</header>
