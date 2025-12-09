    <footer class="site-footer">
        <div class="footer-contact">
            <div class="container">
                <div class="footer-contact-wrapper">
                    <div class="footer-contact-left">
                        <h2 class="footer-title">KONTAKTANFRAGE</h2>
                        <p class="footer-description">Wenn Sie einen Firmenumzug planen und einen professionellen Partner suchen, der Sie bei jedem Schritt unterstützt, dann zögern Sie nicht, uns zu kontaktieren. Unser erfahrenes Team steht Ihnen gerne zur Verfügung, um Ihre Fragen zu beantworten und Ihnen ein individuelles Angebot für Ihren Firmenumzug zu erstellen.</p>
                    </div>
                    <div class="footer-contact-right">
                        <div class="footer-contact-info-wrapper">
                            <p class="footer-contact-info">E-Mail: info@mut-umzug.de</p>
                            <p class="footer-contact-info">Rufen Sie uns an unter: +49 61113702579</p>
                        </div>
                        <?php echo Button::render('ODER EINFACH HIER KLICKEN', '/kontakt/', 'primary'); ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container">
                <div class="footer-bottom-wrapper">
                    <div class="footer-logo">
                        <?php echo Image::render('/assets/images/footer_logo.svg'); ?>
                    </div>
                    <div class="footer-bottom-right">
                        <p class="footer-info">MUT Umzüge & Transport | Mainzer Straße 97 | 65189 Wiesbaden | Telefon: +49 61113702579 | Email: info@mut-umzug.de</p>
                        <p class="footer-copyright">Erstellt von vogelfrei-solutions.de 2025</p>
                    </div>
                </div>
                <div class="footer-divider"></div>
            </div>
        </div>
    </footer>

    <script>
        // Testimonials Carousel
        (function() {
            const carousel = document.querySelector('.testimonials-carousel');
            const prevBtn = document.querySelector('.testimonials-nav-prev');
            const nextBtn = document.querySelector('.testimonials-nav-next');
            const cards = document.querySelectorAll('.testimonial-card');
            const carouselWrapper = document.querySelector('.testimonials-carousel-wrapper');
            const clientImage = carousel ? carousel.getAttribute('data-client-image') : null;
            
            if (!carousel || !prevBtn || !nextBtn || cards.length === 0) return;
            
            let currentIndex = 0;
            let hoverOverlay = null;
            
            // Get card dimensions
            function getCardDimensions() {
                if (cards.length === 0) return { width: 332.8, gap: 10 };
                const firstCard = cards[0];
                const cardStyle = window.getComputedStyle(firstCard);
                const cardRect = firstCard.getBoundingClientRect();
                const cardWidth = cardRect.width || parseFloat(cardStyle.width) || 332.8;
                // Get gap from carousel computed style
                const carouselStyle = window.getComputedStyle(carousel);
                const gap = parseFloat(carouselStyle.gap) || 10;
                return { width: cardWidth, gap: gap };
            }
            
            // Calculate visible cards
            function getVisibleCards() {
                const wrapperWidth = carouselWrapper.offsetWidth;
                const { width, gap } = getCardDimensions();
                return Math.floor(wrapperWidth / (width + gap));
            }
            
            // Update carousel position
            function updateCarousel() {
                const { width, gap } = getCardDimensions();
                const translateX = -currentIndex * (width + gap);
                carousel.style.transform = `translateX(${translateX}px)`;
                
                // Update button states
                const visibleCards = getVisibleCards();
                const maxIndex = Math.max(0, cards.length - visibleCards);
                
                prevBtn.disabled = currentIndex === 0;
                nextBtn.disabled = currentIndex >= maxIndex;
                
                if (prevBtn.disabled) {
                    prevBtn.style.opacity = '0.5';
                    prevBtn.style.cursor = 'not-allowed';
                } else {
                    prevBtn.style.opacity = '1';
                    prevBtn.style.cursor = 'pointer';
                }
                
                if (nextBtn.disabled) {
                    nextBtn.style.opacity = '0.5';
                    nextBtn.style.cursor = 'not-allowed';
                } else {
                    nextBtn.style.opacity = '1';
                    nextBtn.style.cursor = 'pointer';
                }
            }
            
            // Navigation handlers
            prevBtn.addEventListener('click', function(e) {
                e.preventDefault();
                if (currentIndex > 0) {
                    currentIndex--;
                    updateCarousel();
                }
            });
            
            nextBtn.addEventListener('click', function(e) {
                e.preventDefault();
                const visibleCards = getVisibleCards();
                const maxIndex = Math.max(0, cards.length - visibleCards);
                if (currentIndex < maxIndex) {
                    currentIndex++;
                    updateCarousel();
                }
            });
            
            // Hover effect is now handled by CSS for .testimonial-card-video-hover
            
            // Initialize
            updateCarousel();
            
            // Handle window resize
            let resizeTimer;
            window.addEventListener('resize', function() {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(function() {
                    const visibleCards = getVisibleCards();
                    const maxIndex = Math.max(0, cards.length - visibleCards);
                    if (currentIndex > maxIndex) {
                        currentIndex = maxIndex;
                    }
                    updateCarousel();
                }, 250);
            });
        })();
    </script>
</body>
</html>


