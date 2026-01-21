<section class="section experience-section" id="experience">
    <div class="section-header">
        <h2 class="section-title">
            <i class="fas fa-briefcase section-icon"></i>
            Professional Experience
        </h2>
    </div>

    <div class="experience-timeline">
        @foreach($experiences as $experience)
        <div class="experience-card">
            <div class="experience-header">
                <div>
                    <h3 class="experience-title">{{ $experience['title'] }}</h3>
                    <p class="experience-company">{{ $experience['company'] }}</p>
                </div>
                <div class="experience-period">
                    <i class="fas fa-calendar-alt"></i>
                    <span>{{ $experience['period'] }}</span>
                </div>
            </div>
            <ul class="experience-responsibilities">
                @foreach($experience['responsibilities'] as $responsibility)
                <li>
                    <span class="bullet">▹</span>
                    {{ $responsibility }}
                </li>
                @endforeach
            </ul>
        </div>
        @endforeach
    </div>
</section>

