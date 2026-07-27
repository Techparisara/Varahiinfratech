<?php
require_once __DIR__ . '/../../config/config.php';
requireSuperAdmin();

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if ($id == $_SESSION['admin_id']) {
        showError('You cannot delete your own account.');
    } else {
        $stmt = Database::prepare("DELETE FROM admins WHERE id = :id");
        $stmt->execute([':id' => $id]);
        showSuccess('Admin deleted successfully.');
    }
    header('Location: index.php');
    exit;
}

$stmt = Database::prepare("SELECT * FROM admins ORDER BY created_at DESC");
$stmt->execute();
$admins = $stmt->fetchAll();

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
            <h5>Admin Users</h5>
        </div>
        <div class="admin-header-right">
            <a href="<?= BASE_URL ?>/admin/users/create.php" class="btn btn-admin-primary btn-admin-sm"><i class="fas fa-plus"></i> Add Admin</a>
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
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($admins as $i => $a): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td style="font-weight:600;"><?= escape($a['name']) ?> <?= $a['id'] == $_SESSION['admin_id'] ? '<span class="badge-status resolved">You</span>' : '' ?></td>
                                <td><?= escape($a['email']) ?></td>
                                <td><span class="badge-status <?= $a['role'] === 'super_admin' ? 'resolved' : 'read' ?>"><?= ucfirst(str_replace('_', ' ', $a['role'])) ?></span></td>
                                <td><?= $a['status'] ? '<span class="badge-status resolved">Active</span>' : '<span class="badge-status new">Inactive</span>' ?></td>
                                <td style="font-size:0.85rem;"><?= date('d M Y', strtotime($a['created_at'])) ?></td>
                                <td>
                                    <a href="?delete=<?= $a['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this admin?')"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
