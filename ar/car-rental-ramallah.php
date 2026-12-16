<?php
require_once __DIR__ . '/../includes/helpers.php';

$lang = current_lang();
$prices = pricing_plan();
$p1 = (int)$prices['day_1'];
$p2 = (int)$prices['day_2'];
$p3 = (int)$prices['day_3'];
$p7 = (int)$prices['day_7'];
$p30 = (int)$prices['day_30'];
$monthly = (int)$prices['monthly'];
$phone1 = setting('company_phone_1', '0599930120');
$wa = preg_replace('/\D+/', '', $phone1);
if ($wa !== '' && $wa[0] === '0') { $wa = '970' . substr($wa, 1); }

$page_title = 'تأجير سيارات رام الله ابتداءً من 79 شيكل | شركة سوى لتأجير السيارات';
$page_description = 'تأجير سيارات في رام الله ابتداءً من 79 شيكل لليوم من شركة سوى. سيارات نظيفة ومكيفة للإيجار اليومي والأسبوعي والشهري مع حجز سريع عبر واتساب وخدمة داخل رام الله والبيرة.';
$page_keywords = 'تأجير سيارات رام الله, تاجير سيارات رام الله, تأجير سيارات في رام الله, شركة تأجير سيارات رام الله, مكتب تأجير سيارات رام الله, استئجار سيارة في رام الله, أسعار تأجير السيارات في رام الله, Car Rental Ramallah';
$canonical = abs_url('ar/car-rental-ramallah.php');

$breadcrumbLd = json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'الرئيسية', 'item' => abs_url('')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'تأجير سيارات رام الله', 'item' => $canonical],
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
$serviceLd = json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Service',
    'name' => 'تأجير سيارات في رام الله',
    'serviceType' => 'Car Rental',
    'provider' => ['@type' => 'LocalBusiness', 'name' => 'شركة سوى لتأجير السيارات', 'url' => abs_url('')],
    'areaServed' => [['@type' => 'City', 'name' => 'Ramallah'], ['@type' => 'City', 'name' => 'Al-Bireh']],
    'url' => $canonical,
    'description' => $page_description,
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
$schema_markup = $breadcrumbLd . "\n</script>\n<script type=\"application/ld+json\">\n" . $serviceLd;

include __DIR__ . '/../partials/header.php';
?>
<section class="section section-light">
  <div class="section-container seo-wrap">
    <nav aria-label="breadcrumb" class="seo-crumb">
      <a href="<?= e(abs_url('')) ?>" class="seo-link">الرئيسية</a>
      <span> / </span>
      <span>تأجير سيارات رام الله</span>
    </nav>

    <h1 class="seo-h1">تأجير سيارات في رام الله مع شركة سوى</h1>
    <p class="seo-lead">
      إذا كنت تبحث عن <strong>تأجير سيارات رام الله</strong> أو <strong>تاجير سيارات في رام الله</strong> بخدمة موثوقة وسعر واضح،
      شركة سوى لتأجير السيارات توفر لك سيارات نظيفة ومكيفة ومناسبة للتنقل داخل رام الله والبيرة.
      نوفر خيارات <strong>إيجار يومي، أسبوعي، وشهري</strong> مع إجراءات حجز سهلة وسريعة عبر الهاتف أو واتساب.
    </p>
    <p class="seo-lead">
      سواء كنت بحاجة لسيارة لزيارة قصيرة، عمل يومي، أو استخدام شهري، فريقنا يساعدك تختار المدة المناسبة بأفضل قيمة.
      موقعنا في <strong>البيرة - بيت المحسري بجانب جوال</strong> ونخدم عملاء رام الله والبيرة والمناطق القريبة.
    </p>

    <div class="seo-actions">
      <a href="https://wa.me/<?= e($wa) ?>" target="_blank" rel="noopener" class="seo-btn seo-btn-wa">احجز عبر واتساب</a>
      <a href="<?= e(abs_url('contact.php')) ?>" class="seo-btn seo-btn-primary">اتصل بنا</a>
      <a href="<?= e(abs_url('')) ?>#booking" class="seo-btn seo-btn-dark">احجز الآن</a>
    </div>

    <h2 class="seo-h2">أسعار تأجير السيارات في رام الله</h2>
    <p class="seo-p">أسعار واضحة بدون تعقيد — وكلما زادت مدة الإيجار انخفض السعر اليومي:</p>
    <div class="seo-table-wrap">
      <table class="seo-table">
        <thead>
          <tr class="seo-th-row">
            <th class="seo-th">المدة</th>
            <th class="seo-th">السعر</th>
            <th class="seo-th">مناسب لـ</th>
          </tr>
        </thead>
        <tbody>
          <tr><td class="seo-td">يوم واحد</td><td class="seo-td"><strong><?= $p1 ?> شيكل</strong></td><td class="seo-td">مشاوير سريعة وزيارات قصيرة</td></tr>
          <tr><td class="seo-td">يومان</td><td class="seo-td"><strong><?= $p2 ?> شيكل</strong></td><td class="seo-td">عطلة نهاية أسبوع</td></tr>
          <tr><td class="seo-td">3 أيام</td><td class="seo-td"><strong><?= $p3 ?> شيكل</strong></td><td class="seo-td">زيارة قصيرة داخل المدينة</td></tr>
          <tr><td class="seo-td">أسبوع</td><td class="seo-td"><strong><?= $p7 ?> شيكل</strong></td><td class="seo-td">عمل أو استخدام أسبوعي</td></tr>
          <tr><td class="seo-td">شهر كامل</td><td class="seo-td"><strong><?= $monthly ?> شيكل</strong></td><td class="seo-td">أفضل قيمة للاستخدام الطويل</td></tr>
        </tbody>
      </table>
    </div>

    <h2 class="seo-h2">لماذا تختار شركة سوى لتأجير السيارات؟</h2>
    <ul class="seo-list">
      <li><strong>موقع مناسب:</strong> خدمة سريعة لعملاء رام الله والبيرة (البيرة - بيت المحسري بجانب جوال).</li>
      <li><strong>سيارات نظيفة ومكيفة:</strong> تسليم السيارة بحالة ممتازة وجاهزة للاستخدام.</li>
      <li><strong>أسعار منافسة وواضحة:</strong> باقات يومية وأسبوعية وشهرية تناسب احتياجك.</li>
      <li><strong>حجز سهل:</strong> تواصل عبر واتساب أو الهاتف وأكد حجزك بسرعة.</li>
      <li><strong>مرونة في المدة:</strong> من يوم واحد حتى شهر كامل حسب خطتك.</li>
    </ul>

    <h2 class="seo-h2">خدمة تأجير السيارات في رام الله والبيرة</h2>
    <p class="seo-p">
      نخدم العملاء الذين يبحثون عن <strong>مكتب تأجير سيارات رام الله</strong> أو <strong>تأجير سيارات البيرة</strong> بنفس الجودة والسرعة.
      إذا كنت في رام الله أو البيرة أو المناطق القريبة، يمكننا تجهيز السيارة لك بسرعة وتأكيد الحجز عبر واتساب.
    </p>

    <h2 class="seo-h2">أسئلة شائعة</h2>
    <div class="seo-faq">
      <div class="seo-faq-item">
        <h3 class="seo-faq-q">كم سعر تأجير السيارات في رام الله؟</h3>
        <p class="seo-faq-a">يبدأ الإيجار اليومي من <?= $p1 ?> شيكل، ويوجد خصومات للفترات الأطول مثل الأسبوع والشهر (<?= $monthly ?> شيكل للشهر).</p>
      </div>
      <div class="seo-faq-item">
        <h3 class="seo-faq-q">هل يوجد تأجير يومي وشهري؟</h3>
        <p class="seo-faq-a">نعم، نوفر تأجير سيارات يومي وأسبوعي وشهري حسب احتياجك.</p>
      </div>
      <div class="seo-faq-item">
        <h3 class="seo-faq-q">كيف أحجز سيارة في رام الله؟</h3>
        <p class="seo-faq-a">يمكنك الحجز مباشرة عبر واتساب أو الاتصال بنا أو من خلال نموذج الحجز في الموقع، وسنؤكد لك التفاصيل بسرعة.</p>
      </div>
    </div>

    
    <h2 class="seo-h2">مناطق نخدمها في رام الله والبيرة</h2>
    <p class="seo-p">مكتبنا في البيرة بجانب شركة جوال، على مسافة قصيرة من وسط رام الله. نرتب الاستلام والتوصيل داخل منطقتي رام الله والبيرة، ومنها: وسط رام الله (التحتا والمنارة)، الماصيون، عين مصباح، الإرسال، المصايف، بيتونيا، والبيرة (وسط البلد، سطح مرحبا، أم الشرايط). للاستخدام اليومي داخل المدينة يمكنك الاستلام من المكتب، وللإقامات الأطول يمكن الاتفاق على التوصيل عند الحجز.</p>

    <h2 class="seo-h2">كيف يتم الحجز والاستلام خطوة بخطوة؟</h2>
    <ul class="seo-list">
      <li>تواصل معنا عبر واتساب أو نموذج الحجز مع السيارة والتواريخ المطلوبة.</li>
      <li>نؤكد التوفر والسعر النهائي لباقتك (يومي أو أسبوعي أو شهري).</li>
      <li>أرسل صورة الهوية وصورة رخصة القيادة لإتمام الحجز.</li>
      <li>استلم السيارة من المكتب في البيرة بجانب جوال، أو اتفق على نقطة توصيل داخل رام الله والبيرة.</li>
      <li>عند الإعادة، تُسلَّم السيارة بخزان ممتلئ كما استلمتها.</li>
    </ul>

    <h2 class="seo-h2">ما تحتاج إحضاره عند استئجار سيارة في رام الله</h2>
    <ul class="seo-list">
      <li>رخصة قيادة سارية المفعول (فلسطينية أو دولية).</li>
      <li>عمر السائق 21 سنة على الأقل.</li>
      <li>هوية شخصية أو جواز سفر ساري المفعول.</li>
    </ul>
    <p class="seo-p">تشمل حجوزاتنا تأميناً شاملاً، وخدمة التوصيل والاستلام المجاني داخل رام الله والبيرة للحجوزات لأكثر من يومين. الوقود غير مشمول في السعر (سياسة الخزان الممتلئ عند الاستلام والتسليم). إذا احتجت السيارة ليوم واحد فقط، راجع صفحة <a class="seo-link" href="<?= e(abs_url('ar/daily-car-rental.php')) ?>">التأجير اليومي</a>، وإذا بقيت أسابيع في المدينة فقد تناسبك <a class="seo-link" href="<?= e(abs_url('ar/monthly-car-rental.php')) ?>">الباقة الشهرية</a> الأوفر.</p>

    <div class="seo-related">
      <h2 class="seo-related-title">صفحات قد تهمك</h2>
      <div class="seo-related-links">
        <a href="<?= e(abs_url('ar/car-rental-al-bireh.php')) ?>" class="seo-link">تأجير سيارات البيرة</a>
        <span class="seo-sep">|</span>
        <a href="<?= e(abs_url('ar/daily-car-rental.php')) ?>" class="seo-link">تأجير سيارات يومي</a>
        <span class="seo-sep">|</span>
        <a href="<?= e(abs_url('ar/monthly-car-rental.php')) ?>" class="seo-link">تأجير سيارات شهري</a>
        <span class="seo-sep">|</span>
        <a href="<?= e(abs_url('ar/car-rental-prices.php')) ?>" class="seo-link">أسعار تأجير السيارات</a>
        <span class="seo-sep">|</span>
        <a href="<?= e(abs_url('en/car-rental-ramallah.php')) ?>" class="seo-link">Car Rental Ramallah (English)</a>
      </div>
    </div>
  </div>
</section>
<?php include __DIR__ . '/../partials/footer.php'; ?>
