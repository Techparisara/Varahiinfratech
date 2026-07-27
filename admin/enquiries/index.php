<?php
require_once __DIR__ . '/../../config/config.php';
requireLogin();

$status = $_GET['status'] ?? null;
$search = $_GET['search'] ?? null;
$enquiries = getEnquiries($status, $search);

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
            <h5>Enquiries</h5>
        </div>
        <div class="admin-header-right"></div>
    </div>

    <div class="admin-main">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert-custom success"><i class="fas fa-check-circle"></i> <?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>

        <div class="card-custom mb-4">
            <div class="card-body">
                <form method="GET" action="" class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <input type="text" class="form-custom" name="search" placeholder="Search by name, email, phone..." value="<?= escape($search ?? '') ?>">
                    </div>
                    <div class="col-md-3">
                        <select class="form-custom" name="status">
                            <option value="">All Status</option>
                            <option value="new" <?= $status === 'new' ? 'selected' : '' ?>>New</option>
                            <option value="read" <?= $status === 'read' ? 'selected' : '' ?>>Read</option>
                            <option value="resolved" <?= $status === 'resolved' ? 'selected' : '' ?>>Resolved</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-admin-primary btn-admin-sm"><i class="fas fa-search"></i> Filter</button>
                        <a href="index.php" class="btn btn-outline-secondary btn-admin-sm ms-2">Reset</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="card-custom">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table-custom table mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Service</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($enquiries)): ?>
                            <tr><td colspan="8" class="text-center py-4">No enquiries found.</td></tr>
                            <?php else: ?>
                                <?php foreach ($enquiries as $i => $e): ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td><a href="<?= BASE_URL ?>/admin/enquiries/view.php?id=<?= $e['id'] ?>" style="font-weight:600;color:var(--secondary);"><?= escape($e['name']) ?></a></td>
                                    <td><?= escape($e['email']) ?></td>
                                    <td><?= escape($e['phone']) ?></td>
                                    <td><?= escape($e['service'] ?: '-') ?></td>
                                    <td><span class="badge-status <?= $e['status'] ?>"><?= ucfirst($e['status']) ?></span></td>
                                    <td style="font-size:0.85rem;"><?= date('d M Y', strtotime($e['created_at'])) ?></td>
                                    <td>
                                        <a href="<?= BASE_URL ?>/admin/enquiries/view.php?id=<?= $e['id'] ?>" class="btn btn-sm btn-outline-primary me-1"><i class="fas fa-eye"></i></a>
                                        <a href="?delete=<?= $e['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this enquiry?')"><i class="fas fa-trash"></i></a>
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

<?php
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = Database::prepare("DELETE FROM enquiries WHERE id = :id");
    $stmt->execute([':id' => $id]);
    showSuccess('Enquiry deleted.');
    header('Location: index.php');
    exit;
}
?>

</body>
</html>
