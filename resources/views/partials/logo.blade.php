<a href="#home" class="logo {{ $class ?? '' }}" aria-label="{{ $agency['name'] }} — back to top">
    <span class="logo__mark" aria-hidden="true">
        <svg viewBox="0 0 32 32" width="32" height="32"><rect width="32" height="32" rx="9" fill="currentColor"/><path d="M10 23V9h12" stroke="var(--logo-ink, #fff)" stroke-width="3" fill="none" stroke-linecap="round" stroke-linejoin="round"/><path d="M10 16h8" stroke="var(--logo-ink, #fff)" stroke-width="3" stroke-linecap="round"/><circle cx="22" cy="22" r="2.4" fill="var(--logo-accent, #c6f432)"/></svg>
    </span>
    <span class="logo__word">{{ $agency['name'] }}<span class="logo__dot">.</span></span>
</a>
