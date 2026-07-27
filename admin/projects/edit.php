<?php
require_once __DIR__ . '/../../config/config.php';
requireLogin();

$id = (int)($_GET['id'] ?? 0);
$stmt = Database::prepare("SELECT * FROM projects WHERE id = :id");
$stmt->execute([':id' => $id]);
$project = $stmt->fetch();

if (!$project) {
    header('Location: index.php');
    exit;
}

$images = getProjectImages($id);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_project'])) {
    $title = trim($_POST['title'] ?? '');
    $category = $_POST['category'] ?? 'residential';
    $location = trim($_POST['location'] ?? '');
    $completion_date = $_POST['completion_date'] ?? null;
    $scope_of_work = trim($_POST['scope_of_work'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $featured = isset($_POST['featured']) ? 1 : 0;

    if (empty($title)) {
        showError('Project title is required.');
    } else {
        $stmt = Database::prepare("UPDATE projects SET title = :title, category = :category, location = :location, completion_date = :completion_date, scope_of_work = :scope_of_work, description = :description, featured = :featured WHERE id = :id");
        $stmt->execute([
            ':title' => $title,
            ':category' => $category,
            ':location' => $location,
            ':completion_date' => $completion_date,
            ':scope_of_work' => $scope_of_work,
            ':description' => $description,
            ':featured' => $featured,
            ':id' => $id,
        ]);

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
                        $stmt->execute([':project_id' => $id, ':image' => $filename]);
                    }
                }
            }
        }

        showSuccess('Project updated successfully.');
        header("Location: edit.php?id=$id");
        exit;
    }
}

if (isset($_GET['delete_image'])) {
    $imgId = (int)$_GET['delete_image'];
    $stmt = Database::prepare("SELECT * FROM project_images WHERE id = :id");
    $stmt->execute([':id' => $imgId]);
    $img = $stmt->fetch();
    if ($img) {
        deleteImage($img['image']);
        $stmt = Database::prepare("DELETE FROM project_images WHERE id = :id");
        $stmt->execute([':id' => $imgId]);
    }
    header("Location: edit.php?id=$id");
    exit;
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
            <h5>Edit Project</h5>
        </div>
        <div class="admin-header-right">
            <a href="<?= BASE_URL ?>/admin/projects/index.php" class="btn btn-outline-secondary btn-admin-sm"><i class="fas fa-arrow-left"></i> Back</a>
        </div>
    </div>

    <div class="admin-main">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert-custom success"><i class="fas fa-check-circle"></i> <?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert-custom error"><i class="fas fa-exclamation-circle"></i> <?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card-custom">
                    <div class="card-header">Project Details</div>
                    <div class="card-body">
                        <form method="POST" action="" enctype="multipart/form-data">
                            <div class="row g-3">
                                <div class="col-md-8">
                                    <label class="form-label fw-semibold">Project Title *</label>
                                    <input type="text" class="form-custom" name="title" value="<?= escape($project['title']) ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Category</label>
                                    <select class="form-custom" name="category">
                                        <?php foreach (['residential','commercial','industrial','interior','fabrication'] as $cat): ?>
                                        <option value="<?= $cat ?>" <?= $project['category'] === $cat ? 'selected' : '' ?>><?= ucfirst($cat) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Location</label>
                                    <input type="text" class="form-custom" name="location" value="<?= escape($project['location']) ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Completion Date</label>
                                    <input type="date" class="form-custom" name="completion_date" value="<?= $project['completion_date'] ?>">
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label fw-semibold">Scope of Work</label>
                                    <textarea class="form-custom" name="scope_of_work" rows="4"><?= escape($project['scope_of_work']) ?></textarea>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label fw-semibold">Description</label>
                                    <textarea class="form-custom" name="description" rows="6"><?= escape($project['description']) ?></textarea>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="featured" id="featured" value="1" <?= $project['featured'] ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="featured">Featured Project</label>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label fw-semibold">Add More Images</label>
                                    <input type="file" class="form-custom" name="images[]" multiple accept="image/jpeg,image/png,image/webp">
                                </div>
                                <div class="col-md-12">
                                    <button type="submit" name="submit_project" class="btn btn-admin-primary">Update Project</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card-custom">
                    <div class="card-header">Project Images</div>
                    <div class="card-body">
                        <?php if (empty($images)): ?>
                            <p class="text-muted mb-0">No images uploaded.</p>
                        <?php else: ?>
                            <div class="image-preview">
                                <?php foreach ($images as $img): ?>
                                <div class="image-preview-item">
                                    <img src="<?= BASE_URL ?>/uploads/projects/<?= escape($img['image']) ?>" alt="Project Image">
                                    <a href="edit.php?id=<?= $id ?>&delete_image=<?= $img['id'] ?>" class="remove-image" onclick="return confirm('Delete this image?')"><i class="fas fa-times"></i></a>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
