<?php
require_once __DIR__ . '/includes/auth.php';
require_roles(['superadmin', 'admin']);

$notice = '';
$noticeType = 'success';

function ensure_vip_loyalty_members_table_admin(): void {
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
        error_log('ensure_vip_loyalty_members_table_admin: ' . $e->getMessage());
    }
}
ensure_vip_loyalty_members_table_admin();

function vip_import_normalize_header(string $h): string {
    $h = trim(mb_strtolower($h, 'UTF-8'));
    $h = str_replace(['ـ',"\xEF\xBB\xBF"], '', $h);
    $h = preg_replace('/\s+/u', ' ', $h);
    $map = [
        'رقم الهوية'=>'id_number','id number'=>'id_number','id_number'=>'id_number','idnumber'=>'id_number','id'=>'id_number','هوية'=>'id_number',
        'الاسم'=>'full_name','الاسم المسجل'=>'full_name','الاسم الكامل'=>'full_name','full name'=>'full_name','full_name'=>'full_name','name'=>'full_name','customer name'=>'full_name',
        'رصيد النقاط'=>'loyalty_points','النقاط'=>'loyalty_points','points'=>'loyalty_points','loyalty_points'=>'loyalty_points','balance'=>'loyalty_points','points balance'=>'loyalty_points',
        'نوع الحساب'=>'account_type','account type'=>'account_type','account_type'=>'account_type','type'=>'account_type',
        'تاريخ اعتماد التاجر'=>'merchant_approved_at','merchant approved at'=>'merchant_approved_at','merchant_approved_at'=>'merchant_approved_at','approved at'=>'merchant_approved_at',
        'آخر تحديث أسبوعي'=>'last_weekly_update_at','اخر تحديث اسبوعي'=>'last_weekly_update_at','last weekly update'=>'last_weekly_update_at','last_weekly_update_at'=>'last_weekly_update_at','weekly update'=>'last_weekly_update_at',
        'نشط'=>'is_active','الحالة'=>'is_active','is active'=>'is_active','is_active'=>'is_active','active'=>'is_active','status'=>'is_active',
        'ملاحظات'=>'notes','notes'=>'notes','note'=>'notes',
    ];
    return $map[$h] ?? $h;
}
function vip_import_parse_bool($v): int {
    $s = mb_strtolower(trim((string)$v), 'UTF-8');
    if ($s === '' ) return 1;
    return in_array($s, ['1','yes','y','true','active','نشط','مفعل','معتمد','مؤهل','eligible'], true) ? 1 : 0;
}
function vip_import_parse_date($v): ?string {
    $s = trim((string)$v);
    if ($s === '') return null;
    if (is_numeric($s) && (float)$s > 25569) { // excel serial
        $ts = ((float)$s - 25569) * 86400;
        return gmdate('Y-m-d', (int)$ts);
    }
    $ts = strtotime(str_replace('/', '-', $s));
    return $ts ? date('Y-m-d', $ts) : null;
}
function vip_import_parse_datetime($v): ?string {
    $s = trim((string)$v);
    if ($s === '') return null;
    if (is_numeric($s) && (float)$s > 25569) {
        $ts = ((float)$s - 25569) * 86400;
        return gmdate('Y-m-d H:i:s', (int)$ts);
    }
    $ts = strtotime(str_replace('/', '-', $s));
    return $ts ? date('Y-m-d H:i:s', $ts) : null;
}
function vip_import_read_csv(string $path): array {
    $rows = [];
    $fh = fopen($path, 'r');
    if (!$fh) return $rows;
    $first = fgets($fh);
    if ($first === false) { fclose($fh); return $rows; }
    $first = preg_replace('/^\xEF\xBB\xBF/', '', $first);
    $delim = (substr_count($first, ';') > substr_count($first, ',')) ? ';' : ',';
    $headers = str_getcsv(trim($first), $delim);
    while (($data = fgetcsv($fh, 0, $delim)) !== false) {
        if (count(array_filter($data, fn($x)=>trim((string)$x)!=='')) === 0) continue;
        $row = [];
        foreach ($headers as $i => $h) { $row[vip_import_normalize_header((string)$h)] = isset($data[$i]) ? trim((string)$data[$i]) : ''; }
        $rows[] = $row;
    }
    fclose($fh);
    return $rows;
}
function vip_import_read_xlsx(string $path): array {
    if (!class_exists('ZipArchive')) throw new RuntimeException('ZipArchive غير متوفر على الخادم.');
    $zip = new ZipArchive();
    if ($zip->open($path) !== true) throw new RuntimeException('تعذر فتح ملف Excel.');
    $shared = [];
    $ssXml = $zip->getFromName('xl/sharedStrings.xml');
    if ($ssXml) {
        $sx = @simplexml_load_string($ssXml);
        if ($sx) foreach ($sx->si as $si) {
            if (isset($si->t)) { $shared[] = (string)$si->t; continue; }
            $txt = '';
            foreach ($si->r as $r) { $txt .= (string)$r->t; }
            $shared[] = $txt;
        }
    }
    $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
    if (!$sheetXml) {
        for ($i=0;$i<$zip->numFiles;$i++){ $n=$zip->getNameIndex($i); if (strpos($n,'xl/worksheets/sheet')===0){ $sheetXml=$zip->getFromName($n); break; } }
    }
    $zip->close();
    if (!$sheetXml) throw new RuntimeException('لم يتم العثور على ورقة بيانات في ملف Excel.');
    $sx = @simplexml_load_string($sheetXml);
    if (!$sx) throw new RuntimeException('تعذر قراءة ملف Excel.');
    $sheetRows = [];
    foreach ($sx->sheetData->row as $row) {
        $cells = [];
        foreach ($row->c as $c) {
            $ref = (string)$c['r'];
            $col = preg_replace('/\d+/', '', $ref);
            $idx = 0; for ($k=0,$len=strlen($col);$k<$len;$k++){ $idx = $idx*26 + (ord($col[$k])-64); } $idx--;
            $type = (string)$c['t'];
            $v = isset($c->v) ? (string)$c->v : '';
            if ($type === 's') $v = $shared[(int)$v] ?? '';
            elseif ($type === 'inlineStr') $v = (string)$c->is->t;
            $cells[$idx] = trim($v);
        }
        if ($cells) { ksort($cells); $sheetRows[] = $cells; }
    }
    if (!$sheetRows) return [];
    $headers = array_map(fn($h)=>vip_import_normalize_header((string)$h), array_values($sheetRows[0]));
    $out = [];
    for ($i=1;$i<count($sheetRows);$i++) {
        $vals = array_values($sheetRows[$i]);
        if (count(array_filter($vals, fn($x)=>trim((string)$x)!=='')) === 0) continue;
        $row = [];
        foreach ($headers as $j=>$h) { $row[$h] = isset($vals[$j]) ? trim((string)$vals[$j]) : ''; }
        $out[] = $row;
    }
    return $out;
}
function vip_import_read_pdf(string $path): array {
    $cmd = null;
    foreach (['pdftotext','/usr/bin/pdftotext','/usr/local/bin/pdftotext'] as $c) {
        @exec(($c === 'pdftotext' ? 'command -v pdftotext 2>/dev/null' : 'ls ' . escapeshellarg($c) . ' 2>/dev/null'), $o, $rc);
        if (!empty($o)) { $cmd = 'pdftotext'; break; }
    }
    $tmp = tempnam(sys_get_temp_dir(), 'vip_');
    $txtFile = $tmp . '.txt';
    $ok = false;
    @exec('pdftotext -layout ' . escapeshellarg($path) . ' ' . escapeshellarg($txtFile) . ' 2>&1', $out, $rc);
    if (is_file($txtFile)) { $ok = true; }
    $rows = [];
    if ($ok) {
        $content = file_get_contents($txtFile) ?: '';
        @unlink($txtFile); @unlink($tmp);
        $lines = preg_split('/\r\n|\r|\n/', $content);
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || stripos($line, 'id') === 0 && stripos($line, 'name') !== false) continue;
            $parts = preg_split('/\s{2,}|\t|;/', $line);
            if (count($parts) >= 2) {
                $rows[] = ['id_number'=>trim($parts[0]), 'full_name'=>trim($parts[1]), 'loyalty_points'=>trim($parts[2] ?? '0')];
            }
        }
    } else {
        @unlink($tmp); @unlink($txtFile);
        throw new RuntimeException('استيراد PDF غير مدعوم على هذا الخادم حالياً. يرجى استخدام ملف Excel (XLSX) أو CSV.');
    }
    return $rows;
}

/* ───────────────────────── Campaign settings (editable) ───────────────────────── */
$campaignDefaults = [
    'sawa_vip_enabled'   => '1',
    'vip_button_text'    => 'بطاقة سوى VIP — نقاط وولاء',
    'vip_badge_text'     => 'بطاقة سوى VIP • سقف الاستفادة من النقاط 3 أيام',
    'vip_headline'       => 'سجّل واحصل على رقم اشتراكك في بطاقة سوى VIP',
    'vip_description'    => 'احصل على كوبونك أو فعّل بطاقة سوى VIP عبر sawarent.com. يُتم اختيار المستفيدين من قِبل الشركة بناءً على رصيد نقاط الولاء وتوفر الأسطول في البيرة (بجانب جوال). لا تتجاوز الاستفادة من النقاط قيمة 3 أيام كحد أقصى مهما بلغ الرصيد، ولا تُصرف النقاط نقداً. عند التمديد يعود السعر للتسعيرة العادية مع الدفع مقدماً. يشمل الإيجار التأمين والصيانة وفق شروط العقد.',
    'vip_submit_text'    => 'إصدار رقم اشتراك VIP',
    'vip_result_title'   => 'تم إصدار بطاقة سوى VIP الخاصة بك',
    'vip_result_text'    => 'رقم البطاقة صالح لمدة 7 أيام. الاستفادة تتم باختيار الشركة وفق رصيد نقاط الولاء والتوفر، وبحد أقصى 3 أيام خصم (بدون صرف نقدي). التمديد بالتسعيرة العادية ودفع مقدماً، والتأمين والصيانة مشمولان وفق العقد:',
    'vip_wa_number'      => '970597492182',
    'vip_wa_button_text' => 'تأكيد عبر واتساب الآن (+970 597 492 182)',
    'vip_valid_days'     => '7',
    'vip_daily_price'    => '79',
    'vip_monthly_total'  => '2,370',
    'vip_max_days'       => '90',
    'vip_plans'          => "باقة 30 يوماً (79 شيكل/يوم - 2,370 شيكل)|باقة 30 يوماً (79 شيكل/يوم — 2,370 شيكل)\nمن أسبوعين إلى 3 أسابيع|من أسبوعين إلى 3 أسابيع\nمدة حتى 90 يوماً كحد أقصى|مدة حتى 90 يوماً كحد أقصى\nإيجار يومي (يبدأ من 82 شيكل/يوم حسب الشروط)|إيجار يومي (يبدأ من 82 شيكل/يوم حسب الشروط)",
    'loyalty_cap_days'   => '3',
    'loyalty_last_weekly_update' => '',
];
$cfg = [];
foreach ($campaignDefaults as $k => $d) {
    $cfg[$k] = setting($k, $d);
}

/* ───────────────────────── Actions ───────────────────────── */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string)($_POST['action'] ?? '');
    try {
        if ($action === 'save_settings') {
            $stmt = db()->prepare('INSERT INTO settings (k,v) VALUES (:k,:v) ON DUPLICATE KEY UPDATE v=VALUES(v)');
            $stmt->bindValue(':k', '', PDO::PARAM_STR);
            $stmt->bindValue(':v', '', PDO::PARAM_STR);
            foreach ($campaignDefaults as $k => $d) {
                if ($k === 'sawa_vip_enabled') {
                    $val = isset($_POST['sawa_vip_enabled']) ? '1' : '0';
                } else {
                    $val = trim((string)($_POST[$k] ?? $d));
                    if ($val === '') { $val = $d; }
                }
                $stmt->bindValue(':k', $k);
                $stmt->bindValue(':v', $val);
                $stmt->execute();
            }
            $notice = 'تم حفظ إعدادات الحملة بنجاح.';
        } elseif ($action === 'create' || $action === 'save') {
            $id     = (int)($_POST['id'] ?? 0);
            $name   = trim((string)($_POST['name'] ?? ''));
            $contact= trim((string)($_POST['contact'] ?? ''));
            $plan   = trim((string)($_POST['plan'] ?? ''));
            $code   = trim((string)($_POST['code'] ?? ''));
            $status = (string)($_POST['status'] ?? 'new');
            $notes  = trim((string)($_POST['notes'] ?? ''));
            $expiry = trim((string)($_POST['expires_at'] ?? ''));
            if (!in_array($status, ['new','contacted','confirmed','expired','cancelled'], true)) { $status = 'new'; }
            if ($name === '' || $contact === '') { throw new RuntimeException('الاسم ووسيلة التواصل مطلوبان'); }
            if ($code === '') { $code = 'SAWA-VIP-' . (100 + random_int(0, 899)); }
            $expires = $expiry !== '' ? $expiry : date('Y-m-d H:i:s', time() + ((int)$cfg['vip_valid_days'] * 86400));
            if ($action === 'create') {
                $st = db()->prepare('INSERT INTO vip_subscriptions (code,name,contact,plan,status,notes,created_at,updated_at,expires_at) VALUES (:c,:n,:ct,:p,:s,:no,NOW(),NOW(),:e)');
                $st->execute([':c'=>$code,':n'=>$name,':ct'=>$contact,':p'=>$plan,':s'=>$status,':no'=>$notes,':e'=>$expires]);
                $notice = 'تمت إضافة الاشتراك بنجاح.';
            } else {
                $st = db()->prepare('UPDATE vip_subscriptions SET code=:c,name=:n,contact=:ct,plan=:p,status=:s,notes=:no,expires_at=:e,updated_at=NOW() WHERE id=:id');
                $st->execute([':c'=>$code,':n'=>$name,':ct'=>$contact,':p'=>$plan,':s'=>$status,':no'=>$notes,':e'=>$expires,':id'=>$id]);
                $notice = 'تم حفظ التعديلات بنجاح.';
            }
        } elseif ($action === 'status') {
            $id = (int)($_POST['id'] ?? 0);
            $status = (string)($_POST['status'] ?? 'new');
            if (!in_array($status, ['new','contacted','confirmed','expired','cancelled'], true)) { $status = 'new'; }
            db()->prepare('UPDATE vip_subscriptions SET status=:s,updated_at=NOW() WHERE id=:id')->execute([':s'=>$status,':id'=>$id]);
            $notice = 'تم تحديث الحالة.';
        } elseif ($action === 'delete') {
            $id = (int)($_POST['id'] ?? 0);
            db()->prepare('DELETE FROM vip_subscriptions WHERE id=:id')->execute([':id'=>$id]);
            $notice = 'تم حذف الاشتراك.';
        } elseif ($action === 'member_create' || $action === 'member_save') {
            $id = (int)($_POST['id'] ?? 0);
            $idNumber = trim((string)($_POST['id_number'] ?? ''));
            $fullName = trim((string)($_POST['full_name'] ?? ''));
            $points = (int)($_POST['loyalty_points'] ?? 0);
            $accountType = trim((string)($_POST['account_type'] ?? 'merchant'));
            if (!in_array($accountType, ['merchant','individual'], true)) { $accountType = 'merchant'; }
            $merchantApprovedAt = trim((string)($_POST['merchant_approved_at'] ?? ''));
            $lastWeeklyUpdateAt = trim((string)($_POST['last_weekly_update_at'] ?? ''));
            $isActive = isset($_POST['is_active']) ? 1 : 0;
            $notes = trim((string)($_POST['notes'] ?? ''));
            if ($idNumber === '' || $fullName === '') { throw new RuntimeException('رقم الهوية والاسم المسجل مطلوبان.'); }
            $merchantApprovedAt = $merchantApprovedAt !== '' ? $merchantApprovedAt : null;
            $lastWeeklyUpdateAt = $lastWeeklyUpdateAt !== '' ? str_replace('T', ' ', $lastWeeklyUpdateAt) : null;
            if ($action === 'member_create') {
                $st = db()->prepare('INSERT INTO vip_loyalty_members (id_number,full_name,loyalty_points,account_type,merchant_approved_at,last_weekly_update_at,is_active,notes,created_at,updated_at) VALUES (:idn,:fn,:pts,:at,:maa,:lwu,:act,:no,NOW(),NOW())');
                $st->execute([':idn'=>$idNumber,':fn'=>$fullName,':pts'=>$points,':at'=>$accountType,':maa'=>$merchantApprovedAt,':lwu'=>$lastWeeklyUpdateAt,':act'=>$isActive,':no'=>$notes]);
                $notice = 'تمت إضافة عضو الولاء بنجاح.';
            } else {
                $st = db()->prepare('UPDATE vip_loyalty_members SET id_number=:idn,full_name=:fn,loyalty_points=:pts,account_type=:at,merchant_approved_at=:maa,last_weekly_update_at=:lwu,is_active=:act,notes=:no,updated_at=NOW() WHERE id=:id');
                $st->execute([':idn'=>$idNumber,':fn'=>$fullName,':pts'=>$points,':at'=>$accountType,':maa'=>$merchantApprovedAt,':lwu'=>$lastWeeklyUpdateAt,':act'=>$isActive,':no'=>$notes,':id'=>$id]);
                $notice = 'تم حفظ بيانات عضو الولاء بنجاح.';
            }
            $tab = 'members';
        } elseif ($action === 'member_delete') {
            $id = (int)($_POST['id'] ?? 0);
            db()->prepare('DELETE FROM vip_loyalty_members WHERE id=:id')->execute([':id'=>$id]);
            $notice = 'تم حذف عضو الولاء.';
            $tab = 'members';
        } elseif ($action === 'member_template') {
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="vip-loyalty-members-template.csv"');
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['id_number','full_name','loyalty_points','account_type','merchant_approved_at','last_weekly_update_at','is_active','notes']);
            fputcsv($out, ['401234567','اسم العميل المسجل','1200','merchant','2025-01-01','2026-03-01 10:00:00','1','ملاحظة اختيارية']);
            fclose($out);
            exit;
        } elseif ($action === 'member_import') {
            if (!isset($_FILES['member_file']) || !is_uploaded_file($_FILES['member_file']['tmp_name'])) {
                throw new RuntimeException('يرجى اختيار ملف للاستيراد.');
            }
            $file = $_FILES['member_file'];
            $ext = strtolower(pathinfo((string)$file['name'], PATHINFO_EXTENSION));
            $tmpPath = (string)$file['tmp_name'];
            if ($ext === 'csv') $rowsIn = vip_import_read_csv($tmpPath);
            elseif ($ext === 'xlsx') $rowsIn = vip_import_read_xlsx($tmpPath);
            elseif ($ext === 'pdf') $rowsIn = vip_import_read_pdf($tmpPath);
            else throw new RuntimeException('صيغة الملف غير مدعومة. الصيغ المدعومة: CSV, XLSX, PDF.');

            $imported = 0; $updated = 0; $skipped = 0;
            $stmtIns = db()->prepare('INSERT INTO vip_loyalty_members (id_number,full_name,loyalty_points,account_type,merchant_approved_at,last_weekly_update_at,is_active,notes,created_at,updated_at)
                VALUES (:idn,:fn,:pts,:at,:maa,:lwu,:act,:no,NOW(),NOW())
                ON DUPLICATE KEY UPDATE full_name=VALUES(full_name), loyalty_points=VALUES(loyalty_points), account_type=VALUES(account_type), merchant_approved_at=VALUES(merchant_approved_at), last_weekly_update_at=VALUES(last_weekly_update_at), is_active=VALUES(is_active), notes=VALUES(notes), updated_at=NOW()');
            $stmtExists = db()->prepare('SELECT id FROM vip_loyalty_members WHERE id_number=:idn LIMIT 1');
            foreach ($rowsIn as $r) {
                $idn = trim((string)($r['id_number'] ?? $r['id'] ?? ''));
                $fn = trim((string)($r['full_name'] ?? $r['name'] ?? ''));
                if ($idn === '' || $fn === '') { $skipped++; continue; }
                $pts = (int)preg_replace('/[^\d\-]/', '', (string)($r['loyalty_points'] ?? $r['points'] ?? '0'));
                $at = trim((string)($r['account_type'] ?? 'merchant'));
                $at = in_array($at, ['merchant','individual','تاجر','فرد'], true) ? ($at === 'فرد' ? 'individual' : ($at === 'تاجر' ? 'merchant' : $at)) : 'merchant';
                $maa = vip_import_parse_date($r['merchant_approved_at'] ?? '');
                $lwu = vip_import_parse_datetime($r['last_weekly_update_at'] ?? '');
                $act = vip_import_parse_bool($r['is_active'] ?? $r['status'] ?? '1');
                $notes = trim((string)($r['notes'] ?? ''));
                $stmtExists->execute([':idn'=>$idn]);
                $existed = (bool)$stmtExists->fetchColumn();
                $stmtIns->execute([':idn'=>$idn,':fn'=>$fn,':pts'=>$pts,':at'=>$at,':maa'=>$maa,':lwu'=>$lwu,':act'=>$act,':no'=>$notes]);
                if ($existed) $updated++; else $imported++;
            }
            $notice = 'تم استيراد ملف الأعضاء: إضافة ' . $imported . '، تحديث ' . $updated . '، تخطي ' . $skipped . '.';
            $tab = 'members';
        } elseif ($action === 'export') {
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="vip-subscriptions-' . date('Y-m-d') . '.csv"');
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['ID','Code','Name','Contact','Plan','Status','Notes','Created','Expires']);
            foreach (db()->query('SELECT * FROM vip_subscriptions ORDER BY created_at DESC')->fetchAll() as $r) {
                fputcsv($out, [$r['id'],$r['code'],$r['name'],$r['contact'],$r['plan'],$r['status'],$r['notes'],$r['created_at'],$r['expires_at']]);
            }
            fclose($out);
            exit;
        }
    } catch (Throwable $e) {
        $notice = 'تعذر إتمام العملية: ' . $e->getMessage();
        $noticeType = 'danger';
    }
    $redirectTab = isset($tab) ? $tab : (string)($_POST['tab'] ?? 'list');
    header('Location: vip_subscriptions.php?msg=' . urlencode($notice) . '&type=' . $noticeType . '&tab=' . urlencode($redirectTab));
    exit;
}

/* ───────────────────────── Stats (calculated live) ───────────────────────── */
$stats = ['total'=>0,'new'=>0,'contacted'=>0,'confirmed'=>0,'expired'=>0,'cancelled'=>0,'week'=>0,'month'=>0];
try {
    foreach (db()->query('SELECT status, COUNT(*) c FROM vip_subscriptions GROUP BY status')->fetchAll() as $r) {
        $s = (string)$r['status'];
        if (isset($stats[$s])) { $stats[$s] = (int)$r['c']; }
    }
    $stats['total'] = array_sum(array_intersect_key($stats, array_flip(['new','contacted','confirmed','expired','cancelled'])));
    $stats['week']  = (int)db()->query("SELECT COUNT(*) FROM vip_subscriptions WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)")->fetchColumn();
    $stats['month'] = (int)db()->query("SELECT COUNT(*) FROM vip_subscriptions WHERE created_at >= DATE_FORMAT(NOW(), '%Y-%m-01')")->fetchColumn();
} catch (Throwable $e) {}

/* ───────────────────────── Filters & rows ───────────────────────── */
$q      = trim((string)($_GET['q'] ?? ''));
$filter = (string)($_GET['status'] ?? 'all');
if (!in_array($filter, ['all','new','contacted','confirmed','expired','cancelled'], true)) { $filter = 'all'; }
$where = [];
$params = [];
if ($q !== '') {
    $where[] = '(name LIKE :q OR contact LIKE :q OR code LIKE :q OR plan LIKE :q)';
    $params[':q'] = '%' . $q . '%';
}
if ($filter !== 'all') { $where[] = 'status = :st'; $params[':st'] = $filter; }
$sql = 'SELECT * FROM vip_subscriptions' . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY created_at DESC, id DESC';
try {
    $st = db()->prepare($sql);
    $st->execute($params);
    $rows = $st->fetchAll();
} catch (Throwable $e) { $rows = []; }

$statusLabels = [
    'new'       => 'جديد',
    'contacted' => 'تم التواصل',
    'confirmed' => 'مؤكد',
    'expired'   => 'منتهي',
    'cancelled' => 'ملغي',
];
$statusColors = [
    'new'       => 'primary',
    'contacted' => 'info',
    'confirmed' => 'success',
    'expired'   => 'secondary',
    'cancelled' => 'danger',
];
$msg = isset($_GET['msg']) ? (string)$_GET['msg'] : '';
$msgType = (string)($_GET['type'] ?? 'success');
$tab = (string)($_GET['tab'] ?? 'list');
if (!in_array($tab, ['list','settings','members'], true)) { $tab = 'list'; }

$memberRows = [];
$memberQ = trim((string)($_GET['mq'] ?? ''));
try {
    if ($memberQ !== '') {
        $mst = db()->prepare('SELECT * FROM vip_loyalty_members WHERE (full_name LIKE :q OR id_number LIKE :q OR notes LIKE :q) ORDER BY updated_at DESC, id DESC');
        $mst->execute([':q' => '%' . $memberQ . '%']);
        $memberRows = $mst->fetchAll();
    } else {
        $memberRows = db()->query('SELECT * FROM vip_loyalty_members ORDER BY updated_at DESC, id DESC')->fetchAll();
    }
} catch (Throwable $e) { $memberRows = []; }

$waDigits = preg_replace('/\D+/', '', $cfg['vip_wa_number']);
if ($waDigits === '') { $waDigits = '970597492182'; }

include __DIR__ . '/partials/header.php';
?>
<style>
.vip-stat{background:linear-gradient(135deg,#0b2239,#163e6c);color:#fff;border-radius:14px;padding:18px;position:relative;overflow:hidden;box-shadow:0 6px 18px rgba(11,34,57,.18)}
.vip-stat:after{content:"";position:absolute;width:90px;height:90px;border-radius:50%;background:rgba(212,175,55,.16);top:-30px;<?= is_rtl() ? 'left:-25px' : 'right:-25px' ?>}
.vip-stat.gold{background:linear-gradient(135deg,#d4af37,#a8801c);color:#0b2239}
.vip-stat .num{font-size:30px;font-weight:800;line-height:1.1}
.vip-stat .lbl{font-size:12px;opacity:.88;margin-top:5px}
.vip-card{border:1px solid #e8edf3;border-radius:12px;box-shadow:0 3px 12px rgba(15,23,42,.05);overflow:hidden}
.vip-card .vip-head{background:linear-gradient(90deg,#f8fafc,#fff);border-bottom:1px solid #eef2f7;padding:11px 14px;display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap}
.vip-code{font-family:monospace;font-weight:700;color:#8c6808;background:#fdf6e3;border:1px dashed #d4af37;border-radius:6px;padding:3px 9px;font-size:12px}
.vip-avatar{width:38px;height:38px;border-radius:10px;background:linear-gradient(135deg,#0b2239,#163e6c);color:#d4af37;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:15px;flex:0 0 auto}
.vip-empty{padding:56px 20px;text-align:center;color:#64748b}
.vip-empty i{font-size:44px;color:#d4af37;margin-bottom:14px}
.vip-toolbar{background:#fff;border:1px solid #e8edf3;border-radius:12px;padding:12px;margin-bottom:16px}
.vip-tabs .nav-link{font-weight:700;color:#64748b}
.vip-tabs .nav-link.active{color:#0b2239;background:#fdf6e3;border-color:#d4af37}
@media(max-width:768px){.vip-stat .num{font-size:24px}.vip-card .vip-head{align-items:flex-start}}
</style>

<div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
    <div>
        <h1 class="h4 fw-bold m-0"><i class="fas fa-crown text-warning"></i> VIP Subscriptions (<?= (int)$stats['total'] ?>)</h1>
        <div class="text-muted small mt-1">إدارة اشتراكات نقاط سوى VIP — كل الأرقام محسوبة مباشرة من قاعدة البيانات</div>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <button class="btn btn-sm btn-outline-dark" data-bs-toggle="modal" data-bs-target="#addModal"><i class="fas fa-plus"></i> إضافة اشتراك</button>
        <form method="post" class="d-inline"><input type="hidden" name="action" value="export"><button class="btn btn-sm btn-outline-success"><i class="fas fa-file-csv"></i> تصدير CSV</button></form>
    </div>
</div>

<?php if ($msg !== ''): ?><div class="alert alert-<?= e($msgType) ?> alert-dismissible fade show"><?= e($msg ) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>

<!-- Stats cards -->
<div class="row g-3 mb-3">
    <div class="col-6 col-lg-3"><div class="vip-stat"><div class="num"><?= (int)$stats['total'] ?></div><div class="lbl"><i class="fas fa-users"></i> إجمالي المشتركين</div></div></div>
    <div class="col-6 col-lg-3"><div class="vip-stat"><div class="num"><?= (int)$stats['new'] ?></div><div class="lbl"><i class="fas fa-bell"></i> طلبات جديدة</div></div></div>
    <div class="col-6 col-lg-3"><div class="vip-stat"><div class="num"><?= (int)$stats['confirmed'] ?></div><div class="lbl"><i class="fas fa-check-circle"></i> مؤكدة</div></div></div>
    <div class="col-6 col-lg-3"><div class="vip-stat gold"><div class="num"><?= (int)$stats['week'] ?> / <?= (int)$stats['month'] ?></div><div class="lbl"><i class="fas fa-chart-line"></i> آخر 7 أيام / هذا الشهر</div></div></div>
</div>
<div class="row g-2 mb-3">
    <div class="col-6 col-md-2"><span class="badge bg-info w-100 py-2">تم التواصل: <?= (int)$stats['contacted'] ?></span></div>
    <div class="col-6 col-md-2"><span class="badge bg-secondary w-100 py-2">منتهية: <?= (int)$stats['expired'] ?></span></div>
    <div class="col-6 col-md-2"><span class="badge bg-danger w-100 py-2">ملغية: <?= (int)$stats['cancelled'] ?></span></div>
    <div class="col-6 col-md-6"><span class="badge bg-light text-dark w-100 py-2">صلاحية الكود: <?= e($cfg['vip_valid_days']) ?> أيام | السعر: <?= e($cfg['vip_daily_price']) ?> شيكل/يوم | الشهر: <?= e($cfg['vip_monthly_total']) ?> شيكل | الحد الأقصى: <?= e($cfg['vip_max_days']) ?> يوماً</span></div>
</div>

<ul class="nav nav-tabs vip-tabs mb-3">
    <li class="nav-item"><a class="nav-link <?= $tab === 'list' ? 'active' : '' ?>" href="?tab=list"><i class="fas fa-list"></i> الاشتراكات (<?= (int)$stats['total'] ?>)</a></li>
    <li class="nav-item"><a class="nav-link <?= $tab === 'members' ? 'active' : '' ?>" href="?tab=members"><i class="fas fa-id-card"></i> أعضاء الولاء</a></li>
    <li class="nav-item"><a class="nav-link <?= $tab === 'settings' ? 'active' : '' ?>" href="?tab=settings"><i class="fas fa-sliders-h"></i> إعدادات الحملة</a></li>
</ul>

<?php if ($tab === 'settings'): ?>
<div class="vip-card p-3 p-md-4">
    <form method="post">
        <input type="hidden" name="action" value="save_settings">
        <div class="row g-3">
            <div class="col-md-6">
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" name="sawa_vip_enabled" id="vipEnabled" <?= $cfg['sawa_vip_enabled'] === '1' ? 'checked' : '' ?>>
                    <label class="form-check-label fw-bold" for="vipEnabled">تفعيل زر ونافذة VIP في الموقع</label>
                </div>
            </div>
            <div class="col-md-6"><label class="form-label small fw-bold">رقم واتساب الاستقبال</label><input class="form-control form-control-sm" name="vip_wa_number" value="<?= e($cfg['vip_wa_number']) ?>"></div>
            <div class="col-md-3"><label class="form-label small fw-bold">صلاحية الكود (أيام)</label><input class="form-control form-control-sm" name="vip_valid_days" value="<?= e($cfg['vip_valid_days']) ?>"></div>
            <div class="col-md-3"><label class="form-label small fw-bold">سعر اليوم (شيكل)</label><input class="form-control form-control-sm" name="vip_daily_price" value="<?= e($cfg['vip_daily_price']) ?>"></div>
            <div class="col-md-3"><label class="form-label small fw-bold">إجمالي الشهر (شيكل)</label><input class="form-control form-control-sm" name="vip_monthly_total" value="<?= e($cfg['vip_monthly_total']) ?>"></div>
            <div class="col-md-3"><label class="form-label small fw-bold">أقصى مدة (أيام)</label><input class="form-control form-control-sm" name="vip_max_days" value="<?= e($cfg['vip_max_days']) ?>"></div>
            <div class="col-md-6"><label class="form-label small fw-bold">نص الزر العائم</label><input class="form-control form-control-sm" name="vip_button_text" value="<?= e($cfg['vip_button_text']) ?>"></div>
            <div class="col-md-6"><label class="form-label small fw-bold">الشارة العلوية</label><input class="form-control form-control-sm" name="vip_badge_text" value="<?= e($cfg['vip_badge_text']) ?>"></div>
            <div class="col-12"><label class="form-label small fw-bold">العنوان الرئيسي</label><input class="form-control form-control-sm" name="vip_headline" value="<?= e($cfg['vip_headline']) ?>"></div>
            <div class="col-12"><label class="form-label small fw-bold">النص التعريفي</label><textarea class="form-control form-control-sm" name="vip_description" rows="3"><?= e($cfg['vip_description']) ?></textarea></div>
            <div class="col-md-6"><label class="form-label small fw-bold">نص زر الإرسال</label><input class="form-control form-control-sm" name="vip_submit_text" value="<?= e($cfg['vip_submit_text']) ?>"></div>
            <div class="col-md-6"><label class="form-label small fw-bold">نص زر واتساب</label><input class="form-control form-control-sm" name="vip_wa_button_text" value="<?= e($cfg['vip_wa_button_text']) ?>"></div>
            <div class="col-12"><label class="form-label small fw-bold">عنوان شاشة النتيجة</label><input class="form-control form-control-sm" name="vip_result_title" value="<?= e($cfg['vip_result_title']) ?>"></div>
            <div class="col-12"><label class="form-label small fw-bold">نص شاشة النتيجة</label><textarea class="form-control form-control-sm" name="vip_result_text" rows="2"><?= e($cfg['vip_result_text']) ?></textarea></div>
            <div class="col-12"><label class="form-label small fw-bold">خيارات المدة <span class="text-muted">(كل سطر: القيمة|النص المعروض)</span></label><textarea class="form-control form-control-sm" name="vip_plans" rows="5" dir="rtl"><?= e($cfg['vip_plans']) ?></textarea></div>

            <div class="col-12"><hr><h6 class="fw-bold"><i class="fas fa-crown text-warning"></i> صفحة نظام نقاط الولاء وبطاقة VIP</h6>
              <div class="d-flex flex-wrap gap-2 align-items-center">
                <a href="../sawa-vip-loyalty.php" target="_blank" class="small">معاينة الصفحة <i class="fas fa-external-link-alt"></i></a>
                <span class="text-muted small">|</span>
                <a href="?tab=members" class="small">إدارة أعضاء الولاء والاستيراد <i class="fas fa-users"></i></a>
              </div>
            </div>
            <div class="col-md-4"><label class="form-label small fw-bold">سقف الاستفادة من النقاط (أيام)</label><input class="form-control form-control-sm" name="loyalty_cap_days" value="<?= e($cfg['loyalty_cap_days']) ?>"></div>
            <div class="col-md-4"><label class="form-label small fw-bold">آخر تحديث أسبوعي (يدوي/عام)</label><input type="date" class="form-control form-control-sm" name="loyalty_last_weekly_update" value="<?= e($cfg['loyalty_last_weekly_update']) ?>"></div>
            <div class="col-md-4"><label class="form-label small fw-bold">رقم واتساب التواصل</label><input class="form-control form-control-sm" name="vip_wa_number" value="<?= e($cfg['vip_wa_number']) ?>"></div>
            <div class="col-12"><div class="alert alert-light border small mb-0"><i class="fas fa-info-circle text-primary"></i> يتم عرض الاسم والرصيد للعميل فقط عند الاستعلام برقم الهوية. يمكنك إضافة/تعديل الأعضاء أو استيرادهم من ملف Excel/CSV/PDF من تبويب <strong>أعضاء الولاء</strong>.</div></div>
        </div>
        <div class="mt-3"><button class="btn btn-primary"><i class="fas fa-save"></i> حفظ الإعدادات</button> <a href="?tab=list" class="btn btn-link">العودة للاشتراكات</a></div>
    </form>
</div>
<?php elseif ($tab === 'members'): ?>

<div class="vip-toolbar">
    <form method="get" class="row g-2 align-items-center">
        <input type="hidden" name="tab" value="members">
        <div class="col-md-6"><input class="form-control form-control-sm" name="mq" value="<?= e($memberQ) ?>" placeholder="بحث بالاسم / رقم الهوية / الملاحظات"></div>
        <div class="col-md-2"><button class="btn btn-sm btn-primary w-100"><i class="fas fa-search"></i> بحث</button></div>
        <div class="col-md-2"><a class="btn btn-sm btn-outline-secondary w-100" href="?tab=members"><i class="fas fa-rotate"></i> إعادة</a></div>
        <div class="col-md-2"><button type="button" class="btn btn-sm btn-outline-dark w-100" data-bs-toggle="modal" data-bs-target="#addMemberModal"><i class="fas fa-plus"></i> إضافة عضو</button></div>
    </form>
    <div class="small text-muted mt-2">عدد أعضاء الولاء: <strong><?= count($memberRows) ?></strong> — يظهر الاسم للعميل فقط عند الاستعلام برقم الهوية في الصفحة العامة.</div>
</div>

<div class="vip-card p-3 mb-3">
  <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
    <div>
      <h6 class="fw-bold mb-1"><i class="fas fa-file-import text-primary"></i> استيراد أعضاء الولاء والنقاط من ملف</h6>
      <div class="small text-muted">الصيغ المدعومة: <strong>XLSX, CSV</strong> (وPDF إذا كان الخادم يدعم pdftotext). يتم التحديث حسب <strong>رقم الهوية</strong> بدون تكرار.</div>
    </div>
    <form method="post" class="d-inline"><input type="hidden" name="action" value="member_template"><button class="btn btn-sm btn-outline-secondary"><i class="fas fa-download"></i> تحميل قالب CSV</button></form>
  </div>
  <form method="post" enctype="multipart/form-data" class="row g-2 align-items-end">
    <input type="hidden" name="action" value="member_import">
    <input type="hidden" name="tab" value="members">
    <div class="col-md-8"><input type="file" name="member_file" class="form-control form-control-sm" accept=".csv,.xlsx,.pdf" required></div>
    <div class="col-md-4"><button class="btn btn-sm btn-primary w-100"><i class="fas fa-upload"></i> استيراد الملف</button></div>
  </form>
  <div class="small text-muted mt-2">الأعمدة المقترحة: <code>id_number, full_name, loyalty_points, account_type, merchant_approved_at, last_weekly_update_at, is_active, notes</code></div>
</div>

<?php if (!$memberRows): ?>
<div class="vip-card vip-empty"><i class="fas fa-id-card"></i><h5>لا يوجد أعضاء ولاء بعد</h5><p class="mb-3">أضف الأعضاء من هنا ليتمكنوا من الاستعلام عن رصيدهم برقم الهوية.</p><button class="btn btn-outline-dark btn-sm" data-bs-toggle="modal" data-bs-target="#addMemberModal"><i class="fas fa-plus"></i> إضافة عضو ولاء</button></div>
<?php else: ?>
<div class="table-responsive vip-card">
<table class="table table-sm align-middle mb-0">
    <thead class="table-light"><tr>
        <th>الاسم المسجل</th><th>رقم الهوية</th><th>النقاط</th><th>النوع</th><th>اعتماد التاجر</th><th>آخر تحديث أسبوعي</th><th>الحالة</th><th>إجراءات</th>
    </tr></thead>
    <tbody>
    <?php foreach ($memberRows as $m):
        $mActive = (int)($m['is_active'] ?? 0) === 1;
        $mType = (string)($m['account_type'] ?? 'merchant');
        $mApproved = (string)($m['merchant_approved_at'] ?? '');
        $mDays = ($mApproved !== '' && strtotime($mApproved)) ? (int)floor((time()-strtotime($mApproved))/86400) : 0;
        $mEligible = ($mType === 'merchant' && $mDays > 30 && $mActive);
        $mEdit = htmlspecialchars(json_encode([
            'id'=>(int)$m['id'],'id_number'=>(string)$m['id_number'],'full_name'=>(string)$m['full_name'],
            'loyalty_points'=>(int)$m['loyalty_points'],'account_type'=>$mType,
            'merchant_approved_at'=>$mApproved,
            'last_weekly_update_at'=>(string)($m['last_weekly_update_at'] ?? ''),
            'is_active'=>$mActive?1:0,'notes'=>(string)($m['notes'] ?? ''),
        ], JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');
    ?>
    <tr>
        <td class="fw-bold"><?= e((string)$m['full_name']) ?><?php if(trim((string)($m['notes']??''))!==''): ?><div class="small text-muted"><?= e((string)$m['notes']) ?></div><?php endif; ?></td>
        <td><code><?= e((string)$m['id_number']) ?></code></td>
        <td class="fw-bold text-warning"><?= number_format((int)$m['loyalty_points']) ?></td>
        <td><?= $mType === 'merchant' ? '<span class="badge bg-dark">تاجر</span>' : '<span class="badge bg-secondary">فرد</span>' ?></td>
        <td><?= e($mApproved !== '' ? $mApproved : '-') ?><?php if($mApproved!==''): ?><div class="small text-muted"><?= $mDays ?> يوم</div><?php endif; ?></td>
        <td><?= e((string)($m['last_weekly_update_at'] ?? '-')) ?></td>
        <td>
            <?php if(!$mActive): ?><span class="badge bg-danger">موقوف</span>
            <?php elseif($mEligible): ?><span class="badge bg-success">مؤهل</span>
            <?php elseif($mType==='merchant'): ?><span class="badge bg-warning text-dark">أقل من شهر</span>
            <?php else: ?><span class="badge bg-secondary">غير تاجر</span><?php endif; ?>
        </td>
        <td>
            <div class="d-flex gap-1 flex-wrap">
                <button class="btn btn-sm btn-outline-primary" onclick='openMemberEdit(<?= $mEdit ?>)'><i class="fas fa-edit"></i></button>
                <form method="post" class="d-inline" onsubmit="return confirm('حذف عضو الولاء؟');"><input type="hidden" name="action" value="member_delete"><input type="hidden" name="id" value="<?= (int)$m['id'] ?>"><input type="hidden" name="tab" value="members"><button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button></form>
            </div>
        </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php endif; ?>

<!-- Add Member Modal -->
<div class="modal fade" id="addMemberModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
<form method="post"><input type="hidden" name="action" value="member_create"><input type="hidden" name="tab" value="members">
<div class="modal-header"><h5 class="modal-title"><i class="fas fa-user-plus"></i> إضافة عضو ولاء</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
<div class="modal-body">
    <div class="mb-2"><label class="form-label small fw-bold">الاسم المسجل رسمياً *</label><input class="form-control form-control-sm" name="full_name" required></div>
    <div class="mb-2"><label class="form-label small fw-bold">رقم الهوية *</label><input class="form-control form-control-sm" name="id_number" required></div>
    <div class="row g-2">
        <div class="col-6 mb-2"><label class="form-label small fw-bold">رصيد النقاط</label><input type="number" class="form-control form-control-sm" name="loyalty_points" value="0"></div>
        <div class="col-6 mb-2"><label class="form-label small fw-bold">نوع الحساب</label><select class="form-select form-select-sm" name="account_type"><option value="merchant" selected>تاجر</option><option value="individual">فرد</option></select></div>
    </div>
    <div class="row g-2">
        <div class="col-6 mb-2"><label class="form-label small fw-bold">تاريخ اعتماد التاجر</label><input type="date" class="form-control form-control-sm" name="merchant_approved_at"></div>
        <div class="col-6 mb-2"><label class="form-label small fw-bold">آخر تحديث أسبوعي</label><input type="datetime-local" class="form-control form-control-sm" name="last_weekly_update_at"></div>
    </div>
    <div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="is_active" id="addMemberActive" checked><label class="form-check-label small" for="addMemberActive">نشط / مسجل ومعتمد</label></div>
    <div class="mb-2"><label class="form-label small fw-bold">ملاحظات داخلية</label><textarea class="form-control form-control-sm" name="notes" rows="2"></textarea></div>
</div>
<div class="modal-footer"><button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">إلغاء</button><button class="btn btn-sm btn-primary"><i class="fas fa-plus"></i> إضافة</button></div>
</form></div></div></div>

<!-- Edit Member Modal -->
<div class="modal fade" id="editMemberModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
<form method="post"><input type="hidden" name="action" value="member_save"><input type="hidden" name="tab" value="members"><input type="hidden" name="id" id="emId">
<div class="modal-header"><h5 class="modal-title"><i class="fas fa-edit"></i> تعديل عضو ولاء</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
<div class="modal-body">
    <div class="mb-2"><label class="form-label small fw-bold">الاسم المسجل رسمياً *</label><input class="form-control form-control-sm" name="full_name" id="emName" required></div>
    <div class="mb-2"><label class="form-label small fw-bold">رقم الهوية *</label><input class="form-control form-control-sm" name="id_number" id="emIdNumber" required></div>
    <div class="row g-2">
        <div class="col-6 mb-2"><label class="form-label small fw-bold">رصيد النقاط</label><input type="number" class="form-control form-control-sm" name="loyalty_points" id="emPoints" value="0"></div>
        <div class="col-6 mb-2"><label class="form-label small fw-bold">نوع الحساب</label><select class="form-select form-select-sm" name="account_type" id="emType"><option value="merchant">تاجر</option><option value="individual">فرد</option></select></div>
    </div>
    <div class="row g-2">
        <div class="col-6 mb-2"><label class="form-label small fw-bold">تاريخ اعتماد التاجر</label><input type="date" class="form-control form-control-sm" name="merchant_approved_at" id="emApproved"></div>
        <div class="col-6 mb-2"><label class="form-label small fw-bold">آخر تحديث أسبوعي</label><input type="datetime-local" class="form-control form-control-sm" name="last_weekly_update_at" id="emWeekly"></div>
    </div>
    <div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="is_active" id="emActive"><label class="form-check-label small" for="emActive">نشط / مسجل ومعتمد</label></div>
    <div class="mb-2"><label class="form-label small fw-bold">ملاحظات داخلية</label><textarea class="form-control form-control-sm" name="notes" id="emNotes" rows="2"></textarea></div>
</div>
<div class="modal-footer"><button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">إلغاء</button><button class="btn btn-sm btn-primary"><i class="fas fa-save"></i> حفظ</button></div>
</form></div></div></div>

<script>
function openMemberEdit(d){
  document.getElementById('emId').value=d.id;
  document.getElementById('emName').value=d.full_name||'';
  document.getElementById('emIdNumber').value=d.id_number||'';
  document.getElementById('emPoints').value=d.loyalty_points||0;
  document.getElementById('emType').value=d.account_type||'merchant';
  document.getElementById('emApproved').value=d.merchant_approved_at||'';
  var w=d.last_weekly_update_at||''; document.getElementById('emWeekly').value=w ? w.replace(' ','T').slice(0,16) : '';
  document.getElementById('emActive').checked=!!d.is_active;
  document.getElementById('emNotes').value=d.notes||'';
  new bootstrap.Modal(document.getElementById('editMemberModal')).show();
}
</script>

<?php else: ?>

<div class="vip-toolbar">
    <form method="get" class="row g-2 align-items-center">
        <input type="hidden" name="tab" value="list">
        <div class="col-md-5"><input class="form-control form-control-sm" name="q" value="<?= e($q) ?>" placeholder="بحث بالاسم / رقم التواصل / الكود / الباقة"></div>
        <div class="col-md-3"><select class="form-select form-select-sm" name="status">
            <option value="all">كل الحالات</option>
            <?php foreach ($statusLabels as $k=>$lbl): ?><option value="<?= e($k) ?>" <?= $filter === $k ? 'selected' : '' ?>><?= e($lbl) ?></option><?php endforeach; ?>
        </select></div>
        <div class="col-md-2"><button class="btn btn-sm btn-primary w-100"><i class="fas fa-search"></i> بحث</button></div>
        <div class="col-md-2"><a class="btn btn-sm btn-outline-secondary w-100" href="?tab=list"><i class="fas fa-rotate"></i> إعادة</a></div>
    </form>
    <div class="small text-muted mt-2">عدد النتائج المعروضة: <strong><?= count($rows) ?></strong> من <strong><?= (int)$stats['total'] ?></strong></div>
</div>

<?php if (!$rows): ?>
<div class="vip-card vip-empty"><i class="fas fa-crown"></i><h5>لا توجد اشتراكات مطابقة</h5><p class="mb-3">عند تسجيل مشترك جديد من الموقع سيظهر هنا تلقائياً.</p><button class="btn btn-outline-dark btn-sm" data-bs-toggle="modal" data-bs-target="#addModal"><i class="fas fa-plus"></i> إضافة اشتراك يدوياً</button></div>
<?php else: ?>
<div class="row g-3">
<?php foreach ($rows as $r):
    $st = (string)($r['status'] ?? 'new');
    $color = $statusColors[$st] ?? 'secondary';
    $initials = mb_substr(trim((string)$r['name']), 0, 1, 'UTF-8');
    $expires = (string)($r['expires_at'] ?? '');
    $expired = $expires !== '' && strtotime($expires) < time();
    $contactDigits = preg_replace('/\D+/', '', (string)$r['contact']);
    if ($contactDigits !== '' && $contactDigits[0] === '0') { $contactDigits = '970' . ltrim($contactDigits, '0'); }
    $wa = $contactDigits !== '' ? 'https://wa.me/' . $contactDigits : '#';
    $editData = htmlspecialchars(json_encode([
        'id'=>(int)$r['id'],'code'=>(string)$r['code'],'name'=>(string)$r['name'],
        'contact'=>(string)$r['contact'],'plan'=>(string)$r['plan'],'status'=>$st,
        'notes'=>(string)($r['notes'] ?? ''),'expires_at'=>$expires,
    ], JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');
?>
    <div class="col-12 col-xl-6">
        <div class="vip-card h-100">
            <div class="vip-head">
                <div class="d-flex align-items-center gap-2">
                    <div class="vip-avatar"><?= e($initials) ?></div>
                    <div><div class="fw-bold"><?= e((string)$r['name']) ?></div><div class="small text-muted"><?= e((string)$r['created_at']) ?></div></div>
                </div>
                <span class="vip-code"><?= e((string)$r['code']) ?></span>
            </div>
            <div class="p-3">
                <div class="d-flex flex-wrap gap-2 mb-2">
                    <span class="badge bg-<?= e($color) ?>"><?= e($statusLabels[$st] ?? $st) ?></span>
                    <span class="badge bg-light text-dark border"><i class="fas fa-calendar-day"></i> <?= e((string)($r['plan'] ?? '-')) ?></span>
                    <?php if ($expired): ?><span class="badge bg-danger"><i class="fas fa-clock"></i> الكود منتهي</span><?php else: ?><span class="badge bg-success"><i class="fas fa-clock"></i> صالح حتى <?= e($expires) ?></span><?php endif; ?>
                </div>
                <div class="small mb-2"><i class="fas fa-phone text-success"></i> <?= e((string)$r['contact']) ?></div>
                <?php if (trim((string)($r['notes'] ?? '')) !== ''): ?><div class="small text-muted mb-2"><i class="fas fa-sticky-note"></i> <?= e((string)$r['notes']) ?></div><?php endif; ?>
                <div class="d-flex flex-wrap gap-2 mt-3">
                    <button class="btn btn-sm btn-outline-primary" onclick='openEdit(<?= $editData ?>)'><i class="fas fa-edit"></i> تعديل</button>
                    <?php if ($wa !== '#'): ?><a class="btn btn-sm btn-success" href="<?= e($wa) ?>" target="_blank"><i class="fab fa-whatsapp"></i> واتساب</a><?php endif; ?>
                    <form method="post" class="d-inline"><input type="hidden" name="action" value="status"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><input type="hidden" name="status" value="confirmed"><button class="btn btn-sm btn-outline-success"><i class="fas fa-check"></i> تأكيد</button></form>
                    <form method="post" class="d-inline" onsubmit="return confirm('حذف هذا الاشتراك؟');"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i> حذف</button></form>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; ?>
</div>
<?php endif; ?>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
<form method="post">
<input type="hidden" name="action" value="save"><input type="hidden" name="id" id="edId">
<div class="modal-header"><h5 class="modal-title"><i class="fas fa-edit"></i> تعديل الاشتراك</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
<div class="modal-body">
    <div class="mb-2"><label class="form-label small fw-bold">الاسم الكامل</label><input class="form-control form-control-sm" name="name" id="edName" required></div>
    <div class="mb-2"><label class="form-label small fw-bold">واتساب / هاتف / بريد</label><input class="form-control form-control-sm" name="contact" id="edContact" required></div>
    <div class="mb-2"><label class="form-label small fw-bold">الباقة</label><input class="form-control form-control-sm" name="plan" id="edPlan"></div>
    <div class="row g-2"><div class="col-6 mb-2"><label class="form-label small fw-bold">كود VIP</label><input class="form-control form-control-sm" name="code" id="edCode"></div>
    <div class="col-6 mb-2"><label class="form-label small fw-bold">الحالة</label><select class="form-select form-select-sm" name="status" id="edStatus"><?php foreach ($statusLabels as $k=>$lbl): ?><option value="<?= e($k) ?>"><?= e($lbl) ?></option><?php endforeach; ?></select></div></div>
    <div class="mb-2"><label class="form-label small fw-bold">تاريخ انتهاء الكود</label><input class="form-control form-control-sm" name="expires_at" id="edExpires" placeholder="Y-m-d H:i:s — اتركه فارغاً للحساب التلقائي"></div>
    <div class="mb-2"><label class="form-label small fw-bold">ملاحظات داخلية</label><textarea class="form-control form-control-sm" name="notes" id="edNotes" rows="2"></textarea></div>
</div>
<div class="modal-footer"><button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">إلغاء</button><button class="btn btn-sm btn-primary"><i class="fas fa-save"></i> حفظ</button></div>
</form></div></div></div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
<form method="post">
<input type="hidden" name="action" value="create">
<div class="modal-header"><h5 class="modal-title"><i class="fas fa-plus"></i> إضافة اشتراك جديد</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
<div class="modal-body">
    <div class="mb-2"><label class="form-label small fw-bold">الاسم الكامل *</label><input class="form-control form-control-sm" name="name" required></div>
    <div class="mb-2"><label class="form-label small fw-bold">واتساب / هاتف / بريد *</label><input class="form-control form-control-sm" name="contact" required></div>
    <div class="mb-2"><label class="form-label small fw-bold">الباقة</label><input class="form-control form-control-sm" name="plan" value="<?= e($cfg['vip_plans'] ? explode('|', explode("\n", $cfg['vip_plans'])[0])[0] : '') ?>"></div>
    <div class="row g-2"><div class="col-6 mb-2"><label class="form-label small fw-bold">كود VIP <span class="text-muted">(تلقائي)</span></label><input class="form-control form-control-sm" name="code" placeholder="اتركه فارغاً"></div>
    <div class="col-6 mb-2"><label class="form-label small fw-bold">الحالة</label><select class="form-select form-select-sm" name="status"><?php foreach ($statusLabels as $k=>$lbl): ?><option value="<?= e($k) ?>" <?= $k === 'new' ? 'selected' : '' ?>><?= e($lbl) ?></option><?php endforeach; ?></select></div></div>
    <div class="mb-2"><label class="form-label small fw-bold">ملاحظات</label><textarea class="form-control form-control-sm" name="notes" rows="2"></textarea></div>
</div>
<div class="modal-footer"><button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">إلغاء</button><button class="btn btn-sm btn-primary"><i class="fas fa-plus"></i> إضافة</button></div>
</form></div></div></div>

<script>
function openEdit(d){
  document.getElementById('edId').value=d.id;
  document.getElementById('edName').value=d.name;
  document.getElementById('edContact').value=d.contact;
  document.getElementById('edPlan').value=d.plan;
  document.getElementById('edCode').value=d.code;
  document.getElementById('edStatus').value=d.status;
  document.getElementById('edExpires').value=d.expires_at||'';
  document.getElementById('edNotes').value=d.notes||'';
  new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>

<?php endif; ?>

<?php include __DIR__ . '/partials/footer.php'; ?>
