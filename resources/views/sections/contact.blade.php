<section class="section contact" id="contact" aria-labelledby="contact-title">
    <div class="container contact__grid">
        <div class="contact__info">
            <p class="eyebrow" data-reveal><span>07</span> Contact</p>
            <h2 class="section-title" id="contact-title" data-reveal>Tell us about your <em class="serif">project</em>.</h2>
            <p class="section-lead" data-reveal>
                Share a few details and a senior designer will get back to you within one business day. Prefer email? Write
                to us directly.
            </p>

            <ul class="contact__list" role="list" data-reveal>
                <li>
                    <span class="contact__icon"><x-icon name="mail" :size="20" /></span>
                    <span><small>Email</small><a href="mailto:{{ $agency['contact']['email'] }}">{{ $agency['contact']['email'] }}</a></span>
                </li>
                <li>
                    <span class="contact__icon"><x-icon name="phone" :size="20" /></span>
                    <span><small>Phone</small><a href="tel:{{ preg_replace('/[^\d+]/', '', $agency['contact']['phone']) }}">{{ $agency['contact']['phone'] }}</a></span>
                </li>
                <li>
                    <span class="contact__icon"><x-icon name="map-pin" :size="20" /></span>
                    <span><small>Studio</small>{{ $agency['contact']['location'] }}</span>
                </li>
                <li>
                    <span class="contact__icon"><x-icon name="clock" :size="20" /></span>
                    <span><small>Hours</small>{{ $agency['contact']['hours'] }}</span>
                </li>
            </ul>

            <ul class="socials" role="list" data-reveal>
                @foreach ($agency['social'] as $social)
                    <li>
                        <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $agency['name'] }} on {{ $social['name'] }} (opens in a new tab)">
                            <x-icon :name="$social['icon']" :size="18" />
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="contact__form-wrap" data-reveal>
            <form class="contact-form" action="{{ route('contact.store') }}" method="POST" novalidate data-contact-form>
                @csrf

                <div class="form-alert form-alert--success" role="status" data-form-success @unless (session('contact_success')) hidden @endunless>
                    <x-icon name="check-circle" :size="20" />
                    <p data-form-success-text>{{ session('contact_success') }}</p>
                </div>
                <div class="form-alert form-alert--error" role="alert" data-form-error @unless ($errors->any()) hidden @endunless>
                    <x-icon name="alert-circle" :size="20" />
                    <p data-form-error-text>Please fix the highlighted fields and try again.</p>
                </div>

                <div class="contact-form__grid">
                    <x-form-field name="full_name" label="Full name" required placeholder="Jane Cooper" autocomplete="name" />
                    <x-form-field name="email" label="Email address" type="email" required placeholder="jane@company.com" autocomplete="email" />
                    <x-form-field name="company" label="Company name" placeholder="Company Inc." autocomplete="organization" class="field--full" />
                    <x-form-field name="project_type" label="Project type" type="select" required :options="$projectTypes" placeholder="Select a project type" />
                    <x-form-field name="budget_range" label="Budget range" type="select" required :options="$budgetRanges" placeholder="Select a budget" />
                    <x-form-field name="message" label="Project details" type="textarea" required class="field--full"
                                  placeholder="What are you building, who is it for, and when do you hope to launch?" />
                </div>

                {{-- Honeypot field for bots; hidden from people and assistive tech --}}
                <div class="hp-field" aria-hidden="true">
                    <label for="field-website">Website</label>
                    <input type="text" id="field-website" name="website" tabindex="-1" autocomplete="off">
                </div>

                <div class="contact-form__footer">
                    <p class="contact-form__note">By sending this form you agree that we may contact you about your project. We never share your data.</p>
                    <button type="submit" class="btn btn--primary btn--lg contact-form__submit" data-submit>
                        <span data-submit-label>Send Message</span>
                        <x-icon name="send" :size="18" />
                        <span class="spinner" aria-hidden="true"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
