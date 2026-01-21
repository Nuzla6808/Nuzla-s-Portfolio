<section class="section projects-section" id="projects">
    <div class="section-header">
        <h2 class="section-title">
            <i class="fas fa-rocket section-icon"></i>
            Featured Projects
        </h2>
    </div>

    <div class="projects-grid">
        @foreach($projects as $project)
        <div class="project-card">
            <div class="project-content">
                <h3 class="project-title">{{ $project['title'] }}</h3>
                <p class="project-description">{{ $project['description'] }}</p>
                <div class="project-tags">
                    @foreach($project['tags'] as $tag)
                    <span class="project-tag">{{ $tag }}</span>
                    @endforeach
                </div>
            </div>
            <a href="{{ $project['link'] }}" class="project-link">
                <i class="fas fa-external-link-alt"></i>
                View Project
            </a>
        </div>
        @endforeach
    </div>
</section>

