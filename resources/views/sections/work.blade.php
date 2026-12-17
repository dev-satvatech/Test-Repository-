<section class="section work" id="work" aria-labelledby="work-title">
    <div class="container">
        <div class="section-head section-head--split">
            <div>
                <p class="eyebrow" data-reveal><span>03</span> Selected work</p>
                <h2 class="section-title" id="work-title" data-reveal>
                    Work we're <em class="serif">proud</em> to put our name on.
                </h2>
            </div>
            <div class="work__filters" role="group" aria-label="Filter projects by category" data-reveal>
                @foreach ($agency['project_filters'] as $key => $label)
                    <button type="button" class="chip {{ $loop->first ? 'is-active' : '' }}" data-filter="{{ $key }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>

        <ul class="work__grid" role="list" data-work-grid>
            @foreach ($agency['projects'] as $project)
                <li class="project project--{{ $project['size'] }}" data-category="{{ $project['category'] }}" data-reveal>
                    <article class="project__inner">
                        <a href="#contact" class="project__media" aria-label="Discuss a project like {{ $project['title'] }}">
                            <img src="{{ asset($project['image']) }}" alt="{{ $project['title'] }} — {{ $project['category_label'] }} project preview" width="1200" height="900" loading="lazy" decoding="async">
                            <span class="project__cta"><span>View case</span><x-icon name="arrow-up-right" :size="18" /></span>
                        </a>
                        <div class="project__body">
                            <div class="project__meta">
                                <span>{{ $project['category_label'] }}</span>
                                <span>{{ $project['year'] }}</span>
                            </div>
                            <h3 class="project__title">{{ $project['title'] }}</h3>
                            <p class="project__text">{{ $project['description'] }}</p>
                            <ul class="project__tags" role="list">
                                @foreach ($project['services'] as $service)
                                    <li>{{ $service }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </article>
                </li>
            @endforeach
        </ul>
        <p class="work__empty" data-work-empty hidden>No projects in this category yet.</p>

        <div class="work__footer" data-reveal>
            <p>Want the full case studies? We share detailed walkthroughs on request.</p>
            <a href="#contact" class="btn btn--ghost"><span>Request our portfolio</span><x-icon name="arrow-right" :size="18" /></a>
        </div>
    </div>
</section>
