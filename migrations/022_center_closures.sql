-- วิธีรัน: เลือกทั้งไฟล์แล้วสั่ง Execute Script (DBeaver: Alt+X)
--
-- การสั่งหยุด/ปิดศูนย์: แอดมินระบุช่วงวันที่ + เหตุผล และเลือกว่าหยุดทั้งศูนย์ หรือเฉพาะบางห้อง
-- scope: all = ทั้งศูนย์, rooms = เฉพาะห้องที่ระบุในตาราง center_closure_rooms
-- วันที่ถูกสั่งหยุด ระบบจะไม่สร้างแถวเช็กชื่อ/ไม่ถือว่าขาดเรียน และผู้ปกครองเห็นประกาศบนแดชบอร์ด

CREATE TABLE IF NOT EXISTS center_closures (
    id           SERIAL PRIMARY KEY,
    start_date   DATE NOT NULL,
    end_date     DATE NOT NULL,
    scope        VARCHAR(10) NOT NULL DEFAULT 'all' CHECK (scope IN ('all', 'rooms')),
    reason       TEXT NOT NULL,
    created_by   VARCHAR(100),
    created_at   TIMESTAMP NOT NULL DEFAULT NOW(),
    cancelled_at TIMESTAMP,
    cancelled_by VARCHAR(100),
    CHECK (end_date >= start_date)
);

CREATE TABLE IF NOT EXISTS center_closure_rooms (
    closure_id  INTEGER NOT NULL REFERENCES center_closures(id) ON DELETE CASCADE,
    child_group VARCHAR(100) NOT NULL,
    classroom   VARCHAR(100) NOT NULL,
    PRIMARY KEY (closure_id, child_group, classroom)
);

CREATE INDEX IF NOT EXISTS idx_center_closures_dates ON center_closures (start_date, end_date) WHERE cancelled_at IS NULL;
