<?php
header('Content-Type: image/svg+xml');
$text = $_GET['text'] ?? 'Varahi Infratech';
$width = 800;
$height = 600;
?>
<svg xmlns="http://www.w3.org/2000/svg" width="<?= $width ?>" height="<?= $height ?>" viewBox="0 0 <?= $width ?> <?= $height ?>">
    <rect width="<?= $width ?>" height="<?= $height ?>" fill="#1a1a2e"/>
    <rect x="0" y="0" width="<?= $width ?>" height="<?= $height ?>" fill="url(#grad)" opacity="0.1"/>
    <defs>
        <linearGradient id="grad" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" style="stop-color:#c8a45c;stop-opacity:0.3"/>
            <stop offset="100%" style="stop-color:#c8a45c;stop-opacity:0"/>
        </linearGradient>
    </defs>
    <text x="<?= $width/2 ?>" y="<?= $height/2 ?>" font-family="Inter, Arial, sans-serif" font-size="28" font-weight="700" fill="#c8a45c" text-anchor="middle" dominant-baseline="middle"><?= htmlspecialchars($text) ?></text>
    <text x="<?= $width/2 ?>" y="<?= $height/2 + 40 ?>" font-family="Inter, Arial, sans-serif" font-size="16" fill="rgba(255,255,255,0.4)" text-anchor="middle" dominant-baseline="middle">Varahi Infratech</text>
</svg>
