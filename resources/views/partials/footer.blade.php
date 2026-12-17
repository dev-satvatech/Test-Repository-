<footer class="site-footer">
    <div class="container">
        <div class="site-footer__top">
            <div class="site-footer__brand">
                @include('partials.logo', ['class' => 'logo--light'])
                <p>{{ $agency['description'] }}</p>
                <ul class="socials socials--light" role="list">
                    @foreach ($agency['social'] as $social)
                        <li>
                            <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $agency['name'] }} on {{ $social['name'] }} (opens in a new tab)">
                                <x-icon :name="$social['icon']" :size="18" />
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <nav class="site-footer__col" aria-label="Footer">
                <h2 class="site-footer__heading">Studio</h2>
                <ul role="list">
                    @foreach ($agency['navigation'] as $item)
                        <li><a href="#{{ $item['target'] }}">{{ $item['label'] }}</a></li>
                    @endforeach
                    <li><a href="#process">Process</a></li>
                </ul>
            </nav>

            <div class="site-footer__col">
                <h2 class="site-footer__heading">Services</h2>
                <ul role="list">
                    @foreach ($agency['services'] as $service)
                        <li><a href="#services">{{ $service['title'] }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div class="site-footer__col">
                <h2 class="site-footer__heading">Say hello</h2>
                <ul role="list">
                    <li><a href="mailto:{{ $agency['contact']['email'] }}">{{ $agency['contact']['email'] }}</a></li>
                    <li><a href="tel:{{ preg_replace('/[^\d+]/', '', $agency['contact']['phone']) }}">{{ $agency['contact']['phone'] }}</a></li>
                    <li>{{ $agency['contact']['location'] }}</li>
                </ul>
            </div>
        </div>

        <p class="site-footer__wordmark" aria-hidden="true">{{ $agency['name'] }}<span>.</span></p>

        <div class="site-footer__bottom">
            <p>&copy; {{ now()->year }} {{ $agency['name'] }} Studio. All rights reserved.</p>
            <p>Designed &amp; built with care in Lisbon.</p>
        </div>
    </div>
</footer>
