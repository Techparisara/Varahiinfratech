<?php
require_once __DIR__ . '/config/config.php';
$pageTitle = 'Our Services';
$pageDescription = 'Explore our comprehensive construction services including construction & turnkey, interior works, electrical, plumbing, MS & SS fabrication, and building material supply in Bangalore.';
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<section class="page-header">
    <img src="<?= BASE_URL ?>/assets/images/services-bg.jpg" alt="Our Services" class="page-header-bg" loading="lazy">
    <div class="page-header-overlay"></div>
    <div class="container">
        <div class="page-header-content">
            <h1>Our Services</h1>
            <div class="breadcrumb-custom">
                <a href="<?= BASE_URL ?>">Home</a>
                <span class="separator">/</span>
                <span>Services</span>
            </div>
        </div>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <div class="text-center" data-aos="fade-up">
            <span class="section-subtitle">What We Offer</span>
            <h2 class="section-title">Comprehensive Construction Solutions</h2>
            <p class="section-text">From foundation to finishing, we handle it all with expertise and excellence.</p>
        </div>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-building"></i></div>
                    <h3>Construction & Turnkey</h3>
                    <p>Complete construction solutions for residential, commercial, and industrial projects. From site preparation to handover, we manage every aspect with precision and professionalism.</p>
                    <ul class="text-start mt-3" style="font-size:0.85rem;color:var(--gray-500);">
                        <li><i class="fas fa-check text-primary me-2"></i>Residential Construction</li>
                        <li><i class="fas fa-check text-primary me-2"></i>Commercial Buildings</li>
                        <li><i class="fas fa-check text-primary me-2"></i>Industrial Structures</li>
                        <li><i class="fas fa-check text-primary me-2"></i>Turnkey Projects</li>
                    </ul>
                    <a href="<?= BASE_URL ?>/contact.php" class="service-link mt-3 d-inline-block">Get a Quote <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-paint-roller"></i></div>
                    <h3>Interior Works</h3>
                    <p>Transform your spaces with our premium interior design and execution services. We create beautiful, functional interiors that reflect your style.</p>
                    <ul class="text-start mt-3" style="font-size:0.85rem;color:var(--gray-500);">
                        <li><i class="fas fa-check text-primary me-2"></i>Modular Kitchen</li>
                        <li><i class="fas fa-check text-primary me-2"></i>Wardrobes & Storage</li>
                        <li><i class="fas fa-check text-primary me-2"></i>False Ceiling</li>
                        <li><i class="fas fa-check text-primary me-2"></i>Flooring & Wall Cladding</li>
                    </ul>
                    <a href="<?= BASE_URL ?>/contact.php" class="service-link mt-3 d-inline-block">Get a Quote <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-bolt"></i></div>
                    <h3>Electrical Works</h3>
                    <p>Professional electrical solutions for residential and commercial projects. We ensure safe, reliable, and efficient electrical systems.</p>
                    <ul class="text-start mt-3" style="font-size:0.85rem;color:var(--gray-500);">
                        <li><i class="fas fa-check text-primary me-2"></i>Wiring & Installation</li>
                        <li><i class="fas fa-check text-primary me-2"></i>Smart Home Systems</li>
                        <li><i class="fas fa-check text-primary me-2"></i>Panel & Distribution</li>
                        <li><i class="fas fa-check text-primary me-2"></i>Lighting Design</li>
                    </ul>
                    <a href="<?= BASE_URL ?>/contact.php" class="service-link mt-3 d-inline-block">Get a Quote <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-wrench"></i></div>
                    <h3>Plumbing Works</h3>
                    <p>Complete plumbing solutions including water supply, drainage, and sanitary installations for all types of buildings.</p>
                    <ul class="text-start mt-3" style="font-size:0.85rem;color:var(--gray-500);">
                        <li><i class="fas fa-check text-primary me-2"></i>Water Supply Systems</li>
                        <li><i class="fas fa-check text-primary me-2"></i>Drainage & Sewage</li>
                        <li><i class="fas fa-check text-primary me-2"></i>Bathroom Fittings</li>
                        <li><i class="fas fa-check text-primary me-2"></i>Pipeline Installation</li>
                    </ul>
                    <a href="<?= BASE_URL ?>/contact.php" class="service-link mt-3 d-inline-block">Get a Quote <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-industry"></i></div>
                    <h3>MS & SS Fabrication</h3>
                    <p>Expert metal fabrication services using mild steel and stainless steel for structural and decorative applications.</p>
                    <ul class="text-start mt-3" style="font-size:0.85rem;color:var(--gray-500);">
                        <li><i class="fas fa-check text-primary me-2"></i>Structural Fabrication</li>
                        <li><i class="fas fa-check text-primary me-2"></i>Railings & Gates</li>
                        <li><i class="fas fa-check text-primary me-2"></i>Mezzanine Floors</li>
                        <li><i class="fas fa-check text-primary me-2"></i>Custom Fabrication</li>
                    </ul>
                    <a href="<?= BASE_URL ?>/contact.php" class="service-link mt-3 d-inline-block">Get a Quote <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="600">
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-truck"></i></div>
                    <h3>Building Material Supply</h3>
                    <p>High-quality building materials sourced from trusted manufacturers and suppliers at competitive prices.</p>
                    <ul class="text-start mt-3" style="font-size:0.85rem;color:var(--gray-500);">
                        <li><i class="fas fa-check text-primary me-2"></i>Cement & Concrete</li>
                        <li><i class="fas fa-check text-primary me-2"></i>Steel & Reinforcement</li>
                        <li><i class="fas fa-check text-primary me-2"></i>Bricks & Blocks</li>
                        <li><i class="fas fa-check text-primary me-2"></i>Aggregates & Sand</li>
                    </ul>
                    <a href="<?= BASE_URL ?>/contact.php" class="service-link mt-3 d-inline-block">Get a Quote <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="cta-section">
    <img src="<?= BASE_URL ?>/assets/images/services-cta-bg.jpg" alt="CTA" class="cta-bg" loading="lazy">
    <div class="cta-overlay"></div>
    <div class="container">
        <div class="cta-content" data-aos="fade-up">
            <h2 class="cta-title">Need a Custom Construction Solution?</h2>
            <p class="cta-text">Tell us about your project requirements and we'll create a tailored solution just for you.</p>
            <a href="<?= BASE_URL ?>/contact.php" class="cta-btn">
                Get Free Consultation <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
