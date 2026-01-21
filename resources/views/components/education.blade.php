<section class="section education-section" id="education">
    <div class="section-header">
        <h2 class="section-title">
            <i class="fas fa-graduation-cap section-icon"></i>
            Education
        </h2>
    </div>

    <div class="education-timeline">
        @foreach($education as $edu)
        <div class="education-card">
            <div class="education-icon-wrapper">
                <i class="fas fa-university education-icon"></i>
            </div>
            <div class="education-content">
                <h3 class="education-degree">{{ $edu['degree'] }}</h3>
                @if($edu['field'])
                <p class="education-field">{{ $edu['field'] }}</p>
                @endif
                <div class="education-details">
                    <div class="education-institution">
                        <i class="fas fa-university"></i>
                        <span>{{ $edu['institution'] }}</span>
                    </div>
                    <div class="education-location">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>{{ $edu['location'] }}</span>
                    </div>
                    <div class="education-period">
                        <i class="fas fa-calendar-alt"></i>
                        <span>{{ $edu['period'] }}</span>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>

