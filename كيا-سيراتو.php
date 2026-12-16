<?php
require_once __DIR__ . '/includes/helpers.php';

$lang = current_lang();
$prices = pricing_plan();
$p1 = (int)$prices['day_1'];
$p2 = (int)$prices['day_2'];
$p3 = (int)$prices['day_3'];
$p15 = (int)$prices['day_15'];
$monthly = (int)$prices['monthly'];
$perDayMonthly = 79; // سعر "ابتداءً من" للتسويق
$perDayMonthlyReal = $monthly > 0 ? (int)round($monthly / 30) : 0;

$page_title = $lang === 'ar'
    ? 'كيا سيراتو للإيجار في رام الله ابتداءً من ' . $perDayMonthly . ' شيكل/يوم | شركة سوى'
    : 'Kia Cerato for Rent in Ramallah from ' . $perDayMonthly . ' ILS/day | Sawa Rent Car';
$page_description = $lang === 'ar'
    ? 'كيا سيراتو للإيجار في رام الله والبيرة ابتداءً من ' . $perDayMonthly . ' شيكل لليوم عند الحجز الشهري (' . $monthly . ' شيكل/شهر)، أو ' . $p1 . ' شيكل لليوم الواحد. سيارة نظيفة ومكيفة وتأمين شامل. احجز عبر واتساب.'
    : 'Rent a Kia Cerato in Ramallah & Al-Bireh from ' . $perDayMonthly . ' ILS/day on monthly rental (' . $monthly . ' ILS/month), or ' . $p1 . ' ILS for one day. Clean, A/C, full insurance. Book on WhatsApp.';
$page_keywords = 'كيا سيراتو للإيجار رام الله, kia cerato rental ramallah, تأجير سيارات رخيص رام الله, ايجار كيا سيراتو البيرة';
$canonical = abs_url('كيا-سيراتو.php');

include __DIR__ . '/partials/header.php';
?>
<section class="section section-light">
    <div class="section-container" style="max-width:900px;margin:0 auto;">
        <h1><?= e($lang === 'ar' ? 'كيا سيراتو للإيجار في رام الله والبيرة' : 'Kia Cerato for Rent in Ramallah & Al-Bireh') ?></h1>
        <p style="margin-top:10px;font-size:1.1rem;color:#334155;line-height:1.9;">
            <?= e($lang === 'ar'
                ? 'ابتداءً من ' . $perDayMonthly . ' شيكل لليوم عند الحجز الشهري — خيار اقتصادي وعملي للتنقل داخل رام الله والبيرة.'
                : 'Starting from ' . $perDayMonthly . ' ILS/day on monthly rental — an economical, practical choice in Ramallah & Al-Bireh.') ?>
        </p>
        <div style="line-height:1.9;font-size:1.05rem;color:#333;margin-top:20px;">
            <p><?= e($lang === 'ar' ? 'كيا سيراتو من شركة سوى: سيارة نظيفة ومكيفة، مناسبة للاستخدام اليومي والشهري. نوفر أسعاراً واضحة وخدمة حجز سريعة عبر واتساب.' : 'Kia Cerato from Sawa Rent Car: clean, air-conditioned, and reliable for daily or monthly use. Clear prices and fast WhatsApp booking.') ?></p>
            <p><strong><?= e($lang === 'ar' ? 'الأسعار:' : 'Prices:') ?></strong></p>
            <ul>
                <li><?= e($lang === 'ar' ? 'يوم واحد: ' . $p1 . ' شيكل' : '1 day: ' . $p1 . ' ILS') ?></li>
                <li><?= e($lang === 'ar' ? '2 أيام: ' . $p2 . ' شيكل' : '2 days: ' . $p2 . ' ILS') ?></li>
                <li><?= e($lang === 'ar' ? '3 أيام: ' . $p3 . ' شيكل' : '3 days: ' . $p3 . ' ILS') ?></li>
                <li><?= e($lang === 'ar' ? '15 يوم: ' . $p15 . ' شيكل' : '15 days: ' . $p15 . ' ILS') ?></li>
                <li><strong><?= e($lang === 'ar' ? 'شهر كامل: ' . $monthly . ' شيكل (≈ ' . $perDayMonthlyReal . ' شيكل/يوم)' : 'Full month: ' . $monthly . ' ILS (≈ ' . $perDayMonthlyReal . ' ILS/day)') ?></strong></li>
            </ul>
            <p><?= e($lang === 'ar' ? 'كل ما زادت مدة الإيجار، انخفض سعر اليوم. الاستلام من البيرة (بيت المحسري، بجانب جوال) مع إمكانية التنسيق عبر واتساب.' : 'The longer you rent, the lower the daily rate. Pickup in Al-Bireh (Beit Al-Muhasri, beside Jawwal) with easy WhatsApp coordination.') ?></p>
            <p><?= e($lang === 'ar' ? 'للاطلاع على كل الباقات: ' : 'See all packages: ') ?><a href="<?= e(abs_url('ar/car-rental-prices.php')) ?>" style="color:#0a6cff;"><?= e($lang === 'ar' ? 'أسعار تأجير السيارات' : 'Rental prices') ?></a></p>
            <a href="https://wa.me/970599930120" target="_blank" class="btn-book" style="display:inline-block;margin-top:15px;padding:12px 24px;background:#25d366;color:#fff;border-radius:8px;text-decoration:none;">
                <?= e($lang === 'ar' ? 'احجز واتساب - 0599930120' : 'Book WhatsApp - 0599930120') ?>
            </a>
        </div>
    </div>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>
