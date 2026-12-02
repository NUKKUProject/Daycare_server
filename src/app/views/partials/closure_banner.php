<?php
// แถบประกาศการสั่งหยุดสำหรับแอดมิน/ครู  ตั้งค่า $closureDays ก่อน include: 14 = แดชบอร์ด (ล่วงหน้า 14 วัน), 0 = เฉพาะวันนี้ (หน้าสแกน)
require_once __DIR__ . '/../../include/function/closure_functions.php';
require_once __DIR__ . '/../../../config/database.php';
$cbDays = isset($closureDays) ? (int) $closureDays : 14;
$cbRole = function_exists('getUserRole') ? getUserRole() : '';
$cbRows = [];
if (in_array($cbRole, ['admin', 'teacher'], true)) {
    $cbRows = closuresForStaff(getDatabaseConnection(), $cbRole === 'teacher' ? (string) ($_SESSION['user_id'] ?? '') : null, $cbDays);
}
$cbMonths = ['', 'ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
$cbDate = function ($d) use ($cbMonths) { $t = new DateTime($d); return $t->format('j') . ' ' . $cbMonths[(int) $t->format('n')] . ' ' . ((int) $t->format('Y') + 543); };
$cbToday = date('Y-m-d');
if ($cbRows) {
    echo '<style>
    .cb-alert { display: flex; align-items: center; gap: 1rem; border-radius: 14px; padding: .9rem 1.25rem; margin: 0 0 .85rem; }
    .cb-alert .ic { font-size: 1.9rem; line-height: 1; flex-shrink: 0; }
    .cb-alert .tag { font-size: .76rem; font-weight: 700; letter-spacing: .02em; opacity: .9; }
    .cb-alert .ttl { font-size: 1.15rem; font-weight: 800; line-height: 1.3; }
    .cb-alert .rs { font-size: .9rem; margin-top: .1rem; }
    .cb-alert .go { border-radius: 999px; font-size: .8rem; font-weight: 700; padding: .3rem .9rem; text-decoration: none; white-space: nowrap; }
    .cb-alert.now { background: linear-gradient(120deg, #dc2626, #b91c1c); color: #fff; box-shadow: 0 8px 22px rgba(220, 38, 38, .35); }
    .cb-alert.now .go { background: #fff; color: #b91c1c; }
    .cb-alert.soon { background: #fef2f2; border: 2px solid #ef4444; border-left-width: 8px; color: #991b1b; box-shadow: 0 4px 14px rgba(239, 68, 68, .18); }
    .cb-alert.soon .go { background: #dc2626; color: #fff; }
    @media (max-width: 576px) { .cb-alert { padding: .8rem 1rem; gap: .75rem; flex-wrap: wrap; } .cb-alert .ttl { font-size: 1.02rem; } }
    </style><div class="px-4 pt-3">';
}
foreach ($cbRows as $cb):
    $now = $cb['start_date'] <= $cbToday;
    $range = $cb['start_date'] === $cb['end_date'] ? $cbDate($cb['start_date']) : $cbDate($cb['start_date']) . ' - ' . $cbDate($cb['end_date']);
    $who = $cb['scope'] === 'all' ? 'ศูนย์แจ้งหยุดทำการ' : 'ศูนย์แจ้งหยุดการเรียนการสอน ห้อง ' . implode(', ', array_map(function ($r) { return $r['classroom']; }, $cb['rooms']));
?>
    <div class="cb-alert <?= $now ? 'now' : 'soon' ?>" role="alert">
        <span class="ic"><i class="bi bi-exclamation-octagon-fill"></i></span>
        <div class="flex-grow-1">
            <div class="tag"><?= $now ? 'ประกาศจากศูนย์ · หยุดทำการวันนี้' : 'ประกาศจากศูนย์ · แจ้งล่วงหน้า' ?></div>
            <div class="ttl"><?= htmlspecialchars($who) ?> · <?= htmlspecialchars($range) ?></div>
            <div class="rs">เหตุผล: <?= htmlspecialchars($cb['reason']) ?><?= $cb['scope'] === 'all' && $now && $cbDays === 0 ? ' · ไม่ต้องสแกนเช็กชื่อ' : '' ?></div>
        </div>
        <?php if ($cbRole === 'admin'): ?><a href="/app/views/center_closures.php" class="go">จัดการ <i class="bi bi-chevron-right"></i></a><?php endif; ?>
    </div>
<?php endforeach; ?>
<?php if ($cbRows) { echo "</div>"; } ?>
