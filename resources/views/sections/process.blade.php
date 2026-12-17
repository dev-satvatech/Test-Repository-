<section class="section process" id="process" aria-labelledby="process-title">
    <div class="container">
        <div class="section-head section-head--center">
            <p class="eyebrow" data-reveal><span>04</span> How we work</p>
            <h2 class="section-title" id="process-title" data-reveal>
                A clear process, from first call to <em class="serif">launch</em>.
            </h2>
            <p class="section-lead" data-reveal>
                Five focused phases with collaboration at every step. You always know what's happening, what's next and why.
            </p>
        </div>

        @php $processIcons = ['search', 'compass', 'palette', 'code', 'rocket']; @endphp
        <div class="process__wrap" data-process>
        <span class="process__track" aria-hidden="true"><span class="process__progress" data-process-progress></span></span>
        <ol class="process__list">
            @foreach ($agency['process'] as $step)
                <li class="process__step" data-reveal style="--d: {{ $loop->index }}">
                    <div class="process__marker">
                        <span class="process__icon"><x-icon :name="$processIcons[$loop->index] ?? 'check'" :size="22" /></span>
                    </div>
                    <div class="process__body">
                        <span class="process__num">Step {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <h3>{{ $step['title'] }}</h3>
                        <p>{{ $step['text'] }}</p>
                        <span class="process__duration"><x-icon name="clock" :size="14" />{{ $step['duration'] }}</span>
                    </div>
                </li>
            @endforeach
        </ol>
        </div>
    </div>
</section>
