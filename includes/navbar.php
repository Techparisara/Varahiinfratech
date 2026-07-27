<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="<?= BASE_URL ?>">
            <img src="<?= BASE_URL ?>/uploads/Logo.webp" alt="Varahi Infratech" style="height:45px;width:auto;" onerror="this.style.display='none'">
            <span class="brand-text" style="margin-left:5px;">Varahi <span>Infratech</span></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span></span>
            <span></span>
            <span></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'about.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>/about.php">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'services.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>/services.php">Services</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'projects.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>/projects.php">Projects</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'contact.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>/contact.php">Contact</a>
                </li>
                <li class="nav-item ms-lg-3">
                    <a class="nav-link nav-cta" href="<?= BASE_URL ?>/contact.php">Get a Quote <i class="fas fa-arrow-right ms-1"></i></a>
                </li>
            </ul>
        </div>
    </div>
</nav>
