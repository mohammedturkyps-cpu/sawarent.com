<?php
require_once __DIR__ . '/../includes/helpers.php';
$prices = pricing_plan();
$p1=(int)$prices['day_1']; $p2=(int)$prices['day_2']; $p3=(int)$prices['day_3']; $p7=(int)$prices['day_7']; $p10=(int)$prices['day_10']; $p15=(int)$prices['day_15']; $p20=(int)$prices['day_20']; $p30=(int)$prices['day_30']; $monthly=(int)$prices['monthly'];
$phone1 = setting('company_phone_1', '0599930120');
$wa = preg_replace('/\D+/', '', $phone1); if ($wa !== '' && $wa[0] === '0') { $wa = '970' . substr($wa, 1); }

$page_title = 'أسعار تأجير السيارات في رام الله والبيرة ابتداءً من 79 شيكل | شركة سوى';
$page_description = 'تعرف على أسعار تأجير السيارات في رام الله والبيرة من شركة سوى. أسعار تبدأ من 79 شيكل لليوم مع باقات يومية وأسبوعية وشهرية واضحة وإمكانية الحجز عبر واتساب.';
$page_keywords = 'أسعار تأجير السيارات في رام الله, سعر تأجير سيارة رام الله, تأجير سيارات رخيص رام الله, أسعار إيجار السيارات البيرة, car rental prices ramallah';
$canonical = abs_url('ar/car-rental-prices.php');
$breadcrumbLd = json_encode(['@context'=>'https://schema.org','@type'=>'BreadcrumbList','itemListElement'=>[
  ['@type'=>'ListItem','position'=>1,'name'=>'الرئيسية','item'=>abs_url('')],
  ['@type'=>'ListItem','position'=>2,'name'=>'أسعار تأجير السيارات','item'=>$canonical],
]], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
$faqLd = json_encode(['@context'=>'https://schema.org','@type'=>'FAQPage','mainEntity'=>[
  ['@type'=>'Question','name'=>'كم سعر تأجير سيارة يومي في رام الله؟','acceptedAnswer'=>['@type'=>'Answer','text'=>'يبدأ سعر التأجير اليومي من '.$p1.' شيكل، ويقل السعر عند حجز عدة أيام.']],
  ['@type'=>'Question','name'=>'كم سعر تأجير سيارة شهري في رام الله؟','acceptedAnswer'=>['@type'=>'Answer','text'=>'سعر التأجير الشهري '.$monthly.' شيكل وهو الخيار الأفضل من حيث التكلفة اليومية.']],
  ['@type'=>'Question','name'=>'هل الأسعار تشمل التأمين؟','acceptedAnswer'=>['@type'=>'Answer','text'=>'نعم، سيارات شركة سوى مؤمنة ومجهزة للاستخدام. تواصل معنا لمعرفة التفاصيل الكاملة حسب مدة الحجز.']],
]], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
$schema_markup = $breadcrumbLd . "\n</script>\n<script type=\"application/ld+json\">\n" . $faqLd;
include __DIR__ . '/../partials/header.php';
?>
<section class="section section-light">
  <div class="section-container seo-wrap">
    <nav aria-label="breadcrumb" class="seo-crumb"><a href="<?= e(abs_url('')) ?>" class="seo-link">الرئيسية</a> <span> / </span> <span>أسعار تأجير السيارات</span></nav>
    <h1 class="seo-h1">أسعار تأجير السيارات في رام الله والبيرة</h1>
    <p class="seo-lead">في شركة سوى لتأجير السيارات نؤمن بالوضوح. هنا تجد <strong>أسعار تأجير السيارات في رام الله</strong> والبيرة بشكل مباشر، لتختار المدة المناسبة لميزانيتك. كلما زادت مدة الإيجار، انخفض السعر اليومي.</p>

    <div class="seo-table-wrap">
      <table class="seo-table">
        <thead><tr class="seo-th-row"><th class="seo-th">مدة الإيجار</th><th class="seo-th">السعر الإجمالي</th><th class="seo-th">متوسط اليوم</th></tr></thead>
        <tbody>
          <tr><td class="seo-td">1 يوم</td><td class="seo-td"><strong><?= $p1 ?> شيكل</strong></td><td class="seo-td"><?= $p1 ?> شيكل</td></tr>
          <tr><td class="seo-td">2 يوم</td><td class="seo-td"><strong><?= $p2 ?> شيكل</strong></td><td class="seo-td"><?= (int)round($p2/2) ?> شيكل</td></tr>
          <tr><td class="seo-td">3 أيام</td><td class="seo-td"><strong><?= $p3 ?> شيكل</strong></td><td class="seo-td"><?= (int)round($p3/3) ?> شيكل</td></tr>
          <tr><td class="seo-td">7 أيام</td><td class="seo-td"><strong><?= $p7 ?> شيكل</strong></td><td class="seo-td"><?= (int)round($p7/7) ?> شيكل</td></tr>
          <tr><td class="seo-td">10 أيام</td><td class="seo-td"><strong><?= $p10 ?> شيكل</strong></td><td class="seo-td"><?= (int)round($p10/10) ?> شيكل</td></tr>
          <tr><td class="seo-td">15 يوم</td><td class="seo-td"><strong><?= $p15 ?> شيكل</strong></td><td class="seo-td"><?= (int)round($p15/15) ?> شيكل</td></tr>
          <tr><td class="seo-td">20 يوم</td><td class="seo-td"><strong><?= $p20 ?> شيكل</strong></td><td class="seo-td"><?= (int)round($p20/20) ?> شيكل</td></tr>
          <tr class="seo-tr-best"><td class="seo-td">30 يوم (شهري)</td><td class="seo-td"><strong><?= $monthly ?> شيكل</strong></td><td class="seo-td"><strong class="seo-best"><?= (int)round($monthly/30) ?> شيكل</strong></td></tr>
        </tbody>
      </table>
    </div>

    <div class="seo-actions seo-actions-tight">
      <a href="https://wa.me/<?= e($wa) ?>" target="_blank" rel="noopener" class="seo-btn seo-btn-wa">اسأل عن التوفر واحجز</a>
      <a href="<?= e(abs_url('')) ?>#booking" class="seo-btn seo-btn-primary">نموذج الحجز</a>
    </div>

    <h2 class="seo-h2">كيف تختار الباقة المناسبة؟</h2>
    <ul class="seo-list">
      <li><strong>يوم - 3 أيام:</strong> مناسب للزيارات السريعة والمشاوير.</li>
      <li><strong>أسبوع - أسبوعين:</strong> مناسب للعمل أو الإقامة القصيرة.</li>
      <li><strong>شهري:</strong> أفضل قيمة لمن يحتاج سيارة بشكل دائم.</li>
    </ul>

    <h2 class="seo-h2">أسئلة شائعة عن الأسعار</h2>
    <div class="seo-faq">
      <div class="seo-faq-item"><h3 class="seo-faq-q">كم سعر تأجير سيارة يومي في رام الله؟</h3><p class="seo-faq-a">يبدأ من <?= $p1 ?> شيكل لليوم الواحد.</p></div>
      <div class="seo-faq-item"><h3 class="seo-faq-q">هل يوجد سعر خاص للإيجار الشهري؟</h3><p class="seo-faq-a">نعم، السعر الشهري <?= $monthly ?> شيكل وهو أوفر خيار للاستخدام الطويل.</p></div>
    </div>

    
    <h2 class="seo-h2">كيف تقرأ جدول الأسعار وتختار الأوفر؟</h2>
    <p class="seo-p">السعر اليومي ينخفض تدريجياً كلما طالت المدة: اليوم الواحد <?= $p1 ?> شيكل، ثم تنخفض التكلفة اليومية في الباقات الأطول حتى تصل إلى ما يقارب 80 شيكل لليوم في الباقة الشهرية. لذلك إذا كنت ستستخدم السيارة أياماً كثيرة في الشهر، فغالباً ما توفر أكثر بالحجز الشهري دفعة واحدة بدلاً من تجديد يومي متكرر. استخدم الجدول أعلاه لحساب تكلفتك حسب عدد الأيام الفعلي الذي تحتاجه.</p>

    <h2 class="seo-h2">ماذا تشمل الأسعار المعروضة؟</h2>
    <ul class="seo-list">
      <li>تأمين شامل ضمن الحجز.</li>
      <li>التوصيل والاستلام المجاني داخل رام الله والبيرة للحجوزات لأكثر من يومين.</li>
      <li>دعم سريع عبر الهاتف وواتساب خلال ساعات الدوام.</li>
      <li>الوقود غير مشمول: تُسلَّم السيارة بخزان ممتلئ وتُعاد ممتلئة.</li>
    </ul>
    <p class="seo-p">السعر النهائي يؤكده فريقنا معك عند تأكيد الحجز حسب السيارة والتواريخ والتوفر. للاستفسار السريع عن توفر سيارة معينة لمشوارك في <a class="seo-link" href="<?= e(abs_url('ar/car-rental-ramallah.php')) ?>">رام الله</a> أو <a class="seo-link" href="<?= e(abs_url('ar/car-rental-al-bireh.php')) ?>">البيرة</a>، راسلنا واتساب وسنردك بأقرب خيار متاح.</p>

    <div class="seo-related">
      <h2 class="seo-related-title">صفحات ذات صلة</h2>
      <div class="seo-related-links">
        <a href="<?= e(abs_url('ar/car-rental-ramallah.php')) ?>" class="seo-link">تأجير سيارات رام الله</a><span class="seo-sep">|</span>
        <a href="<?= e(abs_url('ar/car-rental-al-bireh.php')) ?>" class="seo-link">تأجير سيارات البيرة</a><span class="seo-sep">|</span>
        <a href="<?= e(abs_url('ar/daily-car-rental.php')) ?>" class="seo-link">تأجير يومي</a><span class="seo-sep">|</span>
        <a href="<?= e(abs_url('ar/monthly-car-rental.php')) ?>" class="seo-link">تأجير شهري</a>
      </div>
    </div>
  </div>
</section>
<?php include __DIR__ . '/../partials/footer.php'; ?>
