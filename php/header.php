<?php
require_once __DIR__ . "/functions.php";
$pageTitle = $pageTitle ?? "Lost & Found";
$currentPage = basename($_SERVER["PHP_SELF"]);
$flash = getFlash();
$themeClass = getUserTheme() === "dark" ? "dark-theme" : "";

$brandSvgRaw = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64"><defs><linearGradient id="bgG" x1="0" y1="0" x2="1" y2="1"><stop offset="0%" stop-color="#0f172a"/><stop offset="100%" stop-color="#1e3a8a"/></linearGradient><linearGradient id="lensG" x1="0" y1="0" x2="1" y2="1"><stop offset="0%" stop-color="#38bdf8"/><stop offset="100%" stop-color="#60a5fa"/></linearGradient></defs><rect width="64" height="64" rx="16" fill="url(#bgG)"/><polygon points="32,9 53,18 32,27 11,18" fill="#f8fafc"/><path d="M20,22.5 L20,28.5 C20,31.5 44,31.5 44,28.5 L44,22.5 L32,27.5 Z" fill="#cbd5e1"/><line x1="50" y1="19.5" x2="50" y2="28" stroke="#fbbf24" stroke-width="2.4" stroke-linecap="round"/><circle cx="50" cy="29.5" r="2.2" fill="#fbbf24"/><circle cx="29" cy="41" r="10.5" fill="none" stroke="url(#lensG)" stroke-width="4.8"/><circle cx="29" cy="41" r="5" fill="#38bdf8" fill-opacity="0.2"/><line x1="37" y1="49" x2="47" y2="57" stroke="#ffffff" stroke-width="5" stroke-linecap="round"/></svg>';
$faviconSvg = rawurlencode($brandSvgRaw);
?>
<!DOCTYPE html>
<html lang="en" class="<?= $themeClass ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= clean($pageTitle) ?> | Lost & Found</title>
<link rel="icon" type="image/svg+xml" href="data:image/svg+xml;utf8,<?= $faviconSvg ?>">
<?php foreach (array_merge(["base", "layout", "components"], $pageStyles ?? []) as $sheet): ?>
<link rel="stylesheet" href="css/<?= $sheet ?>.css?v=<?= (int)@filemtime(__DIR__ . "/../css/" . $sheet . ".css") ?>">
<?php endforeach; ?>
<script src="js/script.js?v=<?= (int)@filemtime(__DIR__ . "/../js/script.js") ?>" defer></script>
</head>
<body class="<?= $themeClass ?>">
<header class="site-header">
    <a class="brand" href="index.php">
        <svg class="brand-logo-svg" width="32" height="32" viewBox="0 0 64 64" aria-hidden="true">
            <defs>
                <linearGradient id="navBgG" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0%" stop-color="#0f172a"/>
                    <stop offset="100%" stop-color="#1e3a8a"/>
                </linearGradient>
                <linearGradient id="navLensG" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0%" stop-color="#38bdf8"/>
                    <stop offset="100%" stop-color="#60a5fa"/>
                </linearGradient>
            </defs>
            <rect width="64" height="64" rx="16" fill="url(#navBgG)"/>
            <!-- Graduation Icon -->
            <polygon points="32,9 53,18 32,27 11,18" fill="#f8fafc"/>
            <path d="M20,22.5 L20,28.5 C20,31.5 44,31.5 44,28.5 L44,22.5 L32,27.5 Z" fill="#cbd5e1"/>
            <line x1="50" y1="19.5" x2="50" y2="28" stroke="#fbbf24" stroke-width="2.4" stroke-linecap="round"/>
            <circle cx="50" cy="29.5" r="2.2" fill="#fbbf24"/>
            <!-- Search Icon -->
            <circle cx="29" cy="41" r="10.5" fill="none" stroke="url(#navLensG)" stroke-width="4.8"/>
            <circle cx="29" cy="41" r="5" fill="#38bdf8" fill-opacity="0.2"/>
            <line x1="37" y1="49" x2="47" y2="57" stroke="#ffffff" stroke-width="5" stroke-linecap="round"/>
        </svg>
        <span>Lost <span>&</span> Found</span>
    </a>
    <nav>
        <a href="index.php" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">Home</a>
        <a href="items.php" class="<?= $currentPage === 'items.php' ? 'active' : '' ?>">Browse items</a>
        <a href="dashboard.php" class="<?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">Dashboard</a>
        <?php if (isLoggedIn()): ?>
            <a href="report.php" class="<?= $currentPage === 'report.php' ? 'active' : '' ?>">Report item</a>
            <a href="profile.php" class="<?= $currentPage === 'profile.php' ? 'active' : '' ?>">My profile</a>
            <?php if (isAdmin()): ?>
                <a href="admin.php" class="admin-link <?= $currentPage === 'admin.php' ? 'active' : '' ?>">Admin</a>
            <?php endif; ?>
            <a href="profile.php" class="user-pill" title="Open Profile & Settings">
                <img src="<?= clean(getUserAvatarUrl($_SESSION['user_avatar'] ?? null, $_SESSION['user_name'] ?? 'U')) ?>" alt="Avatar">
                <span><?= clean($_SESSION["user_name"]) ?></span>
            </a>
        <?php else: ?>
            <a href="login.php" class="<?= $currentPage === 'login.php' ? 'active' : '' ?>">Login</a>
            <a class="nav-cta" href="register.php">Register</a>
        <?php endif; ?>
        <button type="button"
                class="theme-toggle-btn"
                id="themeToggleBtn"
                data-csrf="<?= clean(csrfToken()) ?>"
                title="<?= $themeClass === 'dark-theme' ? 'Switch to light mode' : 'Switch to dark mode' ?>"
                aria-label="<?= $themeClass === 'dark-theme' ? 'Switch to light mode' : 'Switch to dark mode' ?>"
                aria-pressed="<?= $themeClass === 'dark-theme' ? 'true' : 'false' ?>">
            <svg class="icon-moon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
            </svg>
            <svg class="icon-sun" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="5"></circle>
                <line x1="12" y1="1" x2="12" y2="3"></line>
                <line x1="12" y1="21" x2="12" y2="23"></line>
                <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
                <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
                <line x1="1" y1="12" x2="3" y2="12"></line>
                <line x1="21" y1="12" x2="23" y2="12"></line>
                <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
                <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
            </svg>
        </button>
    </nav>
</header>
<main class="container">
<?php if ($flash): ?>
    <div class="alert <?= $flash['type'] === 'success' ? 'alert-success' : 'error' ?>">
        <?= clean($flash['message']) ?>
    </div>
<?php endif; ?>