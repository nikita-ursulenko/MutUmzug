<?php
require_once __DIR__ . '/../components/Image.php';
?>
    <footer class="site-footer">
        <div class="footer-container">
            <div class="footer-content">
                <div class="footer-main">
                    <div class="footer-left">
                        <div class="footer-logo">
                            <?php echo Image::render('/assets/images/footer_logo.svg'); ?>
                        </div>
                        <div class="footer-newsletter">
                            <h3 class="footer-newsletter-title">Abonnieren Sie unseren Newsletter.</h3>
                            <form class="footer-newsletter-form" action="#" method="POST">
                                <input type="email" class="footer-newsletter-input" placeholder="Geben Sie Ihre E-Mail-Adresse ein" required>
                                <button type="submit" class="footer-newsletter-button">Abonnieren!</button>
                            </form>
                        </div>
                    </div>
                    <div class="footer-right">
                        <h3 class="footer-nav-title">Seiten</h3>
                        <div class="footer-nav-links">
                            <div class="footer-nav-column">
                                <a href="/" class="footer-nav-link">Startseite</a>
                                <a href="/ueber-uns/" class="footer-nav-link">Über uns</a>
                                <a href="/services/" class="footer-nav-link">Services</a>
                            </div>
                            <div class="footer-nav-column">
                                <a href="/einzugsgebiete/" class="footer-nav-link">Standorte</a>
                                <a href="/kontakt/" class="footer-nav-link">Kontakt</a>
                                <a href="/datenschutz/" class="footer-nav-link">Datenschutzerklärung</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="footer-divider"></div>
                <div class="footer-bottom container">
                    <div class="footer-copyright">
                        <span>Gestaltet von </span>
                        <a href="https://webestica.com" target="_blank" rel="noopener">Webestica</a>
                        <span>, unterstützt von </span>
                        <a href="https://webflow.com" target="_blank" rel="noopener">Webflow</a>
                        <span> Entwickelt von </span>
                        <?php echo Image::render('/assets/images/develop.svg', '', ['class' => 'footer-develop-logo']); ?>
                        <a href="https://sykors.media" target="_blank" rel="noopener">Sykors Media</a>
                    </div>
                    <div class="footer-social">
                        <a href="#" class="footer-social-link" target="_blank" rel="noopener">
                            <?php echo Image::render('/assets/images/facebook.svg', '', ['class' => 'footer-social-icon']); ?>
                            <span>Facebook</span>
                        </a>
                        <a href="#" class="footer-social-link" target="_blank" rel="noopener">
                            <?php echo Image::render('/assets/images/linkedin.svg', '', ['class' => 'footer-social-icon']); ?>
                            <span>LinkedIn</span>
                        </a>
                        <a href="#" class="footer-social-link" target="_blank" rel="noopener">
                            <?php echo Image::render('/assets/images/twitter.svg', '', ['class' => 'footer-social-icon']); ?>
                            <span>Twitter</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

    <script src="/assets/js/main.js"></script>
</body>
</html>
