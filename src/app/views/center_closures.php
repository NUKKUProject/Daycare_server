<?php
include __DIR__ . '/../include/auth/auth.php';
checkUserRole(['admin']);
include __DIR__ . '/partials/Header.php';
include __DIR__ . '/../include/auth/auth_navbar.php';
require_once __DIR__ . '/../include/function/pages_referen.php';
require_once __DIR__ . '/../include/auth/auth_dashboard.php';
?>

<style>
    .cc-card { background: #fff; border-radius: 12px; box-shadow: 0 2px 12px rgba(0, 0, 0, .06); padding: 1.1rem 1.25rem; margin-bottom: 1rem; }
    .cc-title { font-size: 1.5rem; font-weight: 700; color: #0f2460; margin: 0; }
    .cc-sub { font-size: .85rem; color: #64748b; margin-top: .15rem; }
    .cc-grid { display: grid; grid-template-columns: minmax(0, 5fr) minmax(0, 7fr); gap: 1rem; align-items: start; }
    @media (max-width: 992px) { .cc-grid { grid-template-columns: minmax(0, 1fr); } }
    .cc-step { font-weight: 700; color: #0f2460; margin-bottom: .5rem; display: flex; align-items: center; gap: .5rem; }
    .cc-step .n { background: #1e4db7; color: #fff; width: 24px; height: 24px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: .8rem; }
    .cc-label { display: block; font-size: .78rem; font-weight: 700; color: #475569; margin-bottom: .2rem; }
    .cc-quick { display: flex; flex-wrap: wrap; gap: .4rem; margin-bottom: .6rem; }
    .cc-quick button { border: 1.5px solid #e2e8f0; background: #fff; color: #475569; border-radius: 999px; padding: .2rem .8rem; font-size: .8rem; font-weight: 700; }
    .cc-quick button:hover { border-color: #1e4db7; color: #1e4db7; }
    .cc-dates { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .6rem; }
    @media (max-width: 576px) { .cc-dates { grid-template-columns: minmax(0, 1fr); } }
    .cc-scope { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .6rem; }
    .cc-scope label { border: 2px solid #e2e8f0; border-radius: 12px; padding: .65rem .8rem; cursor: pointer; display: block; transition: all .15s; }
    .cc-scope input { display: none; }
    .cc-scope .t { font-weight: 700; color: #334155; } .cc-scope small { color: #64748b; }
    .cc-scope label:has(input:checked) { border-color: #dc2626; background: #fef2f2; }
    .cc-scope label:has(input:checked) .t { color: #b91c1c; }
    .cc-rooms { margin-top: .7rem; max-height: 320px; overflow: auto; display: grid; gap: .6rem; }
    .cc-grp { border: 1px solid #e2e8f0; border-radius: 12px; background: #f8fafc; padding: .6rem .75rem .7rem; }
    .cc-grp-h { display: flex; align-items: center; justify-content: space-between; gap: .5rem; margin-bottom: .45rem; }
    .cc-grp-h .gn { font-weight: 700; color: #0f2460; font-size: .9rem; }
    .cc-grp-h .gn small { color: #94a3b8; font-weight: 600; margin-left: .35rem; }
    .cc-all { border: 1.5px solid #cbd5e1; background: #fff; color: #475569; border-radius: 999px; font-size: .74rem; font-weight: 700; padding: 1px 10px; cursor: pointer; }
    .cc-all:hover { border-color: #dc2626; color: #dc2626; }
    .cc-all.on { background: #dc2626; border-color: #dc2626; color: #fff; }
    .cc-rl { display: flex; flex-wrap: wrap; gap: .4rem; }
    .cc-chipbox { position: relative; margin: 0; cursor: pointer; }
    .cc-chipbox input { position: absolute; opacity: 0; pointer-events: none; }
    .cc-chipbox span { display: inline-flex; align-items: center; gap: .3rem; background: #fff; border: 1.5px solid #e2e8f0; border-radius: 999px; padding: .25rem .85rem; font-size: .85rem; font-weight: 600; color: #475569; transition: all .12s; user-select: none; }
    .cc-chipbox span::before { content: ''; width: 14px; height: 14px; border-radius: 50%; border: 1.5px solid #cbd5e1; background: #fff; flex-shrink: 0; transition: all .12s; }
    .cc-chipbox:hover span { border-color: #fca5a5; }
    .cc-chipbox input:focus-visible + span { outline: 2px solid #1e4db7; outline-offset: 2px; }
    .cc-chipbox input:checked + span { background: #fee2e2; border-color: #f87171; color: #b91c1c; font-weight: 700; }
    .cc-chipbox input:checked + span::before { border-color: #dc2626; background: #dc2626 url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3E%3Cpath fill='none' stroke='white' stroke-width='2.4' stroke-linecap='round' stroke-linejoin='round' d='M3.5 8.5l3 3 6-6.5'/%3E%3C/svg%3E") center/10px no-repeat; }
    .cc-submit { width: 100%; background: #dc2626; border: 0; color: #fff; font-weight: 700; border-radius: 10px; padding: .65rem; margin-top: .9rem; }
    .cc-submit:hover { background: #b91c1c; } .cc-submit:disabled { opacity: .6; }
    .cc-tabs { display: flex; gap: .4rem; margin-bottom: .8rem; }
    .cc-tab { border: 1.5px solid #e2e8f0; background: #fff; color: #475569; border-radius: 999px; padding: .3rem 1rem; font-weight: 700; font-size: .85rem; }
    .cc-tab.active { background: #1e4db7; border-color: #1e4db7; color: #fff; }
    .cc-item { border: 1px solid #e2e8f0; border-left: 5px solid #dc2626; border-radius: 12px; padding: .75rem .9rem; margin-bottom: .6rem; }
    .cc-item.part { border-left-color: #f59e0b; } .cc-item.off { border-left-color: #cbd5e1; opacity: .7; }
    .cc-item .d { font-weight: 700; color: #0f2460; }
    .cc-item .r { color: #334155; margin-top: .15rem; }
    .cc-item .m { color: #64748b; font-size: .76rem; margin-top: .25rem; }
    .cc-chip { font-size: .72rem; font-weight: 700; padding: 2px 10px; border-radius: 999px; margin-right: .3rem; }
    .cc-chip.all { background: #fee2e2; color: #b91c1c; } .cc-chip.rooms { background: #fef3c7; color: #b45309; }
    .cc-chip.now { background: #dc2626; color: #fff; } .cc-chip.cx { background: #e5e7eb; color: #64748b; }
    .cc-roomtags { margin-top: .35rem; display: flex; flex-wrap: wrap; gap: .3rem; }
    .cc-roomtags span { background: #fff7ed; border: 1px solid #fed7aa; color: #c2410c; font-size: .74rem; font-weight: 700; border-radius: 999px; padding: 0 .6rem; }
    .cc-cancel { border: 1.5px solid #fecaca; background: #fef2f2; color: #b91c1c; border-radius: 999px; font-size: .78rem; font-weight: 700; padding: 3px 12px; }
    .cc-cancel:hover { background: #dc2626; color: #fff; }
    .cc-empty { text-align: center; padding: 2rem 1rem; color: #64748b; }
    .cc-pager { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .5rem; margin-top: .6rem; }
    .cc-pager .info { color: #64748b; font-size: .82rem; }
    .cc-pager .btns { display: flex; gap: .3rem; align-items: center; }
    .cc-pager button { min-width: 34px; height: 34px; border: 1.5px solid #e2e8f0; background: #fff; color: #475569; border-radius: 10px; font-weight: 700; font-size: .85rem; }
    .cc-pager button:hover:not(:disabled):not(.on) { border-color: #1e4db7; color: #1e4db7; }
    .cc-pager button.on { background: #1e4db7; border-color: #1e4db7; color: #fff; }
    .cc-pager button:disabled { opacity: .45; cursor: not-allowed; }
    .cc-pager .gap { color: #94a3b8; padding: 0 .2rem; }
</style>

<main class="main-content">
    <div class="container-fluid px-4">
        <div class="mb-3">
            <h2 class="cc-title">สั่งหยุด / ปิดศูนย์</h2>
            <div class="cc-sub">ระบุช่วงวันที่และเหตุผล เลือกหยุดทั้งศูนย์หรือเฉพาะบางห้อง ผู้ปกครองจะเห็นประกาศบนแดชบอร์ด และวันที่หยุดจะไม่ถูกนับเป็นขาดเรียน</div>
        </div>

        <div class="cc-grid">
            <div class="cc-card">
                <div class="cc-step"><span class="n">1</span>วันที่หยุด</div>
                <div class="cc-quick">
                    <button type="button" data-q="today">วันนี้</button>
                    <button type="button" data-q="tomorrow">พรุ่งนี้</button>
                    <button type="button" data-q="week">ทั้งสัปดาห์นี้</button>
                </div>
                <div class="cc-dates">
                    <div><label class="cc-label" for="cStart">ตั้งแต่วันที่</label><input type="date" id="cStart" class="form-control"></div>
                    <div><label class="cc-label" for="cEnd">ถึงวันที่</label><input type="date" id="cEnd" class="form-control"></div>
                </div>

                <div class="cc-step mt-3"><span class="n">2</span>หยุดใคร</div>
                <div class="cc-scope">
                    <label><input type="radio" name="scope" value="all" checked><div class="t"><i class="bi bi-building me-1"></i>ทั้งศูนย์</div><small>ปิดทุกห้อง</small></label>
                    <label><input type="radio" name="scope" value="rooms"><div class="t"><i class="bi bi-door-closed me-1"></i>เฉพาะบางห้อง</div><small>ศูนย์เปิด แต่ห้องที่เลือกหยุด</small></label>
                </div>
                <div class="cc-rooms" id="cRooms" style="display:none"></div>

                <div class="cc-step mt-3"><span class="n">3</span>เหตุผล</div>
                <textarea id="cReason" class="form-control" rows="3" maxlength="300" placeholder="เช่น วันหยุดนักขัตฤกษ์ / ซ่อมแซมอาคาร / พบการระบาดของโรคมือเท้าปากในห้อง..."></textarea>

                <button type="button" class="cc-submit" id="cSubmit"><i class="bi bi-slash-circle me-1"></i>สั่งหยุด</button>
            </div>

            <div class="cc-card">
                <div class="cc-tabs">
                    <button type="button" class="cc-tab active" data-show="upcoming">วันนี้เป็นต้นไป</button>
                    <button type="button" class="cc-tab" data-show="past">ที่ผ่านมา / ยกเลิก</button>
                </div>
                <div id="cList"></div>
                <nav class="cc-pager" id="cPager" aria-label="เลือกหน้า"></nav>
            </div>
        </div>
    </div>
</main>

<script>
    const API = '../include/process/closure_manage.php';
    const XHR = { 'X-Requested-With': 'XMLHttpRequest' };
    const $ = (id) => document.getElementById(id);
    const esc = (v) => String(v ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    const thai = (s) => new Date(String(s).slice(0, 10) + 'T00:00:00').toLocaleDateString('th-TH', { weekday: 'short', day: 'numeric', month: 'short', year: '2-digit' });
    const thaiDt = (s) => new Date(String(s).replace(' ', 'T')).toLocaleString('th-TH', { day: 'numeric', month: 'short', year: '2-digit', hour: '2-digit', minute: '2-digit' });
    const iso = (d) => `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
    let show = 'upcoming', page = 1, todayStr = '', ROOMS = [];

    function setQuick(q) {
        const d = new Date();
        if (q === 'tomorrow') d.setDate(d.getDate() + 1);
        $('cStart').value = iso(d);
        if (q === 'week') { const e = new Date(d); e.setDate(e.getDate() + ((5 - e.getDay() + 7) % 7)); $('cEnd').value = iso(e < d ? d : e); }
        else $('cEnd').value = iso(d);
    }

    function renderRooms() {
        const byG = {};
        ROOMS.forEach((r) => { (byG[r.child_group] = byG[r.child_group] || []).push(r.classroom_name); });
        $('cRooms').innerHTML = Object.keys(byG).length ? Object.entries(byG).map(([g, list]) =>
            `<div class="cc-grp" data-g="${esc(g)}"><div class="cc-grp-h"><span class="gn"><i class="bi bi-people me-1"></i>${esc(g)}<small>${list.length} ห้อง</small></span>` +
            `<button type="button" class="cc-all" data-g="${esc(g)}">เลือกทั้งกลุ่ม</button></div><div class="cc-rl">` +
            list.map((n) => `<label class="cc-chipbox"><input type="checkbox" class="cr" data-g="${esc(g)}" data-c="${esc(n)}"><span>${esc(n)}</span></label>`).join('') + '</div></div>').join('')
            : '<div class="text-muted small">ไม่พบห้องเรียน</div>';
    }

    // ปุ่ม "เลือกทั้งกลุ่ม" ให้สะท้อนว่าห้องในกลุ่มถูกเลือกครบหรือยัง
    function syncGroupButtons() {
        document.querySelectorAll('.cc-grp').forEach((grp) => {
            const boxes = [...grp.querySelectorAll('.cr')], all = boxes.length > 0 && boxes.every((c) => c.checked);
            const b = grp.querySelector('.cc-all');
            b.classList.toggle('on', all);
            b.textContent = all ? 'ยกเลิกทั้งกลุ่ม' : 'เลือกทั้งกลุ่ม';
        });
    }

    // รายชื่อห้องโหลดแยกจากรายการหยุด เพื่อให้เลือกห้องได้แม้รายการหยุดโหลดไม่สำเร็จ
    async function loadRoomList() {
        try {
            const res = await fetch(`${API}?action=rooms`, { headers: XHR });
            const data = await res.json();
            if (data.status !== 'success') throw new Error(data.message || 'โหลดห้องไม่สำเร็จ');
            ROOMS = data.rooms;
            renderRooms();
        } catch (e) { $('cRooms').innerHTML = `<div class="text-danger small">${esc(e.message)}</div>`; }
    }

    function renderPager(d) {
        const nav = $('cPager');
        if (!d.total) { nav.innerHTML = ''; return; }
        const from = (d.page - 1) * d.per_page + 1, to = Math.min(d.page * d.per_page, d.total);
        const nums = [];
        for (let p = 1; p <= d.pages; p++) if (p === 1 || p === d.pages || Math.abs(p - d.page) <= 1) nums.push(p);
        let btns = '', last = 0;
        nums.forEach((p) => { if (p - last > 1) btns += '<span class="gap">…</span>'; btns += `<button type="button" data-p="${p}" class="${p === d.page ? 'on' : ''}">${p}</button>`; last = p; });
        nav.innerHTML = `<span class="info">แสดง ${from}-${to} จาก ${d.total} รายการ</span>` + (d.pages > 1
            ? `<div class="btns"><button type="button" data-p="${d.page - 1}" ${d.page <= 1 ? 'disabled' : ''} aria-label="หน้าก่อนหน้า"><i class="bi bi-chevron-left"></i></button>${btns}<button type="button" data-p="${d.page + 1}" ${d.page >= d.pages ? 'disabled' : ''} aria-label="หน้าถัดไป"><i class="bi bi-chevron-right"></i></button></div>` : '');
    }

    async function load() {
        const box = $('cList');
        try {
            const res = await fetch(`${API}?show=${show}&page=${page}`, { headers: XHR });
            const data = await res.json();
            if (data.status !== 'success') throw new Error(data.message || 'โหลดไม่สำเร็จ');
            todayStr = data.today;
            page = data.page; renderPager(data);
            if (!data.rows.length) { box.innerHTML = `<div class="cc-empty">${show === 'upcoming' ? 'ยังไม่มีการสั่งหยุดล่วงหน้า' : 'ไม่มีรายการ'}</div>`; return; }
            box.innerHTML = data.rows.map((r) => {
                const range = r.start_date === r.end_date ? thai(r.start_date) : `${thai(r.start_date)} - ${thai(r.end_date)}`;
                const cancelled = !!r.cancelled_at;
                const now = !cancelled && r.start_date <= todayStr && r.end_date >= todayStr;
                const rooms = r.scope === 'rooms' ? `<div class="cc-roomtags">${r.rooms.map((x) => `<span>${esc(x.child_group)} · ${esc(x.classroom)}</span>`).join('')}</div>` : '';
                const canCancel = !cancelled && r.end_date >= todayStr;
                return `<div class="cc-item ${cancelled ? 'off' : (r.scope === 'rooms' ? 'part' : '')}">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <div><span class="cc-chip ${r.scope}">${r.scope === 'all' ? 'ทั้งศูนย์' : 'เฉพาะห้อง'}</span>${now ? '<span class="cc-chip now">หยุดอยู่ตอนนี้</span>' : ''}${cancelled ? '<span class="cc-chip cx">ยกเลิกแล้ว</span>' : ''}
                            <div class="d mt-1">${range}</div></div>
                        ${canCancel ? `<button type="button" class="cc-cancel" data-id="${esc(r.id)}">ยกเลิก</button>` : ''}
                    </div>
                    <div class="r">${esc(r.reason)}</div>${rooms}
                    <div class="m">สั่งโดย ${esc(r.created_by || '-')} · ${thaiDt(r.created_at)}${cancelled ? ` · ยกเลิกโดย ${esc(r.cancelled_by || '-')}` : ''}</div>
                </div>`;
            }).join('');
        } catch (e) { box.innerHTML = `<div class="cc-empty text-danger">${esc(e.message)}</div>`; }
    }

    async function submit() {
        const scope = document.querySelector('input[name=scope]:checked').value;
        const rooms = [...document.querySelectorAll('.cr:checked')].map((c) => ({ child_group: c.dataset.g, classroom: c.dataset.c }));
        const start = $('cStart').value, end = $('cEnd').value, reason = $('cReason').value.trim();
        if (!start || !end) return Swal.fire({ icon: 'warning', title: 'กรุณาระบุวันที่ให้ครบ', confirmButtonText: 'ตกลง' });
        if (end < start) return Swal.fire({ icon: 'warning', title: 'วันที่สิ้นสุดต้องไม่ก่อนวันที่เริ่มหยุด', confirmButtonText: 'ตกลง' });
        if (scope === 'rooms' && !rooms.length) return Swal.fire({ icon: 'warning', title: 'กรุณาเลือกห้องที่หยุด', confirmButtonText: 'ตกลง' });
        if (!reason) return Swal.fire({ icon: 'warning', title: 'กรุณาระบุเหตุผล', confirmButtonText: 'ตกลง' });

        const who = scope === 'all' ? 'ทั้งศูนย์' : `${rooms.length} ห้อง`;
        const ok = await Swal.fire({
            icon: 'warning', title: 'ยืนยันสั่งหยุด?',
            html: `<div><b>${who}</b></div><div>${start === end ? thai(start) : thai(start) + ' - ' + thai(end)}</div><div class="text-muted small mt-1">${esc(reason)}</div>`,
            showCancelButton: true, confirmButtonText: 'สั่งหยุด', cancelButtonText: 'ยกเลิก', confirmButtonColor: '#dc2626'
        });
        if (!ok.isConfirmed) return;
        $('cSubmit').disabled = true;
        try {
            const r = await fetch(API, { method: 'POST', headers: { 'Content-Type': 'application/json', ...XHR }, body: JSON.stringify({ action: 'create', start_date: start, end_date: end, scope, rooms, reason }) });
            const data = await r.json();
            if (data.status !== 'success') throw new Error(data.message || 'บันทึกไม่สำเร็จ');
            Swal.fire({ icon: 'success', title: data.message, timer: 1600, showConfirmButton: false });
            $('cReason').value = ''; document.querySelectorAll('.cr:checked').forEach((c) => (c.checked = false)); syncGroupButtons();
            show = 'upcoming'; page = 1; document.querySelectorAll('.cc-tab').forEach((t) => t.classList.toggle('active', t.dataset.show === show));
            load();
        } catch (e) { Swal.fire({ icon: 'error', title: 'บันทึกไม่สำเร็จ', text: e.message, confirmButtonText: 'ตกลง' }); }
        $('cSubmit').disabled = false;
    }

    document.addEventListener('DOMContentLoaded', () => {
        setQuick('today');
        document.querySelectorAll('[data-q]').forEach((b) => b.addEventListener('click', () => setQuick(b.dataset.q)));
        document.querySelectorAll('input[name=scope]').forEach((r) => r.addEventListener('change', () => { $('cRooms').style.display = r.value === 'rooms' && r.checked ? '' : 'none'; }));
        $('cRooms').addEventListener('click', (e) => {
            const b = e.target.closest('.cc-all'); if (!b) return;
            const boxes = [...document.querySelectorAll(`.cr[data-g="${CSS.escape(b.dataset.g)}"]`)];
            const turnOn = !boxes.every((c) => c.checked);
            boxes.forEach((c) => (c.checked = turnOn));
            syncGroupButtons();
        });
        $('cRooms').addEventListener('change', syncGroupButtons);
        loadRoomList();
        $('cSubmit').addEventListener('click', submit);
        document.querySelectorAll('.cc-tab').forEach((t) => t.addEventListener('click', () => {
            show = t.dataset.show; page = 1; document.querySelectorAll('.cc-tab').forEach((x) => x.classList.toggle('active', x === t)); load();
        }));
        $('cPager').addEventListener('click', (e) => {
            const b = e.target.closest('button[data-p]'); if (!b || b.disabled) return;
            page = Number(b.dataset.p); load();
            $('cList').scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
        $('cList').addEventListener('click', async (e) => {
            const b = e.target.closest('.cc-cancel'); if (!b) return;
            const ok = await Swal.fire({ icon: 'question', title: 'ยกเลิกการสั่งหยุดนี้?', showCancelButton: true, confirmButtonText: 'ยกเลิกการหยุด', cancelButtonText: 'ไม่', confirmButtonColor: '#dc2626' });
            if (!ok.isConfirmed) return;
            try {
                const r = await fetch(API, { method: 'POST', headers: { 'Content-Type': 'application/json', ...XHR }, body: JSON.stringify({ action: 'cancel', id: Number(b.dataset.id) }) });
                const data = await r.json();
                if (data.status !== 'success') throw new Error(data.message);
                Swal.fire({ icon: 'success', title: data.message, timer: 1400, showConfirmButton: false });
            } catch (err) { Swal.fire({ icon: 'error', title: 'ยกเลิกไม่สำเร็จ', text: err.message, confirmButtonText: 'ตกลง' }); }
            load();
        });
        load();
    });
</script>
</body>
</html>
