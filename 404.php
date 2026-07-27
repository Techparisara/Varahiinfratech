<?php
require_once __DIR__ . '/config/config.php';
http_response_code(404);
$pageTitle = 'Page Not Found';
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<section class="page-header" style="min-height:60vh;">
    <div class="page-header-overlay"></div>
    <div class="container">
        <div class="page-header-content" style="padding:100px 0;">
            <h1 style="font-size:6rem;color:var(--primary);">404</h1>
            <p style="font-size:1.2rem;color:rgba(255,255,255,0.7);margin-bottom:30px;">The page you are looking for could not be found.</p>
            <a href="<?= BASE_URL ?>" class="btn btn-gold">Back to Home <i class="fas fa-arrow-right ms-2"></i></a>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
