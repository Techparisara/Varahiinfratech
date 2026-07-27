<?php
require_once __DIR__ . '/../../config/config.php';
requireSuperAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_settings'])) {
    $keys = [
        'site_name', 'site_email', 'site_phone', 'site_phone_2', 'site_address',
        'admin_email_1', 'admin_email_2', 'working_hours', 'google_map',
        'meta_title', 'meta_description', 'whatsapp_number',
        'facebook_url', 'instagram_url', 'linkedin_url', 'youtube_url'
    ];

    foreach ($keys as $key) {
        $value = $_POST[$key] ?? '';
        $stmt = Database::prepare("UPDATE settings SET setting_value = :value WHERE setting_key = :key");
        $stmt->execute([':value' => $value, ':key' => $key]);
    }

    showSuccess('Settings updated successfully.');
    header('Location: index.php');
    exit;
}

$settings = getSettings();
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
            <h5>Settings</h5>
        </div>
        <div class="admin-header-right"></div>
    </div>

    <div class="admin-main">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert-custom success"><i class="fas fa-check-circle"></i> <?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>

        <div class="card-custom">
            <div class="card-header">Site Settings</div>
            <div class="card-body">
                <form method="POST" action="">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Site Name</label>
                            <input type="text" class="form-custom" name="site_name" value="<?= escape($settings['site_name'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Site Email</label>
                            <input type="email" class="form-custom" name="site_email" value="<?= escape($settings['site_email'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Phone 1</label>
                            <input type="text" class="form-custom" name="site_phone" value="<?= escape($settings['site_phone'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Phone 2</label>
                            <input type="text" class="form-custom" name="site_phone_2" value="<?= escape($settings['site_phone_2'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">WhatsApp Number</label>
                            <input type="text" class="form-custom" name="whatsapp_number" value="<?= escape($settings['whatsapp_number'] ?? '') ?>">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Address</label>
                            <input type="text" class="form-custom" name="site_address" value="<?= escape($settings['site_address'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Admin Email 1 (Notifications)</label>
                            <input type="email" class="form-custom" name="admin_email_1" value="<?= escape($settings['admin_email_1'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Admin Email 2 (Notifications)</label>
                            <input type="email" class="form-custom" name="admin_email_2" value="<?= escape($settings['admin_email_2'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Working Hours</label>
                            <input type="text" class="form-custom" name="working_hours" value="<?= escape($settings['working_hours'] ?? '') ?>">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Google Map Embed URL</label>
                            <input type="text" class="form-custom" name="google_map" value="<?= escape($settings['google_map'] ?? '') ?>">
                        </div>
                        <div class="col-md-12"><hr><h6>SEO Settings</h6></div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Meta Title</label>
                            <input type="text" class="form-custom" name="meta_title" value="<?= escape($settings['meta_title'] ?? '') ?>">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Meta Description</label>
                            <textarea class="form-custom" name="meta_description" rows="3"><?= escape($settings['meta_description'] ?? '') ?></textarea>
                        </div>
                        <div class="col-md-12"><hr><h6>Social Media</h6></div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Facebook</label>
                            <input type="text" class="form-custom" name="facebook_url" value="<?= escape($settings['facebook_url'] ?? '') ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Instagram</label>
                            <input type="text" class="form-custom" name="instagram_url" value="<?= escape($settings['instagram_url'] ?? '') ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">LinkedIn</label>
                            <input type="text" class="form-custom" name="linkedin_url" value="<?= escape($settings['linkedin_url'] ?? '') ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">YouTube</label>
                            <input type="text" class="form-custom" name="youtube_url" value="<?= escape($settings['youtube_url'] ?? '') ?>">
                        </div>
                        <div class="col-md-12">
                            <button type="submit" name="submit_settings" class="btn btn-admin-primary">Save Settings</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>
