<section class="hero" id="home">
    <div class="hero-content">
        <div class="hero-text-center">
            <div class="greeting">Hi, I'm</div>
            
            <h1 class="name">{{ $profile['name'] }}</h1>

            <div class="title">
                <span class="highlight">Full Stack Developer</span> | <span class="highlight">Marketing Manager</span>
            </div>

            <div class="location">
                <i class="fas fa-map-marker-alt"></i> {{ $profile['location'] }}
            </div>

            <p class="description">
                {{ $profile['description'] }}
            </p>

            <div class="hero-buttons">
                <a href="{{ $profile['linkedin'] }}" 
                   target="_blank" 
                   rel="noopener noreferrer" 
                   class="btn btn-primary">
                    <i class="fab fa-linkedin"></i> LinkedIn
                </a>
                
                <a href="{{ $profile['github'] }}" 
                   target="_blank" 
                   rel="noopener noreferrer" 
                   class="btn btn-secondary">
                    <i class="fab fa-github"></i> GitHub
                </a>
                
                <button onclick="scrollToSection('contact')" 
                        class="btn btn-outline">
                    <i class="fas fa-envelope"></i> Get in Touch
                </button>
            </div>
        </div>
    </div>

    <div class="scroll-indicator">
        <div class="mouse">
            <div class="wheel"></div>
        </div>
    </div>
</section>

