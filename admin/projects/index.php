<?php
require_once __DIR__ . '/../../config/config.php';
requireLogin();

$projects = getProjects();

if (isset($_GET['delete']) && isSuperAdmin() || (isset($_GET['delete']) && $_SESSION['admin_role'] === 'admin')) {
    $id = (int)$_GET['delete'];
    $stmt = Database::prepare("SELECT * FROM project_images WHERE project_id = :id");
    $stmt->execute([':id' => $id]);
    $images = $stmt->fetchAll();
    foreach ($images as $img) {
        deleteImage($img['image']);
    }
    $stmt = Database::prepare("DELETE FROM projects WHERE id = :id");
    $stmt->execute([':id' => $id]);
    showSuccess('Project deleted successfully.');
    header('Location: index.php');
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
            <h5>Projects</h5>
        </div>
        <div class="admin-header-right">
            <a href="<?= BASE_URL ?>/admin/projects/create.php" class="btn btn-admin-primary btn-admin-sm"><i class="fas fa-plus"></i> Add Project</a>
        </div>
    </div>

    <div class="admin-main">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert-custom success"><i class="fas fa-check-circle"></i> <?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert-custom error"><i class="fas fa-exclamation-circle"></i> <?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <div class="card-custom">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table-custom table mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Location</th>
                                <th>Featured</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($projects)): ?>
                            <tr><td colspan="7" class="text-center py-4">No projects found. <a href="<?= BASE_URL ?>/admin/projects/create.php">Add your first project</a></td></tr>
                            <?php else: ?>
                                <?php foreach ($projects as $i => $p): ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td><a href="<?= BASE_URL ?>/project-detail.php?slug=<?= $p['slug'] ?>" target="_blank" style="font-weight:600;color:var(--secondary);"><?= escape($p['title']) ?></a></td>
                                    <td><span class="badge-status read"><?= ucfirst($p['category']) ?></span></td>
                                    <td><?= escape($p['location']) ?></td>
                                    <td><?= $p['featured'] ? '<span class="badge-status resolved">Yes</span>' : '<span class="badge-status new">No</span>' ?></td>
                                    <td style="font-size:0.85rem;"><?= date('d M Y', strtotime($p['created_at'])) ?></td>
                                    <td>
                                        <a href="<?= BASE_URL ?>/admin/projects/edit.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary me-1" title="Edit"><i class="fas fa-edit"></i></a>
                                        <a href="<?= BASE_URL ?>/admin/projects/index.php?delete=<?= $p['id'] ?>" class="btn btn-sm btn-outline-danger" title="Delete" onclick="return confirm('Delete this project? This cannot be undone.')"><i class="fas fa-trash"></i></a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
