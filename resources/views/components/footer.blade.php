<footer class="footer">
    <div class="footer-content">
        <div class="footer-top">
            <div class="footer-logo">
                <span class="logo-text">Nuzla</span>
                <span class="logo-accent">.</span>
            </div>
            
            <div class="footer-social">
                <a href="{{ $profile['linkedin'] }}" 
                   target="_blank" 
                   rel="noopener noreferrer" 
                   class="social-link"
                   aria-label="LinkedIn">
                    <i class="fab fa-linkedin"></i>
                </a>
                <a href="mailto:{{ $profile['email'] }}" 
                   class="social-link"
                   aria-label="Email">
                    <i class="fas fa-envelope"></i>
                </a>
                <a href="{{ $profile['github'] }}" 
                   target="_blank" 
                   rel="noopener noreferrer" 
                   class="social-link"
                   aria-label="GitHub">
                    <i class="fab fa-github"></i>
                </a>
            </div>
        </div>

        <div class="footer-divider"></div>

        <div class="footer-bottom">
            <p class="footer-text">
                © {{ date('Y') }} {{ $profile['name'] }}. All rights reserved.
            </p>
            <p class="footer-text">
                Made with <i class="fas fa-heart heart-icon"></i> and Laravel
            </p>
        </div>
    </div>
</footer>

