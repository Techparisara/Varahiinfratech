<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="robots" content="index, follow">
    <?php getMetaTags($pageTitle ?? null, $pageDescription ?? null, $pageCanonical ?? null); ?>
    <link rel="icon" type="image/x-icon" href="<?= BASE_URL ?>/assets/icons/favicon.ico">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Swiper/11.0.5/swiper-bundle.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/glightbox/3.2.0/css/glightbox.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <?php if (function_exists('isLoggedIn') && isLoggedIn()): ?>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
    <?php endif; ?>
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "LocalBusiness",
        "name": "Varahi Infratech",
        "image": "<?= BASE_URL ?>/assets/images/og-image.jpg",
        "telephone": "+91 9741355129",
        "email": "info@varahiinfratech.com",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "Malleshpalya",
            "addressLocality": "Bangalore",
            "addressRegion": "Karnataka",
            "postalCode": "560075",
            "addressCountry": "IN"
        },
        "url": "<?= BASE_URL ?>",
        "openingHours": "Mo-Sa 09:00-18:30"
    }
    </script>
</head>
<body>

<div id="preloader">
    <div class="loader-ring"></div>
</div>
