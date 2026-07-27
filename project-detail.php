<?php
require_once __DIR__ . '/config/config.php';

$slug = $_GET['slug'] ?? null;
if (!$slug) {
    header('Location: ' . BASE_URL . '/projects.php');
    exit;
}

$project = getProject($slug);
if (!$project) {
    header('Location: ' . BASE_URL . '/projects.php');
    exit;
}

$images = getProjectImages($project['id']);
$pageTitle = $project['title'];
$pageDescription = substr(strip_tags($project['description']), 0, 160);

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<section class="page-header">
    <img src="<?= BASE_URL ?>/assets/images/projects-bg.jpg" alt="<?= escape($project['title']) ?>" class="page-header-bg" loading="lazy">
    <div class="page-header-overlay"></div>
    <div class="container">
        <div class="page-header-content">
            <h1><?= escape($project['title']) ?></h1>
            <div class="breadcrumb-custom">
                <a href="<?= BASE_URL ?>">Home</a>
                <span class="separator">/</span>
                <a href="<?= BASE_URL ?>/projects.php">Projects</a>
                <span class="separator">/</span>
                <span><?= escape($project['title']) ?></span>
            </div>
        </div>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                <div class="project-detail-image" data-aos="fade-up">
                    <img src="<?= BASE_URL ?>/uploads/projects/<?= escape(!empty($images) ? $images[0]['image'] : 'placeholder.svg') ?>" alt="<?= escape($project['title']) ?>" class="glightbox">
                </div>

                <?php if (count($images) > 1): ?>
                <div class="project-detail-gallery" data-aos="fade-up">
                    <?php foreach ($images as $img): ?>
                    <a href="<?= BASE_URL ?>/uploads/projects/<?= escape($img['image']) ?>" class="glightbox" data-gallery="project-gallery">
                        <img src="<?= BASE_URL ?>/uploads/projects/<?= escape($img['image']) ?>" alt="<?= escape($project['title']) ?>" loading="lazy">
                    </a>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <div class="mt-4" data-aos="fade-up">
                    <h3>Project Description</h3>
                    <p style="color:var(--gray-500);line-height:1.8;"><?= nl2br(escape($project['description'])) ?></p>
                </div>

                <div class="mt-4" data-aos="fade-up">
                    <h3>Scope of Work</h3>
                    <p style="color:var(--gray-500);line-height:1.8;"><?= nl2br(escape($project['scope_of_work'])) ?></p>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card-custom" data-aos="fade-left">
                    <div class="card-header" style="background:transparent;border-bottom:1px solid #e8e8ee;padding:20px 24px;font-weight:700;font-size:1rem;">
                        Project Details
                    </div>
                    <div class="card-body" style="padding:24px;">
                        <div class="project-info-grid">
                            <div class="project-info-item">
                                <span class="label">Category</span>
                                <span class="value"><?= ucfirst($project['category']) ?></span>
                            </div>
                            <div class="project-info-item">
                                <span class="label">Location</span>
                                <span class="value"><?= escape($project['location']) ?></span>
                            </div>
                            <div class="project-info-item">
                                <span class="label">Completion</span>
                                <span class="value"><?= date('d M Y', strtotime($project['completion_date'])) ?></span>
                            </div>
                            <div class="project-info-item">
                                <span class="label">Status</span>
                                <span class="value" style="color:var(--primary);">Completed</span>
                            </div>
                        </div>
                        <hr>
                        <a href="<?= BASE_URL ?>/contact.php" class="btn btn-gold w-100">Enquire About This Project</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
