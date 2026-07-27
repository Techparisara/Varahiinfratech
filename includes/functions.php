<?php
function getSettings() {
    $stmt = Database::prepare("SELECT setting_key, setting_value FROM settings");
    $stmt->execute();
    $settings = [];
    while ($row = $stmt->fetch()) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
    return $settings;
}

function getSetting($key, $default = '') {
    $settings = getSettings();
    return $settings[$key] ?? $default;
}

function isLoggedIn() {
    return isset($_SESSION['admin_id']);
}

function isSuperAdmin() {
    return isset($_SESSION['admin_role']) && $_SESSION['admin_role'] === 'super_admin';
}

function requireLogin() {
    if (!isLoggedIn()) {
        $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
        header('Location: ' . BASE_URL . '/admin/login.php');
        exit;
    }
}

function requireSuperAdmin() {
    requireLogin();
    if (!isSuperAdmin()) {
        $_SESSION['error'] = 'Access denied. Super admin privileges required.';
        header('Location: ' . BASE_URL . '/admin/dashboard.php');
        exit;
    }
}

function escape($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

function generateSlug($string) {
    $string = strtolower($string);
    $string = preg_replace('/[^a-z0-9-]/', '-', $string);
    $string = preg_replace('/-+/', '-', $string);
    return trim($string, '-');
}

function getTimeAgo($timestamp) {
    $time = strtotime($timestamp);
    $diff = time() - $time;

    if ($diff < 60) return 'Just now';
    if ($diff < 3600) return floor($diff / 60) . ' mins ago';
    if ($diff < 86400) return floor($diff / 3600) . ' hours ago';
    if ($diff < 604800) return floor($diff / 86400) . ' days ago';
    return date('d M Y', $time);
}

function uploadImage($file, $subdir = 'projects') {
    $uploadDir = UPLOAD_PATH . $subdir . '/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ALLOWED_EXTENSIONS)) {
        return false;
    }
    if ($file['size'] > MAX_FILE_SIZE) {
        return false;
    }

    $filename = uniqid() . '_' . time() . '.' . $ext;
    $destination = $uploadDir . $filename;

    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return $filename;
    }
    return false;
}

function deleteImage($filename, $subdir = 'projects') {
    $path = UPLOAD_PATH . $subdir . '/' . $filename;
    if (file_exists($path) && $filename !== 'placeholder.svg') {
        return unlink($path);
    }
    return false;
}

function getMetaTags($title = null, $description = null, $canonical = null) {
    $settings = getSettings();
    $metaTitle = $title ? $title . ' | ' . SITE_NAME : ($settings['meta_title'] ?? SITE_NAME);
    $metaDesc = $description ?: ($settings['meta_description'] ?? '');
    $canonicalUrl = $canonical ?: (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
    ?>
    <title><?= escape($metaTitle) ?></title>
    <meta name="description" content="<?= escape($metaDesc) ?>">
    <link rel="canonical" href="<?= escape($canonicalUrl) ?>">
    <meta property="og:title" content="<?= escape($metaTitle) ?>">
    <meta property="og:description" content="<?= escape($metaDesc) ?>">
    <meta property="og:url" content="<?= escape($canonicalUrl) ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= SITE_NAME ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= escape($metaTitle) ?>">
    <meta name="twitter:description" content="<?= escape($metaDesc) ?>">
    <?php
}

function getProjects($category = null, $featured = null, $limit = null) {
    $sql = "SELECT p.*, 
            (SELECT pi.image FROM project_images pi WHERE pi.project_id = p.id ORDER BY pi.id ASC LIMIT 1) as cover_image
            FROM projects p WHERE 1=1";
    $params = [];

    if ($category) {
        $sql .= " AND p.category = :category";
        $params[':category'] = $category;
    }
    if ($featured !== null) {
        $sql .= " AND p.featured = :featured";
        $params[':featured'] = (int)$featured;
    }

    $sql .= " ORDER BY p.created_at DESC";

    if ($limit) {
        $sql .= " LIMIT :limit";
        $params[':limit'] = (int)$limit;
    }

    $stmt = Database::prepare($sql);
    foreach ($params as $key => $val) {
        $stmt->bindValue($key, $val, is_int($val) ? PDO::PARAM_INT : PDO::PARAM_STR);
    }
    $stmt->execute();
    return $stmt->fetchAll();
}

function getProject($slug) {
    $stmt = Database::prepare("SELECT * FROM projects WHERE slug = :slug LIMIT 1");
    $stmt->execute([':slug' => $slug]);
    return $stmt->fetch();
}

function getProjectImages($projectId) {
    $stmt = Database::prepare("SELECT * FROM project_images WHERE project_id = :project_id ORDER BY id ASC");
    $stmt->execute([':project_id' => $projectId]);
    return $stmt->fetchAll();
}

function getEnquiries($status = null, $search = null, $limit = null, $offset = 0) {
    $sql = "SELECT * FROM enquiries WHERE 1=1";
    $params = [];

    if ($status) {
        $sql .= " AND status = :status";
        $params[':status'] = $status;
    }
    if ($search) {
        $sql .= " AND (name LIKE :search OR email LIKE :search2 OR phone LIKE :search3)";
        $params[':search'] = "%$search%";
        $params[':search2'] = "%$search%";
        $params[':search3'] = "%$search%";
    }

    $sql .= " ORDER BY created_at DESC";

    if ($limit) {
        $sql .= " LIMIT :limit OFFSET :offset";
        $params[':limit'] = (int)$limit;
        $params[':offset'] = (int)$offset;
    }

    $stmt = Database::prepare($sql);
    foreach ($params as $key => $val) {
        $stmt->bindValue($key, $val, is_int($val) ? PDO::PARAM_INT : PDO::PARAM_STR);
    }
    $stmt->execute();
    return $stmt->fetchAll();
}

function getEnquiryCount($status = null) {
    $sql = "SELECT COUNT(*) as count FROM enquiries";
    $params = [];
    if ($status) {
        $sql .= " WHERE status = :status";
        $params[':status'] = $status;
    }
    $stmt = Database::prepare($sql);
    $stmt->execute($params);
    return $stmt->fetch()['count'];
}

function getAdminCount() {
    $stmt = Database::prepare("SELECT COUNT(*) as count FROM admins");
    $stmt->execute();
    return $stmt->fetch()['count'];
}

function getCount($table, $column = '*', $where = '') {
    $sql = "SELECT COUNT($column) as count FROM $table";
    $params = [];
    if ($where) {
        $sql .= " WHERE $where";
    }
    $stmt = Database::prepare($sql);
    $stmt->execute($params);
    return $stmt->fetch()['count'];
}

function generateCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validateCsrfToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function csrfField() {
    return '<input type="hidden" name="csrf_token" value="' . generateCsrfToken() . '">';
}

function showSuccess($message) {
    $_SESSION['success'] = $message;
}

function showError($message) {
    $_SESSION['error'] = $message;
}
