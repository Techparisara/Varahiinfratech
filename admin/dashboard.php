<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();

$totalProjects = getCount('projects');
$featuredProjects = getCount('projects', '*', 'featured = 1');
$totalEnquiries = getCount('enquiries');
$newEnquiries = getCount('enquiries', '*', "status = 'new'");
$resolvedEnquiries = getCount('enquiries', '*', "status = 'resolved'");
$recentEnquiries = getEnquiries(null, null, 5);

include __DIR__ . '/../includes/header.php';
?>
<style>
.navbar { display: none; }
#preloader { display: none; }
</style>
<?php include __DIR__ . '/../includes/sidebar.php'; ?>

<div class="admin-content">
    <div class="admin-header">
        <div class="admin-header-left">
            <button class="sidebar-toggle" onclick="document.getElementById('adminSidebar').classList.toggle('show')">
                <i class="fas fa-bars"></i>
            </button>
            <h5>Dashboard</h5>
        </div>
        <div class="admin-header-right">
            <span style="font-size:0.85rem;color:var(--gray-500);"><?= escape($_SESSION['admin_name']) ?></span>
            <div class="admin-avatar"><?= substr($_SESSION['admin_name'], 0, 1) ?></div>
        </div>
    </div>

    <div class="admin-main">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert-custom success"><i class="fas fa-check-circle"></i> <?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert-custom error"><i class="fas fa-exclamation-circle"></i> <?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <div class="row g-4 mb-4">
            <div class="col-xl-3 col-md-6">
                <div class="stat-card">
                    <div class="stat-icon primary"><i class="fas fa-building"></i></div>
                    <div class="stat-info">
                        <h3><?= $totalProjects ?></h3>
                        <p>Total Projects</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="stat-card">
                    <div class="stat-icon warning"><i class="fas fa-star"></i></div>
                    <div class="stat-info">
                        <h3><?= $featuredProjects ?></h3>
                        <p>Featured Projects</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="stat-card">
                    <div class="stat-icon info"><i class="fas fa-envelope"></i></div>
                    <div class="stat-info">
                        <h3><?= $totalEnquiries ?></h3>
                        <p>Total Enquiries</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="stat-card">
                    <div class="stat-icon success"><i class="fas fa-check-circle"></i></div>
                    <div class="stat-info">
                        <h3><?= $newEnquiries ?></h3>
                        <p>New Enquiries</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="stat-card">
                    <div class="stat-icon danger"><i class="fas fa-check-double"></i></div>
                    <div class="stat-info">
                        <h3><?= $resolvedEnquiries ?></h3>
                        <p>Resolved Enquiries</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-custom">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Recent Enquiries</span>
                <a href="<?= BASE_URL ?>/admin/enquiries/index.php" class="btn btn-admin-primary btn-admin-sm">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table-custom table mb-0">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Service</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recentEnquiries)): ?>
                            <tr><td colspan="6" class="text-center py-4">No enquiries yet.</td></tr>
                            <?php else: ?>
                                <?php foreach ($recentEnquiries as $enq): ?>
                                <tr>
                                    <td><a href="<?= BASE_URL ?>/admin/enquiries/view.php?id=<?= $enq['id'] ?>" style="color:var(--secondary);font-weight:600;"><?= escape($enq['name']) ?></a></td>
                                    <td><?= escape($enq['email']) ?></td>
                                    <td><?= escape($enq['phone']) ?></td>
                                    <td><?= escape($enq['service'] ?: '-') ?></td>
                                    <td><span class="badge-status <?= $enq['status'] ?>"><?= ucfirst($enq['status']) ?></span></td>
                                    <td style="font-size:0.85rem;"><?= date('d M Y', strtotime($enq['created_at'])) ?></td>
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
