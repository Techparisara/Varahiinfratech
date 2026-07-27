<?php
require_once __DIR__ . '/../config/config.php';

if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Please enter email and password.';
    } else {
        $stmt = Database::prepare("SELECT * FROM admins WHERE email = :email AND status = 1 LIMIT 1");
        $stmt->execute([':email' => $email]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            $_SESSION['admin_email'] = $admin['email'];
            $_SESSION['admin_role'] = $admin['role'];

            $redirect = $_SESSION['redirect_url'] ?? 'dashboard.php';
            unset($_SESSION['redirect_url']);
            header('Location: ' . $redirect);
            exit;
        } else {
            $error = 'Invalid email or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Varahi Infratech</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
</head>
<body class="login-page">
    <div class="login-card">
        <div class="login-logo">
            <img src="<?= BASE_URL ?>/uploads/Logo.webp" alt="Varahi Infratech" style="height:50px;width:auto;margin-bottom:10px;" onerror="this.style.display='none'">
            <h2>Varahi <span>Infratech</span></h2>
        </div>
        <h3>Welcome Back</h3>
        <p class="subtitle">Sign in to your admin dashboard</p>

        <?php if ($error): ?>
            <div class="alert alert-danger py-2 px-3" style="font-size:0.9rem;"><?= escape($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label" style="font-weight:600;font-size:0.9rem;">Email Address</label>
                <input type="email" class="form-custom" name="email" placeholder="admin@varahiinfratech.com" required>
            </div>
            <div class="mb-4">
                <label class="form-label" style="font-weight:600;font-size:0.9rem;">Password</label>
                <input type="password" class="form-custom" name="password" placeholder="Enter password" required>
            </div>
            <button type="submit" name="login" class="btn btn-admin-primary w-100">Sign In <i class="fas fa-arrow-right ms-2"></i></button>
        </form>
        <div class="text-center mt-3">
            <a href="<?= BASE_URL ?>" style="font-size:0.85rem;color:var(--gray-500);"><i class="fas fa-arrow-left me-1"></i> Back to Website</a>
        </div>
    </div>
</body>
</html>
