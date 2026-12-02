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
if ($cbRows) { echo "<div class=\"px-4 pt-3\">"; }
foreach ($cbRows as $cb):
    $now = $cb['start_date'] <= $cbToday;
    $range = $cb['start_date'] === $cb['end_date'] ? $cbDate($cb['start_date']) : $cbDate($cb['start_date']) . ' - ' . $cbDate($cb['end_date']);
    $who = $cb['scope'] === 'all' ? 'ศูนย์แจ้งหยุดทำการ' : 'ศูนย์แจ้งหยุดการเรียนการสอน ห้อง ' . implode(', ', array_map(function ($r) { return $r['classroom']; }, $cb['rooms']));
?>
    <div style="display:flex;align-items:center;gap:.75rem;background:<?= $now ? '#fef2f2' : '#fffbeb' ?>;border:1.5px solid <?= $now ? '#fca5a5' : '#fcd34d' ?>;border-radius:12px;padding:.7rem 1rem;margin:0 0 .75rem;color:<?= $now ? '#991b1b' : '#92400e' ?>;">
        <i class="bi bi-slash-circle-fill fs-4"></i>
        <div class="flex-grow-1">
            <b><?= $now ? 'ขณะนี้' : 'ล่วงหน้า' ?>: <?= htmlspecialchars($who) ?> · <?= htmlspecialchars($range) ?></b>
            <div class="small">เหตุผล: <?= htmlspecialchars($cb['reason']) ?><?= $cb['scope'] === 'all' && $now && $cbDays === 0 ? ' · ไม่ต้องสแกนเช็กชื่อ' : '' ?></div>
        </div>
        <?php if ($cbRole === 'admin'): ?><a href="/app/views/center_closures.php" class="small fw-bold text-decoration-none" style="color:inherit;white-space:nowrap">จัดการ <i class="bi bi-chevron-right"></i></a><?php endif; ?>
    </div>
<?php endforeach; ?>
<?php if ($cbRows) { echo "</div>"; } ?>
