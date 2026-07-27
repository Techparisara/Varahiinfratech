<?php
require_once __DIR__ . '/config/config.php';
$pageTitle = 'Trusted Construction & Infrastructure Company in Bangalore';
$pageDescription = 'Varahi Infratech is a trusted construction and infrastructure company in Bangalore offering residential, commercial, industrial, interior, and fabrication solutions.';
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';

$featuredProjects = getProjects(null, 1, 6);
$settings = getSettings();
?>

<section class="hero-section">
    <img src="<?= BASE_URL ?>/assets/images/hero-bg.jpg" alt="Varahi Infratech Construction" class="hero-bg" loading="lazy">
    <div class="hero-overlay"></div>
    <div class="hero-content w-100">
        <div class="container">
            <div class="row">
                <div class="col-lg-7">
                    <div class="hero-badge">
                        <i class="fas fa-hard-hat"></i> Trusted Since 2015
                    </div>
                    <h1 class="hero-title">
                        Building Dreams.<br><span>Delivering Excellence.</span>
                    </h1>
                    <p class="hero-text">
                        Varahi Infratech is a trusted construction and infrastructure company delivering residential, commercial, industrial, interior, and fabrication solutions with uncompromising quality, transparency, and on-time execution.
                    </p>
                    <div class="hero-buttons d-flex flex-wrap gap-3">
                        <a href="<?= BASE_URL ?>/contact.php" class="btn btn-primary-custom">
                            Get Free Consultation <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                        <a href="<?= BASE_URL ?>/projects.php" class="btn btn-outline-custom">
                            View Projects <i class="fas fa-eye ms-2"></i>
                        </a>
                    </div>
                    <div class="hero-stats">
                        <div class="hero-stat-item">
                            <span class="hero-stat-number counter" data-target="150">0</span>
                            <span class="hero-stat-label">Projects Completed</span>
                        </div>
                        <div class="hero-stat-item">
                            <span class="hero-stat-number counter" data-target="10">0</span>
                            <span class="hero-stat-label">Years Experience</span>
                        </div>
                        <div class="hero-stat-item">
                            <span class="hero-stat-number counter" data-target="200">0</span>
                            <span class="hero-stat-label">Happy Clients</span>
                        </div>
                        <div class="hero-stat-item">
                            <span class="hero-stat-number counter" data-target="80">0</span>
                            <span class="hero-stat-label">Skilled Professionals</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="scroll-indicator">
        <div class="mouse"></div>
        <span>Scroll</span>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="about-image-wrapper">
                    <img src="<?= BASE_URL ?>/assets/images/about-preview.jpg" alt="About Varahi Infratech" loading="lazy">
                    <div class="about-experience-badge">
                        <span class="number">10+</span>
                        <span class="label">Years of Excellence</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <span class="section-subtitle">About Us</span>
                <h2 class="section-title">Crafting Your Dream is Our Joy.</h2>
                <p class="section-text" style="margin:0 0 20px;">Varahi Infratech is a premier construction and infrastructure company based in Bangalore. With over a decade of experience, we have delivered 150+ projects spanning residential, commercial, industrial, interior, and fabrication domains.</p>
                <p style="color: var(--gray-500); margin-bottom:20px;">We believe in transparent pricing, quality materials, and timely delivery. Our team of skilled professionals ensures every project meets the highest standards of excellence.</p>
                <ul class="feature-list">
                    <li><i class="fas fa-check-circle"></i> Quality Guaranteed</li>
                    <li><i class="fas fa-check-circle"></i> On-Time Delivery</li>
                    <li><i class="fas fa-check-circle"></i> Transparent Pricing</li>
                    <li><i class="fas fa-check-circle"></i> Expert Team</li>
                    <li><i class="fas fa-check-circle"></i> Modern Technology</li>
                    <li><i class="fas fa-check-circle"></i> Customer Satisfaction</li>
                </ul>
                <a href="<?= BASE_URL ?>/about.php" class="btn btn-gold mt-3">Learn More <i class="fas fa-arrow-right ms-2"></i></a>
            </div>
        </div>
    </div>
</section>

<section class="section-padding section-bg-light">
    <div class="container">
        <div class="text-center" data-aos="fade-up">
            <span class="section-subtitle">What We Offer</span>
            <h2 class="section-title">Our Services</h2>
            <p class="section-text">Comprehensive construction and infrastructure solutions tailored to your needs.</p>
        </div>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-building"></i></div>
                    <h3>Construction & Turnkey</h3>
                    <p>End-to-end construction solutions for residential, commercial, and industrial projects with turnkey delivery.</p>
                    <a href="<?= BASE_URL ?>/services.php" class="service-link">Learn More <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-truck"></i></div>
                    <h3>Material Supply</h3>
                    <p>High-quality building materials including cement, steel, bricks, aggregates, and more at competitive prices.</p>
                    <a href="<?= BASE_URL ?>/services.php" class="service-link">Learn More <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-paint-roller"></i></div>
                    <h3>Interior Works</h3>
                    <p>Premium interior design and execution including modular kitchen, wardrobes, false ceiling, and flooring.</p>
                    <a href="<?= BASE_URL ?>/services.php" class="service-link">Learn More <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-bolt"></i></div>
                    <h3>Electrical Works</h3>
                    <p>Complete electrical solutions from wiring and installation to automation and smart home systems.</p>
                    <a href="<?= BASE_URL ?>/services.php" class="service-link">Learn More <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-wrench"></i></div>
                    <h3>Plumbing Works</h3>
                    <p>Professional plumbing services including water supply, drainage, bathroom fitting, and pipeline installation.</p>
                    <a href="<?= BASE_URL ?>/services.php" class="service-link">Learn More <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="600">
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-industry"></i></div>
                    <h3>MS & SS Fabrication</h3>
                    <p>Custom metal fabrication including MS and SS structures, railings, gates, mezzanine floors, and more.</p>
                    <a href="<?= BASE_URL ?>/services.php" class="service-link">Learn More <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <div class="text-center" data-aos="fade-up">
            <span class="section-subtitle">Why Choose Us</span>
            <h2 class="section-title">Built on Trust & Excellence</h2>
            <p class="section-text">Our commitment to quality and customer satisfaction sets us apart.</p>
        </div>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6" data-aos="flip-up" data-aos-delay="100">
                <div class="why-card">
                    <div class="why-icon"><i class="fas fa-clock"></i></div>
                    <h4>On-Time Delivery</h4>
                    <p>We respect your time and deliver every project within the committed timeline.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6" data-aos="flip-up" data-aos-delay="200">
                <div class="why-card">
                    <div class="why-icon"><i class="fas fa-check-double"></i></div>
                    <h4>100% Commitment</h4>
                    <p>We are fully dedicated to every project we undertake, ensuring complete satisfaction.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6" data-aos="flip-up" data-aos-delay="300">
                <div class="why-card">
                    <div class="why-icon"><i class="fas fa-cubes"></i></div>
                    <h4>Quality Materials</h4>
                    <p>We use only the best quality materials sourced from trusted suppliers.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6" data-aos="flip-up" data-aos-delay="400">
                <div class="why-card">
                    <div class="why-icon"><i class="fas fa-users"></i></div>
                    <h4>Experienced Professionals</h4>
                    <p>Our team comprises skilled engineers, architects, and construction experts.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6" data-aos="flip-up" data-aos-delay="500">
                <div class="why-card">
                    <div class="why-icon"><i class="fas fa-file-invoice-dollar"></i></div>
                    <h4>Transparent Pricing</h4>
                    <p>No hidden costs. We provide clear and detailed quotations for every project.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6" data-aos="flip-up" data-aos-delay="600">
                <div class="why-card">
                    <div class="why-icon"><i class="fas fa-shield-alt"></i></div>
                    <h4>Safety First</h4>
                    <p>We adhere to strict safety protocols on every construction site.</p>
                </div>
            </div>
            <div class="col-lg-12" data-aos="fade-up" data-aos-delay="700">
                <div class="why-card" style="margin-top:10px;">
                    <div class="why-icon"><i class="fas fa-star"></i></div>
                    <h4>Customer Satisfaction</h4>
                    <p>Our 200+ happy clients are a testament to our quality and service excellence.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($featuredProjects)): ?>
<section class="section-padding section-bg-light">
    <div class="container">
        <div class="text-center" data-aos="fade-up">
            <span class="section-subtitle">Our Portfolio</span>
            <h2 class="section-title">Featured Projects</h2>
            <p class="section-text">Take a look at some of our finest construction projects.</p>
        </div>
        <div class="row g-4">
            <?php foreach ($featuredProjects as $project): ?>
            <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="<?= $loopIndex = $project['id'] * 50 ?>">
                <div class="project-card">
                    <div class="project-card-image">
                        <img src="<?= BASE_URL ?>/uploads/projects/<?= escape($project['cover_image'] ?: 'placeholder.svg') ?>" alt="<?= escape($project['title']) ?>" loading="lazy">
                        <div class="project-card-overlay">
                            <span class="project-card-category"><?= ucfirst($project['category']) ?></span>
                            <h4 class="project-card-title"><?= escape($project['title']) ?></h4>
                            <p class="project-card-location"><i class="fas fa-map-marker-alt"></i> <?= escape($project['location']) ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-4" data-aos="fade-up">
            <a href="<?= BASE_URL ?>/projects.php" class="btn btn-gold">View All Projects <i class="fas fa-arrow-right ms-2"></i></a>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section-padding">
    <div class="container">
        <div class="text-center" data-aos="fade-up">
            <span class="section-subtitle">Testimonials</span>
            <h2 class="section-title">What Our Clients Say</h2>
            <p class="section-text">Hear from our happy clients about their experience working with us.</p>
        </div>
        <div class="swiper-container" data-aos="fade-up">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="testimonial-card">
                        <div class="testimonial-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p class="testimonial-text">Varahi Infratech built our dream home exactly as we envisioned. Their attention to detail and commitment to quality is remarkable. Highly recommended!</p>
                        <div class="testimonial-author">
                            <img src="<?= BASE_URL ?>/assets/images/testimonial-1.jpg" alt="Client" onerror="this.src='https://ui-avatars.com/api/?name=Rajesh+K&background=c8a45c&color=fff'">
                            <div>
                                <h6>Rajesh K</h6>
                                <span>Homeowner, Whitefield</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="testimonial-card">
                        <div class="testimonial-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p class="testimonial-text">Professional team with excellent project management skills. Our commercial office complex was completed ahead of schedule with outstanding quality.</p>
                        <div class="testimonial-author">
                            <img src="<?= BASE_URL ?>/assets/images/testimonial-2.jpg" alt="Client" onerror="this.src='https://ui-avatars.com/api/?name=Sunita+M&background=c8a45c&color=fff'">
                            <div>
                                <h6>Sunita M</h6>
                                <span>Business Owner, Electronic City</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="testimonial-card">
                        <div class="testimonial-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p class="testimonial-text">The interior design work by Varahi Infratech transformed our apartment into a modern living space. Exceptional craftsmanship and creativity.</p>
                        <div class="testimonial-author">
                            <img src="<?= BASE_URL ?>/assets/images/testimonial-3.jpg" alt="Client" onerror="this.src='https://ui-avatars.com/api/?name=Arun+P&background=c8a45c&color=fff'">
                            <div>
                                <h6>Arun P</h6>
                                <span>Homeowner, Koramangala</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-pagination mt-4"></div>
        </div>
    </div>
</section>

<section class="cta-section">
    <img src="<?= BASE_URL ?>/assets/images/cta-bg.jpg" alt="CTA" class="cta-bg" loading="lazy">
    <div class="cta-overlay"></div>
    <div class="container">
        <div class="cta-content" data-aos="fade-up">
            <h2 class="cta-title">Let's Build Something Great Together.</h2>
            <p class="cta-text">Ready to start your construction project? Get in touch with us for a free consultation and quote.</p>
            <a href="<?= BASE_URL ?>/contact.php" class="cta-btn">
                Get Free Consultation <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<?php
include __DIR__ . '/includes/footer.php';
?>
