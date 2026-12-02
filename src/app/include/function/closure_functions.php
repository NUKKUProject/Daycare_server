<?php
// การสั่งหยุด/ปิดศูนย์ (ทั้งศูนย์ หรือเฉพาะบางห้อง) ใช้ร่วมกันระหว่างหน้าจัดการ ผู้ปกครอง และสคริปต์เช็กชื่อ

// เงื่อนไข SQL: เด็ก (alias ของตาราง children) อยู่ในวันที่ถูกสั่งหยุดหรือไม่
// $dateExpr ต้องเป็นนิพจน์ที่เชื่อถือได้ (เช่น CURRENT_DATE หรือ :param) ห้ามต่อสตริงจากผู้ใช้
function closureExistsSql(string $childAlias = 'c', string $dateExpr = 'CURRENT_DATE'): string
{
    return "EXISTS (SELECT 1 FROM center_closures z
                    WHERE z.cancelled_at IS NULL
                      AND $dateExpr BETWEEN z.start_date AND z.end_date
                      AND (z.scope = 'all' OR EXISTS (
                            SELECT 1 FROM center_closure_rooms r
                            WHERE r.closure_id = z.id AND r.child_group = $childAlias.child_group AND r.classroom = $childAlias.classroom)))";
}

// รายการหยุดที่มีผลกับห้องนี้ ตั้งแต่วันนี้ไปอีก $days วัน (สำหรับประกาศบนแดชบอร์ดผู้ปกครอง)
function closuresForRoom(PDO $pdo, ?string $childGroup, ?string $classroom, int $days = 14): array
{
    try {
        $stmt = $pdo->prepare("SELECT z.id, z.start_date, z.end_date, z.scope, z.reason
            FROM center_closures z
            WHERE z.cancelled_at IS NULL
              AND z.end_date >= CURRENT_DATE
              AND z.start_date <= CURRENT_DATE + CAST(:d AS integer)
              AND (z.scope = 'all' OR EXISTS (
                    SELECT 1 FROM center_closure_rooms r
                    WHERE r.closure_id = z.id AND r.child_group = :g AND r.classroom = :c))
            ORDER BY z.start_date, z.id");
        $stmt->execute([':d' => $days, ':g' => (string)$childGroup, ':c' => (string)$classroom]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        error_log('closuresForRoom: ' . $e->getMessage());
        return [];
    }
}

// รายการหยุดที่มีผลตั้งแต่วันนี้ไปอีก $days วัน สำหรับแอดมิน (ทั้งหมด) และครู (เฉพาะที่กระทบห้องที่ดูแล)
// $teacherId = null คือแอดมิน  คืนค่าพร้อมรายชื่อห้อง (rooms) ของรายการที่หยุดเฉพาะห้อง
function closuresForStaff(PDO $pdo, ?string $teacherId, int $days = 14): array
{
    try {
        require_once __DIR__ . '/dev_screening_functions.php';
        $sql = "SELECT z.id, z.start_date, z.end_date, z.scope, z.reason,
                       COALESCE((SELECT json_agg(json_build_object('child_group', r.child_group, 'classroom', r.classroom) ORDER BY r.child_group, r.classroom)
                                 FROM center_closure_rooms r WHERE r.closure_id = z.id), '[]'::json) AS rooms
                FROM center_closures z
                WHERE z.cancelled_at IS NULL AND z.end_date >= CURRENT_DATE AND z.start_date <= CURRENT_DATE + CAST(:d AS integer)";
        $params = [':d' => $days];
        if ($teacherId !== null) {
            $sql .= " AND (z.scope = 'all' OR EXISTS (
                        SELECT 1 FROM center_closure_rooms r JOIN children c ON c.child_group = r.child_group AND c.classroom = r.classroom
                        WHERE r.closure_id = z.id" . devScreeningTeacherScopeSql() . "))";
            $params[':teacher_id'] = $teacherId;
        }
        $stmt = $pdo->prepare($sql . " ORDER BY z.start_date, z.id");
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($rows as &$r) {
            $r['rooms'] = json_decode($r['rooms'], true) ?: [];
        }
        return $rows;
    } catch (Exception $e) {
        error_log('closuresForStaff: ' . $e->getMessage());
        return [];
    }
}
