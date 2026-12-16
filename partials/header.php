<?php
require_once __DIR__ . '/../includes/helpers.php';
if (!headers_sent()) { header('Content-Type: text/html; charset=UTF-8'); }

$lang       = current_lang();
$dir        = is_rtl() ? 'rtl' : 'ltr';
$scriptName = basename((string)($_SERVER['SCRIPT_NAME'] ?? ''));
$homePrefix = $scriptName === 'index.php' ? '' : 'index.php';

$page_title       = isset($page_title)       && $page_title       !== '' ? $page_title       : (setting('seo_meta_title', '') !== '' ? setting('seo_meta_title', '') : company_name());
$page_description = isset($page_description) && $page_description !== '' ? $page_description : (setting('seo_meta_description', '') !== '' ? setting('seo_meta_description', '') : ($lang === 'ar' ? 'تأجير سيارات في رام الله بأسعار تنافسية' : 'Car rental in Ramallah at competitive prices'));
$page_keywords    = isset($page_keywords)    && $page_keywords    !== '' ? $page_keywords    : (setting('seo_meta_keywords', '') !== '' ? setting('seo_meta_keywords', '') : 'تأجير سيارات, rent car ramallah, car rental, cheapest car rental');
$page_image       = isset($page_image)       && $page_image       !== '' ? $page_image       : setting('seo_og_image', '');
$canonical        = isset($canonical)        && $canonical        !== '' ? $canonical        : '';
$schema_markup    = isset($schema_markup)   && $schema_markup   !== '' ? $schema_markup   : '';

$seoGoogleVerification = setting('seo_google_verification', '');
$seoBingVerification   = setting('seo_bing_verification', '');
$seoGoogleAnalytics    = setting('seo_google_analytics', '');

$heroBg = isset($heroBg) ? $heroBg : '';

// Logo
$logoFromSettings = trim(setting('site_logo', ''));
$logoPath = '';
if ($logoFromSettings !== '') {
    $logoLocal = __DIR__ . '/../' . ltrim($logoFromSettings, '/');
    if (is_file($logoLocal)) $logoPath = $logoFromSettings;
}
if ($logoPath === '' && is_file(__DIR__ . '/../uploads/logo_compressed.jpg')) {
    $logoPath = 'uploads/logo_compressed.jpg';
}

$phone1 = setting('company_phone_1', '');
$phone2 = setting('company_phone_2', '');
$email = company_email();
$facebook = setting('social_facebook', '');
$instagram = setting('social_instagram', '');

$digits = preg_replace('/\D+/', '', $phone1);
$wa = ($digits !== '' && $digits[0] === '0') ? '970' . substr($digits, 1) : $digits;

$requestUri = (string)($_SERVER['REQUEST_URI'] ?? '');
$requestPath = (string)(parse_url($requestUri, PHP_URL_PATH) ?? '');
$requestQuery = (string)(parse_url($requestUri, PHP_URL_QUERY) ?? '');
$requestPath = ltrim($requestPath, '/');
if ($scriptName === 'index.php' || $requestPath === 'index.php') {
    $requestPath = '';
}
// Preserve dynamic parameters (id/slug) in hreflang URLs, but drop the language flag.
$hreflangParams = [];
if ($requestQuery !== '') {
    parse_str($requestQuery, $hreflangParams);
    unset($hreflangParams['lang']);
}
$hreflangBase = $requestPath === '' ? abs_url('') : abs_url($requestPath);
if ($hreflangParams) {
    $hreflangBase .= (strpos($hreflangBase, '?') === false ? '?' : '&') . http_build_query($hreflangParams);
}

// Localized /ar/ and /en/ pages: the directory forces the language, so hreflang
// and the language switcher must cross directories, not reuse ?lang= on this URL.
$pathLang = '';
$relPath = $requestPath;
if (preg_match('#^(ar|en)/(.+)$#', $requestPath, $pm)) { $pathLang = $pm[1]; $relPath = $pm[2]; }
$localizedTwins = ['car-rental-ramallah.php'];
$hreflangQuery = $hreflangParams ? ('?' . http_build_query($hreflangParams)) : '';
if ($pathLang !== '' && in_array(basename($relPath), $localizedTwins, true)) {
    $langArUrl = abs_url('ar/' . $relPath) . $hreflangQuery;
    $langEnUrl = abs_url('en/' . $relPath) . $hreflangQuery;
} elseif ($pathLang === 'ar') {
    $langArUrl = $hreflangBase;
    $langEnUrl = rtrim(abs_url(''), '/') . '/?lang=en';
} elseif ($pathLang === 'en') {
    $langArUrl = rtrim(abs_url(''), '/') . '/';
    $langEnUrl = $hreflangBase;
} else {
    $langArUrl = $hreflangBase;
    $langEnUrl = $hreflangBase . (strpos($hreflangBase, '?') === false ? '?' : '&') . 'lang=en';
}
$langSwitchUrl = $lang === 'ar' ? $langEnUrl : $langArUrl;

// Self-referencing canonical per language (default Arabic stays clean).
if ($canonical !== '' && $pathLang === '' && $lang !== DEFAULT_LANG && stripos($canonical, 'lang=') === false) {
    $canonical .= (strpos($canonical, '?') === false ? '?' : '&') . 'lang=' . rawurlencode((string)$lang);
}

// Real aggregate rating from active customer reviews (omitted when there are none).
$ratingCount = 0;
$ratingAvg   = 0.0;
try {
    $ratingRow = db()->query('SELECT COUNT(*) AS c, AVG(rating) AS a FROM reviews WHERE is_active = 1')->fetch();
    $ratingCount = (int)($ratingRow['c'] ?? 0);
    if ($ratingCount > 0) {
        $ratingAvg = round((float)($ratingRow['a'] ?? 0), 1);
    }
} catch (Throwable $e) {
    $ratingCount = 0;
}
$ratingLd = '';
if ($ratingCount > 0) {
    $ratingLd = ",\n  \"aggregateRating\": {\n"
        . "    \"@type\": \"AggregateRating\",\n"
        . "    \"ratingValue\": " . json_encode($ratingAvg) . ",\n"
        . "    \"reviewCount\": " . $ratingCount . ",\n"
        . "    \"bestRating\": 5\n"
        . "  }";
}
?>
<!DOCTYPE html>
<html lang="<?= e($lang) ?>" dir="<?= e($dir) ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page_title) ?></title>
<meta name="description" content="<?= e($page_description) ?>">
<meta name="keywords" content="<?= e($page_keywords) ?>">
<meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
<meta name="googlebot" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
<meta name="author" content="Sawa Rent Car">
<meta name="copyright" content="© <?= date('Y') ?> Sawa Rent Car">
<meta name="geo.region" content="PS">
<meta name="geo.placename" content="Ramallah, Al-Bireh">
<meta name="geo.position" content="31.927778;35.216417">
<meta name="ICBM" content="31.927778, 35.216417">

<!-- Search Engine Verification -->
<?php if ($seoGoogleVerification !== ''): ?>
<meta name="google-site-verification" content="<?= e($seoGoogleVerification) ?>">
<?php endif; ?>
<?php if ($seoBingVerification !== ''): ?>
<meta name="msvalidate.01" content="<?= e($seoBingVerification) ?>">
<?php endif; ?>

<!-- Open Graph / Facebook -->
<meta property="og:type" content="website">
<meta property="og:url" content="<?= e($canonical ?: abs_url('')) ?>">
<meta property="og:title" content="<?= e($page_title) ?>">
<meta property="og:description" content="<?= e($page_description) ?>">
<meta property="og:site_name" content="Sawa Rent Car">
<meta property="og:locale" content="<?= e($lang === 'ar' ? 'ar_AR' : 'en_US') ?>">
<meta property="og:locale:alternate" content="<?= e($lang === 'ar' ? 'en_US' : 'ar_AR') ?>">
<?php if ($page_image !== ''): ?>
<meta property="og:image" content="<?= e(abs_url(asset_url($page_image))) ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<?php endif; ?>

<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($page_title) ?>">
<meta name="twitter:description" content="<?= e($page_description) ?>">
<?php if ($page_image !== ''): ?>
<meta name="twitter:image" content="<?= e(abs_url(asset_url($page_image))) ?>">
<?php endif; ?>

<!-- Hreflang for multilingual -->
<link rel="alternate" hreflang="ar" href="<?= e($langArUrl) ?>">
<link rel="alternate" hreflang="en" href="<?= e($langEnUrl) ?>">
<link rel="alternate" hreflang="x-default" href="<?= e($langArUrl) ?>">

<!-- Canonical URL -->
<?php if ($canonical !== ''): ?>
<link rel="canonical" href="<?= e($canonical) ?>">
<?php endif; ?>

<!-- LocalBusiness Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": ["LocalBusiness", "AutoRental"],
  "name": "شركة سوى لتأجير السيارات",
  "alternateName": "Sawa Rent Car | سوا لتأجير السيارات",
  "description": <?= json_encode((string)$page_description, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>,
  "url": "<?= e(abs_url('')) ?>",
  <?php if ($logoPath !== ''): ?>"image": "<?= e(abs_url(asset_url($logoPath))) ?>",
  "logo": "<?= e(abs_url(asset_url($logoPath))) ?>",
  <?php endif; ?>"telephone": "<?= e($phone1 !== '' ? $phone1 : '0599930120') ?>",
  "email": "<?= e($email) ?>",
  "hasMap": "https://maps.app.goo.gl/sRoVqhBdtq9Wj4XD8",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Beit Al-Muhasri, beside Jawwal",
    "addressLocality": "Al-Bireh",
    "addressRegion": "West Bank",
    "addressCountry": "PS"
  },
  "areaServed": [
    { "@type": "City", "name": "Ramallah" },
    { "@type": "City", "name": "Al-Bireh" }
  ],
  "geo": {
    "@type": "GeoCoordinates",
    "latitude": 31.927778,
    "longitude": 35.216417
  },
  "openingHoursSpecification": [
    {
      "@type": "OpeningHoursSpecification",
      "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Saturday", "Sunday"],
      "opens": "08:00",
      "closes": "20:00"
    },
    {
      "@type": "OpeningHoursSpecification",
      "dayOfWeek": "Friday",
      "opens": "10:00",
      "closes": "18:00"
    }
  ],
  "priceRange": "₪₪",
  "makesOffer": {
    "@type": "AggregateOffer",
    "priceCurrency": "ILS",
    "lowPrice": "79",
    "highPrice": "150",
    "offerCount": "5",
    "description": "Car rental in Ramallah and Al-Bireh starting from 79 ILS/day"
  },
  "paymentAccepted": ["Cash", "Credit Card"],
  "currenciesAccepted": ["ILS", "USD"],
  "contactPoint": [
    {
      "@type": "ContactPoint",
      "telephone": "<?= e($phone1 !== '' ? $phone1 : '0599930120') ?>",
      "contactType": "customer service",
      "areaServed": "PS",
      "availableLanguage": ["Arabic", "English"]
    },
    {
      "@type": "ContactPoint",
      "telephone": "<?= e($phone2 !== '' ? $phone2 : '0597492182') ?>",
      "contactType": "customer service",
      "areaServed": "PS",
      "availableLanguage": ["Arabic", "English"]
    }
  ],
  "sameAs": [
    <?php
    $sameAs = [];
    if ($facebook) $sameAs[] = $facebook;
    if ($instagram) $sameAs[] = $instagram;
    echo implode(",\n    ", array_map(function($u){ return json_encode((string)$u, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); }, $sameAs));
    ?>
  ]<?= $ratingLd ?>
}
</script>

<?php if ($schema_markup !== ''): ?>
<script type="application/ld+json"><?= $schema_markup ?></script>
<?php endif; ?>

<!-- WebSite Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebSite",
  "name": "<?= e(company_name()) ?>",
  "url": "<?= e(abs_url('')) ?>",
  "inLanguage": ["ar", "en"]
}
</script>

<!-- BreadcrumbList Schema -->
<?php if (strpos((string)$schema_markup, '"BreadcrumbList"') === false): ?>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "name": "<?= e($lang === 'ar' ? 'الرئيسية' : 'Home') ?>",
      "item": "<?= e(abs_url('')) ?>"
    }<?php
    $breadcrumbExtra = '';
    if ($scriptName === 'car.php' && isset($name)) {
        $breadcrumbExtra = ',{"@type":"ListItem","position":2,"name":"' . e($name) . '","item":"' . e($canonical) . '"}';
    } elseif ($scriptName === 'offer.php' && isset($title)) {
        $breadcrumbExtra = ',{"@type":"ListItem","position":2,"name":"' . e($title) . '","item":"' . e($canonical) . '"}';
    } elseif ($scriptName === 'special-deal.php') {
        $breadcrumbExtra = ',{"@type":"ListItem","position":2,"name":"' . e($lang === 'ar' ? 'أفضل صفقة' : 'Best Deal') . '","item":"' . e(abs_url('special-deal.php')) . '"}';
    } elseif ($scriptName === 'faq.php') {
        $breadcrumbExtra = ',{"@type":"ListItem","position":2,"name":"' . e($lang === 'ar' ? 'الأسئلة الشائعة' : 'FAQ') . '","item":"' . e(abs_url('faq.php')) . '"}';
    } elseif ($scriptName === 'blog.php') {
        $breadcrumbExtra = ',{"@type":"ListItem","position":2,"name":"' . e($lang === 'ar' ? 'المدونة' : 'Blog') . '","item":"' . e(abs_url('blog.php')) . '"}';
    } elseif ($scriptName === 'blog-post.php' && isset($article)) {
        $articleTitle = $lang === 'ar' ? $article['title_ar'] : $article['title_en'];
        $breadcrumbExtra = ',{"@type":"ListItem","position":2,"name":"' . e($lang === 'ar' ? 'المدونة' : 'Blog') . '","item":"' . e(abs_url('blog.php')) . '"},{"@type":"ListItem","position":3,"name":"' . e($articleTitle) . '","item":"' . e($canonical) . '"}';
    } elseif ($scriptName === 'about.php') {
        $breadcrumbExtra = ',{"@type":"ListItem","position":2,"name":"' . e($lang === 'ar' ? 'من نحن' : 'About Us') . '","item":"' . e(abs_url('about.php')) . '"}';
    } elseif ($scriptName === 'contact.php') {
        $breadcrumbExtra = ',{"@type":"ListItem","position":2,"name":"' . e($lang === 'ar' ? 'اتصل بنا' : 'Contact Us') . '","item":"' . e(abs_url('contact.php')) . '"}';
    } elseif ($scriptName === 'services.php') {
        $breadcrumbExtra = ',{"@type":"ListItem","position":2,"name":"' . e($lang === 'ar' ? 'خدماتنا' : 'Our Services') . '","item":"' . e(abs_url('services.php')) . '"}';
    } elseif ($scriptName === 'fleet.php') {
        $breadcrumbExtra = ',{"@type":"ListItem","position":2,"name":"' . e($lang === 'ar' ? 'أسطول السيارات' : 'Our Fleet') . '","item":"' . e(abs_url('fleet.php')) . '"}';
    } elseif ($scriptName === 'privacy.php') {
        $breadcrumbExtra = ',{"@type":"ListItem","position":2,"name":"' . e($lang === 'ar' ? 'سياسة الخصوصية' : 'Privacy Policy') . '","item":"' . e(abs_url('privacy.php')) . '"}';
    } elseif ($scriptName === 'terms.php') {
        $breadcrumbExtra = ',{"@type":"ListItem","position":2,"name":"' . e($lang === 'ar' ? 'الشروط والأحكام' : 'Terms & Conditions') . '","item":"' . e(abs_url('terms.php')) . '"}';
    } elseif ($scriptName === 'reviews.php') {
        $breadcrumbExtra = ',{"@type":"ListItem","position":2,"name":"' . e($lang === 'ar' ? 'التقييمات' : 'Reviews') . '","item":"' . e(abs_url('reviews.php')) . '"}';
    } elseif ($scriptName === 'testimonials.php') {
        $breadcrumbExtra = ',{"@type":"ListItem","position":2,"name":"' . e($lang === 'ar' ? 'آراء العملاء' : 'Testimonials') . '","item":"' . e(abs_url('testimonials.php')) . '"}';
    } elseif ($scriptName === 'locations.php') {
        $breadcrumbExtra = ',{"@type":"ListItem","position":2,"name":"' . e($lang === 'ar' ? 'فروعنا' : 'Locations') . '","item":"' . e(abs_url('locations.php')) . '"}';
    } elseif ($scriptName === 'compare.php') {
        $breadcrumbExtra = ',{"@type":"ListItem","position":2,"name":"' . e($lang === 'ar' ? 'مقارنة السيارات' : 'Compare Cars') . '","item":"' . e(abs_url('compare.php')) . '"}';
    } elseif ($scriptName === 'my-booking.php') {
        $breadcrumbExtra = ',{"@type":"ListItem","position":2,"name":"' . e($lang === 'ar' ? 'تتبع حجزي' : 'Track Booking') . '","item":"' . e(abs_url('my-booking.php')) . '"}';
    } elseif ($scriptName === 'sitemap-html.php') {
        $breadcrumbExtra = ',{"@type":"ListItem","position":2,"name":"' . e($lang === 'ar' ? 'خريطة الموقع' : 'Sitemap') . '","item":"' . e(abs_url('sitemap-html.php')) . '"}';
    }
    echo $breadcrumbExtra;
    ?>
  ]
}
</script>
<?php endif; ?>


<link rel="preload" href="<?= e(asset_url('assets/fonts/cairo-arabic-var2.woff2')) ?>" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="<?= e(asset_url('assets/fonts/cairo-latin-var.woff2')) ?>" as="font" type="font/woff2" crossorigin>
<link rel="dns-prefetch" href="https://www.google.com">
<link rel="dns-prefetch" href="https://www.googletagmanager.com">
<style><?= str_replace(['</style', "\u{FEFF}"], ['<\\/style', ''], (string)file_get_contents(__DIR__ . '/../assets/css/fonts.min.css')) ?></style>
<link rel="stylesheet" href="<?= e(asset_url('assets/css/fontawesome.min.css')) ?>" media="print" onload="this.media='all'">
<noscript><link rel="stylesheet" href="<?= e(asset_url('assets/css/fontawesome.min.css')) ?>"></noscript>

<!-- Bootstrap for inner pages that use bootstrap classes -->
<link href="<?= e(asset_url('assets/css/bootstrap' . ($scriptName === 'index.php' ? '-home' : '') . (is_rtl() ? '.rtl' : '') . '.min.css')) ?>" rel="preload" as="style" onload="this.onload=null;this.rel='stylesheet'">
<noscript><link href="<?= e(asset_url('assets/css/bootstrap' . ($scriptName === 'index.php' ? '-home' : '') . (is_rtl() ? '.rtl' : '') . '.min.css')) ?>" rel="stylesheet"></noscript>

<link rel="preload" href="<?= e(asset_url('assets/css/animations.min.css')) ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
<noscript><link rel="stylesheet" href="<?= e(asset_url('assets/css/animations.min.css')) ?>"></noscript>
<link rel="manifest" href="<?= e(abs_url('site.webmanifest')) ?>">
<meta name="theme-color" content="#0a1929">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="apple-mobile-web-app-title" content="Sawa Rent">
<script>
if ('serviceWorker' in navigator) {
  window.addEventListener('load', () => {
    navigator.serviceWorker.register('<?= e(abs_url('sw.js')) ?>');
  });
}
</script>

<?php if ($heroBg !== ''): ?>
<link rel="preload" as="image" fetchpriority="high" href="<?= e(asset_url($heroBg)) ?>">
<style>
.site-hero { background-image: linear-gradient(rgba(10,15,30,.75), rgba(10,15,30,.8)), url('<?= e(asset_url($heroBg)) ?>') !important; background-size: cover !important; background-position: center !important; }
.hero-bg-img { display: none; }
</style>
<?php endif; ?>
<?php
$isHomePage = $scriptName === 'index.php';
$criticalCssFile = 'assets/css/critical-home.min.css';
$inlineCssFiles = $isHomePage
    ? ['assets/css/website-modern-home.min.css', 'assets/css/sawa-theme.css', 'assets/css/responsive-home.min.css', 'assets/css/sawa-pro-home.min.css']
    : ['assets/css/website-modern.min.css', 'assets/css/sawa-theme.css', 'assets/css/responsive.min.css', 'assets/css/sawa-pro.css'];
$inlineCssOk = true;
foreach ($inlineCssFiles as $inlineCssFile) {
    if (!is_file(__DIR__ . '/../' . $inlineCssFile)) { $inlineCssOk = false; break; }
}
if ($isHomePage && is_file(__DIR__ . '/../' . $criticalCssFile)):
?>
<style>
<?= str_replace(['</style', "\u{FEFF}"], ['<\\/style', ''], (string)file_get_contents(__DIR__ . '/../' . $criticalCssFile)) ?>
</style>
<?php foreach ($inlineCssFiles as $inlineCssFile): ?>
<link rel="preload" href="<?= e(asset_url($inlineCssFile)) ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
<?php endforeach; ?>
<noscript>
<?php foreach ($inlineCssFiles as $inlineCssFile): ?>
<link rel="stylesheet" href="<?= e(asset_url($inlineCssFile)) ?>">
<?php endforeach; ?>
</noscript>
<?php elseif ($inlineCssOk): ?>
<style>
<?php foreach ($inlineCssFiles as $inlineCssFile): ?>
<?= str_replace(['</style', "\u{FEFF}"], ['<\\/style', ''], (string)file_get_contents(__DIR__ . '/../' . $inlineCssFile)) ?>
<?php endforeach; ?>
</style>
<?php else: ?>
<?php foreach ($inlineCssFiles as $inlineCssFile): ?>
<link rel="stylesheet" href="<?= e(asset_url($inlineCssFile)) ?>">
<?php endforeach; ?>
<?php endif; ?>
<?php
$favicon = setting('site_favicon', '');
if ($favicon === '' && is_file(__DIR__ . '/../favicon.ico')) {
    $favicon = 'favicon.ico';
}
if ($favicon !== ''): ?>
<link rel="icon" type="image/<?= str_ends_with($favicon, '.svg') ? 'svg+xml' : (str_ends_with($favicon, '.ico') ? 'x-icon' : 'png') ?>" href="<?= e(asset_url($favicon)) ?>">
<?php endif; ?>
<?php if (is_file(__DIR__ . '/../apple-touch-icon.png')): ?>
<link rel="apple-touch-icon" sizes="180x180" href="<?= e(asset_url('apple-touch-icon.png')) ?>">
<link rel="apple-touch-icon-precomposed" sizes="180x180" href="<?= e(asset_url('apple-touch-icon.png')) ?>">
<?php endif; ?>
<?php if ($seoGoogleAnalytics !== ''): ?>
<!-- Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=<?= e($seoGoogleAnalytics) ?>"></script>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('js', new Date());
gtag('config', '<?= e($seoGoogleAnalytics) ?>', { 'anonymize_ip': true });
</script>
<?php endif; ?>
</head>
<body>
<a class="skip-link" href="#main-content"><?= $lang === 'ar' ? 'تخطي إلى المحتوى' : 'Skip to content' ?></a>
<script>document.body.classList.add(matchMedia('(orientation: portrait)').matches ? 'portrait' : 'landscape');</script>

<!-- ============= NAVBAR ============= -->
<header class="site-header" id="site-header">
  <div class="nav-inner">

    <!-- Logo -->
    <a href="<?= e($homePrefix !== '' ? $homePrefix : 'index.php') ?>" class="nav-logo">
      <?php if ($logoPath !== ''): ?>
        <img src="<?= e(asset_url($logoPath)) ?>" alt="<?= e($lang === 'ar' ? 'شعار سوى لتأجير السيارات' : 'Sawa Rent Car logo') ?>" style="width:40px;height:40px;object-fit:cover;border-radius:8px;" width="40" height="40">
      <?php else: ?>
        <div class="nav-logo-icon"><i class="fas fa-car"></i></div>
      <?php endif; ?>
      <div class="nav-logo-text">
        <span class="nav-logo-name">Sawa</span>
        <span class="nav-logo-sub"><?= e(company_name()) ?></span>
      </div>
    </a>

    <!-- Desktop links -->
    <ul class="nav-links">
      <li><a href="<?= e($homePrefix) ?>#cars"><i class="fas fa-car fa-sm"></i> <?= e(t('nav_cars')) ?></a></li>
      <li><a href="special-deal.php"><i class="fas fa-fire fa-sm"></i> <?= e($lang === 'ar' ? 'صفقة مميزة' : 'Best Deal') ?></a></li>
      <li>
        <a href="#" class="dropdown-trigger" role="button" aria-haspopup="true" aria-expanded="false"><i class="fas fa-concierge-bell fa-sm"></i> <?= e($lang === 'ar' ? 'الخدمات' : 'Services') ?> <i class="fas fa-chevron-down arrow"></i></a>
        <ul class="dropdown-menu">
          <li><a href="services.php"><i class="fas fa-concierge-bell"></i> <?= e($lang === 'ar' ? 'خدماتنا' : 'Our Services') ?></a></li>
          <li><a href="fleet.php"><i class="fas fa-car-side"></i> <?= e($lang === 'ar' ? 'أسطول السيارات' : 'Our Fleet') ?></a></li>
          <li><a href="<?= e($homePrefix) ?>#offers"><i class="fas fa-tag"></i> <?= e(t('nav_offers')) ?></a></li>
          <li><a href="<?= e($homePrefix) ?>#booking"><i class="fas fa-calendar-alt"></i> <?= e($lang === 'ar' ? 'الحجز' : 'Book Now') ?></a></li>
          <li><a href="testimonials.php"><i class="fas fa-star"></i> <?= e($lang === 'ar' ? 'آراء العملاء' : 'Testimonials') ?></a></li>
          <li><a href="my-booking.php"><i class="fas fa-search"></i> <?= e($lang === 'ar' ? 'تتبع حجزي' : 'Track Booking') ?></a></li>
          <li><a href="faq.php"><i class="fas fa-question-circle"></i> <?= e($lang === 'ar' ? 'الأسئلة الشائعة' : 'FAQ') ?></a></li>
        </ul>
      </li>
      <li>
        <a href="#" class="dropdown-trigger" role="button" aria-haspopup="true" aria-expanded="false"><i class="fas fa-info-circle fa-sm"></i> <?= e($lang === 'ar' ? 'المزيد' : 'More') ?> <i class="fas fa-chevron-down arrow"></i></a>
        <ul class="dropdown-menu">
          <li><a href="about.php"><i class="fas fa-info-circle"></i> <?= e($lang === 'ar' ? 'من نحن' : 'About Us') ?></a></li>
          <li><a href="blog.php"><i class="fas fa-blog"></i> <?= e($lang === 'ar' ? 'المدونة' : 'Blog') ?></a></li>
          <li><a href="locations.php"><i class="fas fa-map-marked-alt"></i> <?= e($lang === 'ar' ? 'فروعنا' : 'Locations') ?></a></li>
          ""<li><a href="reviews.php"><i class="fas fa-star"></i> <?= e($lang === 'ar' ? 'التقييمات' : 'Reviews') ?></a></li>
        </ul>
      </li>
      <li><a href="sawa-vip-loyalty.php" class="nav-highlight"><i class="fas fa-crown fa-sm"></i> VIP</a></li>
       <li><a href="<?= $homePrefix ?>#contact" class="nav-highlight"><i class="fas fa-phone fa-sm"></i> <?= e(t('nav_contact')) ?></a></li>
    </ul>

    <!-- CTA -->
    <div class="nav-cta">
      <!-- Language Switcher -->
      <a href="<?= e($langSwitchUrl) ?>" class="nav-lang-switch" aria-label="<?= $lang === 'ar' ? 'EN - Switch to English' : 'AR - التبديل إلى العربية' ?>" title="<?= $lang === 'ar' ? 'English' : 'العربية' ?>">
        <span><?= $lang === 'ar' ? 'EN' : 'AR' ?></span>
      </a>
      <?php if ($phone1 !== ''): ?>
      <a href="https://wa.me/<?= e($wa) ?>" target="_blank" class="nav-cta" aria-label="<?= $lang === 'ar' ? 'احجز عبر واتساب' : 'Book on WhatsApp' ?>" style="width:44px;height:44px;background:rgba(37,211,102,.12);border:1px solid rgba(37,211,102,.25);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#25d366;font-size:17px;text-decoration:none;transition:all .25s;">
        <i class="fab fa-whatsapp"></i>
      </a>
      <?php endif; ?>
      <a href="admin/login.php" class="btn-nav-admin">
        <i class="fas fa-shield-alt"></i> <?= e($lang === 'ar' ? 'الإدارة' : 'Admin') ?>
      </a>
      <!-- Mobile toggle -->
      <button class="nav-toggle" id="navToggle" aria-label="<?= $lang === 'ar' ? 'القائمة' : 'Menu' ?>" aria-controls="navMobile" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</header>

<!-- Mobile Menu -->
<nav class="nav-mobile" id="navMobile">
  <div class="nav-mobile-group">
    <div class="nav-mobile-label"><?= e($lang === 'ar' ? 'تصفح' : 'Browse') ?></div>
    <a href="<?= e($homePrefix) ?>#cars"><i class="fas fa-car"></i> <?= e(t('nav_cars')) ?></a>
    <a href="special-deal.php" style="background:linear-gradient(135deg, var(--accent), var(--accent-dark));color:white;"><i class="fas fa-fire"></i> <?= e($lang === 'ar' ? 'صفقة مميزة' : 'Best Deal') ?></a>
    <a href="fleet.php"><i class="fas fa-car-side"></i> <?= e($lang === 'ar' ? 'أسطول السيارات' : 'Our Fleet') ?></a>
  </div>
  <div class="nav-mobile-group">
    <div class="nav-mobile-label"><?= e($lang === 'ar' ? 'خدمات' : 'Services') ?></div>
    <a href="services.php"><i class="fas fa-concierge-bell"></i> <?= e($lang === 'ar' ? 'خدماتنا' : 'Our Services') ?></a>
    <a href="<?= e($homePrefix) ?>#offers"><i class="fas fa-tag"></i> <?= e(t('nav_offers')) ?></a>
    <a href="<?= e($homePrefix) ?>#booking"><i class="fas fa-calendar-alt"></i> <?= e($lang === 'ar' ? 'الحجز' : 'Book Now') ?></a>
    <a href="my-booking.php"><i class="fas fa-search"></i> <?= e($lang === 'ar' ? 'تتبع حجزي' : 'Track Booking') ?></a>
  </div>
  <div class="nav-mobile-group">
    <div class="nav-mobile-label"><?= e($lang === 'ar' ? 'المزيد' : 'More') ?></div>
    <a href="about.php"><i class="fas fa-info-circle"></i> <?= e($lang === 'ar' ? 'من نحن' : 'About Us') ?></a>
    <a href="blog.php"><i class="fas fa-blog"></i> <?= e($lang === 'ar' ? 'المدونة' : 'Blog') ?></a>
    <a href="locations.php"><i class="fas fa-map-marked-alt"></i> <?= e($lang === 'ar' ? 'فروعنا' : 'Locations') ?></a>
    <a href="testimonials.php"><i class="fas fa-star"></i> <?= e($lang === 'ar' ? 'آراء العملاء' : 'Testimonials') ?></a>
    <a href="faq.php"><i class="fas fa-question-circle"></i> <?= e($lang === 'ar' ? 'الأسئلة الشائعة' : 'FAQ') ?></a>
    <a href="reviews.php"><i class="fas fa-star"></i> <?= e($lang === 'ar' ? 'التقييمات' : 'Reviews') ?></a>
  </div>
  <div class="nav-mobile-group">
    <a href="sawa-vip-loyalty.php"><i class="fas fa-crown"></i> بطاقة VIP</a>
    <a href="#" onclick="openSawarentVipModal();return false;" style="background:linear-gradient(135deg,#d4af37,#c19b26);border-color:transparent;color:#0b2239;"><i class="fas fa-star"></i> VIP Points</a>
    <a href="<?= e($homePrefix) ?>#contact" style="background:linear-gradient(135deg,var(--primary),var(--primary-dark));border-color:transparent;color:white;"><i class="fas fa-phone"></i> <?= e(t('nav_contact')) ?></a>
    <a href="admin/login.php" style="background:rgba(37,99,235,.15);border-color:rgba(37,99,235,.3);color:var(--primary-light);"><i class="fas fa-shield-alt"></i> <?= e($lang === 'ar' ? 'لوحة الإدارة' : 'Admin Panel') ?></a>
  </div>
</nav>
<main id="main-content">

<script>
(function(){
  const toggle = document.getElementById('navToggle');
  const menu   = document.getElementById('navMobile');
  const header = document.getElementById('site-header');
  toggle && toggle.addEventListener('click', function(){
    this.classList.toggle('open');
    menu.classList.toggle('open');
    this.setAttribute('aria-expanded', menu.classList.contains('open') ? 'true' : 'false');
    document.body.style.overflow = menu.classList.contains('open') ? 'hidden' : '';
  });
  menu && menu.querySelectorAll('a').forEach(a => a.addEventListener('click', function(){
    toggle.classList.remove('open');
    menu.classList.remove('open');
    document.body.style.overflow = '';
  }));
  window.addEventListener('scroll', function(){
    header && header.classList.toggle('scrolled', window.scrollY > 20);
  });
  // Dropdown click toggle for touch devices
  document.querySelectorAll('.nav-links .dropdown-trigger').forEach(function(trigger){
    trigger.addEventListener('click', function(e){
      var li = this.closest('li');
      if (!li) return;
      var menu = li.querySelector('.dropdown-menu');
      if (!menu) return;
      var isOpen = menu.style.display === 'block';
      // Close all sibling dropdowns
      li.parentNode.querySelectorAll('.dropdown-menu').forEach(function(m){
        m.style.display = 'none';
      });
      menu.style.display = isOpen ? 'none' : 'block';
      trigger.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
      e.preventDefault();
      e.stopPropagation();
    });
  });
  // Close dropdown on outside click
  document.addEventListener('click', function(e){
    if (!e.target.closest('.nav-links li')) {
      document.querySelectorAll('.nav-links .dropdown-menu').forEach(function(m){
        m.style.display = '';
      });
    }
  });
})();
</script>
