<?php
require_once __DIR__ . '/config/config.php';
$pageTitle = 'Our Projects';
$pageDescription = 'Browse our portfolio of residential, commercial, industrial, interior, and fabrication projects in Bangalore.';

$category = $_GET['category'] ?? null;
$allProjects = getProjects($category);
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<section class="page-header">
    <img src="<?= BASE_URL ?>/assets/images/projects-bg.jpg" alt="Our Projects" class="page-header-bg" loading="lazy">
    <div class="page-header-overlay"></div>
    <div class="container">
        <div class="page-header-content">
            <h1>Our Projects</h1>
            <div class="breadcrumb-custom">
                <a href="<?= BASE_URL ?>">Home</a>
                <span class="separator">/</span>
                <span>Projects</span>
            </div>
        </div>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <div class="text-center" data-aos="fade-up">
            <span class="section-subtitle">Our Portfolio</span>
            <h2 class="section-title">Projects We've Delivered</h2>
            <p class="section-text">Explore our diverse portfolio of construction projects across various categories.</p>
        </div>

        <div class="project-filter" data-aos="fade-up">
            <button class="filter-btn active" data-filter="all">All Projects</button>
            <button class="filter-btn" data-filter="residential">Residential</button>
            <button class="filter-btn" data-filter="commercial">Commercial</button>
            <button class="filter-btn" data-filter="industrial">Industrial</button>
            <button class="filter-btn" data-filter="interior">Interior</button>
            <button class="filter-btn" data-filter="fabrication">Fabrication</button>
        </div>

        <div class="row g-4">
            <?php if (empty($allProjects)): ?>
            <div class="col-12 text-center py-5" data-aos="fade-up">
                <i class="fas fa-building" style="font-size:3rem;color:var(--gray-300);margin-bottom:20px;"></i>
                <h4>No Projects Yet</h4>
                <p style="color:var(--gray-500);">Our project portfolio is being updated. Check back soon!</p>
            </div>
            <?php else: ?>
                <?php foreach ($allProjects as $project): ?>
                <div class="col-lg-4 col-md-6 project-item" data-category="<?= $project['category'] ?>" data-aos="zoom-in">
                    <div class="project-card">
                        <a href="<?= BASE_URL ?>/project-detail.php?slug=<?= $project['slug'] ?>">
                            <div class="project-card-image">
                                <img src="<?= BASE_URL ?>/uploads/projects/<?= escape($project['cover_image'] ?: 'placeholder.svg') ?>" alt="<?= escape($project['title']) ?>" loading="lazy">
                                <div class="project-card-overlay">
                                    <span class="project-card-category"><?= ucfirst($project['category']) ?></span>
                                    <h4 class="project-card-title"><?= escape($project['title']) ?></h4>
                                    <p class="project-card-location"><i class="fas fa-map-marker-alt"></i> <?= escape($project['location']) ?></p>
                                    <span class="btn btn-gold btn-gold-sm mt-2">View Details</span>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
