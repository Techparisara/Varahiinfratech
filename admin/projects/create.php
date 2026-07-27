<?php
require_once __DIR__ . '/../../config/config.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_project'])) {
    $title = trim($_POST['title'] ?? '');
    $category = $_POST['category'] ?? 'residential';
    $location = trim($_POST['location'] ?? '');
    $completion_date = $_POST['completion_date'] ?? null;
    $scope_of_work = trim($_POST['scope_of_work'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $featured = isset($_POST['featured']) ? 1 : 0;
    $slug = generateSlug($title);

    if (empty($title)) {
        showError('Project title is required.');
    } else {
        $stmt = Database::prepare("INSERT INTO projects (title, slug, category, location, completion_date, scope_of_work, description, featured) VALUES (:title, :slug, :category, :location, :completion_date, :scope_of_work, :description, :featured)");
        $stmt->execute([
            ':title' => $title,
            ':slug' => $slug . '-' . time(),
            ':category' => $category,
            ':location' => $location,
            ':completion_date' => $completion_date,
            ':scope_of_work' => $scope_of_work,
            ':description' => $description,
            ':featured' => $featured,
        ]);

        $projectId = Database::lastInsertId();

        if (!empty($_FILES['images']['name'][0])) {
            foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {
                if ($_FILES['images']['error'][$key] === 0) {
                    $file = [
                        'name' => $_FILES['images']['name'][$key],
                        'tmp_name' => $tmp_name,
                        'size' => $_FILES['images']['size'][$key],
                        'error' => $_FILES['images']['error'][$key],
                    ];
                    $filename = uploadImage($file);
                    if ($filename) {
                        $stmt = Database::prepare("INSERT INTO project_images (project_id, image) VALUES (:project_id, :image)");
                        $stmt->execute([':project_id' => $projectId, ':image' => $filename]);
                    }
                }
            }
        }

        showSuccess('Project created successfully.');
        header('Location: index.php');
        exit;
    }
}

include __DIR__ . '/../../includes/header.php';
?>
<style>
.navbar { display: none; }
#preloader { display: none; }
</style>
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>

<div class="admin-content">
    <div class="admin-header">
        <div class="admin-header-left">
            <button class="sidebar-toggle" onclick="document.getElementById('adminSidebar').classList.toggle('show')">
                <i class="fas fa-bars"></i>
            </button>
            <h5>Add Project</h5>
        </div>
        <div class="admin-header-right">
            <a href="<?= BASE_URL ?>/admin/projects/index.php" class="btn btn-outline-secondary btn-admin-sm"><i class="fas fa-arrow-left"></i> Back</a>
        </div>
    </div>

    <div class="admin-main">
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert-custom error"><i class="fas fa-exclamation-circle"></i> <?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <div class="card-custom">
            <div class="card-header">Project Details</div>
            <div class="card-body">
                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Project Title *</label>
                            <input type="text" class="form-custom" name="title" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Category</label>
                            <select class="form-custom" name="category">
                                <option value="residential">Residential</option>
                                <option value="commercial">Commercial</option>
                                <option value="industrial">Industrial</option>
                                <option value="interior">Interior</option>
                                <option value="fabrication">Fabrication</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Location</label>
                            <input type="text" class="form-custom" name="location">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Completion Date</label>
                            <input type="date" class="form-custom" name="completion_date">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Scope of Work</label>
                            <textarea class="form-custom" name="scope_of_work" rows="4"></textarea>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Description</label>
                            <textarea class="form-custom" name="description" rows="6"></textarea>
                        </div>
                        <div class="col-md-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="featured" id="featured" value="1">
                                <label class="form-check-label" for="featured">Featured Project</label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Project Images</label>
                            <input type="file" class="form-custom" name="images[]" multiple accept="image/jpeg,image/png,image/webp">
                            <small class="text-muted">Allowed: JPG, PNG, WebP. Max 5MB per image.</small>
                        </div>
                        <div class="col-md-12">
                            <button type="submit" name="submit_project" class="btn btn-admin-primary">Create Project</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>
