<?php
require_once __DIR__ . '/includes/helpers.php';

$lang = current_lang();
$dir  = is_rtl() ? 'rtl' : 'ltr';

$phone1  = trim((string)setting('company_phone_1', ''));
$phone2  = trim((string)setting('company_phone_2', ''));
if ($phone1 === '') { $phone1 = '0599930120'; }
if ($phone2 === '') { $phone2 = '0597492182'; }
$email   = company_email();
$hours   = company_working_hours();
$address = $lang === 'ar'
    ? 'البيرة، بيت المحسري، بجانب جوال - رام الله'
    : 'Al-Bireh, Beit Al-Muhasri, beside Jawwal - Ramallah';

$digits = preg_replace('/\D+/', '', $phone2 !== '' ? $phone2 : $phone1);
$wa = ($digits !== '' && $digits[0] === '0') ? '970' . substr($digits, 1) : $digits;

$page_title = $lang === 'ar'
    ? 'اتصل بنا | شركة سوى لتأجير السيارات في رام الله والبيرة'
    : 'Contact Us | Sawa Rent Car in Ramallah & Al-Bireh';
$page_description = $lang === 'ar'
    ? 'تواصل مع شركة سوى لتأجير السيارات في رام الله والبيرة (بجانب جوال). احجز سيارتك عبر الهاتف أو واتساب: 0599930120 / 0597492182، وتعرف على ساعات العمل والعنوان.'
    : 'Contact Sawa Rent Car in Ramallah and Al-Bireh (beside Jawwal). Book by phone or WhatsApp: 0599930120 / 0597492182, and see our address and working hours.';
$page_keywords = 'اتصل بنا, شركة سوى لتأجير السيارات, تأجير سيارات رام الله, تأجير سيارات البيرة, رقم تأجير سيارات رام الله, Car Rental Ramallah contact';
$canonical = abs_url('contact.php');

$schema_markup = json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'ContactPage',
    'name' => $page_title,
    'url' => $canonical,
    'mainEntity' => [
        '@type' => 'AutoRental',
        'name' => 'شركة سوى لتأجير السيارات',
        'telephone' => $phone1,
        'email' => $email,
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Beit Al-Muhasri, beside Jawwal',
            'addressLocality' => 'Al-Bireh',
            'addressRegion' => 'West Bank',
            'addressCountry' => 'PS',
        ],
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

include __DIR__ . '/partials/header.php';
?>

<section style="padding:64px 20px 20px;background:linear-gradient(135deg,#0a0f1e 0%,#1a237e 55%,#0d1b2a 100%);color:#fff;text-align:center;">
    <div style="max-width:900px;margin:0 auto;">
        <h1 style="font-size:2.4rem;font-weight:800;margin:0 0 12px;">
            <?= e($lang === 'ar' ? 'تواصل معنا' : 'Contact Us') ?>
        </h1>
        <p style="font-size:1.1rem;color:rgba(255,255,255,.85);margin:0;">
            <?= e($lang === 'ar' ? 'فريق سوى جاهز لمساعدتك والإجابة على استفساراتك' : 'The Sawa team is ready to help and answer your questions') ?>
        </p>
    </div>
</section>

<section style="padding:48px 20px 70px;">
    <div style="max-width:1100px;margin:0 auto;">
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:22px;">

            <div style="background:#fff;border:1px solid #e5e7eb;border-radius:18px;padding:26px;box-shadow:0 10px 30px rgba(15,39,68,.07);">
                <div style="font-size:1.6rem;color:#1a73e8;margin-bottom:12px;"><i class="fas fa-phone-alt"></i></div>
                <h2 style="font-size:1.1rem;margin:0 0 10px;color:#0f2744;"><?= e($lang === 'ar' ? 'أرقام الهاتف' : 'Phone Numbers') ?></h2>
                <a href="tel:<?= e($phone2) ?>" dir="ltr" style="display:block;color:#0f2744;text-decoration:none;font-weight:700;margin-bottom:4px;"><?= e($phone2) ?></a>
                <a href="tel:<?= e($phone1) ?>" dir="ltr" style="display:block;color:#0f2744;text-decoration:none;font-weight:700;"><?= e($phone1) ?></a>
            </div>

            <div style="background:#fff;border:1px solid #e5e7eb;border-radius:18px;padding:26px;box-shadow:0 10px 30px rgba(15,39,68,.07);">
                <div style="font-size:1.6rem;color:#25d366;margin-bottom:12px;"><i class="fab fa-whatsapp"></i></div>
                <h2 style="font-size:1.1rem;margin:0 0 10px;color:#0f2744;"><?= e($lang === 'ar' ? 'واتساب' : 'WhatsApp') ?></h2>
                <a href="https://wa.me/<?= e($wa) ?>" target="_blank" rel="noopener" style="display:inline-block;padding:11px 20px;background:#25d366;color:#fff;border-radius:10px;text-decoration:none;font-weight:700;">
                    <?= e($lang === 'ar' ? 'تواصل عبر واتساب' : 'Chat on WhatsApp') ?>
                </a>
            </div>

            <div style="background:#fff;border:1px solid #e5e7eb;border-radius:18px;padding:26px;box-shadow:0 10px 30px rgba(15,39,68,.07);">
                <div style="font-size:1.6rem;color:#1a73e8;margin-bottom:12px;"><i class="fas fa-envelope"></i></div>
                <h2 style="font-size:1.1rem;margin:0 0 10px;color:#0f2744;"><?= e($lang === 'ar' ? 'البريد الإلكتروني' : 'Email') ?></h2>
                <a href="mailto:<?= e($email) ?>" dir="ltr" style="color:#0f2744;text-decoration:none;font-weight:700;word-break:break-all;"><?= e($email) ?></a>
            </div>

            <div style="background:#fff;border:1px solid #e5e7eb;border-radius:18px;padding:26px;box-shadow:0 10px 30px rgba(15,39,68,.07);">
                <div style="font-size:1.6rem;color:#c9a227;margin-bottom:12px;"><i class="fas fa-map-marker-alt"></i></div>
                <h2 style="font-size:1.1rem;margin:0 0 10px;color:#0f2744;"><?= e($lang === 'ar' ? 'العنوان' : 'Address') ?></h2>
                <p style="margin:0 0 12px;color:#4b5563;line-height:1.7;"><?= e($address) ?></p>
                <a href="https://www.google.com/maps/dir/?api=1&amp;destination=31.927778,35.216417" target="_blank" rel="noopener" style="color:#1a73e8;font-weight:700;text-decoration:none;">
                    <?= e($lang === 'ar' ? 'افتح في خرائط Google' : 'Open in Google Maps') ?>
                </a>
            </div>

            <div style="background:#fff;border:1px solid #e5e7eb;border-radius:18px;padding:26px;box-shadow:0 10px 30px rgba(15,39,68,.07);">
                <div style="font-size:1.6rem;color:#1a73e8;margin-bottom:12px;"><i class="fas fa-clock"></i></div>
                <h2 style="font-size:1.1rem;margin:0 0 10px;color:#0f2744;"><?= e($lang === 'ar' ? 'ساعات العمل' : 'Working Hours') ?></h2>
                <p style="margin:0;color:#4b5563;line-height:1.7;"><?= e($hours) ?></p>
            </div>

        </div>

        <div style="margin-top:36px;text-align:center;background:linear-gradient(135deg,#f4f1ea,#ffffff);border:1px solid #e5e0d4;border-radius:18px;padding:34px;">
            <h2 style="margin:0 0 10px;color:#0f2744;font-size:1.4rem;">
                <?= e($lang === 'ar' ? 'جاهز لحجز سيارتك؟' : 'Ready to book your car?') ?>
            </h2>
            <p style="margin:0 0 18px;color:#555;">
                <?= e($lang === 'ar' ? 'احجز الآن واستفد من أسعارنا التنافسية وأسطولنا النظيف.' : 'Book now and benefit from our competitive prices and clean fleet.') ?>
            </p>
            <a href="index.php#booking" style="display:inline-block;padding:13px 30px;background:#1a73e8;color:#fff;border-radius:12px;text-decoration:none;font-weight:700;">
                <?= e($lang === 'ar' ? 'احجز الآن' : 'Book Now') ?>
            </a>
        </div>
    </div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>
