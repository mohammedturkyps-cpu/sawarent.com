<?php
require_once __DIR__ . '/../includes/helpers.php';
$prices = pricing_plan();
$p1=(int)$prices['day_1']; $p2=(int)$prices['day_2']; $p3=(int)$prices['day_3']; $p7=(int)$prices['day_7']; $monthly=(int)$prices['monthly'];
$phone1 = setting('company_phone_1', '0599930120');
$wa = preg_replace('/\D+/', '', $phone1); if ($wa !== '' && $wa[0] === '0') { $wa = '970' . substr($wa, 1); }

$page_title = 'تأجير سيارات يومي في رام الله والبيرة | شركة سوى';
$page_description = 'تأجير سيارات يومي في رام الله والبيرة من شركة سوى. أسعار يومية واضحة، سيارات نظيفة ومكيفة، وحجز سريع عبر واتساب. مناسب للمشاوير والزيارات والعمل.';
$page_keywords = 'تأجير سيارات يومي, تأجير سيارات يومي رام الله, ايجار سيارة يومي البيرة, daily car rental ramallah, سعر تأجير سيارة يومي رام الله';
$canonical = abs_url('ar/daily-car-rental.php');
$breadcrumbLd = json_encode(['@context'=>'https://schema.org','@type'=>'BreadcrumbList','itemListElement'=>[
  ['@type'=>'ListItem','position'=>1,'name'=>'الرئيسية','item'=>abs_url('')],
  ['@type'=>'ListItem','position'=>2,'name'=>'تأجير سيارات يومي','item'=>$canonical],
]], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
$serviceLd = json_encode(['@context'=>'https://schema.org','@type'=>'Service','name'=>'تأجير سيارات يومي في رام الله','serviceType'=>'Daily Car Rental','provider'=>['@type'=>'LocalBusiness','name'=>'شركة سوى لتأجير السيارات','url'=>abs_url('')],'areaServed'=>[['@type'=>'City','name'=>'Ramallah'],['@type'=>'City','name'=>'Al-Bireh']],'url'=>$canonical,'description'=>$page_description], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
$schema_markup = $breadcrumbLd . "\n</script>\n<script type=\"application/ld+json\">\n" . $serviceLd;
include __DIR__ . '/../partials/header.php';
?>
<section class="section section-light">
  <div class="section-container seo-wrap">
    <nav aria-label="breadcrumb" class="seo-crumb"><a href="<?= e(abs_url('')) ?>" class="seo-link">الرئيسية</a> <span> / </span> <span>تأجير سيارات يومي</span></nav>
    <h1 class="seo-h1">تأجير سيارات يومي في رام الله والبيرة</h1>
    <p class="seo-lead">تحتاج سيارة ليوم أو يومين؟ شركة سوى توفر <strong>تأجير سيارات يومي في رام الله والبيرة</strong> بأسعار واضحة وسيارة نظيفة ومكيفة جاهزة فوراً. الإيجار اليومي مناسب للمشاوير السريعة، الزيارات، الاجتماعات، أو عندما تحتاج سيارة بديلة لفترة قصيرة.</p>
    <p class="seo-lead">نحافظ على بساطة الإجراءات: تواصل معنا، حدد المدة، واستلم سيارتك. وكلما زادت عدد الأيام تحصل على سعر أفضل.</p>

    <div class="seo-actions">
      <a href="https://wa.me/<?= e($wa) ?>" target="_blank" rel="noopener" class="seo-btn seo-btn-wa">احجز يومك الآن</a>
      <a href="<?= e(abs_url('ar/car-rental-prices.php')) ?>" class="seo-btn seo-btn-dark">شاهد الأسعار</a>
    </div>

    <h2 class="seo-h2">أسعار التأجير اليومي</h2>
    <div class="seo-table-wrap">
      <table class="seo-table">
        <thead><tr class="seo-th-row"><th class="seo-th">المدة</th><th class="seo-th">السعر الإجمالي</th><th class="seo-th">تقريباً لليوم</th></tr></thead>
        <tbody>
          <tr><td class="seo-td">1 يوم</td><td class="seo-td"><strong><?= $p1 ?> شيكل</strong></td><td class="seo-td"><?= $p1 ?> شيكل</td></tr>
          <tr><td class="seo-td">2 يوم</td><td class="seo-td"><strong><?= $p2 ?> شيكل</strong></td><td class="seo-td"><?= (int)round($p2/2) ?> شيكل</td></tr>
          <tr><td class="seo-td">3 أيام</td><td class="seo-td"><strong><?= $p3 ?> شيكل</strong></td><td class="seo-td"><?= (int)round($p3/3) ?> شيكل</td></tr>
          <tr><td class="seo-td">7 أيام</td><td class="seo-td"><strong><?= $p7 ?> شيكل</strong></td><td class="seo-td"><?= (int)round($p7/7) ?> شيكل</td></tr>
        </tbody>
      </table>
    </div>

    <h2 class="seo-h2">متى يناسبك الإيجار اليومي؟</h2>
    <ul class="seo-list">
      <li>زيارة سريعة إلى رام الله أو البيرة.</li>
      <li>اجتماعات عمل أو مشاوير يومية.</li>
      <li>سيارة بديلة أثناء صيانة سيارتك.</li>
      <li>جولة ليوم واحد داخل المدينة والمناطق القريبة.</li>
    </ul>

    <p class="seo-p">للاستخدام الأطول، قد يكون <a href="<?= e(abs_url('ar/monthly-car-rental.php')) ?>" class="seo-link">التأجير الشهري</a> أوفر بكثير (<?= $monthly ?> شيكل للشهر).</p>

    
    <h2 class="seo-h2">متى يكون الإيجار اليومي هو الخيار الصحيح؟</h2>
    <p class="seo-p">الإيجار اليومي مثالي للمشاوير القصيرة: زيارة سريعة إلى رام الله أو البيرة، اجتماع عمل، سيارة بديلة أثناء صيانة سيارتك، أو جولة ليوم واحد بلا التزام طويل. تدفع فقط عن الأيام التي تحتاجها فعلياً، وبعدها تعيد السيارة وتنتهي التكلفة — بلا صيانة أو تأمين سنوي أو أقساط.</p>

    <h2 class="seo-h2">ماذا لو احتجت السيارة أياماً أطول؟</h2>
    <p class="seo-p">إذا امتدت حاجتك، لا تبقَ على سعر اليوم الواحد. في شركة سوى ينخفض السعر اليومي كلما زادت المدة: قارن بين <strong><?= $p1 ?> شيكل</strong> لليوم الواحد و<strong><?= $monthly ?> شيكل</strong> للشهر كاملاً في <a class="seo-link" href="<?= e(abs_url('ar/monthly-car-rental.php')) ?>">صفحة التأجير الشهري</a> أو <a class="seo-link" href="<?= e(abs_url('ar/car-rental-prices.php')) ?>">جدول الأسعار الكامل</a>. كثيراً ما يوفّر التحويل من يومي إلى أسبوعي أو شهري مبلغاً واضحاً لنفس السيارة ونفس الاستخدام.</p>

    <h2 class="seo-h2">نصائح سريعة قبل الحجز اليومي</h2>
    <ul class="seo-list">
      <li>احجز مبكراً في المواسم المزدحمة لتضمن توفر السيارة التي تريدها.</li>
      <li>جهّز صور الهوية ورخصة القيادة (العمر الأدنى 21 سنة) لتسريع التأكيد.</li>
      <li>خطط لإعادة السيارة بخزان ممتلئ كما استلمتها.</li>
      <li>للحجوزات لأكثر من يومين يمكن ترتيب التوصيل المجاني داخل رام الله والبيرة.</li>
    </ul>

    <div class="seo-related">
      <h2 class="seo-related-title">صفحات ذات صلة</h2>
      <div class="seo-related-links">
        <a href="<?= e(abs_url('ar/car-rental-ramallah.php')) ?>" class="seo-link">تأجير سيارات رام الله</a><span class="seo-sep">|</span>
        <a href="<?= e(abs_url('ar/car-rental-al-bireh.php')) ?>" class="seo-link">تأجير سيارات البيرة</a><span class="seo-sep">|</span>
        <a href="<?= e(abs_url('ar/monthly-car-rental.php')) ?>" class="seo-link">تأجير سيارات شهري</a>
      </div>
    </div>
  </div>
</section>
<?php include __DIR__ . '/../partials/footer.php'; ?>
