<section class="section contact-section" id="contact">
    <div class="section-header">
        <h2 class="section-title">
            <i class="fas fa-paper-plane section-icon"></i>
            Get In Touch
        </h2>
        <p class="section-subtitle">
            I'm always open to discussing new projects, creative ideas, or opportunities to be part of your vision.
        </p>
    </div>

    <div class="contact-container">
        <div class="contact-info-grid">
            <a href="mailto:{{ $profile['email'] }}" 
               class="contact-card"
               rel="noopener noreferrer">
                <div class="contact-icon">
                    <i class="fas fa-envelope"></i>
                </div>
                <h3 class="contact-label">Email</h3>
                <p class="contact-value">{{ $profile['email'] }}</p>
            </a>

            <a href="tel:{{ str_replace(' ', '', $profile['phone']) }}" 
               class="contact-card">
                <div class="contact-icon">
                    <i class="fas fa-phone"></i>
                </div>
                <h3 class="contact-label">Phone</h3>
                <p class="contact-value">{{ $profile['phone'] }}</p>
            </a>

            <a href="{{ $profile['linkedin'] }}" 
               target="_blank" 
               rel="noopener noreferrer" 
               class="contact-card">
                <div class="contact-icon">
                    <i class="fab fa-linkedin"></i>
                </div>
                <h3 class="contact-label">LinkedIn</h3>
                <p class="contact-value">Connect</p>
            </a>

            <a href="{{ $profile['github'] }}" 
               target="_blank" 
               rel="noopener noreferrer" 
               class="contact-card">
                <div class="contact-icon">
                    <i class="fab fa-github"></i>
                </div>
                <h3 class="contact-label">GitHub</h3>
                <p class="contact-value">@Nuzla6808</p>
            </a>
        </div>

        <div class="references-section">
            <h3 class="subsection-title">
                <i class="fas fa-user section-icon"></i>
                References
            </h3>
            @foreach($references as $reference)
            <div class="reference-card">
                <h4 class="reference-name">{{ $reference['name'] }}</h4>
                <p class="reference-title">{{ $reference['title'] }}</p>
                <p class="reference-contact">{{ $reference['phone'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

