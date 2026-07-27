<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();

$message = '';
$adminId = $_SESSION['admin_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($name) || empty($email)) {
        showError('Name and email are required.');
    } else {
        $check = Database::prepare("SELECT * FROM admins WHERE email = :email AND id != :id LIMIT 1");
        $check->execute([':email' => $email, ':id' => $adminId]);
        if ($check->fetch()) {
            showError('Email already in use by another admin.');
        } else {
            if (!empty($new_password)) {
                $stmt = Database::prepare("SELECT password FROM admins WHERE id = :id");
                $stmt->execute([':id' => $adminId]);
                $admin = $stmt->fetch();

                if (!password_verify($current_password, $admin['password'])) {
                    showError('Current password is incorrect.');
                } elseif ($new_password !== $confirm_password) {
                    showError('New passwords do not match.');
                } elseif (strlen($new_password) < 6) {
                    showError('Password must be at least 6 characters.');
                } else {
                    $hash = password_hash($new_password, PASSWORD_DEFAULT);
                    $stmt = Database::prepare("UPDATE admins SET name = :name, email = :email, password = :password WHERE id = :id");
                    $stmt->execute([':name' => $name, ':email' => $email, ':password' => $hash, ':id' => $adminId]);
                    $_SESSION['admin_name'] = $name;
                    $_SESSION['admin_email'] = $email;
                    showSuccess('Profile updated successfully.');
                }
            } else {
                $stmt = Database::prepare("UPDATE admins SET name = :name, email = :email WHERE id = :id");
                $stmt->execute([':name' => $name, ':email' => $email, ':id' => $adminId]);
                $_SESSION['admin_name'] = $name;
                $_SESSION['admin_email'] = $email;
                showSuccess('Profile updated successfully.');
            }
        }
    }
    header('Location: profile.php');
    exit;
}

$stmt = Database::prepare("SELECT * FROM admins WHERE id = :id");
$stmt->execute([':id' => $adminId]);
$admin = $stmt->fetch();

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
            <h5>My Profile</h5>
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

        <div class="row">
            <div class="col-lg-8">
                <div class="card-custom">
                    <div class="card-header">Edit Profile</div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Name</label>
                                    <input type="text" class="form-custom" name="name" value="<?= escape($admin['name']) ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Email</label>
                                    <input type="email" class="form-custom" name="email" value="<?= escape($admin['email']) ?>" required>
                                </div>
                                <div class="col-md-12"><hr><h6>Change Password (leave blank to keep current)</h6></div>
                                <div class="col-md-12">
                                    <label class="form-label fw-semibold">Current Password</label>
                                    <input type="password" class="form-custom" name="current_password">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">New Password</label>
                                    <input type="password" class="form-custom" name="new_password">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Confirm Password</label>
                                    <input type="password" class="form-custom" name="confirm_password">
                                </div>
                                <div class="col-md-12">
                                    <button type="submit" name="update_profile" class="btn btn-admin-primary">Update Profile</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card-custom">
                    <div class="card-header">Account Info</div>
                    <div class="card-body">
                        <p><strong>Role:</strong> <span class="badge-status <?= $admin['role'] === 'super_admin' ? 'resolved' : 'read' ?>"><?= ucfirst(str_replace('_', ' ', $admin['role'])) ?></span></p>
                        <p><strong>Member Since:</strong> <?= date('d M Y', strtotime($admin['created_at'])) ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
