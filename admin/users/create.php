<?php
require_once __DIR__ . '/../../config/config.php';
requireSuperAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_admin'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'admin';
    $status = isset($_POST['status']) ? 1 : 0;

    if (empty($name) || empty($email) || empty($password)) {
        showError('All fields are required.');
    } elseif (strlen($password) < 6) {
        showError('Password must be at least 6 characters.');
    } else {
        $check = Database::prepare("SELECT * FROM admins WHERE email = :email");
        $check->execute([':email' => $email]);
        if ($check->fetch()) {
            showError('Email already exists.');
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = Database::prepare("INSERT INTO admins (name, email, password, role, status) VALUES (:name, :email, :password, :role, :status)");
            $stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':password' => $hash,
                ':role' => $role,
                ':status' => $status,
            ]);
            showSuccess('Admin created successfully.');
            header('Location: index.php');
            exit;
        }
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
            <h5>Add Admin</h5>
        </div>
        <div class="admin-header-right">
            <a href="<?= BASE_URL ?>/admin/users/index.php" class="btn btn-outline-secondary btn-admin-sm"><i class="fas fa-arrow-left"></i> Back</a>
        </div>
    </div>

    <div class="admin-main">
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert-custom error"><i class="fas fa-exclamation-circle"></i> <?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <div class="card-custom">
            <div class="card-header">Create New Admin</div>
            <div class="card-body">
                <form method="POST" action="">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Name *</label>
                            <input type="text" class="form-custom" name="name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email *</label>
                            <input type="email" class="form-custom" name="email" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Password *</label>
                            <input type="password" class="form-custom" name="password" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Role</label>
                            <select class="form-custom" name="role">
                                <option value="admin">Admin</option>
                                <option value="super_admin">Super Admin</option>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="status" id="status" value="1" checked>
                                <label class="form-check-label" for="status">Active</label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <button type="submit" name="submit_admin" class="btn btn-admin-primary">Create Admin</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>
