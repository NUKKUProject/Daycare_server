<?php
// สั่งหยุด/ปิดศูนย์ (แอดมินเท่านั้น): list / create / cancel
require_once __DIR__ . '/../auth/auth.php';
require_once __DIR__ . '/../../../config/database.php';
require_once __DIR__ . '/../function/closure_functions.php';
header('Content-Type: application/json');
checkUserRole(['admin']);
date_default_timezone_set('Asia/Bangkok');

function closureFail(string $message, int $code = 400): void
{
    http_response_code($code);
    echo json_encode(['status' => 'error', 'message' => $message]);
    exit;
}

function closureDate($d): ?DateTime
{
    $dt = is_string($d) ? DateTime::createFromFormat('Y-m-d', $d) : false;
    return ($dt && $dt->format('Y-m-d') === $d) ? $dt : null;
}

try {
    $pdo = getDatabaseConnection();
    $input = $_SERVER['REQUEST_METHOD'] === 'POST' ? (json_decode(file_get_contents('php://input'), true) ?: []) : [];
    $action = $_GET['action'] ?? ($input['action'] ?? 'list');

    if ($action === 'rooms') {
        $rooms = $pdo->query("SELECT child_group, classroom_name FROM classrooms WHERE COALESCE(status, 'active') = 'active' ORDER BY child_group, classroom_name")->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(['status' => 'success', 'rooms' => $rooms]);
        exit;
    }

    if ($action === 'list') {
        $show = $_GET['show'] ?? 'upcoming';   // upcoming = วันนี้เป็นต้นไป, past = ที่ผ่านมาแล้ว
        $where = $show === 'past' ? "z.end_date < CURRENT_DATE OR z.cancelled_at IS NOT NULL" : "z.end_date >= CURRENT_DATE AND z.cancelled_at IS NULL";
        $order = $show === 'past' ? "z.start_date DESC, z.id DESC" : "z.start_date ASC, z.id ASC";
        $perPage = 10;
        $total = (int)$pdo->query("SELECT COUNT(*) FROM center_closures z WHERE $where")->fetchColumn();
        $pages = max(1, (int)ceil($total / $perPage));
        $page = min(max(1, (int)($_GET['page'] ?? 1)), $pages);
        $offset = ($page - 1) * $perPage;
        $rows = $pdo->query("SELECT z.id, z.start_date, z.end_date, z.scope, z.reason, z.created_by, z.created_at, z.cancelled_at, z.cancelled_by,
                    COALESCE((SELECT json_agg(json_build_object('child_group', r.child_group, 'classroom', r.classroom) ORDER BY r.child_group, r.classroom)
                              FROM center_closure_rooms r WHERE r.closure_id = z.id), '[]'::json) AS rooms
             FROM center_closures z WHERE $where ORDER BY $order LIMIT $perPage OFFSET $offset")->fetchAll(PDO::FETCH_ASSOC);
        foreach ($rows as &$r) {
            $r['rooms'] = json_decode($r['rooms'], true) ?: [];
        }
        unset($r);
        echo json_encode(['status' => 'success', 'rows' => $rows, 'today' => date('Y-m-d'),
            'page' => $page, 'pages' => $pages, 'total' => $total, 'per_page' => $perPage]);
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        closureFail('Method not allowed', 405);
    }
    $by = function_exists('getFullName') ? getFullName() : ($_SESSION['username'] ?? '');

    if ($action === 'create') {
        $start = closureDate($input['start_date'] ?? null);
        $end = closureDate($input['end_date'] ?? null);
        if (!$start || !$end) {
            closureFail('กรุณาระบุวันที่ให้ครบ');
        }
        if ($end < $start) {
            closureFail('วันที่สิ้นสุดต้องไม่ก่อนวันที่เริ่มหยุด');
        }
        if ($start->diff($end)->days + 1 > 120) {
            closureFail('สั่งหยุดได้ครั้งละไม่เกิน 120 วัน');
        }
        if ($end < new DateTime('today')) {
            closureFail('ไม่สามารถสั่งหยุดย้อนหลังทั้งช่วงได้');
        }
        $reason = trim((string)($input['reason'] ?? ''));
        if ($reason === '') {
            closureFail('กรุณาระบุเหตุผลที่หยุด');
        }
        $reason = mb_substr($reason, 0, 300);

        $scope = ($input['scope'] ?? 'all') === 'rooms' ? 'rooms' : 'all';
        $roomList = [];
        if ($scope === 'rooms') {
            $valid = [];
            foreach ($pdo->query("SELECT child_group, classroom_name FROM classrooms WHERE COALESCE(status, 'active') = 'active'")->fetchAll(PDO::FETCH_ASSOC) as $c) {
                $valid[$c['child_group'] . "\0" . $c['classroom_name']] = [$c['child_group'], $c['classroom_name']];
            }
            foreach ((array)($input['rooms'] ?? []) as $r) {
                $k = (string)($r['child_group'] ?? '') . "\0" . (string)($r['classroom'] ?? '');
                if (isset($valid[$k])) {
                    $roomList[$k] = $valid[$k];
                }
            }
            if (!$roomList) {
                closureFail('กรุณาเลือกห้องที่หยุดอย่างน้อย 1 ห้อง');
            }
        }

        $pdo->beginTransaction();
        $ins = $pdo->prepare("INSERT INTO center_closures (start_date, end_date, scope, reason, created_by) VALUES (:s, :e, :sc, :r, :by) RETURNING id");
        $ins->execute([':s' => $start->format('Y-m-d'), ':e' => $end->format('Y-m-d'), ':sc' => $scope, ':r' => $reason, ':by' => $by]);
        $id = (int)$ins->fetchColumn();
        $insRoom = $pdo->prepare("INSERT INTO center_closure_rooms (closure_id, child_group, classroom) VALUES (:id, :g, :c)");
        foreach ($roomList as [$g, $c]) {
            $insRoom->execute([':id' => $id, ':g' => $g, ':c' => $c]);
        }
        // ถ้าครอบคลุมวันนี้ ล้างแถวเช็กชื่อที่ยังว่าง (ยังไม่สแกน) ของเด็กที่หยุด เพื่อไม่ให้ถูกนับเป็นขาดเรียน
        $cleared = $pdo->exec("DELETE FROM attendance a USING children c
            WHERE c.studentid = a.student_id AND a.status IS NULL AND DATE(a.check_date) = CURRENT_DATE
              AND " . closureExistsSql('c'));
        $pdo->commit();
        echo json_encode(['status' => 'success', 'id' => $id, 'cleared' => $cleared, 'message' => 'บันทึกการสั่งหยุดแล้ว']);
        exit;
    }

    if ($action === 'cancel') {
        $id = (int)($input['id'] ?? 0);
        $upd = $pdo->prepare("UPDATE center_closures SET cancelled_at = NOW(), cancelled_by = :by WHERE id = :id AND cancelled_at IS NULL AND end_date >= CURRENT_DATE");
        $upd->execute([':by' => $by, ':id' => $id]);
        if (!$upd->rowCount()) {
            closureFail('ยกเลิกไม่ได้ (ไม่พบรายการ หรือถูกยกเลิก/สิ้นสุดไปแล้ว)', 404);
        }
        echo json_encode(['status' => 'success', 'message' => 'ยกเลิกการสั่งหยุดแล้ว']);
        exit;
    }

    closureFail('คำสั่งไม่ถูกต้อง');
} catch (Exception $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    http_response_code(500);
    // หน้านี้เป็นของแอดมินเท่านั้น จึงแจ้งสาเหตุจริงเพื่อให้แก้ได้ง่าย
    $msg = $e->getCode() === '42P01' ? 'ยังไม่ได้รันมิเกรชัน 022_center_closures.sql บนฐานข้อมูล' : 'เกิดข้อผิดพลาดของระบบ: ' . $e->getMessage();
    echo json_encode(['status' => 'error', 'message' => $msg]);
    error_log('closure_manage: ' . $e->getMessage());
}
