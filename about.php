<?php
require_once __DIR__ . '/config/config.php';
$pageTitle = 'About Us';
$pageDescription = 'Learn about Varahi Infratech, a premier construction and infrastructure company in Bangalore with 10+ years of experience and 150+ completed projects.';
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<section class="page-header">
    <img src="<?= BASE_URL ?>/assets/images/about-bg.jpg" alt="About Varahi Infratech" class="page-header-bg" loading="lazy">
    <div class="page-header-overlay"></div>
    <div class="container">
        <div class="page-header-content">
            <h1>About Us</h1>
            <div class="breadcrumb-custom">
                <a href="<?= BASE_URL ?>">Home</a>
                <span class="separator">/</span>
                <span>About Us</span>
            </div>
        </div>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="about-image-wrapper">
                    <img src="<?= BASE_URL ?>/assets/images/about-main.jpg" alt="About Varahi Infratech" loading="lazy">
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <span class="section-subtitle">Company Overview</span>
                <h2 class="section-title">Building Excellence Since 2015</h2>
                <p>Varahi Infratech is a premier construction and infrastructure company based in Bangalore, Karnataka. With over a decade of industry experience, we have established ourselves as a trusted partner for residential, commercial, industrial, interior, and fabrication projects.</p>
                <p class="mt-3">Our team of skilled engineers, architects, and construction professionals is committed to delivering projects that exceed expectations. We combine modern technology with traditional craftsmanship to create structures that stand the test of time.</p>
                <div class="row mt-4 g-3">
                    <div class="col-sm-6">
                        <div class="content-card">
                            <div class="content-card-icon"><i class="fas fa-bullseye"></i></div>
                            <h4>Our Mission</h4>
                            <p>To deliver exceptional construction solutions with uncompromising quality, transparency, and timely execution.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="content-card">
                            <div class="content-card-icon"><i class="fas fa-eye"></i></div>
                            <h4>Our Vision</h4>
                            <p>To be the most trusted and innovative construction company, transforming skylines and building communities.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-padding section-bg-light">
    <div class="container">
        <div class="text-center" data-aos="fade-up">
            <span class="section-subtitle">Our Values</span>
            <h2 class="section-title">Core Values That Define Us</h2>
            <p class="section-text">Our principles guide every project we undertake.</p>
        </div>
        <div class="row g-4">
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="content-card text-center">
                    <div class="content-card-icon" style="margin:0 auto 16px;"><i class="fas fa-handshake"></i></div>
                    <h4>Integrity</h4>
                    <p>We conduct business with honesty, transparency, and the highest ethical standards.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="content-card text-center">
                    <div class="content-card-icon" style="margin:0 auto 16px;"><i class="fas fa-medal"></i></div>
                    <h4>Quality</h4>
                    <p>We never compromise on quality, using premium materials and skilled craftsmanship.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="content-card text-center">
                    <div class="content-card-icon" style="margin:0 auto 16px;"><i class="fas fa-lightbulb"></i></div>
                    <h4>Innovation</h4>
                    <p>We embrace modern construction techniques and technology for superior results.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
                <div class="content-card text-center">
                    <div class="content-card-icon" style="margin:0 auto 16px;"><i class="fas fa-users"></i></div>
                    <h4>Customer Focus</h4>
                    <p>Our clients are at the heart of everything we do. Your satisfaction is our success.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <div class="text-center" data-aos="fade-up">
            <span class="section-subtitle">How We Work</span>
            <h2 class="section-title">Our Process</h2>
            <p class="section-text">A streamlined approach to deliver your project on time and on budget.</p>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="process-timeline" data-aos="fade-up">
                    <div class="process-item">
                        <div class="process-number">1</div>
                        <h4>Consultation</h4>
                        <p>We meet with you to understand your requirements, vision, and budget for the project.</p>
                    </div>
                    <div class="process-item">
                        <div class="process-number">2</div>
                        <h4>Planning</h4>
                        <p>Our team develops detailed plans, drawings, and estimates for your approval.</p>
                    </div>
                    <div class="process-item">
                        <div class="process-number">3</div>
                        <h4>Design</h4>
                        <p>We create comprehensive design concepts including architectural, structural, and MEP designs.</p>
                    </div>
                    <div class="process-item">
                        <div class="process-number">4</div>
                        <h4>Construction</h4>
                        <p>Our skilled team executes the construction with precision, following all safety protocols.</p>
                    </div>
                    <div class="process-item">
                        <div class="process-number">5</div>
                        <h4>Quality Inspection</h4>
                        <p>Rigorous quality checks are performed at every stage to ensure the highest standards.</p>
                    </div>
                    <div class="process-item">
                        <div class="process-number">6</div>
                        <h4>Project Delivery</h4>
                        <p>We hand over your completed project with all documentation and after-sales support.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
