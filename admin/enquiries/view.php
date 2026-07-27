<?php
require_once __DIR__ . '/../../config/config.php';
requireLogin();

$id = (int)($_GET['id'] ?? 0);
$stmt = Database::prepare("SELECT * FROM enquiries WHERE id = :id");
$stmt->execute([':id' => $id]);
$enquiry = $stmt->fetch();

if (!$enquiry) {
    header('Location: index.php');
    exit;
}

if (isset($_GET['action'])) {
    $action = $_GET['action'];
    $allowed = ['read', 'resolved'];
    if (in_array($action, $allowed)) {
        $stmt = Database::prepare("UPDATE enquiries SET status = :status WHERE id = :id");
        $stmt->execute([':status' => $action, ':id' => $id]);
        showSuccess('Enquiry marked as ' . $action . '.');
        header("Location: view.php?id=$id");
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
            <h5>Enquiry Details</h5>
        </div>
        <div class="admin-header-right">
            <a href="<?= BASE_URL ?>/admin/enquiries/index.php" class="btn btn-outline-secondary btn-admin-sm"><i class="fas fa-arrow-left"></i> Back</a>
        </div>
    </div>

    <div class="admin-main">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert-custom success"><i class="fas fa-check-circle"></i> <?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card-custom">
                    <div class="card-header">Enquiry Information</div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <h6 style="font-size:0.8rem;color:var(--gray-400);text-transform:uppercase;letter-spacing:1px;">Name</h6>
                                <p style="font-weight:600;"><?= escape($enquiry['name']) ?></p>
                            </div>
                            <div class="col-md-6">
                                <h6 style="font-size:0.8rem;color:var(--gray-400);text-transform:uppercase;letter-spacing:1px;">Email</h6>
                                <p><a href="mailto:<?= escape($enquiry['email']) ?>"><?= escape($enquiry['email']) ?></a></p>
                            </div>
                            <div class="col-md-6">
                                <h6 style="font-size:0.8rem;color:var(--gray-400);text-transform:uppercase;letter-spacing:1px;">Phone</h6>
                                <p><a href="tel:<?= escape($enquiry['phone']) ?>"><?= escape($enquiry['phone']) ?></a></p>
                            </div>
                            <div class="col-md-6">
                                <h6 style="font-size:0.8rem;color:var(--gray-400);text-transform:uppercase;letter-spacing:1px;">Service</h6>
                                <p><?= escape($enquiry['service'] ?: '-') ?></p>
                            </div>
                            <div class="col-md-6">
                                <h6 style="font-size:0.8rem;color:var(--gray-400);text-transform:uppercase;letter-spacing:1px;">Project Location</h6>
                                <p><?= escape($enquiry['project_location'] ?: '-') ?></p>
                            </div>
                            <div class="col-md-6">
                                <h6 style="font-size:0.8rem;color:var(--gray-400);text-transform:uppercase;letter-spacing:1px;">Date</h6>
                                <p><?= date('d M Y h:i A', strtotime($enquiry['created_at'])) ?></p>
                            </div>
                            <div class="col-md-12">
                                <h6 style="font-size:0.8rem;color:var(--gray-400);text-transform:uppercase;letter-spacing:1px;">Message</h6>
                                <p style="background:var(--gray-100);padding:16px;border-radius:8px;line-height:1.7;"><?= nl2br(escape($enquiry['message'])) ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card-custom">
                    <div class="card-header">Status</div>
                    <div class="card-body">
                        <p class="mb-3"><span class="badge-status <?= $enquiry['status'] ?>" style="font-size:0.9rem;padding:8px 20px;"><?= ucfirst($enquiry['status']) ?></span></p>
                        <div class="d-grid gap-2">
                            <?php if ($enquiry['status'] !== 'read'): ?>
                                <a href="?id=<?= $id ?>&action=read" class="btn btn-admin-primary btn-admin-sm">Mark as Read</a>
                            <?php endif; ?>
                            <?php if ($enquiry['status'] !== 'resolved'): ?>
                                <a href="?id=<?= $id ?>&action=resolved" class="btn btn-success btn-admin-sm" style="background:#28a745;border:none;padding:8px 16px;border-radius:8px;font-weight:600;color:#fff;text-align:center;display:block;">Mark as Resolved</a>
                            <?php endif; ?>
                            <a href="index.php?delete=<?= $id ?>" class="btn btn-admin-danger btn-admin-sm" onclick="return confirm('Delete this enquiry?')">Delete Enquiry</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
