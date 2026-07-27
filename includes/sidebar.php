<div class="admin-sidebar" id="adminSidebar">
    <div class="admin-sidebar-brand">
        <a href="<?= BASE_URL ?>/admin/dashboard.php">
            <img src="<?= BASE_URL ?>/uploads/Logo.webp" alt="Varahi Infratech" style="height:30px;width:auto;vertical-align:middle;margin-right:8px;" onerror="this.style.display='none'">
            Varahi <span>Infratech</span>
        </a>
    </div>
    <nav class="admin-sidebar-nav">
        <div class="nav-section">Main</div>
        <a href="<?= BASE_URL ?>/admin/dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : '' ?>">
            <i class="fas fa-th-large"></i> Dashboard
        </a>
        <div class="nav-section">Management</div>
        <a href="<?= BASE_URL ?>/admin/projects/index.php" class="<?= strpos($_SERVER['PHP_SELF'], '/admin/projects/') !== false ? 'active' : '' ?>">
            <i class="fas fa-building"></i> Projects
        </a>
        <a href="<?= BASE_URL ?>/admin/enquiries/index.php" class="<?= strpos($_SERVER['PHP_SELF'], '/admin/enquiries/') !== false ? 'active' : '' ?>">
            <i class="fas fa-envelope"></i> Enquiries
        </a>
        <?php if (isSuperAdmin()): ?>
        <div class="nav-section">Administration</div>
        <a href="<?= BASE_URL ?>/admin/users/index.php" class="<?= strpos($_SERVER['PHP_SELF'], '/admin/users/') !== false ? 'active' : '' ?>">
            <i class="fas fa-users-cog"></i> Admins
        </a>
        <a href="<?= BASE_URL ?>/admin/settings/index.php" class="<?= strpos($_SERVER['PHP_SELF'], '/admin/settings/') !== false ? 'active' : '' ?>">
            <i class="fas fa-cog"></i> Settings
        </a>
        <?php endif; ?>
        <div class="nav-section">Account</div>
        <a href="<?= BASE_URL ?>/admin/profile.php">
            <i class="fas fa-user"></i> Profile
        </a>
        <a href="<?= BASE_URL ?>/admin/logout.php">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </nav>
</div>
