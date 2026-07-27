<?php $settings = getSettings(); ?>
<footer class="footer">
    <div class="footer-top">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <a href="<?= BASE_URL ?>" class="footer-brand">
                        <img src="<?= BASE_URL ?>/uploads/Logo.webp" alt="Varahi Infratech" style="height:40px;width:auto;vertical-align:middle;margin-right:8px;" onerror="this.style.display='none'">
                        Varahi <span>Infratech</span>
                    </a>
                    <p class="footer-about">Varahi Infratech is a trusted construction and infrastructure company delivering residential, commercial, industrial, interior, and fabrication solutions with uncompromising quality, transparency, and on-time execution.</p>
                    <div class="footer-social">
                        <a href="<?= $settings['facebook_url'] ?? '#' ?>" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="<?= $settings['instagram_url'] ?? '#' ?>" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="<?= $settings['linkedin_url'] ?? '#' ?>" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                        <a href="<?= $settings['youtube_url'] ?? '#' ?>" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h5>Quick Links</h5>
                    <ul class="footer-links">
                        <li><a href="<?= BASE_URL ?>"><i class="fas fa-chevron-right"></i>Home</a></li>
                        <li><a href="<?= BASE_URL ?>/about.php"><i class="fas fa-chevron-right"></i>About Us</a></li>
                        <li><a href="<?= BASE_URL ?>/services.php"><i class="fas fa-chevron-right"></i>Services</a></li>
                        <li><a href="<?= BASE_URL ?>/projects.php"><i class="fas fa-chevron-right"></i>Projects</a></li>
                        <li><a href="<?= BASE_URL ?>/contact.php"><i class="fas fa-chevron-right"></i>Contact</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5>Services</h5>
                    <ul class="footer-links">
                        <li><a href="<?= BASE_URL ?>/services.php"><i class="fas fa-chevron-right"></i>Construction & Turnkey</a></li>
                        <li><a href="<?= BASE_URL ?>/services.php"><i class="fas fa-chevron-right"></i>Interior Works</a></li>
                        <li><a href="<?= BASE_URL ?>/services.php"><i class="fas fa-chevron-right"></i>Electrical Works</a></li>
                        <li><a href="<?= BASE_URL ?>/services.php"><i class="fas fa-chevron-right"></i>Plumbing Works</a></li>
                        <li><a href="<?= BASE_URL ?>/services.php"><i class="fas fa-chevron-right"></i>MS & SS Fabrication</a></li>
                        <li><a href="<?= BASE_URL ?>/services.php"><i class="fas fa-chevron-right"></i>Material Supply</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5>Contact Us</h5>
                    <ul class="footer-contact">
                        <li>
                            <i class="fas fa-phone-alt"></i>
                            <div>
                                <a href="tel:+919741355129" style="color:rgba(255,255,255,0.6);">+91 9741355129</a><br>
                                <a href="tel:+918660297326" style="color:rgba(255,255,255,0.6);">+91 8660297326</a>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-envelope"></i>
                            <div>
                                <a href="mailto:info@varahiinfratech.com" style="color:rgba(255,255,255,0.6);">info@varahiinfratech.com</a>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-location-dot"></i>
                            <div>Malleshpalya, Bangalore - 560075</div>
                        </li>
                        <li>
                            <i class="fas fa-clock"></i>
                            <div><?= $settings['working_hours'] ?? 'Mon - Sat: 9:00 AM - 6:30 PM' ?></div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <p class="mb-0">&copy; <?= date('Y') ?> Varahi Infratech. All rights reserved. | Built with <i class="fas fa-heart" style="color: var(--primary);"></i> in Bangalore</p>
        </div>
    </div>
</footer>

<a href="https://wa.me/<?= $settings['whatsapp_number'] ?? '919741355129' ?>" target="_blank" class="whatsapp-float" aria-label="WhatsApp">
    <i class="fab fa-whatsapp"></i>
</a>
<a href="tel:+919741355129" class="call-float" aria-label="Call Us">
    <i class="fas fa-phone"></i>
</a>
<button id="backToTop" class="back-to-top" aria-label="Back to Top">
    <i class="fas fa-arrow-up"></i>
</button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/11.0.5/swiper-bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/glightbox/3.2.0/js/glightbox.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
<script>
AOS.init({
    duration: 800,
    once: true,
    offset: 100
});
const glightbox = GLightbox({ selector: '.glightbox' });
const swiper = new Swiper('.swiper-container', {
    slidesPerView: 1,
    spaceBetween: 30,
    loop: true,
    autoplay: { delay: 5000 },
    breakpoints: {
        768: { slidesPerView: 2 },
        1024: { slidesPerView: 3 }
    },
    pagination: {
        el: '.swiper-pagination',
        clickable: true
    },
    navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev'
    }
});
</script>
</body>
</html>
