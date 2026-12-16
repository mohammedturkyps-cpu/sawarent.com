<?php
require_once __DIR__ . '/../includes/helpers.php';
$prices = pricing_plan();
$p1=(int)$prices['day_1']; $p30=(int)$prices['day_30']; $monthly=(int)$prices['monthly'];
$phone1 = setting('company_phone_1', '0599930120');
$wa = preg_replace('/\D+/', '', $phone1); if ($wa !== '' && $wa[0] === '0') { $wa = '970' . substr($wa, 1); }
$perDayMonth = $monthly > 0 ? (int)round($monthly/30) : 0;

$page_title = 'تأجير سيارات شهري في رام الله والبيرة | شركة سوى';
$page_description = 'تأجير سيارات شهري في رام الله والبيرة بسعر منافس من شركة سوى. سيارة نظيفة ومكيفة للاستخدام الشهري مع حجز سهل ودعم سريع عبر واتساب.';
$page_keywords = 'تأجير سيارات شهري, تأجير سيارات شهري رام الله, ايجار سيارة شهري البيرة, monthly car rental ramallah, سعر تأجير شهري رام الله';
$canonical = abs_url('ar/monthly-car-rental.php');
$breadcrumbLd = json_encode(['@context'=>'https://schema.org','@type'=>'BreadcrumbList','itemListElement'=>[
  ['@type'=>'ListItem','position'=>1,'name'=>'الرئيسية','item'=>abs_url('')],
  ['@type'=>'ListItem','position'=>2,'name'=>'تأجير سيارات شهري','item'=>$canonical],
]], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
$serviceLd = json_encode(['@context'=>'https://schema.org','@type'=>'Service','name'=>'تأجير سيارات شهري في رام الله','serviceType'=>'Monthly Car Rental','provider'=>['@type'=>'LocalBusiness','name'=>'شركة سوى لتأجير السيارات','url'=>abs_url('')],'areaServed'=>[['@type'=>'City','name'=>'Ramallah'],['@type'=>'City','name'=>'Al-Bireh']],'url'=>$canonical,'description'=>$page_description,'offers'=>['@type'=>'Offer','price'=>$monthly,'priceCurrency'=>'ILS','description'=>'إيجار شهري']], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
$schema_markup = $breadcrumbLd . "\n</script>\n<script type=\"application/ld+json\">\n" . $serviceLd;
include __DIR__ . '/../partials/header.php';
?>
<section class="section section-light">
  <div class="section-container seo-wrap">
    <nav aria-label="breadcrumb" class="seo-crumb"><a href="<?= e(abs_url('')) ?>" class="seo-link">الرئيسية</a> <span> / </span> <span>تأجير سيارات شهري</span></nav>
    <h1 class="seo-h1">تأجير سيارات شهري في رام الله والبيرة</h1>
    <p class="seo-lead">إذا كنت تحتاج سيارة لفترة طويلة، فإن <strong>تأجير سيارات شهري في رام الله</strong> من شركة سوى يمنحك أفضل قيمة. بدلاً من دفع سعر يومي مرتفع، تحصل على سعر شهري أوفر مناسب للموظفين، الشركات، الطلاب، والزوار لفترات طويلة.</p>
    <p class="seo-lead">نقدم سيارات نظيفة ومكيفة مع إجراءات حجز بسيطة وخدمة محلية داخل رام الله والبيرة.</p>

    <div class="seo-stat-grid">
      <div class="seo-stat-card">
        <div class="seo-stat-label">السعر الشهري</div>
        <div class="seo-big-number"><?= $monthly ?> <span class="seo-unit">شيكل</span></div>
      </div>
      <div class="seo-stat-card">
        <div class="seo-stat-label">تقريباً لليوم</div>
        <div class="seo-best"><?= $perDayMonth ?> <span class="seo-unit">شيكل</span></div>
      </div>
      <div class="seo-stat-card">
        <div class="seo-stat-label">مقارنة باليومي</div>
        <div class="seo-big-number"><?= $p1 ?> <span class="seo-unit">شيكل/يوم</span></div>
      </div>
    </div>

    <div class="seo-actions seo-actions-tight">
      <a href="https://wa.me/<?= e($wa) ?>" target="_blank" rel="noopener" class="seo-btn seo-btn-wa">احجز شهرياً عبر واتساب</a>
      <a href="<?= e(abs_url('ar/car-rental-prices.php')) ?>" class="seo-btn seo-btn-dark">كل الأسعار</a>
    </div>

    <h2 class="seo-h2">لمن يناسب الإيجار الشهري؟</h2>
    <ul class="seo-list">
      <li>الموظفون الذين يحتاجون سيارة بشكل يومي.</li>
      <li>الشركات والمشاريع الصغيرة.</li>
      <li>الطلاب وأفراد العائلات.</li>
      <li>الزوار القادمين لفترة طويلة إلى رام الله.</li>
    </ul>

    <h2 class="seo-h2">مميزات التأجير الشهري مع شركة سوى</h2>
    <ul class="seo-list">
      <li>أفضل سعر يومي عند الحجز الشهري.</li>
      <li>سيارة نظيفة ومكيفة وجاهزة للاستخدام.</li>
      <li>حجز سهل وتواصل سريع عبر واتساب.</li>
      <li>خدمة محلية داخل رام الله والبيرة.</li>
    </ul>

    
    <h2 class="seo-h2">قارن التكلفة: شهري مقابل يومي</h2>
    <p class="seo-p">بسعر اليوم الواحد الحالي (<?= $p1 ?> شيكل)، تكلفة 30 يوماً متفرقة قد تصل إلى حوالي <?= $p1 * 30 ?> شيكل. الباقة الشهرية من سوى بسعر <?= $monthly ?> شيكل للشهر كاملاً — أي أن الشهر الكامل أرخص بكثير من تجميع أيام متفرقة، وهو الأفضل إذا كنت تحتاج سيارة بشكل شبه يومي في رام الله أو البيرة.</p>

    <h2 class="seo-h2">كيف تحجز الشهري مع سوى؟</h2>
    <ul class="seo-list">
      <li>أرسل طلبك عبر واتساب أو نموذج الحجز مع تاريخ البدء المتوقع.</li>
      <li>أرسل صورة الهوية وصورة رخصة القيادة (العمر الأدنى 21 سنة).</li>
      <li>استلم السيارة من مكتبنا في البيرة بجانب جوال، أو رتّب التوصيل داخل رام الله والبيرة.</li>
      <li>تشمل الباقة تأميناً شاملاً، والوقود بسياسة الخزان الممتلئ عند الاستلام والتسليم.</li>
    </ul>
    <p class="seo-p">إذا لم تكن متأكداً من المدة بعد، ابدأ بيومين أو أسبوع وراجع <a class="seo-link" href="<?= e(abs_url('ar/car-rental-prices.php')) ?>">جدول الأسعار الكامل</a> لترى متى تصبح الباقة الأطول أوفر لك. وللزيارات القصيرة جداً راجع <a class="seo-link" href="<?= e(abs_url('ar/daily-car-rental.php')) ?>">التأجير اليومي</a>.</p>

    <div class="seo-related">
      <h2 class="seo-related-title">صفحات ذات صلة</h2>
      <div class="seo-related-links">
        <a href="<?= e(abs_url('ar/car-rental-ramallah.php')) ?>" class="seo-link">تأجير سيارات رام الله</a><span class="seo-sep">|</span>
        <a href="<?= e(abs_url('ar/car-rental-al-bireh.php')) ?>" class="seo-link">تأجير سيارات البيرة</a><span class="seo-sep">|</span>
        <a href="<?= e(abs_url('ar/daily-car-rental.php')) ?>" class="seo-link">تأجير سيارات يومي</a>
      </div>
    </div>
  </div>
</section>
<?php include __DIR__ . '/../partials/footer.php'; ?>
