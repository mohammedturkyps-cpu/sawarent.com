<?php
require_once __DIR__ . '/../includes/helpers.php';

$lang = current_lang();
$prices = pricing_plan();
$p1 = (int)$prices['day_1']; $p2 = (int)$prices['day_2']; $p3 = (int)$prices['day_3']; $p7 = (int)$prices['day_7']; $monthly = (int)$prices['monthly'];
$phone1 = setting('company_phone_1', '0599930120');
$wa = preg_replace('/\D+/', '', $phone1); if ($wa !== '' && $wa[0] === '0') { $wa = '970' . substr($wa, 1); }

$page_title = 'تأجير سيارات البيرة | شركة سوى لتأجير السيارات';
$page_description = 'تأجير سيارات في البيرة ورام الله من شركة سوى. سيارات نظيفة ومكيفة للإيجار اليومي والأسبوعي والشهري، موقعنا في البيرة بجانب جوال مع حجز سريع عبر واتساب.';
$page_keywords = 'تأجير سيارات البيرة, تاجير سيارات البيرة, مكتب تأجير سيارات البيرة, تأجير سيارات رام الله, استئجار سيارة في البيرة, Car Rental Al-Bireh';
$canonical = abs_url('ar/car-rental-al-bireh.php');
$breadcrumbLd = json_encode([
    '@context' => 'https://schema.org','@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type'=>'ListItem','position'=>1,'name'=>'الرئيسية','item'=>abs_url('')],
        ['@type'=>'ListItem','position'=>2,'name'=>'تأجير سيارات البيرة','item'=>$canonical],
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
$serviceLd = json_encode([
    '@context'=>'https://schema.org','@type'=>'Service','name'=>'تأجير سيارات في البيرة','serviceType'=>'Car Rental',
    'provider'=>['@type'=>'LocalBusiness','name'=>'شركة سوى لتأجير السيارات','url'=>abs_url('')],
    'areaServed'=>[['@type'=>'City','name'=>'Al-Bireh'],['@type'=>'City','name'=>'Ramallah']],
    'url'=>$canonical,'description'=>$page_description,
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
$schema_markup = $breadcrumbLd . "\n</script>\n<script type=\"application/ld+json\">\n" . $serviceLd;
include __DIR__ . '/../partials/header.php';
?>
<section class="section section-light">
  <div class="section-container seo-wrap">
    <nav aria-label="breadcrumb" class="seo-crumb">
      <a href="<?= e(abs_url('')) ?>" class="seo-link">الرئيسية</a> <span> / </span> <span>تأجير سيارات البيرة</span>
    </nav>
    <h1 class="seo-h1">تأجير سيارات في البيرة من شركة سوى</h1>
    <p class="seo-lead">
      تبحث عن <strong>تأجير سيارات البيرة</strong>؟ شركة سوى لتأجير السيارات تقع في <strong>البيرة - بيت المحسري بجانب جوال</strong> وتوفر لك سيارات نظيفة ومكيفة للإيجار اليومي والأسبوعي والشهري.
      نخدم سكان البيرة ورام الله بسرعة، مع أسعار واضحة وحجز سهل عبر واتساب أو الهاتف.
    </p>
    <p class="seo-lead">
      لأن مكتبنا قريب منك داخل البيرة، يمكنك استلام السيارة بسهولة والبدء برحلتك بدون تأخير. نوفر خيارات مرنة تناسب الاستخدام الشخصي، العمل، أو الزيارات العائلية.
    </p>

    <div class="seo-actions">
      <a href="https://wa.me/<?= e($wa) ?>" target="_blank" rel="noopener" class="seo-btn seo-btn-wa">احجز عبر واتساب</a>
      <a href="<?= e(abs_url('contact.php')) ?>" class="seo-btn seo-btn-primary">موقعنا وتواصل</a>
    </div>

    <h2 class="seo-h2">أسعار الإيجار (يومي / أسبوعي / شهري)</h2>
    <div class="seo-table-wrap">
      <table class="seo-table">
        <thead><tr class="seo-th-row"><th class="seo-th">المدة</th><th class="seo-th">السعر</th></tr></thead>
        <tbody>
          <tr><td class="seo-td">يوم واحد</td><td class="seo-td"><strong><?= $p1 ?> شيكل</strong></td></tr>
          <tr><td class="seo-td">يومان</td><td class="seo-td"><strong><?= $p2 ?> شيكل</strong></td></tr>
          <tr><td class="seo-td">3 أيام</td><td class="seo-td"><strong><?= $p3 ?> شيكل</strong></td></tr>
          <tr><td class="seo-td">أسبوع</td><td class="seo-td"><strong><?= $p7 ?> شيكل</strong></td></tr>
          <tr><td class="seo-td">شهر كامل</td><td class="seo-td"><strong><?= $monthly ?> شيكل</strong></td></tr>
        </tbody>
      </table>
    </div>

    <h2 class="seo-h2">مكتب تأجير سيارات قريب منك في البيرة</h2>
    <ul class="seo-list">
      <li><strong>العنوان:</strong> البيرة، بيت المحسري، بجانب شركة جوال - رام الله.</li>
      <li><strong>الخدمة:</strong> البيرة ورام الله والمناطق القريبة.</li>
      <li><strong>الحجز:</strong> هاتف أو واتساب <?= e($phone1) ?>.</li>
      <li><strong>السيارات:</strong> نظيفة، مكيفة، ومجهزة للاستخدام اليومي.</li>
    </ul>

    <h2 class="seo-h2">لماذا العملاء في البيرة يختارون سوى؟</h2>
    <p class="seo-p">
      نركز على البساطة والوضوح: سعر واضح، تواصل سريع، وسيارة جاهزة. إذا كنت تحتاج <strong>استئجار سيارة في البيرة</strong> لمدة يوم أو شهر، نوفر لك خياراً عملياً بسعر منافس.
    </p>

    
    <h2 class="seo-h2">لماذا يختارنا أهل البيرة ورام الله؟</h2>
    <p class="seo-p">لأن مكتبنا هنا، في قلب البيرة بجانب شركة جوال في بيت محسري، لست مضطراً للسفر إلى رام الله لاستلام سيارتك. من المكتب تصل بسرعة إلى وسط البيرة وسطح مرحبا وأم الشرايط، وعلى بعد دقائق من وسط رام الله التحتا والمنارة. هذا القرب ينفعك خصوصاً إذا احتجت سيارة بديلة في نفس اليوم أثناء صيانة سيارتك، أو سيارة لضيوف قادمين لزيارتك في البيرة.</p>

    <h2 class="seo-h2">خطوات الاستلام من مكتب البيرة</h2>
    <ul class="seo-list">
      <li>احجز عبر واتساب أو نموذج الحجز وحدد السيارة وتواريخ الإيجار.</li>
      <li>أرسل صورة الهوية وصورة رخصة القيادة (عمر السائق 21 سنة على الأقل).</li>
      <li>استلم السيارة من المكتب في بيت محسري بجانب جوال، بعد فحص سريع لحالة السيارة معاً.</li>
      <li>للحجوزات الأطول من يومين يمكن ترتيب التوصيل والاستلام المجاني داخل البيرة ورام الله.</li>
      <li>أعد السيارة بنفس حالة الخزان (ممتلئ) المتفق عليها عند الاستلام.</li>
    </ul>
    <p class="seo-p">تشمل الأسعار تأميناً شاملاً، والوقود غير مشمول (خزان ممتلئ عند الاستلام والتسليم). قارن الأسعار في <a class="seo-link" href="<?= e(abs_url('ar/car-rental-prices.php')) ?>">صفحة الأسعار</a>، وإذا كانت إقامتك قصيرة في رام الله المجاورة راجع أيضاً <a class="seo-link" href="<?= e(abs_url('ar/car-rental-ramallah.php')) ?>">تأجير سيارات رام الله</a>.</p>

    <div class="seo-related">
      <h2 class="seo-related-title">صفحات ذات صلة</h2>
      <div class="seo-related-links">
        <a href="<?= e(abs_url('ar/car-rental-ramallah.php')) ?>" class="seo-link">تأجير سيارات رام الله</a><span class="seo-sep">|</span>
        <a href="<?= e(abs_url('ar/daily-car-rental.php')) ?>" class="seo-link">تأجير سيارات يومي</a><span class="seo-sep">|</span>
        <a href="<?= e(abs_url('ar/monthly-car-rental.php')) ?>" class="seo-link">تأجير سيارات شهري</a><span class="seo-sep">|</span>
        <a href="<?= e(abs_url('ar/car-rental-prices.php')) ?>" class="seo-link">أسعار تأجير السيارات</a>
      </div>
    </div>
  </div>
</section>
<?php include __DIR__ . '/../partials/footer.php'; ?>
