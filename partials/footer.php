<?php
require_once __DIR__ . '/../includes/helpers.php';
$lang = current_lang();
$dir  = is_rtl() ? 'rtl' : 'ltr';
$scriptName = basename($_SERVER['SCRIPT_NAME'] ?? '');
$homePrefix = $scriptName === 'index.php' ? '' : 'index.php';

$companyName         = company_name();
$companyAddress      = company_address();
$companyWorkingHours = company_working_hours();
$phone1 = setting('company_phone_1', '');
$phone2 = setting('company_phone_2', '');
$email  = company_email();

$digits = preg_replace('/\D+/', '', $phone1);
$wa = ($digits !== '' && $digits[0] === '0') ? '970' . substr($digits, 1) : $digits;

$socialLinks = [
  'social_facebook'  => ['icon' => 'fab fa-facebook-f',  'label' => 'Facebook'],
  'social_instagram' => ['icon' => 'fab fa-instagram',   'label' => 'Instagram'],
  'social_tiktok'    => ['icon' => 'fab fa-tiktok',      'label' => 'TikTok'],
  'social_youtube'   => ['icon' => 'fab fa-youtube',     'label' => 'YouTube'],
  'social_google'    => ['icon' => 'fab fa-google',      'label' => 'Google'],
];
?>

</main>

<!-- ============= FOOTER ============= -->
<footer class="site-footer" id="site-footer">
  <div class="footer-grid">

    <!-- Brand -->
    <div>
      <div class="footer-brand-name"><i class="fas fa-car" style="color:var(--primary-light);margin-<?= $dir === 'rtl' ? 'left' : 'right' ?>:8px;"></i><?= e($companyName) ?></div>
      <p class="footer-brand-desc">
        <?= e($lang === 'ar'
          ? 'شركة سوى لتأجير السيارات في رام الله والبيرة. نوفر تأجير سيارات يومي وأسبوعي وشهري بأسعار منافسة وخدمة عملاء سريعة.'
          : 'Sawa Rent Car in Ramallah and Al-Bireh. We offer daily, weekly, and monthly car rentals at competitive prices with fast customer support.') ?>
      </p>
      <div class="footer-social">
        <?php foreach ($socialLinks as $key => $s):
          $url = trim((string)setting($key, ''));
          if ($url === '') continue;
        ?>
        <a href="<?= e($url) ?>" target="_blank" rel="noopener" class="social-btn" aria-label="<?= e($s['label']) ?> on Sawa Rent Car" title="<?= e($s['label']) ?>">
          <i class="<?= e($s['icon']) ?>"></i>
        </a>
        <?php endforeach; ?>
        <?php if ($wa !== ''): ?>
        <a href="https://wa.me/<?= e($wa) ?>" target="_blank" rel="noopener" class="social-btn" aria-label="WhatsApp" title="WhatsApp" style="background:rgba(37,211,102,.12);border-color:rgba(37,211,102,.2);color:#25d366;">
          <i class="fab fa-whatsapp"></i>
        </a>
        <?php endif; ?>
      </div>
    </div>

    <!-- Quick Links -->
    <div>
      <div class="footer-title"><?= e($lang === 'ar' ? 'روابط سريعة' : 'Quick Links') ?></div>
      <div class="footer-links">
        <a href="<?= e(abs_url($homePrefix . '#cars')) ?>"    class="footer-link"><i class="fas fa-chevron-<?= $dir === 'rtl' ? 'left' : 'right' ?>"></i> <?= e(t('nav_cars')) ?></a>
        <a href="<?= e(abs_url('services.php')) ?>" class="footer-link"><i class="fas fa-chevron-<?= $dir === 'rtl' ? 'left' : 'right' ?>"></i> <?= e($lang === 'ar' ? 'خدماتنا' : 'Services') ?></a>
        <a href="<?= e(abs_url('special-deal.php')) ?>" class="footer-link"><i class="fas fa-chevron-<?= $dir === 'rtl' ? 'left' : 'right' ?>"></i> <?= e($lang === 'ar' ? 'عروض خاصة' : 'Special Deals') ?></a>
        <a href="<?= e(abs_url($homePrefix . '#booking')) ?>" class="footer-link"><i class="fas fa-chevron-<?= $dir === 'rtl' ? 'left' : 'right' ?>"></i> <?= e($lang === 'ar' ? 'احجز الآن' : 'Book Now') ?></a>
        <a href="<?= e(abs_url('ar/car-rental-ramallah.php')) ?>" class="footer-link"><i class="fas fa-chevron-<?= $dir === 'rtl' ? 'left' : 'right' ?>"></i> <?= e($lang === 'ar' ? 'تأجير سيارات رام الله' : 'Car Rental Ramallah') ?></a>
        <a href="<?= e(abs_url('ar/car-rental-al-bireh.php')) ?>" class="footer-link"><i class="fas fa-chevron-<?= $dir === 'rtl' ? 'left' : 'right' ?>"></i> <?= e($lang === 'ar' ? 'تأجير سيارات البيرة' : 'Car Rental Al-Bireh') ?></a>
        <a href="<?= e(abs_url('ar/daily-car-rental.php')) ?>" class="footer-link"><i class="fas fa-chevron-<?= $dir === 'rtl' ? 'left' : 'right' ?>"></i> <?= e($lang === 'ar' ? 'تأجير يومي' : 'Daily Rental') ?></a>
        <a href="<?= e(abs_url('ar/monthly-car-rental.php')) ?>" class="footer-link"><i class="fas fa-chevron-<?= $dir === 'rtl' ? 'left' : 'right' ?>"></i> <?= e($lang === 'ar' ? 'تأجير شهري' : 'Monthly Rental') ?></a>
        <a href="<?= e(abs_url('ar/car-rental-prices.php')) ?>" class="footer-link"><i class="fas fa-chevron-<?= $dir === 'rtl' ? 'left' : 'right' ?>"></i> <?= e($lang === 'ar' ? 'أسعار التأجير' : 'Rental Prices') ?></a>
        <a href="<?= e(abs_url('contact.php')) ?>" class="footer-link"><i class="fas fa-chevron-<?= $dir === 'rtl' ? 'left' : 'right' ?>"></i> <?= e($lang === 'ar' ? 'اتصل بنا' : 'Contact') ?></a>
      </div>
    </div>

    <!-- Legal -->
    <div>
      <div class="footer-title"><?= e($lang === 'ar' ? 'قانوني' : 'Legal') ?></div>
      <div class="footer-links">
        <a href="<?= e(abs_url('privacy.php')) ?>" class="footer-link"><i class="fas fa-shield-alt"></i> <?= e(t('privacy_policy')) ?></a>
        <a href="<?= e(abs_url('terms.php')) ?>"   class="footer-link"><i class="fas fa-file-contract"></i> <?= e(t('terms_of_service')) ?></a>
        <a href="<?= e(abs_url('faq.php')) ?>"    class="footer-link"><i class="fas fa-question-circle"></i> <?= e($lang === 'ar' ? 'الأسئلة الشائعة' : 'FAQ') ?></a>
        <a href="<?= e(abs_url('admin/login.php')) ?>" class="footer-link" style="color:rgba(59,130,246,.6);"><i class="fas fa-lock"></i> <?= e($lang === 'ar' ? 'دخول الإدارة' : 'Admin') ?></a>
      </div>
    </div>

    <!-- Contact -->
    <div>
      <div class="footer-title"><?= e($lang === 'ar' ? 'تواصل معنا' : 'Contact') ?></div>

      <div class="footer-contact-item">
        <div class="footer-contact-icon"><i class="fas fa-phone"></i></div>
        <div>
          <div style="font-size:11px;color:var(--text-light);font-weight:600;margin-bottom:3px;"><?= e($lang === 'ar' ? 'ارقام الهواتف' : 'Phone Numbers') ?></div>
          <a href="tel:0597492182" style="color:rgba(255,255,255,.8);text-decoration:none;display:block;" dir="ltr">0597492182</a>
          <a href="tel:0599930120" style="color:rgba(255,255,255,.8);text-decoration:none;display:block;" dir="ltr">0599930120</a>
        </div>
      </div>

      <div class="footer-contact-item">
        <div class="footer-contact-icon"><i class="fas fa-map-marker-alt"></i></div>
        <div>
          <div style="font-size:11px;color:var(--text-light);font-weight:600;margin-bottom:3px;"><?= e($lang === 'ar' ? 'العنوان' : 'Address') ?></div>
          <span style="color:rgba(255,255,255,.7);"><?= e($lang === 'ar' ? 'البيرة، بيت المحسري، بجانب جوال' : 'Al-Bireh, Beit Al-Muhasri, beside Jawwal') ?></span>
        </div>
      </div>
      
      <?php
      // Include map functions if not already included
      if (!function_exists('render_footer_map')) {
          require_once __DIR__ . '/../includes/map_functions.php';
      }
      
      // Render the advanced footer map
      echo render_footer_map();
      ?>

      <div class="footer-contact-item" style="margin-top:15px;">
        <div class="footer-contact-icon"><i class="fas fa-clock"></i></div>
        <div>
          <div style="font-size:11px;color:var(--text-light);font-weight:600;margin-bottom:3px;"><?= e($lang === 'ar' ? 'ساعات العمل' : 'Working Hours') ?></div>
          <span style="color:rgba(255,255,255,.7);"><?= e($companyWorkingHours) ?></span>
        </div>
      </div>
    </div>
  </div>

  <div class="footer-bottom">
    <span>&copy; <?= date('Y') ?> <?= e($companyName) ?>. <?= e($lang === 'ar' ? 'جميع الحقوق محفوظة' : 'All rights reserved') ?>.</span>
    <div style="display:flex;gap:20px;flex-wrap:wrap;">
      <a href="privacy.php"><?= e(t('privacy_policy')) ?></a>
      <a href="terms.php"><?= e(t('terms_of_service')) ?></a>
      <a href="sitemap-html.php"><?= e($lang === 'ar' ? 'خريطة الموقع' : 'Sitemap') ?></a>
    </div>
  </div>
</footer>

<!-- Floating buttons -->
<?php if (true): ?>
  <?php if (isset($wa) && $wa !== ''): ?>
  <a href="https://wa.me/<?= e($wa) ?>" target="_blank" rel="noopener" class="floating-btn whatsapp" aria-label="<?= $lang === 'ar' ? 'تواصل عبر واتساب' : 'Chat on WhatsApp' ?>" title="WhatsApp">
    <i class="fab fa-whatsapp"></i>
  </a>
  <?php endif; ?>
  <?php if (isset($digits) && $digits !== ''): ?>
  <a href="tel:<?= e($digits) ?>" class="floating-btn phone" aria-label="<?= $lang === 'ar' ? 'اتصل بنا' : 'Call us' ?>" title="Call">
    <i class="fas fa-phone"></i>
  </a>
  <?php endif; ?>
  <button class="floating-btn top" id="scrollTopBtn" aria-label="<?= $lang === 'ar' ? 'العودة للأعلى' : 'Back to top' ?>" title="Back to top" style="display:none;">
    <i class="fas fa-arrow-up"></i>
  </button>

<!-- Sticky mobile booking bar -->
<div class="pro-sticky-cta">
  <div class="pro-sticky-label">
    <?= $lang === 'ar' ? 'ابدأ من' : 'From' ?>
    <small>79 <?= $lang === 'ar' ? 'شيكل / يوم' : 'ILS / day' ?></small>
  </div>
  <?php if ($wa !== ''): ?>
  <a href="https://wa.me/<?= e($wa) ?>?text=<?= urlencode($lang === 'ar' ? 'مرحباً، أرغب في حجز سيارة من سوى.' : 'Hello, I would like to book a car from Sawa.') ?>" target="_blank" rel="noopener" class="pro-btn pro-btn-wa">
    <i class="fab fa-whatsapp"></i> <?= $lang === 'ar' ? 'واتساب' : 'WhatsApp' ?>
  </a>
  <?php endif; ?>
  <a href="<?= e($homePrefix) ?>#booking" class="pro-btn pro-btn-gold">
    <i class="fas fa-calendar-check"></i> <?= $lang === 'ar' ? 'احجز' : 'Book' ?>
  </a>
</div>

<!-- Chat Widget -->
<div class="chat-widget" id="chatWidget">
  <button class="chat-toggle" onclick="toggleChat()" aria-label="<?= $lang === 'ar' ? 'فتح محادثة واتساب' : 'Open WhatsApp chat' ?>" aria-expanded="false" aria-controls="chatBox">
    <i class="fas fa-comments"></i>
    <span class="chat-toggle-badge" id="chatBadge" aria-hidden="true"></span>
  </button>
  
  <div class="chat-box" id="chatBox">
    <div class="chat-header">
      <div class="chat-title">
        <i class="fab fa-whatsapp"></i>
        <?= $lang === 'ar' ? 'تواصل معنا' : 'Chat With Us' ?>
      </div>
      <button class="chat-close" onclick="toggleChat()" aria-label="<?= $lang === 'ar' ? 'إغلاق المحادثة' : 'Close chat' ?>">
        <i class="fas fa-times"></i>
      </button>
    </div>
    <div class="chat-body">
      <p><?= $lang === 'ar' 
          ? 'مرحباً! كيف يمكننا مساعدتك؟'
          : 'Hello! How can we help you?' ?></p>
      <div class="chat-options">
        <a href="https://wa.me/<?= e($wa) ?>?text=<?= urlencode($lang === 'ar' ? 'مرحباً، أرغب في استفسار عن تأجير سيارة' : 'Hello, I would like to inquire about car rental') ?>" 
           target="_blank" 
           class="chat-option">
          <i class="fas fa-car"></i>
          <?= $lang === 'ar' ? 'استئجار سيارة' : 'Rent a Car' ?>
        </a>
        <a href="https://wa.me/<?= e($wa) ?>?text=<?= urlencode($lang === 'ar' ? 'مرحباً، أرغب في الاستفسار عن الأسعار' : 'Hello, I would like to inquire about prices') ?>" 
           target="_blank" 
           class="chat-option">
          <i class="fas fa-dollar-sign"></i>
          <?= $lang === 'ar' ? 'الأسعار والخصومات' : 'Prices & Discounts' ?>
        </a>
        <a href="https://wa.me/<?= e($wa) ?>?text=<?= urlencode($lang === 'ar' ? 'مرحباً، لدي استفسار آخر' : 'Hello, I have another question') ?>" 
           target="_blank" 
           class="chat-option">
          <i class="fas fa-question-circle"></i>
          <?= $lang === 'ar' ? 'استفسار آخر' : 'Other Question' ?>
        </a>
      </div>
    </div>
  </div>
</div>

<!-- Floating Social Bar -->
<div class="floating-social">
  <?php foreach ($socialLinks as $key => $s):
    $url = trim((string)setting($key, ''));
    if ($url === '') continue;
    $hoverBg = $key === 'social_facebook' ? '#1877f2' : ($key === 'social_instagram' ? '#e4405f' : ($key === 'social_tiktok' ? '#000' : ($key === 'social_youtube' ? '#ff0000' : '#4285f4')));
  ?>
  <a href="<?= e($url) ?>" target="_blank" rel="noopener" class="floating-social-link" title="<?= e($s['label']) ?>" style="--social-hover:<?= $hoverBg ?>;">
    <i class="<?= e($s['icon']) ?>"></i>
  </a>
  <?php endforeach; ?>
</div>

<style>
.chat-widget {
  position: fixed;
  bottom: 90px;
  right: 20px;
  z-index: 1000;
}

html[dir="rtl"] .chat-widget {
  right: auto;
  left: 20px;
}

.chat-toggle {
  width: 60px;
  height: 60px;
  border-radius: 50%;
  background: linear-gradient(135deg, #25d366, #128c7e);
  border: none;
  color: white;
  font-size: 24px;
  cursor: pointer;
  box-shadow: 0 8px 24px rgba(37, 211, 102, 0.4);
  transition: all 0.3s ease;
  position: relative;
}

.chat-toggle:hover {
  transform: scale(1.1);
}

.chat-toggle-badge {
  position: absolute;
  top: -5px;
  right: -5px;
  background: #ef4444;
  color: white;
  font-size: 12px;
  padding: 4px 8px;
  border-radius: 999px;
  font-weight: 700;
}

html[dir="rtl"] .chat-toggle-badge {
  right: auto;
  left: -5px;
}

.chat-box {
  position: absolute;
  bottom: 70px;
  right: 0;
  width: 300px;
  background: white;
  border-radius: 16px;
  box-shadow: 0 12px 40px rgba(0, 0, 0, 0.2);
  overflow: hidden;
  display: none;
}

html[dir="rtl"] .chat-box {
  right: auto;
  left: 0;
}

.chat-box.open {
  display: block;
  animation: slideUp 0.3s ease;
}

@keyframes slideUp {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.chat-header {
  background: linear-gradient(135deg, #25d366, #128c7e);
  color: white;
  padding: 16px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.chat-title {
  font-weight: 700;
  display: flex;
  align-items: center;
  gap: 8px;
}

.chat-close {
  background: none;
  border: none;
  color: white;
  font-size: 18px;
  cursor: pointer;
  opacity: 0.8;
  transition: opacity 0.3s;
}

.chat-close:hover {
  opacity: 1;
}

.chat-body {
  padding: 16px;
  color: #333;
}

.chat-body p {
  margin-bottom: 16px;
  line-height: 1.5;
}

.chat-options {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.chat-option {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 12px 16px;
  background: #f5f5f5;
  border-radius: 10px;
  text-decoration: none;
  color: #333;
  font-weight: 500;
  transition: all 0.3s ease;
}

.chat-option:hover {
  background: #e8f5e9;
  color: #128c7e;
}

.chat-option i {
  color: #25d366;
}

@media (max-width: 576px) {
  .chat-box {
    width: calc(100vw - 40px);
    right: -10px;
  }
  
  html[dir="rtl"] .chat-box {
    right: auto;
    left: -10px;
  }
}
</style>

<script>
function toggleChat() {
  const chatBox = document.getElementById('chatBox');
  chatBox.classList.toggle('open');
  var toggleBtn = document.querySelector('.chat-toggle');
  if (toggleBtn) toggleBtn.setAttribute('aria-expanded', chatBox.classList.contains('open') ? 'true' : 'false');
  
  const badge = document.getElementById('chatBadge');
  if (chatBox.classList.contains('open')) {
    badge.style.display = 'none';
  }
}
</script>
<?php endif; ?>

<script>
// Global error handler to prevent console errors from breaking the page
window.onerror = function(msg, url, lineNo, columnNo, error) {
    if (msg && (msg.includes('iterable') || msg.includes('cross-origin') || msg.includes('Symbol'))) {
        return true;
    }
    return false;
};
</script>


<script defer src="<?= e(asset_url('assets/js/lite-bootstrap.js')) ?>"></script>
<script defer src="<?= e(asset_url('assets/js/mobile.js')) ?>"></script>
<script defer src="<?= e(asset_url('assets/js/site.js')) ?>"></script>
<script defer src="<?= e(asset_url('assets/js/analytics.js')) ?>"></script>
<?php if ($scriptName === 'index.php' || $scriptName === ''): ?>
<script defer src="<?= e(asset_url('assets/js/booking-wizard.js')) ?>"></script>
<?php endif; ?>

<?php if (setting('sawa_vip_enabled', '1') === '1'):
    $vipButtonText    = setting('vip_button_text', 'بطاقة سوى VIP — نقاط وولاء');
    $vipBadgeText     = setting('vip_badge_text', 'بطاقة سوى VIP • سقف الاستفادة من النقاط 3 أيام');
    $vipHeadline      = setting('vip_headline', 'سجّل واحصل على رقم اشتراكك في بطاقة سوى VIP');
    $vipDescription   = setting('vip_description', 'احصل على كوبونك أو فعّل بطاقة سوى VIP عبر sawarent.com. يُتم اختيار المستفيدين من قِبل الشركة بناءً على رصيد نقاط الولاء وتوفر الأسطول في البيرة (بجانب جوال). لا تتجاوز الاستفادة من النقاط قيمة 3 أيام كحد أقصى مهما بلغ الرصيد، ولا تُصرف النقاط نقداً. عند التمديد يعود السعر للتسعيرة العادية مع الدفع مقدماً. يشمل الإيجار التأمين والصيانة وفق شروط العقد.');
    $vipSubmitText    = setting('vip_submit_text', 'إصدار رقم اشتراك VIP');
    $vipResultTitle   = setting('vip_result_title', 'تم إصدار بطاقة سوى VIP الخاصة بك');
    $vipResultText    = setting('vip_result_text', 'رقم البطاقة صالح لمدة 7 أيام. الاستفادة تتم باختيار الشركة وفق رصيد نقاط الولاء والتوفر، وبحد أقصى 3 أيام خصم (بدون صرف نقدي). التمديد بالتسعيرة العادية ودفع مقدماً، والتأمين والصيانة مشمولان وفق العقد:');
    $vipWaNumber      = setting('vip_wa_number', '970597492182');
    $vipWaButtonText  = setting('vip_wa_button_text', 'تأكيد عبر واتساب الآن (+970 597 492 182)');
    $vipValidDays     = setting('vip_valid_days', '7');
    $vipDailyPrice    = setting('vip_daily_price', '79');
    $vipMonthlyTotal  = setting('vip_monthly_total', '2,370');
    $vipMaxDays       = setting('vip_max_days', '90');
    $vipPlansRaw      = setting('vip_plans', "باقة 30 يوماً (79 شيكل/يوم - 2,370 شيكل)|باقة 30 يوماً (79 شيكل/يوم — 2,370 شيكل)\nمن أسبوعين إلى 3 أسابيع (لتفعيل النقاط)|من أسبوعين إلى 3 أسابيع (لتفعيل النقاط)\nمدة حتى 90 يوماً كحد أقصى|مدة حتى 90 يوماً كحد أقصى\nإيجار يومي (يبدأ من 82 شيكل/يوم حسب الشروط)|إيجار يومي (يبدأ من 82 شيكل/يوم حسب الشروط)");
    $vipPlans = [];
    foreach (preg_split('/\r?\n/', $vipPlansRaw) as $line) {
        $line = trim($line);
        if ($line === '') { continue; }
        $parts = explode('|', $line, 2);
        $vipPlans[] = ['value' => trim($parts[0]), 'label' => trim($parts[1] ?? $parts[0])];
    }
    if (!$vipPlans) { $vipPlans[] = ['value'=>'باقة 30 يوماً','label'=>'باقة 30 يوماً']; }
    $vipWaDigits = preg_replace('/\D+/', '', $vipWaNumber);
    if ($vipWaDigits === '') { $vipWaDigits = '970597492182'; }
    $vipCfgJson = json_encode([
        'days'=>$vipValidDays,'daily'=>$vipDailyPrice,'monthly'=>$vipMonthlyTotal,
        'maxDays'=>$vipMaxDays,'wa'=>$vipWaDigits,
        'headline'=>$vipHeadline,'resultTitle'=>$vipResultTitle,'resultText'=>$vipResultText,
        'badge'=>$vipBadgeText,'waButton'=>$vipWaButtonText,
    ], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
?>
<style>
  @keyframes sawarentPulse {
    0% { transform: scale(1); opacity: 0.55; }
    70% { transform: scale(1.14); opacity: 0; }
    100% { transform: scale(1.14); opacity: 0; }
  }
  #sawarentVipBtn {
    position: fixed; bottom: 22px; left: 22px; z-index: 9999;
    background: linear-gradient(135deg, #0b2239 0%, #163e6c 100%);
    color: #ffffff; border: 2px solid #d4af37; border-radius: 50px;
    padding: 13px 22px; font-family: inherit; font-size: 15px; font-weight: 700;
    cursor: pointer; display: flex; align-items: center; gap: 9px;
    transition: transform 0.2s ease;
  }
  #sawarentVipBtn::after {
    content: ''; position: absolute; inset: -2px; border-radius: inherit;
    border: 2px solid rgba(212, 175, 55, 0.55); opacity: 0; pointer-events: none;
    animation: sawarentPulse 2.2s ease-out infinite;
  }
  #sawarentVipBtn:hover { transform: translateY(-3px); }
  @media (max-width: 600px) {
    #sawarentVipBtn { bottom: 16px; left: 16px; padding: 11px 16px; font-size: 13px; }
  }
</style>
<button id="sawarentVipBtn" onclick="openSawarentVipModal()">
  <span style="font-size: 18px;">🎁</span>
  <span><?= e($vipButtonText) ?></span>
</button>
<div id="sawarentVipModal" style="display:none;position:fixed;inset:0;background:rgba(11,34,57,0.72);z-index:10000;align-items:center;justify-content:center;padding:16px;direction:rtl;">
  <div style="background:#ffffff;max-width:455px;width:100%;border-radius:16px;padding:26px 24px;position:relative;box-shadow:0 20px 45px rgba(0,0,0,0.35);text-align:right;border-top:5px solid #d4af37;max-height:92vh;overflow-y:auto;">
    <button onclick="closeSawarentVipModal()" aria-label="<?= $lang === 'ar' ? 'إغلاق' : 'Close' ?>" style="position:absolute;top:12px;left:14px;background:#f3f4f6;border:none;width:44px;height:44px;border-radius:50%;font-size:20px;cursor:pointer;color:#333;">&times;</button>
    <div id="sawarentFormStep">
      <span style="display:inline-block;background:#fdf6e3;color:#8c6808;padding:4px 12px;border-radius:20px;font-size:12px;font-weight:bold;"><?= e($vipBadgeText) ?></span>
      <h3 style="margin:10px 0 8px;color:#0b2239;font-size:20px;line-height:1.4;"><?= e($vipHeadline) ?></h3>
      <p style="margin:0 0 14px;color:#4b5563;font-size:13.5px;line-height:1.65;"><?= nl2br(e($vipDescription)) ?></p>
      <form onsubmit="submitSawarentVip(event)">
        <label style="display:block;font-size:13px;font-weight:bold;margin-bottom:5px;color:#1f2937;">الاسم الكامل *</label>
        <input type="text" id="sawarentName" required placeholder="أدخل اسمك الكامل" style="width:100%;padding:10px 12px;margin-bottom:11px;border:1px solid #d1d5db;border-radius:8px;font-size:14px;box-sizing:border-box;">
        <label style="display:block;font-size:13px;font-weight:bold;margin-bottom:5px;color:#1f2937;">رقم الواتساب أو الهاتف أو البريد الإلكتروني *</label>
        <input type="text" id="sawarentContact" required placeholder="059xxxxxxx أو البريد الإلكتروني" style="width:100%;padding:10px 12px;margin-bottom:11px;border:1px solid #d1d5db;border-radius:8px;font-size:14px;box-sizing:border-box;">
        <label style="display:block;font-size:13px;font-weight:bold;margin-bottom:5px;color:#1f2937;">مدة الاستئجار المتوقعة (بحد أقصى <?= e($vipMaxDays) ?> يوماً)</label>
        <select id="sawarentDuration" style="width:100%;padding:10px 12px;margin-bottom:15px;border:1px solid #d1d5db;border-radius:8px;font-size:14px;box-sizing:border-box;background:#fff;">
          <?php foreach ($vipPlans as $p): ?><option value="<?= e($p['value']) ?>"><?= e($p['label']) ?></option><?php endforeach; ?>
        </select>
        <button type="submit" style="width:100%;background:linear-gradient(135deg,#d4af37 0%,#c19b26 100%);color:#0b2239;border:none;padding:12px;border-radius:8px;font-size:15.5px;font-weight:800;cursor:pointer;"><?= e($vipSubmitText) ?></button>
      </form>
    </div>
    <div id="sawarentResultStep" style="display:none;text-align:center;">
      <div style="font-size:38px;margin-bottom:6px;">✅</div>
      <h4 style="margin:0 0 6px;color:#0b2239;font-size:19px;"><?= e($vipResultTitle) ?></h4>
      <p style="margin:0 0 12px;color:#4b5563;font-size:13px;line-height:1.6;"><?= nl2br(e($vipResultText)) ?></p>
      <div style="background:#f8fafc;border:2px dashed #163e6c;border-radius:10px;padding:12px;margin-bottom:12px;display:flex;align-items:center;justify-content:space-between;gap:10px;">
        <span id="sawarentCodeBox" style="font-size:21px;font-weight:800;color:#0b2239;letter-spacing:1px;margin:0 auto;">SAWA-VIP-100</span>
        <button type="button" onclick="copySawarentCode()" id="sawarentCopyBtn" style="background:#0b2239;color:#fff;border:none;border-radius:6px;padding:7px 12px;font-size:12px;font-weight:bold;cursor:pointer;">نسخ</button>
      </div>
      <a id="sawarentWaLink" href="#" target="_blank" style="display:block;background:#25D366;color:#ffffff;text-decoration:none;padding:12px;border-radius:8px;font-weight:700;font-size:15px;margin-bottom:10px;"><?= e($vipWaButtonText) ?></a>
      <button onclick="closeSawarentVipModal()" style="background:none;border:none;color:#6b7280;font-size:13px;cursor:pointer;text-decoration:underline;">إغلاق</button>
    </div>
  </div>
</div>
<script>
  var sawaVipCfg = <?= $vipCfgJson ?>;
  function openSawarentVipModal(){document.getElementById('sawarentVipModal').style.display='flex';}
  function closeSawarentVipModal(){document.getElementById('sawarentVipModal').style.display='none';}
  function copySawarentCode(){const code=document.getElementById('sawarentCodeBox').innerText;navigator.clipboard.writeText(code);const btn=document.getElementById('sawarentCopyBtn');btn.innerText='تم النسخ ✓';setTimeout(()=>{btn.innerText='نسخ';},2000);}
  function submitSawarentVip(e){
    e.preventDefault();
    const name=document.getElementById('sawarentName').value.trim();
    const contact=document.getElementById('sawarentContact').value.trim();
    const duration=document.getElementById('sawarentDuration').value;
    const fd=new FormData();
    fd.append('name',name);
    fd.append('contact',contact);
    fd.append('plan',duration);
    fetch('api/vip_subscribe.php',{method:'POST',body:fd})
      .then(r=>r.json())
      .then(data=>{
        if(!data.ok){alert('تعذر إصدار الرقم، حاول مرة أخرى');return;}
        const vipId=data.code;
        document.getElementById('sawarentCodeBox').innerText=vipId;
        const msg=encodeURIComponent(
          'مرحباً شركة سوى لتأجير السيارات (SAWARENT)،\n'+
          'الاسم: '+name+'\n'+
          'وسيلة التواصل: '+contact+'\n'+
          'المدة المختارة: '+duration+'\n'+
          'رقم اشتراك VIP: '+vipId+'\n'+
          'أرغب بتفعيل بطاقة سوى VIP وفق شروط النظام: اختيار المستفيدين من قِبل الشركة حسب رصيد نقاط الولاء والتوفر، وحد أقصى للاستفادة من النقاط 3 أيام (بدون صرف نقدي)، والتمديد يعود للتسعيرة العادية مع دفع مقدماً، مع التأمين والصيانة وفق شروط العقد.'
        );
        document.getElementById('sawarentWaLink').href='https://wa.me/'+sawaVipCfg.wa+'?text='+msg;
        document.getElementById('sawarentFormStep').style.display='none';
        document.getElementById('sawarentResultStep').style.display='block';
      }).catch(()=>{alert('Network error');});
  }
</script>
<?php endif; ?>

</body>
