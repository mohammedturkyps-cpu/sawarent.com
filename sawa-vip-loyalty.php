<?php
require_once __DIR__ . '/includes/helpers.php';

$lang     = current_lang();
$isAr     = $lang === 'ar';
$dir      = $isAr ? 'rtl' : 'ltr';
$capDays  = (int) setting('loyalty_cap_days', '3');
if ($capDays < 1) { $capDays = 3; }
$waNumber = preg_replace('/\D+/', '', setting('vip_wa_number', '970597492182'));
if ($waNumber === '') { $waNumber = '970597492182'; }

function ensure_vip_loyalty_members_table(): void {
    static $done = false;
    if ($done) return;
    $done = true;
    try {
        db()->exec("CREATE TABLE IF NOT EXISTS vip_loyalty_members (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            id_number VARCHAR(64) NOT NULL,
            full_name VARCHAR(255) NOT NULL,
            loyalty_points INT NOT NULL DEFAULT 0,
            account_type VARCHAR(32) NOT NULL DEFAULT 'merchant',
            merchant_approved_at DATE NULL,
            last_weekly_update_at DATETIME NULL,
            is_active TINYINT(1) NOT NULL DEFAULT 1,
            notes TEXT NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY uniq_id_number (id_number),
            KEY idx_active (is_active),
            KEY idx_points (loyalty_points)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    } catch (Throwable $e) {
        error_log('ensure_vip_loyalty_members_table: ' . $e->getMessage());
    }
}

ensure_vip_loyalty_members_table();

$lookupId = trim((string)($_POST['customer_id_number'] ?? ''));
$lookupResult = null;
$lookupState = ''; // found_eligible | found_under_month | found_not_merchant | not_found | invalid
$lookupError = '';
$csrfOk = true;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postedToken = isset($_POST['csrf_token']) ? (string)$_POST['csrf_token'] : (isset($_POST['_csrf']) ? (string)$_POST['_csrf'] : '');
    if (!csrf_verify($postedToken)) {
        $csrfOk = false;
        $lookupError = $isAr ? 'انتهت صلاحية الجلسة، يرجى إعادة المحاولة.' : 'Session expired, please try again.';
    } elseif ($lookupId === '') {
        $lookupState = 'invalid';
        $lookupError = $isAr ? 'يرجى إدخال رقم الهوية المسجل.' : 'Please enter your registered ID number.';
    } else {
        try {
            $stmt = db()->prepare("SELECT id_number, full_name, loyalty_points, account_type, merchant_approved_at, last_weekly_update_at, is_active
                FROM vip_loyalty_members
                WHERE id_number = :id_number
                  AND is_active = 1
                  AND full_name IS NOT NULL
                  AND TRIM(full_name) != ''
                LIMIT 1");
            $stmt->execute([':id_number' => $lookupId]);
            $row = $stmt->fetch();
            if ($row) {
                $lookupResult = $row;
                $approvedAt = !empty($row['merchant_approved_at']) ? strtotime((string)$row['merchant_approved_at']) : false;
                $merchantDays = $approvedAt ? (int) floor((time() - $approvedAt) / 86400) : 0;
                $lookupResult['merchant_days'] = $merchantDays;
                $isMerchant = ((string)$row['account_type'] === 'merchant');
                if ($isMerchant && $merchantDays > 30) {
                    $lookupState = 'found_eligible';
                } elseif ($isMerchant) {
                    $lookupState = 'found_under_month';
                } else {
                    $lookupState = 'found_not_merchant';
                }
            } else {
                $lookupState = 'not_found';
            }
        } catch (Throwable $e) {
            error_log('vip lookup failed: ' . $e->getMessage());
            $lookupError = $isAr ? 'تعذر إتمام الاستعلام حالياً. يرجى المحاولة لاحقاً.' : 'Unable to complete the lookup right now. Please try again later.';
        }
    }
}

$totalMembers = 0;
$lastWeeklyUpdate = setting('loyalty_last_weekly_update', '');
try {
    $totalMembers = (int) db()->query("SELECT COUNT(*) FROM vip_loyalty_members WHERE is_active = 1 AND TRIM(full_name) != ''")->fetchColumn();
    if ($lastWeeklyUpdate === '') {
        $lastWeeklyUpdate = (string) (db()->query("SELECT MAX(last_weekly_update_at) FROM vip_loyalty_members WHERE is_active = 1")->fetchColumn() ?: '');
    }
} catch (Throwable $e) {
    $totalMembers = 0;
}
if ($lastWeeklyUpdate !== '') {
    $ts = strtotime($lastWeeklyUpdate);
    if ($ts) { $lastWeeklyUpdate = date('Y-m-d', $ts); }
}

function mask_id_number(string $id): string {
    $len = strlen($id);
    if ($len <= 4) return str_repeat('•', $len);
    return str_repeat('•', max(0, $len - 4)) . substr($id, -4);
}

$page_title = $isAr
    ? 'بطاقة ولاء عملاء سوا VIP | شركة سوى لتأجير السيارات'
    : 'Sawa VIP Loyalty Card | Sawa Rent Car';
$page_description = $isAr
    ? 'بطاقة VIP للمشتركين من شركة سوى لتأجير السيارات: استعلام عن الرصيد برقم الهوية، تحديث أسبوعي، شرط التاجر أكثر من شهر، وسقف استبدال ' . $capDays . ' أيام.'
    : 'Sawa Rent Car VIP subscriber card: check your balance by ID number, weekly updates, merchant eligibility over one month, and up to ' . $capDays . ' redemption days.';
$page_keywords = 'بطاقة VIP سوى, نقاط ولاء, رقم الهوية, Sawa VIP loyalty card, سوا لتأجير السيارات';
$canonical = abs_url('sawa-vip-loyalty.php');

include __DIR__ . '/partials/header.php';
?>
<style>
.loyalty-hero{position:relative;overflow:hidden;background:radial-gradient(1200px 500px at 10% -20%,rgba(212,175,55,.22),transparent 60%),linear-gradient(135deg,#0b2239 0%,#163e6c 55%,#0f2f52 100%);color:#fff;border-bottom:4px solid #d4af37;padding:72px 20px}
.loyalty-hero:after{content:"";position:absolute;inset:auto -120px -140px auto;width:320px;height:320px;border-radius:50%;background:rgba(212,175,55,.12);pointer-events:none}
.loyalty-hero .hero-inner{position:relative;z-index:1;max-width:1040px;margin:0 auto}
.loyalty-hero .badge{display:inline-flex;align-items:center;gap:8px;background:rgba(253,246,227,.96);color:#8c6808;font-weight:800;border-radius:999px;padding:7px 16px;font-size:13px;box-shadow:0 4px 14px rgba(0,0,0,.08)}
.loyalty-hero h1{font-size:clamp(1.9rem,4vw,2.8rem);font-weight:800;line-height:1.3;margin:18px 0 14px;letter-spacing:-.01em}
.loyalty-hero p{font-size:1.06rem;line-height:1.95;max-width:860px;color:#dbe7f3;margin:0}
.hero-actions{display:flex;flex-wrap:wrap;gap:12px;margin-top:24px}
.loyalty-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:13px 24px;border-radius:12px;font-weight:800;text-decoration:none;border:none;cursor:pointer;font-family:inherit;transition:transform .18s ease,box-shadow .18s ease,opacity .18s ease}
.loyalty-btn:hover{transform:translateY(-1px);opacity:.96;color:inherit}
.loyalty-btn.gold{background:linear-gradient(135deg,#e2c35b,#c79a1f);color:#0b2239;box-shadow:0 10px 24px rgba(212,175,55,.28)}
.loyalty-btn.wa{background:#25d366;color:#fff;box-shadow:0 10px 24px rgba(37,211,102,.22)}

.vip-wrap{max-width:1040px;margin:40px auto;padding:0 16px}
.vip-card{background:#fff;border:1px solid #e6edf5;border-radius:20px;box-shadow:0 14px 40px rgba(15,23,42,.06);padding:32px;color:#1e293b;margin-bottom:24px}
.vip-section-title{margin:0 0 10px;font-size:clamp(1.35rem,2.5vw,1.7rem);font-weight:800;color:#0f172a}
.vip-muted{color:#64748b;line-height:1.85;margin:0}

.vip-lookup{position:relative;background:linear-gradient(180deg,#fbfdff 0%,#f8fafc 100%);border:1px solid #dbe5ef;border-radius:16px;padding:24px;margin-bottom:24px}
.vip-lookup:before{content:"";position:absolute;inset:0 0 auto 0;height:3px;background:linear-gradient(90deg,#d4af37,#f0d77a);border-radius:16px 16px 0 0}
.lookup-head{display:flex;gap:14px;align-items:flex-start;margin-bottom:14px}
.lookup-icon{width:46px;height:46px;border-radius:14px;background:#fff7ed;color:#b45309;display:flex;align-items:center;justify-content:center;font-size:20px;flex:0 0 46px;border:1px solid #fed7aa}
.vip-lookup h3{margin:0 0 4px;font-size:1.25rem;color:#0f172a;font-weight:800}
.vip-lookup p{margin:0;color:#475569;line-height:1.8}
.lookup-row{display:flex;gap:12px;flex-wrap:wrap;margin-top:18px}
.lookup-input{flex:1;min-width:240px;padding:14px 16px;border:1px solid #cbd5e1;border-radius:12px;font-size:1rem;font-family:inherit;outline:none;background:#fff;transition:border-color .18s,box-shadow .18s}
.lookup-input:focus{border-color:#d97706;box-shadow:0 0 0 4px rgba(217,119,6,.12)}
.lookup-btn{padding:14px 22px;background:linear-gradient(135deg,#0f172a,#1e293b);color:#fff;border:none;border-radius:12px;font-weight:700;cursor:pointer;font-family:inherit;transition:transform .18s,box-shadow .18s}
.lookup-btn:hover{transform:translateY(-1px);box-shadow:0 10px 22px rgba(15,23,42,.18)}
.lookup-error{margin-top:14px;padding:12px 14px;border-radius:12px;background:#fef2f2;color:#991b1b;border:1px solid #fecaca}

.vip-result{border-radius:16px;padding:22px;margin-bottom:24px;border:1px solid #e2e8f0}
.vip-result.eligible{background:linear-gradient(180deg,#f3fff7,#ecfdf5);border-color:#bbf7d0}
.vip-result.pending{background:linear-gradient(180deg,#fffdf5,#fffbeb);border-color:#fde68a}
.vip-result.notfound{background:linear-gradient(180deg,#fbfdff,#f8fafc);border-color:#e2e8f0}
.vip-result .res-badge{display:inline-flex;align-items:center;gap:6px;padding:5px 13px;border-radius:999px;font-size:.82rem;font-weight:700;margin-bottom:12px}
.vip-result.eligible .res-badge{background:#dcfce7;color:#166534}
.vip-result.pending .res-badge{background:#fef3c7;color:#92400e}
.vip-result.notfound .res-badge{background:#e2e8f0;color:#334155}
.vip-result h4{margin:0 0 12px;font-size:1.3rem;color:#0f172a;font-weight:800}
.vip-meta{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;margin:14px 0}
.meta-box{background:rgba(255,255,255,.75);border:1px solid rgba(15,23,42,.06);border-radius:12px;padding:12px 14px;backdrop-filter:blur(2px)}
.meta-label{display:block;font-size:.8rem;color:#64748b;margin-bottom:4px}
.meta-value{font-weight:700;color:#0f172a;font-size:1rem}
.vip-note{margin:12px 0 0;color:#475569;line-height:1.85;font-size:.93rem}

.vip-summary{display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:14px}
.summary-box{background:linear-gradient(180deg,#fffdf7,#fffbeb);border:1px solid #fde68a;border-radius:14px;padding:16px;display:flex;gap:12px;align-items:center}
.summary-icon{width:42px;height:42px;border-radius:12px;background:#fff;color:#b45309;display:flex;align-items:center;justify-content:center;border:1px solid #fde68a;flex:0 0 42px}
.summary-text{display:flex;flex-direction:column;gap:2px;min-width:0}
.summary-label{font-size:.84rem;color:#78350f}
.summary-value{font-size:1.25rem;color:#0f172a;font-weight:800;line-height:1.3}

.terms-head{margin-bottom:22px}
.terms-head .vip-section-title{margin-bottom:8px}
.terms-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(290px,1fr));gap:16px}
.term-card{position:relative;background:#fbfdff;border:1px solid #e2e8f0;border-radius:16px;padding:20px;transition:transform .18s ease,box-shadow .18s ease,border-color .18s ease}
.term-card:hover{transform:translateY(-2px);box-shadow:0 12px 28px rgba(15,23,42,.06);border-color:#d6b25e}
.term-card h4{margin:0 0 12px;font-size:1.03rem;color:#0f172a;display:flex;gap:10px;align-items:center;font-weight:800}
.term-card h4 .ico{color:#92400e;width:34px;height:34px;border-radius:10px;background:#fff7ed;border:1px solid #fed7aa;display:inline-flex;align-items:center;justify-content:center;flex:0 0 34px}
.term-card ul{margin:0;padding-inline-start:18px;color:#475569;line-height:1.9;font-size:.94rem}
.term-card li+li{margin-top:7px}
.term-card p{margin:0;color:#475569;line-height:1.9;font-size:.94rem}

@media(max-width:640px){
  .loyalty-hero{padding:52px 16px}
  .vip-wrap{margin-top:28px}
  .vip-card{padding:20px;border-radius:16px}
  .lookup-btn,.lookup-input{width:100%}
  .hero-actions .loyalty-btn{width:100%}
}
</style>

<section class="loyalty-hero" dir="<?= $dir ?>">
  <div class="hero-inner">
    <span class="badge"><i class="fas fa-crown"></i> <?= $isAr ? 'شركة سوى لتأجير السيارات • بطاقة المشتركين VIP' : 'Sawa Rent Car • VIP Subscriber Card' ?></span>
    <h1><?= $isAr ? 'بطاقة ولاء المشتركين VIP' : 'Sawa VIP Subscriber Loyalty Card' ?></h1>
    <p>
      <?= $isAr
        ? 'تُصدر بطاقة VIP برقم هوية الزبون المسجل رسمياً في قاعدة بيانات شركة سوى لتأجير السيارات. يمكنك الاستعلام عن رصيدك وحالة أهليتك في أي وقت عبر رقم الهوية، بينما يتم تحديث برنامج الولاء والأرصدة بشكل أسبوعي منتظم وفق ضوابط تشغيلية واضحة.'
        : 'The VIP card is issued using the customer ID number officially registered in Sawa Rent Car records. You can check your balance and eligibility anytime using your ID number, while loyalty balances are updated on a regular weekly schedule under clear operational rules.' ?>
    </p>
    <div class="hero-actions">
      <a href="#vip-lookup" class="loyalty-btn gold"><i class="fas fa-id-card"></i> <?= $isAr ? 'استعلم عن رصيدك' : 'Check Your Balance' ?></a>
      <a href="https://wa.me/<?= e($waNumber) ?>" target="_blank" rel="noopener" class="loyalty-btn wa"><i class="fab fa-whatsapp"></i> <?= $isAr ? 'تواصل عبر واتساب' : 'Contact via WhatsApp' ?></a>
    </div>
  </div>
</section>

<div class="vip-wrap" dir="<?= $dir ?>">

  <section class="vip-card" id="vip-lookup" aria-labelledby="lookupTitle">
    <div class="vip-lookup">
      <div class="lookup-head">
        <div class="lookup-icon"><i class="fas fa-id-card"></i></div>
        <div>
          <h3 id="lookupTitle"><?= $isAr ? 'الاستعلام عن رصيد البطاقة وحالة الأهلية' : 'Check Card Balance & Eligibility' ?></h3>
          <p><?= $isAr ? 'أدخل رقم الهوية المسجل لدى الشركة. يتم عرض الاسم والرصيد فقط للبيانات المسجلة والمعتمدة رسمياً في النظام.' : 'Enter your registered ID number. Name and balance are displayed only for officially registered and verified records.' ?></p>
        </div>
      </div>
      <form method="post" action="sawa-vip-loyalty.php#vip-lookup" class="lookup-row" novalidate>
        <?= csrf_field() ?>
        <label for="customer_id_number" class="visually-hidden"><?= $isAr ? 'رقم الهوية' : 'ID Number' ?></label>
        <input type="text" id="customer_id_number" name="customer_id_number" class="lookup-input" inputmode="numeric" autocomplete="off"
               placeholder="<?= $isAr ? 'أدخل رقم الهوية المسجل' : 'Enter your registered ID number' ?>"
               value="<?= e($lookupId) ?>" required>
        <button type="submit" class="lookup-btn"><?= $isAr ? 'عرض الرصيد وحالة البطاقة' : 'View Balance & Status' ?></button>
      </form>
      <?php if ($lookupError !== ''): ?>
        <div class="lookup-error"><?= e($lookupError) ?></div>
      <?php endif; ?>
    </div>

    <?php if ($lookupState !== '' && $lookupError === ''): ?>
      <?php if ($lookupState === 'found_eligible'): ?>
        <div class="vip-result eligible" role="status">
          <span class="res-badge"><i class="fas fa-check-circle"></i> <?= $isAr ? 'تاجر معتمد ومؤهل' : 'Verified Eligible Merchant' ?></span>
          <h4><?= e((string)$lookupResult['full_name']) ?></h4>
          <div class="vip-meta">
            <div class="meta-box"><span class="meta-label"><?= $isAr ? 'رقم الهوية' : 'ID Number' ?></span><span class="meta-value"><?= e(mask_id_number((string)$lookupResult['id_number'])) ?></span></div>
            <div class="meta-box"><span class="meta-label"><?= $isAr ? 'رصيد النقاط' : 'Points Balance' ?></span><span class="meta-value"><?= number_format((int)$lookupResult['loyalty_points']) ?></span></div>
            <div class="meta-box"><span class="meta-label"><?= $isAr ? 'حالة الأهلية' : 'Eligibility' ?></span><span class="meta-value"><?= $isAr ? 'تاجر معتمد (أكثر من شهر)' : 'Approved merchant (over 1 month)' ?></span></div>
            <div class="meta-box"><span class="meta-label"><?= $isAr ? 'آخر تحديث أسبوعي' : 'Last Weekly Update' ?></span><span class="meta-value"><?= e(!empty($lookupResult['last_weekly_update_at']) ? date('Y-m-d', strtotime((string)$lookupResult['last_weekly_update_at'])) : ($isAr ? 'قيد التحديث' : 'Pending update')) ?></span></div>
          </div>
          <p class="vip-note"><?= $isAr ? 'السحب والانتفاع يخضعان للوضع التشغيلي وجدولة الأسطول واختيار الإدارة، بحد أقصى ' . $capDays . ' أيام للاستبدال، وأي تمديد بالسعر الأساسي لكل يوم إضافي مع الدفع المسبق.' : 'Redemption is subject to operational status, fleet scheduling, and management selection, capped at ' . $capDays . ' days per redemption. Any extension is billed at the standard daily rate with advance payment.' ?></p>
        </div>
      <?php elseif ($lookupState === 'found_under_month'): ?>
        <div class="vip-result pending" role="status">
          <span class="res-badge"><i class="fas fa-hourglass-half"></i> <?= $isAr ? 'تاجر مسجل - فترة الأهلية لم تكتمل' : 'Registered Merchant - Eligibility Period Incomplete' ?></span>
          <h4><?= e((string)$lookupResult['full_name']) ?></h4>
          <div class="vip-meta">
            <div class="meta-box"><span class="meta-label"><?= $isAr ? 'رقم الهوية' : 'ID Number' ?></span><span class="meta-value"><?= e(mask_id_number((string)$lookupResult['id_number'])) ?></span></div>
            <div class="meta-box"><span class="meta-label"><?= $isAr ? 'رصيد النقاط' : 'Points Balance' ?></span><span class="meta-value"><?= number_format((int)$lookupResult['loyalty_points']) ?></span></div>
            <div class="meta-box"><span class="meta-label"><?= $isAr ? 'مدة الاعتماد' : 'Approved Duration' ?></span><span class="meta-value"><?= (int)$lookupResult['merchant_days'] ?> <?= $isAr ? 'يوم' : 'day(s)' ?></span></div>
            <div class="meta-box"><span class="meta-label"><?= $isAr ? 'شرط التفعيل' : 'Activation Requirement' ?></span><span class="meta-value"><?= $isAr ? 'أكثر من 30 يوماً' : 'Over 30 days' ?></span></div>
          </div>
          <p class="vip-note"><?= $isAr ? 'تم العثور على السجل، لكن مزايا بطاقة VIP تُفعّل بعد استكمال مدة تزيد عن شهر واحد متواصل (أكثر من 30 يوماً) بصفة تاجر معتمد.' : 'Your record was found, but VIP benefits activate after completing more than one continuous month (over 30 days) as an approved merchant.' ?></p>
        </div>
      <?php elseif ($lookupState === 'found_not_merchant'): ?>
        <div class="vip-result pending" role="status">
          <span class="res-badge"><i class="fas fa-info-circle"></i> <?= $isAr ? 'سجل موجود - غير مؤهل كحساب تاجر' : 'Record Found - Not Eligible as Merchant' ?></span>
          <h4><?= e((string)$lookupResult['full_name']) ?></h4>
          <div class="vip-meta">
            <div class="meta-box"><span class="meta-label"><?= $isAr ? 'رقم الهوية' : 'ID Number' ?></span><span class="meta-value"><?= e(mask_id_number((string)$lookupResult['id_number'])) ?></span></div>
            <div class="meta-box"><span class="meta-label"><?= $isAr ? 'رصيد النقاط' : 'Points Balance' ?></span><span class="meta-value"><?= number_format((int)$lookupResult['loyalty_points']) ?></span></div>
          </div>
          <p class="vip-note"><?= $isAr ? 'بطاقة VIP للمشتركين مخصصة للحسابات المعتمدة بصفة تاجر وفق شروط الشركة. لمزيد من التفاصيل، يرجى التواصل مع الإدارة.' : 'The VIP subscriber card is intended for accounts approved as merchants under company terms. Please contact management for details.' ?></p>
        </div>
      <?php elseif ($lookupState === 'not_found'): ?>
        <div class="vip-result notfound" role="status">
          <span class="res-badge"><i class="fas fa-search"></i> <?= $isAr ? 'لم يتم العثور على سجل' : 'No Record Found' ?></span>
          <h4><?= $isAr ? 'لا يوجد سجل مطابق لرقم الهوية المدخل' : 'No matching record for the entered ID number' ?></h4>
          <p class="vip-note"><?= $isAr ? 'تأكد من إدخال رقم الهوية المسجل رسمياً لدى شركة سوى لتأجير السيارات. إذا كنت تعتقد أن هناك خطأ، تواصل مع الإدارة للتحقق من بياناتك.' : 'Make sure you entered the ID number officially registered with Sawa Rent Car. If you believe this is an error, contact management to verify your record.' ?></p>
        </div>
      <?php endif; ?>
    <?php endif; ?>

    <div class="vip-summary">
      <div class="summary-box">
        <div class="summary-icon"><i class="fas fa-users"></i></div>
        <div class="summary-text">
          <span class="summary-label"><?= $isAr ? 'المشتركون المسجلون' : 'Registered Members' ?></span>
          <strong class="summary-value"><?= number_format($totalMembers) ?></strong>
        </div>
      </div>
      <div class="summary-box">
        <div class="summary-icon"><i class="fas fa-calendar-check"></i></div>
        <div class="summary-text">
          <span class="summary-label"><?= $isAr ? 'الحد الأقصى للاستبدال' : 'Max Redemption' ?></span>
          <strong class="summary-value"><?= $isAr ? $capDays . ' أيام' : $capDays . ' Days' ?></strong>
        </div>
      </div>
      <div class="summary-box">
        <div class="summary-icon"><i class="fas fa-sync-alt"></i></div>
        <div class="summary-text">
          <span class="summary-label"><?= $isAr ? 'آخر تحديث أسبوعي' : 'Last Weekly Update' ?></span>
          <strong class="summary-value"><?= e($lastWeeklyUpdate !== '' ? $lastWeeklyUpdate : ($isAr ? 'يُحدّث أسبوعياً' : 'Weekly')) ?></strong>
        </div>
      </div>
    </div>
  </section>

  <section class="vip-card" aria-labelledby="termsTitle">
    <div class="terms-head">
      <h2 class="vip-section-title" id="termsTitle"><?= $isAr ? 'شروط وأحكام بطاقة VIP للمشتركين' : 'VIP Subscriber Card Terms & Conditions' ?></h2>
      <p class="vip-muted">
        <?= $isAr
          ? 'تُصدر بطاقة VIP برقم هوية الزبون المسجل رسمياً في قاعدة بيانات موقع sawarent.com، ويُعرض في سجل البطاقة الاسم المسجل في الموقع فقط دون أي أسماء وهمية. يتم تحديث برنامج الولاء والأرصدة بشكل أسبوعي منتظم.'
          : 'The VIP card is issued based on the customer ID number officially registered in the sawarent.com database. Only the officially registered name is displayed—no fictitious names. Loyalty balances and records are updated on a regular weekly basis.' ?>
      </p>
    </div>

    <div class="terms-grid">
      <div class="term-card">
        <h4><span class="ico"><i class="fas fa-id-badge"></i></span><?= $isAr ? '1. هوية البطاقة والأهلية' : '1. Card Identity & Eligibility' ?></h4>
        <ul>
          <li><?= $isAr ? '<strong>الاسم المسجل فقط:</strong> يُعتد حصراً بالاسم المعتمد والمسجل في قاعدة بيانات الموقع، ولا يتم اعتماد أي أسماء وهمية أو غير مطابقة.' : '<strong>Registered name only:</strong> Only the officially registered name in the website database is accepted; fictitious or mismatched names are not accepted.' ?></li>
          <li><?= $isAr ? '<strong>الربط برقم الهوية:</strong> ترتبط البطاقة برقم هوية الزبون المعتمد، ويُستخدم للتحقق والاستعلام عن الرصيد في أي وقت.' : '<strong>ID-linked:</strong> The card is linked to the customer\'s registered ID number, used for verification and balance inquiries at any time.' ?></li>
          <li><?= $isAr ? '<strong>شرط التاجر:</strong> يشترط أن يكون المشترك تاجراً معتمداً لمدة تزيد عن شهر واحد متواصل (أكثر من 30 يوماً) مع انتظام التعامل.' : '<strong>Merchant requirement:</strong> The subscriber must be an approved merchant for more than one continuous month (over 30 days) with regular activity.' ?></li>
          <li><?= $isAr ? '<strong>شخصية البطاقة:</strong> البطاقة مرتبطة بهوية التاجر المسجل ولا يجوز نقلها أو التنازل عنها.' : '<strong>Non-transferable:</strong> The card is tied to the registered merchant identity and cannot be transferred or assigned.' ?></li>
        </ul>
      </div>

      <div class="term-card">
        <h4><span class="ico"><i class="fas fa-sync-alt"></i></span><?= $isAr ? '2. التحديث الأسبوعي والاستعلام' : '2. Weekly Updates & Inquiry' ?></h4>
        <ul>
          <li><?= $isAr ? '<strong>تحديث أسبوعي:</strong> يتم تحديث برنامج الولاء وتدقيق الأرصدة والبيانات بشكل أسبوعي وفق جدول الإدارة المعتمدة.' : '<strong>Weekly updates:</strong> Loyalty balances and records are audited and updated weekly according to management schedule.' ?></li>
          <li><?= $isAr ? '<strong>استعلام في أي وقت:</strong> يمكن للمشترك معرفة رصيده وحالة أهليته في أي وقت عبر إدخال رقم الهوية المسجل.' : '<strong>Anytime inquiry:</strong> Subscribers can check balance and eligibility anytime by entering their registered ID number.' ?></li>
          <li><?= $isAr ? '<strong>الوضع التشغيلي:</strong> يرتبط السحب وتفعيل الاستفادة بجدولة الأسطول وحركة الحجوزات وتوفر المركبات.' : '<strong>Operational status:</strong> Redemption and activation depend on fleet scheduling, booking flow, and vehicle availability.' ?></li>
          <li><?= $isAr ? '<strong>اختيار الإدارة:</strong> تختار الإدارة المستفيدين بناءً على رصيد النقاط والالتزام التعاقدي، مع التنسيق المسبق والتأكيد.' : '<strong>Management selection:</strong> Management selects beneficiaries based on points balance and contractual compliance, with prior coordination and confirmation.' ?></li>
        </ul>
      </div>

      <div class="term-card">
        <h4><span class="ico"><i class="fas fa-calendar-check"></i></span><?= $isAr ? '3. سقف الاستبدال والتمديد' : '3. Redemption Cap & Extension' ?></h4>
        <ul>
          <li><?= $isAr ? '<strong>الحد الأقصى للاستبدال:</strong> ثلاثة (' . $capDays . ') أيام كحد أقصى في عملية الاستبدال المعتمدة وفق التوفر التشغيلي.' : '<strong>Maximum redemption:</strong> Up to ' . $capDays . ' days maximum per approved redemption, subject to operational availability.' ?></li>
          <li><?= $isAr ? '<strong>التمديد بالسعر الأساسي:</strong> أي تمديد بعد المدة المستبدلة يُحتسب بالسعر الأساسي المعتمد لكل يوم إضافي.' : '<strong>Standard-rate extension:</strong> Any extension after the redeemed period is billed at the approved standard daily rate.' ?></li>
          <li><?= $isAr ? '<strong>الدفع المسبق:</strong> يشترط الدفع المسبق قبل استمرار المركبة، ويخضع التمديد لتوفر الأسطول.' : '<strong>Advance payment:</strong> Advance payment is required before continuing the rental; extensions are subject to fleet availability.' ?></li>
        </ul>
      </div>

      <div class="term-card">
        <h4><span class="ico"><i class="fas fa-gift"></i></span><?= $isAr ? '4. مزايا تشجيعية للمشتركين' : '4. Member Incentive Benefits' ?></h4>
        <ul>
          <li><?= $isAr ? '<strong>أولوية الاختيار:</strong> أولوية اختيار اللون أو المركبة الجاهزة من سيارات Kia Cerato المتوفرة عند التنسيق المسبق.' : '<strong>Priority choice:</strong> Priority to choose preferred color or ready Kia Cerato vehicle when coordinating in advance.' ?></li>
          <li><?= $isAr ? '<strong>سائق إضافي مجاناً:</strong> إمكانية إضافة سائق ثانٍ معتمد على العقد مجاناً وفق شروط الرخصة والعمر والأنظمة.' : '<strong>Free additional driver:</strong> Add a second approved driver to the contract free of charge, subject to license, age, and policy requirements.' ?></li>
          <li><?= $isAr ? '<strong>سرعة الإجراءات:</strong> تجهيز العقد مسبقاً لتسريع استلام وتسليم المركبة للمشترك المعتمد.' : '<strong>Faster processing:</strong> Pre-prepared contracts to speed up vehicle pickup and return for approved subscribers.' ?></li>
          <li><?= $isAr ? '<strong>نقاط مضاعفة:</strong> إمكانية الحصول على نقاط إضافية أو مضاعفة في فترات تحددها الإدارة حسب حركة الأسطول.' : '<strong>Bonus points:</strong> Opportunity to earn extra or multiplied points during periods determined by management based on fleet activity.' ?></li>
        </ul>
      </div>

      <div class="term-card">
        <h4><span class="ico"><i class="fas fa-shield-alt"></i></span><?= $isAr ? '5. الإيقاف والإلغاء' : '5. Suspension & Cancellation' ?></h4>
        <ul>
          <li><?= $isAr ? 'يحق لإدارة شركة سوى لتأجير السيارات إيقاف البطاقة أو إلغاء نقاطها في حال مخالفة شروط الأهلية أو تقديم بيانات غير صحيحة.' : 'Sawa Rent Car management may suspend the card or cancel points in case of eligibility violations or incorrect data.' ?></li>
          <li><?= $isAr ? 'يحق للإدارة إيقاف الاستفادة عند وجود ذمم أو ملاحظات تشغيلية مؤثرة.' : 'Management may suspend benefits when there are outstanding dues or impactful operational notes.' ?></li>
          <li><?= $isAr ? 'يحق للإدارة تحديث بنود النظام بما يخدم استقرار التشغيل والعدالة بين المشتركين.' : 'Management may update program terms to support operational stability and fairness among subscribers.' ?></li>
        </ul>
      </div>
    </div>
  </section>

</div>

<?php include __DIR__ . '/partials/footer.php'; ?>
