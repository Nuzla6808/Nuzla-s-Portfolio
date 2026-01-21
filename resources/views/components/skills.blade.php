<section class="section skills-section" id="skills">
    <div class="section-header">
        <h2 class="section-title">
            <i class="fas fa-code section-icon"></i>
            Technical Skills
        </h2>
    </div>

    <div class="skills-grid">
        @foreach($skills['technical'] as $skill)
        <div class="skill-card">
            <div class="skill-icon">
                @if(str_contains($skill, 'Visual Studio'))
                    <i class="fas fa-code"></i>
                @elseif(str_contains($skill, 'Adobe'))
                    <i class="fab fa-adobe"></i>
                @elseif(str_contains($skill, 'Figma'))
                    <i class="fab fa-figma"></i>
                @elseif(str_contains($skill, 'HTML'))
                    <i class="fab fa-html5"></i>
                @elseif(str_contains($skill, 'JavaScript'))
                    <i class="fab fa-js"></i>
                @elseif(str_contains($skill, 'React'))
                    <i class="fab fa-react"></i>
                @elseif(str_contains($skill, 'PHP'))
                    <i class="fab fa-php"></i>
                @elseif(str_contains($skill, 'MySQL'))
                    <i class="fas fa-database"></i>
                @elseif(str_contains($skill, 'WordPress'))
                    <i class="fab fa-wordpress"></i>
                @elseif(str_contains($skill, 'Bootstrap'))
                    <i class="fab fa-bootstrap"></i>
                @elseif(str_contains($skill, 'Microsoft'))
                    <i class="fab fa-microsoft"></i>
                @elseif(str_contains($skill, 'Canva'))
                    <i class="fas fa-palette"></i>
                @elseif(str_contains($skill, 'Java'))
                    <i class="fab fa-java"></i>
                @else
                    <i class="fas fa-tools"></i>
                @endif
            </div>
            <p class="skill-name">{{ $skill }}</p>
        </div>
        @endforeach
    </div>

    <div class="soft-skills-section">
        <h3 class="subsection-title">
            <i class="fas fa-palette section-icon"></i>
            Soft Skills
        </h3>
        <div class="soft-skills-grid">
            @foreach($skills['soft'] as $skill)
            <div class="soft-skill-tag">{{ $skill }}</div>
            @endforeach
        </div>
    </div>
</section>

