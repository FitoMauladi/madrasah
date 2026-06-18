<script>
    /* ══ STATE ══ */
    const db = { guruId: null, guruName: '', guruMapel: '', siswa: [], kelas: [], mapel: [], nilai: [], absensi: [], jadwal: [], pengumuman: [] };
    let editingAbsensiId = null;

    /* ══ HELPERS ══ */
    const CSRF = () => document.querySelector('meta[name="csrf-token"]').content;

    function asArray(data) {
        if (Array.isArray(data)) return data;
        if (Array.isArray(data?.data)) return data.data;
        if (Array.isArray(data?.items)) return data.items;
        if (Array.isArray(data?.results)) return data.results;
        if (Array.isArray(data?.announcements)) return data.announcements;
        if (Array.isArray(data?.schedules)) return data.schedules;
        if (Array.isArray(data?.students)) return data.students;
        if (Array.isArray(data?.classes)) return data.classes;
        if (Array.isArray(data?.subjects)) return data.subjects;
        if (Array.isArray(data?.grades)) return data.grades;
        if (Array.isArray(data?.attendances)) return data.attendances;
        return [];
    }

    async function fetchJson(url, options = {}) {
        const res = await fetch(url, options);
        const text = await res.text();
        if (!res.ok) throw new Error(text || `HTTP ${res.status}`);
        if (!text) return null;
        try { return JSON.parse(text); } catch (e) { throw new Error(`Response ${url} bukan JSON valid`); }
    }

    const textOf = (value, fallback = '') => String(value ?? fallback);
    const numOf = (value, fallback = 0) => Number(value ?? fallback) || fallback;
    function getPredikat(n) { if (n >= 9) return ['A', 'predikat-a']; if (n >= 7.5) return ['B', 'predikat-b']; if (n >= 6) return ['C', 'predikat-c']; return ['D', 'predikat-d']; }

    /* ══ NILAI / RAPORT CONSTANTS ══ */
    const _BIDANG_STUDI_FALLBACK = ['Alqur\'an / Iqro','Tajwid','Fiqih','Tauhid','Aqidah Akhlak','Tarikh Islam / Sejarah','Hisab','Hafalan Surat Pendek','Hadits / Menulis','Bahasa Arab','Gambar','Hafalan Do\'a','Imla','Khot','Berhitung','Kreatif'];
    function getBidangStudi() { const n = (db?.mapel ?? []).map(m => m.name).filter(Boolean); return n.length ? n : _BIDANG_STUDI_FALLBACK; }
    const HAFALAN_SURAT = ['Al Fatihah','An Nas','Al Falaq','Al Ikhlas','Al Lahab','Al Nasr','Al Kausar','Al Kafirun','Al Maun','Al Quroisy','Al Fiil','Al Ashr','Al Humazah','Al Takasur','Al Qoriah','Al Adiyat','Al Zalzalah','Al Bayyinah','Al Qodr','Al Alaq','Al Tiin','Al Insyirah','Ad-Dhuha','Al Lail','Asy-Syams','Al Balad','Al Fajr','Al Ghasyiyah','Al A\'la','At-Thariq'];
    let editingNilaiIdx = -1;

    function nilaiAvg(bidang, sem) {
        const vals = (bidang ?? []).map(b => parseFloat(b[sem])).filter(v => !isNaN(v));
        return vals.length ? Math.round(vals.reduce((a,b) => a+b, 0) / vals.length * 100) / 100 : null;
    }
    // Rata-rata keseluruhan (gabung sem1 + sem2) — dipakai ringkasan dashboard agar
    // tetap muncul apa pun semester yang diisi guru.
    function nilaiAvgOverall(bidang) {
        const vals = (bidang ?? []).flatMap(b => [parseFloat(b.sem1), parseFloat(b.sem2)]).filter(v => !isNaN(v));
        return vals.length ? Math.round(vals.reduce((a,b) => a+b, 0) / vals.length * 100) / 100 : null;
    }
    function hafalanCount(hafalan, sem) { return (hafalan ?? []).filter(h => h[sem] === 'Hafal').length; }

    function switchNilaiTab(tab, btn) {
        document.querySelectorAll('#modal-nilai .tab-pane').forEach(p => p.classList.remove('active'));
        document.querySelectorAll('#modal-nilai .modal-tab-btn').forEach(b => b.classList.remove('active'));
        document.getElementById('tab-' + tab).classList.add('active');
        btn.classList.add('active');
    }

    function updateRaportTotals() {
        let s1=0,c1=0,s2=0,c2=0;
        getBidangStudi().forEach((_,i) => { const v1=parseFloat(document.getElementById('bs-sem1-'+i)?.value), v2=parseFloat(document.getElementById('bs-sem2-'+i)?.value); if(!isNaN(v1)){s1+=v1;c1++;} if(!isNaN(v2)){s2+=v2;c2++;} });
        document.getElementById('total-sem1').textContent = c1 ? s1.toFixed(1) : '-';
        document.getElementById('total-sem2').textContent = c2 ? s2.toFixed(1) : '-';
        document.getElementById('avg-sem1').textContent = c1 ? (s1/c1).toFixed(2) : '-';
        document.getElementById('avg-sem2').textContent = c2 ? (s2/c2).toFixed(2) : '-';
    }

    function renderNilaiRaportRows(prefill) {
        document.getElementById('raport-bidang-body').innerHTML = getBidangStudi().map((nama,i) => {
            const bs=prefill?.bidangStudi?.find(b=>b.nama===nama)??{}; const v1=bs.sem1??'',v2=bs.sem2??'',sar=bs.saran??'';
            return `<tr><td class="sn">${i+1}</td><td class="bs-name">${nama}</td>
                <td style="text-align:center"><input class="raport-num-input" id="bs-sem1-${i}" type="number" min="0" max="10" step="0.1" value="${v1}" placeholder="-" oninput="updateRaportTotals()"></td>
                <td style="text-align:center"><input class="raport-num-input" id="bs-sem2-${i}" type="number" min="0" max="10" step="0.1" value="${v2}" placeholder="-" oninput="updateRaportTotals()"></td>
                <td><input class="raport-saran-input" id="bs-saran-${i}" type="text" value="${sar}" placeholder="—"></td></tr>`;
        }).join(''); updateRaportTotals();
    }

    function updateHafalanSelColor(sel) {
        sel.className = 'hafalan-sel';
        if (sel.value === 'Hafal') sel.classList.add('h-hafal');
        else if (sel.value === 'Kurang Hafal') sel.classList.add('h-kurang');
        else if (sel.value === 'Belum Hafal') sel.classList.add('h-belum');
    }

    function renderHafalanRows(prefill) {
        document.getElementById('raport-hafalan-body').innerHTML = HAFALAN_SURAT.map((nama,i) => {
            const h=prefill?.hafalanSurat?.[i]??{}; const s1=h.sem1??'',s2=h.sem2??'';
            const mkOpts = (cur) => ['','Hafal','Kurang Hafal','Belum Hafal'].map(v=>`<option value="${v}" ${v===cur?'selected':''}>${v||'—'}</option>`).join('');
            return `<tr><td class="sn">${i+1}</td><td class="bs-name">${nama}</td>
                <td><select class="hafalan-sel" id="hfl-sem1-${i}" onchange="updateHafalanSelColor(this)">${mkOpts(s1)}</select></td>
                <td><select class="hafalan-sel" id="hfl-sem2-${i}" onchange="updateHafalanSelColor(this)">${mkOpts(s2)}</select></td></tr>`;
        }).join('');
        document.querySelectorAll('#raport-hafalan-body .hafalan-sel').forEach(updateHafalanSelColor);
    }

    function openModalNilai(idx = -1) {
        editingNilaiIdx = idx;
        document.getElementById('modal-nilai-title').textContent = idx >= 0 ? 'Edit Nilai Siswa' : 'Input Nilai Siswa';
        const p = idx >= 0 ? normalizeNilai(db.nilai[idx]) : null;
        document.getElementById('nilai-kelas').value = p?.kelas ?? '';
        loadSiswaForNilaiModal();
        setTimeout(() => { document.getElementById('nilai-siswa').value = p?.siswa ?? ''; }, 50);
        document.getElementById('nilai-tahun-ajaran').value = p?.tahunAjaran ?? '';
        document.getElementById('rekap-ranking-sem1').value = p?.rekap?.rankingSem1 ?? '';
        document.getElementById('rekap-ranking-sem2').value = p?.rekap?.rankingSem2 ?? '';
        document.getElementById('rekap-praktek').value = p?.rekap?.praktekIbadah ?? '';
        document.getElementById('rekap-sakit').value = p?.rekap?.sakit ?? 0;
        document.getElementById('rekap-izin').value = p?.rekap?.izin ?? 0;
        document.getElementById('rekap-alpa').value = p?.rekap?.alpa ?? 0;
        document.getElementById('rekap-saran').value = p?.rekap?.saran ?? '';
        document.querySelectorAll('#modal-nilai .modal-tab-btn').forEach((b,i) => b.classList.toggle('active', i===0));
        document.querySelectorAll('#modal-nilai .tab-pane').forEach((p,i) => p.classList.toggle('active', i===0));
        renderNilaiRaportRows(p); renderHafalanRows(p); openModal('modal-nilai');
    }

    function loadSiswaForNilaiModal() {
        const kelas = document.getElementById('nilai-kelas').value;
        const list = kelas ? db.siswa.filter(s => s.class_name === kelas) : db.siswa;
        const sel = document.getElementById('nilai-siswa');
        sel.innerHTML = '<option value="">-- Pilih Siswa --</option>' + list.map(s => `<option value="${s.name}" data-id="${s.id}">${s.name}</option>`).join('');
    }
    function confirmDialog({ title = 'Konfirmasi', message = '', confirmText = 'Hapus', cancelText = 'Batal', danger = true } = {}) {
        return new Promise(resolve => {
            let ov = document.getElementById('confirm-overlay');
            if (!ov) {
                ov = document.createElement('div');
                ov.id = 'confirm-overlay';
                ov.className = 'modal-overlay';
                ov.innerHTML = `<div class="modal confirm-modal">
                    <div class="confirm-ico"><svg viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg></div>
                    <h3></h3><p></p>
                    <div class="confirm-actions">
                        <button type="button" class="btn btn-secondary" data-act="cancel"></button>
                        <button type="button" class="btn btn-danger" data-act="ok"></button>
                    </div></div>`;
                document.body.appendChild(ov);
            }
            ov.querySelector('h3').textContent = title;
            ov.querySelector('p').textContent = message;
            const okBtn = ov.querySelector('[data-act="ok"]');
            const cancelBtn = ov.querySelector('[data-act="cancel"]');
            okBtn.textContent = confirmText;
            cancelBtn.textContent = cancelText;
            okBtn.className = 'btn ' + (danger ? 'btn-danger' : 'btn-primary');
            ov.querySelector('.confirm-ico').className = 'confirm-ico' + (danger ? '' : ' info');
            const done = (val) => {
                ov.classList.remove('open');
                okBtn.onclick = cancelBtn.onclick = ov.onclick = null;
                document.removeEventListener('keydown', onKey);
                resolve(val);
            };
            const onKey = (e) => { if (e.key === 'Escape') done(false); else if (e.key === 'Enter') done(true); };
            okBtn.onclick = () => done(true);
            cancelBtn.onclick = () => done(false);
            ov.onclick = (e) => { if (e.target === ov) done(false); };
            document.addEventListener('keydown', onKey);
            ov.classList.add('open');
            setTimeout(() => okBtn.focus(), 30);
        });
    }
    function toast(msg, type = 'success') {
        const el = document.createElement('div');
        el.className = `toast ${type}`;
        const icon = type === 'success'
            ? '<svg viewBox="0 0 24 24"><path d="M20 6L9 17l-5-5"/></svg>'
            : '<svg viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>';
        el.innerHTML = icon + '<span></span>';
        el.querySelector('span').textContent = msg;
        document.getElementById('toast-container').appendChild(el);
        setTimeout(() => { el.style.transition = 'opacity .3s ease, transform .3s ease'; requestAnimationFrame(() => { el.style.opacity = '0'; el.style.transform = 'translateX(20px)'; }); setTimeout(() => el.remove(), 350); }, 3000);
    }
    /* ══ COUNT-UP (unified — easeOutExpo, smooth rAF) ══ */
    function animateCount(el, target, duration = 1100, decimals = 0) {
        if (!el) return;
        el.closest('.stat-box')?.classList.remove('loading');
        const start = parseFloat(String(el.textContent).replace(/[^\d.-]/g, '')) || 0;
        target = Number(target) || 0;
        if (start === target) { el.textContent = decimals ? target.toFixed(decimals) : target; return; }
        const t0 = performance.now();
        const ease = t => (t === 1 ? 1 : 1 - Math.pow(2, -10 * t)); /* easeOutExpo */
        (function frame(now) {
            const p = Math.min(((now || performance.now()) - t0) / duration, 1);
            const cur = start + (target - start) * ease(p);
            el.textContent = decimals ? cur.toFixed(decimals) : Math.round(cur);
            if (p < 1) { requestAnimationFrame(frame); }
            else {
                el.textContent = decimals ? target.toFixed(decimals) : target;
                el.classList.add('counting');
                setTimeout(() => el.classList.remove('counting'), 300);
            }
        })(performance.now());
    }
    function startProgress() { const bar = document.getElementById('progress-bar'); bar.style.opacity = '1'; bar.style.width = '0'; let w = 0; const iv = setInterval(() => { w += Math.random() * 15; if (w > 85) clearInterval(iv); bar.style.width = Math.min(w, 85) + '%' }, 120); return () => { clearInterval(iv); bar.style.width = '100%'; setTimeout(() => { bar.style.opacity = '0'; bar.style.width = '0' }, 400); }; }

    (function setTanggal() { const d = new Date(); const hariArr = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu']; const bulanArr = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember']; const str = hariArr[d.getDay()] + ', ' + d.getDate() + ' ' + bulanArr[d.getMonth()] + ' ' + d.getFullYear(); document.getElementById('todayDate').textContent = 'Hari ini, ' + str + ' — semoga hari mengajar menyenangkan.'; })();

    const tglHariIni = (function () { const d = new Date(); return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0'); })();
    document.getElementById('absensi-tgl').value = tglHariIni;
    document.getElementById('filter-tgl-dari').value = '';
    document.getElementById('filter-tgl-sampai').value = '';
    const hariToday = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'][new Date().getDay()];

    /* ══ NAV ══ */
    function setMobNav(el) { document.querySelectorAll('.mob-nav-item').forEach(b => b.classList.remove('active')); if (el) el.classList.add('active'); }
    const pageTitles = { dashboard: ['Dashboard', 'Selamat datang di portal guru'], nilai: ['Input Nilai', 'Masukkan nilai akademik siswa'], absensi: ['Absensi Siswa', 'Rekap kehadiran per kelas'], jadwal: ['Jadwal Saya', 'Jadwal mengajar minggu ini'], pengumuman: ['Pengumuman', 'Informasi dari sekolah'] };

    function go(target) {
        const done = startProgress();
        document.querySelectorAll('.nav-item').forEach(i => i.classList.toggle('active', i.dataset.target === target));
        document.querySelectorAll('.section').forEach(s => s.classList.toggle('active', s.id === target));
        const tEl = document.getElementById('pageTitle'), sEl = document.getElementById('pageSub');
        tEl.style.opacity = '0'; sEl.style.opacity = '0';
        setTimeout(() => { tEl.textContent = pageTitles[target][0]; sEl.textContent = pageTitles[target][1]; tEl.style.transition = 'all .3s'; sEl.style.transition = 'all .3s'; tEl.style.opacity = '1'; sEl.style.opacity = '1'; }, 180);
        window.scrollTo({ top: 0, behavior: 'smooth' });
        document.getElementById('sidebar').classList.remove('open');
        document.getElementById('overlay').classList.remove('show');
        setTimeout(() => done(), 300);
        if (target === 'dashboard') { renderDashboard(); renderDashboardJadwal(); renderChartNilai(); }
        if (target === 'nilai') renderNilai();
        if (target === 'absensi') renderAbsensi();
        if (target === 'jadwal') renderJadwal();
        if (target === 'pengumuman') renderPengumuman();
    }

    document.querySelectorAll('.nav-item').forEach(btn => { btn.addEventListener('click', function (e) { const dot = document.createElement('span'); const rect = btn.getBoundingClientRect(); const size = Math.max(rect.width, rect.height); dot.className = 'ripple-dot'; dot.style.cssText = `width:${size}px;height:${size}px;left:${e.clientX - rect.left - size / 2}px;top:${e.clientY - rect.top - size / 2}px`; btn.appendChild(dot); setTimeout(() => dot.remove(), 500); go(btn.dataset.target); }); });
    document.getElementById('menuToggle').addEventListener('click', () => { document.getElementById('sidebar').classList.add('open'); document.getElementById('overlay').classList.add('show'); });
    document.getElementById('overlay').addEventListener('click', () => { document.getElementById('sidebar').classList.remove('open'); document.getElementById('overlay').classList.remove('show'); });

    /* ══ MODAL ══ */
    function openModal(id) { const el = document.getElementById(id); el.classList.add('open'); el.querySelector('.modal').style.animation = 'none'; requestAnimationFrame(() => { el.querySelector('.modal').style.animation = 'slideUp .28s cubic-bezier(.22,1,.36,1)'; }); }
    function closeModal(id) { document.getElementById(id).classList.remove('open'); }
    document.querySelectorAll('.modal-overlay').forEach(o => o.addEventListener('click', e => { if (e.target === o) o.classList.remove('open'); }));

    /* ══ LOGOUT ══ */
    function logout() { fetch('/logout', { method: 'POST', headers: { 'X-CSRF-TOKEN': CSRF(), 'Accept': 'application/json' } }).then(() => window.location.href = '/login').catch(() => window.location.href = '/login'); }

    /* ══ REFRESH SELECTS ══ */
    function refreshSelects() {
        const kelasList = db.kelas.map(k => `<option value="${k.name}">${k.name}</option>`).join('');
        const mapelList = db.mapel.map(m => `<option value="${m.name}">${m.name}</option>`).join('');
        ['filter-kelas-nilai', 'filter-kelas-absensi', 'filter-kelas-jadwal'].forEach(id => { const el = document.getElementById(id); if (el) el.innerHTML = `<option value="">Semua Kelas</option>` + kelasList; });
        ['nilai-kelas', 'absensi-kelas'].forEach(id => { const el = document.getElementById(id); if (el) el.innerHTML = `<option value="">-- Pilih Kelas --</option>` + kelasList; });
    }

    /* ══ COUNTERS ══ */
    function updateCounters() {
        const siswaList = asArray(db.siswa);
        const kelasList = asArray(db.kelas);
        const nilaiList = asArray(db.nilai);
        const absensiList = asArray(db.absensi);
        const siswaAktif = siswaList.filter(s => (s.status || 'Aktif') === 'Aktif').length;
        animateCount(document.getElementById('cnt-siswa'), siswaAktif);
        animateCount(document.getElementById('cnt-kelas'), kelasList.length);
        animateCount(document.getElementById('cnt-nilai'), nilaiList.length);
        const todayAbs = absensiList.filter(a => a.tgl === tglHariIni);
        const pctEl = document.getElementById('cnt-hadir-pct');
        if (pctEl) {
            pctEl.closest('.stat-box')?.classList.remove('loading');
            if (todayAbs.length) {
                const avg = Math.round(todayAbs.reduce((s, a) => s + (Number(a.pct) || 0), 0) / todayAbs.length);
                pctEl.textContent = avg + '%';
            } else {
                pctEl.textContent = '-';
            }
        }
    }

    /* ══ LOAD GURU PROFILE ══ */
    function loadGuruProfile() {
        fetch('/user/profile', { headers: { 'Accept': 'application/json' } })
            .then(r => { if (!r.ok) throw new Error(); return r.json(); })
            .then(data => {
                db.guruId   = data.id;
                db.guruName = data.name || 'Guru';
                db.guruMapel = data.mapel || '';
                applyGuruProfile();
            })
            .catch(() => {
                db.guruName  = '{{ auth()->user()->name }}';
                db.guruMapel = '';
                applyGuruProfile();
            });
    }

    function applyGuruProfile() {
        const initial = db.guruName.charAt(0).toUpperCase() || 'G';
        document.getElementById('sidebar-avatar').textContent = initial;
        document.getElementById('topbar-avatar').textContent = initial;
        document.getElementById('sidebar-guru-name').textContent = db.guruName;
        document.getElementById('sidebar-guru-mapel').textContent = db.guruMapel || 'Pengajar';
        document.getElementById('topbar-nama').textContent = db.guruName;
        document.getElementById('dash-nama').textContent = db.guruName;
    }

    /* ══ LOAD DATA ══ */
    function loadSiswa() {
        fetchJson('/students', { headers: { 'Accept': 'application/json' } })
            .then(data => {
                db.siswa = asArray(data).map(s => ({
                    id: s.id,
                    name: s.name || s.nama || s.student_name || '',
                    gender: s.gender || s.jenis_kelamin || '',
                    class_name: s.class_name || s.kelas || s.class?.name || '',
                    status: s.status || 'Aktif'
                })).filter(s => s.name);
                refreshSelects(); updateCounters();
            })
            .catch(err => { console.warn('loadSiswa:', err.message || err); db.siswa = []; refreshSelects(); updateCounters(); });
    }
    function loadKelas() {
        fetchJson('/classes', { headers: { 'Accept': 'application/json' } })
            .then(data => {
                db.kelas = asArray(data).map(k => ({
                    id: k.id,
                    name: k.name || k.class_name || k.kelas || '',
                    session: k.session || k.sesi || '',
                    rombel: k.rombel || k.group || ''
                })).filter(k => k.name);
                refreshSelects(); updateCounters();
            })
            .catch(err => { console.warn('loadKelas:', err.message || err); db.kelas = []; refreshSelects(); updateCounters(); });
    }
    function loadMapel() {
        fetchJson('/subjects', { headers: { 'Accept': 'application/json' } })
            .then(data => {
                db.mapel = asArray(data).map(m => ({
                    id: m.id,
                    name: m.name || m.subject_name || m.mapel || '',
                    kode: m.kode || m.code || ''
                })).filter(m => m.name);
                refreshSelects();
            })
            .catch(err => { console.warn('loadMapel:', err.message || err); db.mapel = []; refreshSelects(); });
    }
    function loadJadwal() {
        fetchJson('/schedules', { headers: { 'Accept': 'application/json' } })
            .then(data => {
                db.jadwal = asArray(data).map(j => ({
                    id: j.id,
                    hari: j.hari || j.day || '',
                    mulai: j.jam_mulai || j.mulai || j.start_time || '',
                    selesai: j.jam_selesai || j.selesai || j.end_time || '',
                    mapel: j.mapel || j.subject_name || j.subject?.name || '',
                    kelas: j.kelas || j.class_name || j.class?.name || '',
                    guru: j.guru || j.teacher_name || j.teacher?.name || '',
                    ruang: j.ruang || j.room || '-'
                })).filter(j => j.hari || j.mapel || j.kelas);
                renderJadwal(); renderDashboardJadwal();
            })
            .catch(err => { console.warn('loadJadwal:', err.message || err); db.jadwal = []; renderJadwal(); renderDashboardJadwal(); });
    }
    function loadNilai() {
        fetchJson('/grades', { headers: { 'Accept': 'application/json' } })
            .then(data => {
                db.nilai = asArray(data).map(n => {
                    if (n.bidangStudi || n.bidang_studi) {
                        return {
                            id: n.id,
                            student_id: n.student_id ?? n.studentId ?? n.siswa_id ?? null,
                            siswa: n.siswa ?? n.student_name ?? '',
                            kelas: n.kelas ?? n.class_name ?? '',
                            tahunAjaran: n.tahunAjaran ?? n.tahun_ajaran ?? '',
                            bidangStudi: n.bidangStudi ?? n.bidang_studi ?? [],
                            hafalanSurat: n.hafalanSurat ?? n.hafalan_surat ?? [],
                            rekap: n.rekap ?? {}
                        };
                    }
                    return normalizeNilai(n);
                });
                renderNilai(); renderDashboard(); renderChartNilai(); updateCounters();
            })
            .catch(err => { console.warn('loadNilai:', err.message || err); db.nilai = []; renderNilai(); renderDashboard(); renderChartNilai(); updateCounters(); });
    }
    function onlyDate(value) { if (!value) return ''; return String(value).slice(0, 10); }
    function loadAbsensi() {
        fetchJson('/attendances', { headers: { 'Accept': 'application/json' } })
            .then(data => {
                db.absensi = asArray(data).map(a => ({
                    id: a.id,
                    tgl: onlyDate(a.tanggal ?? a.tgl ?? a.date),
                    kelas: a.class_name ?? a.kelas ?? a.class?.name ?? '',
                    hadir: numOf(a.hadir),
                    izin: numOf(a.izin),
                    sakit: numOf(a.sakit),
                    alpa: numOf(a.alpa),
                    pct: numOf(a.pct),
                    detail: normalizeAbsensiDetail(a.detail || a.details || a.students || [])
                }));
                renderAbsensi(); updateCounters(); renderDashboard();
            })
            .catch(e => { console.warn('GET /attendances gagal:', e.message || e); db.absensi = []; renderAbsensi(); updateCounters(); renderDashboard(); });
    }
    function loadPengumuman() {
        fetchJson('/announcements', { headers: { 'Accept': 'application/json' } })
            .then(data => {
                db.pengumuman = asArray(data).map(a => ({
                    id: a.id,
                    judul: a.judul || a.title || '',
                    isi: a.isi || a.body || a.content || '',
                    target: a.target || a.audience || 'Semua',
                    tanggal: onlyDate(a.tanggal || a.date || a.created_at)
                }));
                renderPengumuman();
            })
            .catch(err => { console.warn('loadPengumuman:', err.message || err); db.pengumuman = []; renderPengumuman(); });
    }

    /* ══ CHART ══ */
    let chartNilai = null;
    function renderChartNilai() {
        const emptyEl = document.getElementById('chart-nilai-empty'); const canvasEl = document.getElementById('chart-nilai');
        if (!db.nilai.length) { emptyEl.style.display = 'flex'; canvasEl.style.display = 'none'; if (chartNilai) { chartNilai.destroy(); chartNilai = null; } return; }
        emptyEl.style.display = 'none'; canvasEl.style.display = 'block';
        const kelasMap = {};
        db.nilai.forEach(n => {
            const nrm = normalizeNilai(n); const k = nrm.kelas || '-'; const avg = nilaiAvgOverall(nrm.bidangStudi);
            if (avg === null) return;
            if (!kelasMap[k]) kelasMap[k] = { sum: 0, count: 0 };
            kelasMap[k].sum += avg; kelasMap[k].count++;
        });
        const labels = Object.keys(kelasMap); const values = labels.map(k => parseFloat((kelasMap[k].sum / kelasMap[k].count).toFixed(2)));
        if (!labels.length) { emptyEl.style.display = 'flex'; canvasEl.style.display = 'none'; if (chartNilai) { chartNilai.destroy(); chartNilai = null; } return; }
        if (chartNilai) chartNilai.destroy();
        chartNilai = new Chart(canvasEl, { type: 'bar', data: { labels, datasets: [{ label: 'Rata-rata Nilai', data: values, backgroundColor: labels.map((_, i) => i % 2 === 0 ? 'rgba(46,168,107,.75)' : 'rgba(26,92,62,.6)'), borderRadius: 7, borderSkipped: false }] }, options: { responsive: true, maintainAspectRatio: false, animation: { duration: 900, easing: 'easeOutQuart' }, plugins: { legend: { display: false }, tooltip: { backgroundColor: '#0f3d2a', cornerRadius: 8 } }, scales: { y: { beginAtZero: true, max: 10, grid: { color: 'rgba(0,0,0,.05)' }, ticks: { font: { family: 'DM Sans', size: 11 }, color: '#6b8075' } }, x: { grid: { display: false }, ticks: { font: { family: 'DM Sans', size: 11, weight: '600' }, color: '#2c3e34' } } } } });
    }

    /* ══ JADWAL HARI INI ══ */
    function renderDashboardJadwal() {
        const list = asArray(db.jadwal).filter(j => j.hari === hariToday);
        const empty = document.getElementById('dash-jadwal-empty');
        const wrap = document.getElementById('dash-jadwal-list');
        if (!list.length) { empty.style.display = 'flex'; wrap.innerHTML = ''; return; }
        empty.style.display = 'none';
        const now = new Date(); const nowMins = now.getHours() * 60 + now.getMinutes();
        wrap.innerHTML = list.sort((a, b) => String(a.mulai || '').localeCompare(String(b.mulai || ''))).map(j => {
            const [sh, sm] = (j.mulai || '00:00').split(':').map(Number);
            const [eh, em] = (j.selesai || '23:59').split(':').map(Number);
            const isNow = nowMins >= (sh * 60 + sm) && nowMins <= (eh * 60 + em);
            return `<div class="jadwal-item${isNow ? ' active-now' : ''}">
                <div class="jadwal-time">${j.mulai || '-'} – ${j.selesai || '-'}</div>
                <div class="jadwal-info"><div class="jmap">${j.mapel || '-'}</div><div class="jkls">${j.kelas || '-'}${j.ruang && j.ruang !== '-' ? ' · ' + j.ruang : ''}</div></div>
                <span class="jadwal-chip${isNow ? ' now' : ''}">${isNow ? '<svg viewBox="0 0 24 24"><polygon points="5 3 19 12 5 21 5 3"/></svg>Sekarang' : (j.hari || '-')}</span>
            </div>`;
        }).join('');
        wrap.querySelectorAll('.jadwal-item').forEach((el, i) => { el.style.opacity = '0'; el.style.transform = 'translateX(-12px)'; setTimeout(() => { el.style.transition = 'all .35s cubic-bezier(.22,1,.36,1)'; el.style.opacity = '1'; el.style.transform = 'translateX(0)'; }, i * 60 + 80); });
    }

    /* ══ DASHBOARD RECENT ══ */
    function renderDashboard() {
        const nilaiList = asArray(db.nilai); const absensiList = asArray(db.absensi);
        const recent = nilaiList.slice(-5).reverse();
        const dne = document.getElementById('dash-nilai-empty'); const dnt = document.getElementById('dash-nilai-table'); const dnb = document.getElementById('dash-nilai-body');
        if (!recent.length) { dne.style.display = 'flex'; dnt.style.display = 'none'; }
        else {
            dne.style.display = 'none'; dnt.style.display = 'table';
            dnb.innerHTML = recent.map((n, i) => {
                const nrm = normalizeNilai(n); const avg = nilaiAvgOverall(nrm.bidangStudi);
                const [pred, cls] = avg !== null ? getPredikat(avg) : ['-',''];
                return `<tr style="animation:fadeUp .3s ${i * .06}s both"><td><strong>${liveSiswaName(n.student_id, nrm.siswa)}</strong></td><td>${nrm.kelas || '-'}</td><td>${nrm.tahunAjaran || '-'}</td><td>${avg !== null ? `<span class="badge ${cls}">${avg} (${pred})</span>` : '-'}</td></tr>`;
            }).join('');
        }
        const recentAbs = absensiList.slice(-3).reverse();
        const dae = document.getElementById('dash-absensi-empty'); const dal = document.getElementById('dash-absensi-list');
        if (!recentAbs.length) { dae.style.display = 'flex'; dal.innerHTML = ''; }
        else {
            dae.style.display = 'none';
            dal.innerHTML = recentAbs.map((a, i) => `<div style="padding:9px 0;border-bottom:1px solid var(--bg);animation:fadeUp .3s ${i * .06}s both;display:flex;align-items:center;gap:8px"><div style="flex:1"><div style="font-size:13px;font-weight:700;color:var(--ink)">${a.kelas || '-'}</div><div style="font-size:11px;color:var(--muted);margin-top:1px">${a.tgl || '-'}</div></div><div style="text-align:center"><div style="font-size:18px;font-weight:800;color:var(--leaf)">${a.pct || 0}%</div><div style="font-size:10px;color:var(--muted)">hadir</div></div></div>`).join('');
        }
    }

    /* ══ NILAI / RAPORT ══ */
    function normalizeNilai(n) {
        if (n.bidangStudi) return n; // already camelCase JS format
        // snake_case from API/DB
        return {
            id: n.id, siswa: n.student_name ?? n.siswa ?? '', kelas: n.class_name ?? n.kelas ?? '',
            tahunAjaran: n.tahun_ajaran ?? n.tahunAjaran ?? '',
            bidangStudi: n.bidang_studi ?? getBidangStudi().map(nama => ({ nama, sem1: null, sem2: null, saran: '' })),
            hafalanSurat: n.hafalan_surat ?? HAFALAN_SURAT.map(nama => ({ nama, sem1: '', sem2: '' })),
            rekap: n.rekap ?? { rankingSem1: '', rankingSem2: '', praktekIbadah: '', sakit: 0, izin: 0, alpa: 0, saran: '' }
        };
    }

    function saveNilai() {
        const selSiswa = document.getElementById('nilai-siswa');
        const siswa = selSiswa.value;
        const studentId = selSiswa.selectedOptions[0]?.dataset.id || null;
        const kelas = document.getElementById('nilai-kelas').value || (db.siswa.find(s => s.name === siswa)?.class_name ?? '');
        const tahunAjaran = document.getElementById('nilai-tahun-ajaran').value;
        if (!siswa) return toast('Pilih siswa terlebih dahulu.', 'error');
        const bidangStudi = getBidangStudi().map((nama, i) => ({
            nama,
            sem1: document.getElementById('bs-sem1-' + i)?.value !== '' ? parseFloat(document.getElementById('bs-sem1-' + i)?.value) : null,
            sem2: document.getElementById('bs-sem2-' + i)?.value !== '' ? parseFloat(document.getElementById('bs-sem2-' + i)?.value) : null,
            saran: document.getElementById('bs-saran-' + i)?.value ?? ''
        }));
        const hafalanSurat = HAFALAN_SURAT.map((nama, i) => ({
            nama, sem1: document.getElementById('hfl-sem1-' + i)?.value ?? '', sem2: document.getElementById('hfl-sem2-' + i)?.value ?? ''
        }));
        const rekap = {
            rankingSem1: document.getElementById('rekap-ranking-sem1').value,
            rankingSem2: document.getElementById('rekap-ranking-sem2').value,
            praktekIbadah: document.getElementById('rekap-praktek').value,
            sakit: parseInt(document.getElementById('rekap-sakit').value) || 0,
            izin: parseInt(document.getElementById('rekap-izin').value) || 0,
            alpa: parseInt(document.getElementById('rekap-alpa').value) || 0,
            saran: document.getElementById('rekap-saran').value
        };
        const payload = { student_id: studentId, student_name: siswa, class_name: kelas, tahun_ajaran: tahunAjaran, bidang_studi: bidangStudi, hafalan_surat: hafalanSurat, rekap };
        const existingId = editingNilaiIdx >= 0 ? (db.nilai[editingNilaiIdx]?.id ?? null) : null;
        const url    = existingId ? `/grades/${existingId}` : '/grades';
        const method = existingId ? 'PUT' : 'POST';
        fetch(url, { method, headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF(), 'Accept': 'application/json' }, body: JSON.stringify(payload) })
            .then(async r => { const t = await r.text(); if (!r.ok) throw new Error(t); return t ? JSON.parse(t) : {}; })
            .then(saved => {
                const entry = { id: saved.id ?? existingId ?? null, siswa, kelas, tahunAjaran, bidangStudi, hafalanSurat, rekap };
                if (editingNilaiIdx >= 0) db.nilai[editingNilaiIdx] = entry; else db.nilai.unshift(entry);
                closeModal('modal-nilai'); renderNilai(); renderChartNilai(); renderDashboard(); updateCounters();
                toast(editingNilaiIdx >= 0 ? 'Nilai berhasil diperbarui!' : 'Nilai berhasil disimpan!');
            })
            .catch(() => {
                const entry = { id: existingId, siswa, kelas, tahunAjaran, bidangStudi, hafalanSurat, rekap };
                if (editingNilaiIdx >= 0) db.nilai[editingNilaiIdx] = entry; else db.nilai.unshift(entry);
                closeModal('modal-nilai'); renderNilai(); renderChartNilai(); renderDashboard(); updateCounters();
                toast('Nilai disimpan (mode lokal).');
            });
    }

    /* Ambil nama siswa TERBARU dari daftar live berdasarkan id; fallback ke nama tersimpan (snapshot). */
    function liveSiswaName(id, fallback) {
        if (id !== null && id !== undefined && id !== '') {
            const s = asArray(db.siswa).find(x => String(x.id) === String(id));
            if (s && s.name) return s.name;
        }
        return fallback || '-';
    }

    function renderNilai() {
        const rawList = asArray(db.nilai);
        let indexed = rawList.map((n, i) => ({ n: normalizeNilai(n), i, sid: n.student_id ?? n.studentId ?? n.siswa_id ?? null }));
        const kelas = document.getElementById('filter-kelas-nilai')?.value;
        const tahun = (document.getElementById('filter-tahun-nilai')?.value ?? '').toLowerCase();
        if (kelas) indexed = indexed.filter(({n}) => n.kelas === kelas);
        if (tahun) indexed = indexed.filter(({n}) => String(n.tahunAjaran ?? '').toLowerCase().includes(tahun));
        const tbody = document.getElementById('tbody-nilai');
        const info = document.getElementById('info-nilai');
        if (info) info.textContent = `Menampilkan ${indexed.length} data`;
        if (!indexed.length) { tbody.innerHTML = `<tr class="empty-row"><td colspan="7">Belum ada data nilai.</td></tr>`; return; }
        tbody.innerHTML = indexed.map(({n, i, sid}, row) => {
            const avg1 = nilaiAvg(n.bidangStudi, 'sem1'); const avg2 = nilaiAvg(n.bidangStudi, 'sem2');
            const [p1, c1] = avg1 !== null ? getPredikat(avg1) : ['-',''];
            const [p2, c2] = avg2 !== null ? getPredikat(avg2) : ['-',''];
            return `<tr style="animation:fadeUp .3s ${row*.04}s both">
                <td><strong>${liveSiswaName(sid, n.siswa)}</strong></td>
                <td>${n.kelas || '-'}</td>
                <td>${n.tahunAjaran || '-'}</td>
                <td>${avg1 !== null ? `<span class="nilai-avg-badge badge ${c1}">${avg1} (${p1})</span>` : '-'}</td>
                <td>${avg2 !== null ? `<span class="nilai-avg-badge badge ${c2}">${avg2} (${p2})</span>` : '-'}</td>
                <td style="display:flex;gap:5px;flex-wrap:wrap">
                    <button type="button" class="act-btn act-view" onclick="openDetailNilai(${i})"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>Detail</button>
                    <button type="button" class="act-btn act-edit" onclick="openModalNilai(${i})"><svg viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>Edit</button>
                    <button type="button" class="act-btn act-del" onclick="delNilai(${i})"><svg viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg></button>
                </td>
            </tr>`;
        }).join('');
    }

    async function delNilai(i) {
        if (!(await confirmDialog({ title: 'Hapus Nilai?', message: 'Data nilai siswa ini akan dihapus permanen.' }))) return;
        const item = db.nilai[i];
        if (item?.id) {
            fetch(`/grades/${item.id}`, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': CSRF(), 'Accept': 'application/json' } })
                .then(r => { if (!r.ok) throw new Error(); db.nilai.splice(i, 1); renderNilai(); renderChartNilai(); renderDashboard(); updateCounters(); toast('Nilai dihapus.'); })
                .catch(() => { db.nilai.splice(i, 1); renderNilai(); renderChartNilai(); renderDashboard(); updateCounters(); toast('Nilai dihapus.'); });
        } else {
            db.nilai.splice(i, 1); renderNilai(); renderChartNilai(); renderDashboard(); updateCounters(); toast('Nilai dihapus.');
        }
    }

    function switchDetailTab(tab, btn) {
        document.querySelectorAll('#modal-detail-nilai .tab-pane').forEach(p => p.classList.remove('active'));
        document.querySelectorAll('#modal-detail-nilai .modal-tab-btn').forEach(b => b.classList.remove('active'));
        document.getElementById('detail-tab-' + tab).classList.add('active');
        btn.classList.add('active');
    }

    function openDetailNilai(i) {
        const raw = db.nilai[i]; if (!raw) return;
        const n = normalizeNilai(raw);
        const namaSiswa = liveSiswaName(raw.student_id, n.siswa);
        document.getElementById('detail-nilai-title').textContent = 'Detail Nilai — ' + namaSiswa;
        document.getElementById('detail-siswa').textContent = namaSiswa;
        document.getElementById('detail-kelas').textContent = n.kelas || '-';
        document.getElementById('detail-tahun').textContent = n.tahunAjaran || '-';
        document.getElementById('detail-bidang-body').innerHTML = (n.bidangStudi ?? []).map((bs, idx) => {
            const v1 = (bs.sem1 !== null && bs.sem1 !== '' && bs.sem1 !== undefined);
            const v2 = (bs.sem2 !== null && bs.sem2 !== '' && bs.sem2 !== undefined);
            const [p1,c1] = v1 ? getPredikat(parseFloat(bs.sem1)) : ['-',''];
            const [p2,c2] = v2 ? getPredikat(parseFloat(bs.sem2)) : ['-',''];
            return `<tr><td class="sn">${idx+1}</td><td class="bs-name">${bs.nama}</td>
                <td style="text-align:center">${v1 ? `<span class="nilai-avg-badge badge ${c1}">${bs.sem1}</span>` : '-'}</td>
                <td style="text-align:center">${v2 ? `<span class="nilai-avg-badge badge ${c2}">${bs.sem2}</span>` : '-'}</td>
                <td style="font-size:12px;color:var(--muted)">${bs.saran || '&#x2014;'}</td></tr>`;
        }).join('');
        const avg1 = nilaiAvg(n.bidangStudi, 'sem1'); const avg2 = nilaiAvg(n.bidangStudi, 'sem2');
        const [pa1,ca1] = avg1 !== null ? getPredikat(avg1) : ['-',''];
        const [pa2,ca2] = avg2 !== null ? getPredikat(avg2) : ['-',''];
        document.getElementById('detail-avg1').innerHTML = avg1 !== null ? `<span class="nilai-avg-badge badge ${ca1}">${avg1} (${pa1})</span>` : '-';
        document.getElementById('detail-avg2').innerHTML = avg2 !== null ? `<span class="nilai-avg-badge badge ${ca2}">${avg2} (${pa2})</span>` : '-';
        document.getElementById('detail-hafalan-body').innerHTML = (n.hafalanSurat ?? []).map((h, idx) => {
            const c1 = h.sem1==='Hafal'?'h-hafal':h.sem1==='Kurang Hafal'?'h-kurang':h.sem1==='Belum Hafal'?'h-belum':'';
            const c2 = h.sem2==='Hafal'?'h-hafal':h.sem2==='Kurang Hafal'?'h-kurang':h.sem2==='Belum Hafal'?'h-belum':'';
            return `<tr><td class="sn">${idx+1}</td><td class="bs-name">${h.nama}</td>
                <td><span class="hafalan-chip ${c1}">${h.sem1 || '&#x2014;'}</span></td>
                <td><span class="hafalan-chip ${c2}">${h.sem2 || '&#x2014;'}</span></td></tr>`;
        }).join('');
        document.getElementById('detail-hfl1').textContent = hafalanCount(n.hafalanSurat,'sem1') + '/' + HAFALAN_SURAT.length;
        document.getElementById('detail-hfl2').textContent = hafalanCount(n.hafalanSurat,'sem2') + '/' + HAFALAN_SURAT.length;
        const r = n.rekap ?? {};
        document.getElementById('detail-rekap-body').innerHTML = `
            <div class="form-row">
                <div class="form-group"><label>Ranking Sem I</label><div class="detail-val">${r.rankingSem1 || '-'}</div></div>
                <div class="form-group"><label>Ranking Sem II</label><div class="detail-val">${r.rankingSem2 || '-'}</div></div>
            </div>
            <div class="form-group"><label>Praktek Ibadah / Sholat</label><div class="detail-val">${r.praktekIbadah || '-'}</div></div>
            <div class="form-row-3">
                <div class="form-group"><label>Sakit</label><div class="detail-val">${r.sakit ?? 0} hari</div></div>
                <div class="form-group"><label>Izin</label><div class="detail-val">${r.izin ?? 0} hari</div></div>
                <div class="form-group"><label>Alpa</label><div class="detail-val">${r.alpa ?? 0} hari</div></div>
            </div>
            <div class="form-group"><label>Catatan / Saran</label><div class="detail-val">${r.saran || '-'}</div></div>`;
        document.querySelectorAll('#modal-detail-nilai .modal-tab-btn').forEach((b,j) => b.classList.toggle('active', j===0));
        document.querySelectorAll('#modal-detail-nilai .tab-pane').forEach((p,j) => p.classList.toggle('active', j===0));
        openModal('modal-detail-nilai');
    }

    /* ══ ABSENSI ══ */
    function safeAbsId(value) { return String(value || '').replace(/[^a-zA-Z0-9_\-]/g, '_'); }
    function normalizeStatus(value) { const s = String(value || 'hadir').toLowerCase(); if (['hadir', 'izin', 'sakit', 'alpa'].includes(s)) return s; return 'hadir'; }

    function normalizeAbsensiDetail(detail) {
        if (!Array.isArray(detail)) return [];
        return detail.map((d, idx) => {
            const studentId = d.student_id ?? d.siswa_id ?? d.id ?? d.studentId ?? '';
            const name = d.student_name ?? d.nama ?? d.name ?? d.siswa ?? d.student?.name ?? `Siswa ${idx + 1}`;
            return { student_id: studentId, student_name: name, nama: name, status: normalizeStatus(d.status ?? d.kehadiran ?? d.attendance_status) };
        });
    }

    function setAbsensiModalMode(mode = 'create') {
        const title = document.getElementById('modal-absensi-title'); const btn = document.getElementById('btn-save-absensi');
        if (mode === 'edit') { if (title) title.textContent = 'Edit Absensi Siswa'; if (btn) btn.innerHTML = '<svg viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>Update Absensi'; }
        else { editingAbsensiId = null; if (title) title.textContent = 'Isi Absensi Siswa'; if (btn) btn.innerHTML = '<svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>Simpan Absensi'; }
    }

    function openModalAbsensi() {
        setAbsensiModalMode('create');
        document.getElementById('absensi-kelas').value = '';
        document.getElementById('absensi-tgl').value = tglHariIni;
        document.getElementById('absensi-kelas').disabled = false;
        document.getElementById('absensi-tgl').disabled = false;
        document.getElementById('absensi-siswa-wrap').style.display = 'none';
        document.getElementById('absensi-siswa-empty').style.display = 'flex';
        document.getElementById('absensi-siswa-empty').textContent = 'Pilih kelas untuk menampilkan daftar siswa.';
        document.getElementById('absensi-siswa-list').innerHTML = '';
        openModal('modal-absensi');
    }

    function loadSiswaForAbsensi(prefillDetail = []) {
        const kelas = document.getElementById('absensi-kelas').value;
        const wrap = document.getElementById('absensi-siswa-wrap'); const empty = document.getElementById('absensi-siswa-empty');
        if (!kelas) { wrap.style.display = 'none'; empty.style.display = 'flex'; empty.textContent = 'Pilih kelas untuk menampilkan daftar siswa.'; return Promise.resolve([]); }
        const siswas = asArray(db.siswa).filter(s => s.class_name === kelas && (s.status || 'Aktif') === 'Aktif');
        if (siswas.length) { renderAbsensiRows(siswas, prefillDetail); return Promise.resolve(siswas); }
        empty.textContent = 'Memuat data siswa...'; empty.style.display = 'flex'; wrap.style.display = 'none';
        return fetchJson(`/students?class_name=${encodeURIComponent(kelas)}`, { headers: { 'Accept': 'application/json' } })
            .then(data => { const mapped = asArray(data).map(s => ({ id: s.id, name: s.name || s.nama || s.student_name || '', class_name: kelas, status: s.status || 'Aktif' })).filter(s => s.name); renderAbsensiRows(mapped, prefillDetail); return mapped; })
            .catch(() => { empty.textContent = 'Gagal memuat data siswa.'; return []; });
    }

    function findPrefillStatus(student, prefillDetail) {
        const detail = normalizeAbsensiDetail(prefillDetail);
        const byId = detail.find(d => String(d.student_id) && String(d.student_id) === String(student.id));
        if (byId) return byId.status;
        const byName = detail.find(d => String(d.student_name || d.nama || '').trim().toLowerCase() === String(student.name || '').trim().toLowerCase());
        return byName ? byName.status : 'hadir';
    }

    function renderAbsensiRows(siswas, prefillDetail = []) {
        const wrap = document.getElementById('absensi-siswa-wrap'); const empty = document.getElementById('absensi-siswa-empty'); const list = document.getElementById('absensi-siswa-list');
        if (!siswas.length) { wrap.style.display = 'none'; empty.style.display = 'flex'; empty.textContent = 'Tidak ada siswa aktif di kelas ini.'; list.innerHTML = ''; return; }
        empty.style.display = 'none'; wrap.style.display = 'block';
        list.innerHTML = siswas.map(s => {
            const sid = safeAbsId(s.id || s.name); const status = findPrefillStatus(s, prefillDetail);
            return `<div class="absensi-row" data-student-id="${s.id || ''}" data-student-name="${s.name}"><span class="absensi-name">${s.name}</span><div class="absensi-radio-group"><input type="radio" id="hadir_${sid}" name="abs_${sid}" value="hadir" ${status === 'hadir' ? 'checked' : ''}><label for="hadir_${sid}" class="hadir-lbl">Hadir</label><input type="radio" id="izin_${sid}" name="abs_${sid}" value="izin" ${status === 'izin' ? 'checked' : ''}><label for="izin_${sid}" class="izin-lbl">Izin</label><input type="radio" id="sakit_${sid}" name="abs_${sid}" value="sakit" ${status === 'sakit' ? 'checked' : ''}><label for="sakit_${sid}" class="sakit-lbl">Sakit</label><input type="radio" id="alpa_${sid}" name="abs_${sid}" value="alpa" ${status === 'alpa' ? 'checked' : ''}><label for="alpa_${sid}" class="alpa-lbl">Alpa</label></div></div>`;
        }).join('');
    }

    function renderAbsensi() {
        let list = [...db.absensi];
        const kelasFilter = document.getElementById('filter-kelas-absensi')?.value;
        const tglDari = document.getElementById('filter-tgl-dari')?.value;
        const tglSampai = document.getElementById('filter-tgl-sampai')?.value;
        if (kelasFilter) list = list.filter(a => a.kelas === kelasFilter);
        if (tglDari) list = list.filter(a => a.tgl >= tglDari);
        if (tglSampai) list = list.filter(a => a.tgl <= tglSampai);
        const tbody = document.getElementById('tbody-absensi'); const info = document.getElementById('info-absensi');
        if (info) info.textContent = `Menampilkan ${list.length} data absensi`;
        if (!list.length) { tbody.innerHTML = `<tr class="empty-row"><td colspan="8">Belum ada data absensi.</td></tr>`; return; }
        tbody.innerHTML = list.map((a, i) => { const origIdx = db.absensi.indexOf(a); return `<tr style="animation:fadeUp .3s ${i * .04}s both"><td>${a.tgl}</td><td><strong>${a.kelas}</strong></td><td style="color:var(--leaf);font-weight:700">${a.hadir}</td><td>${a.izin}</td><td>${a.sakit}</td><td style="color:var(--red)">${a.alpa}</td><td><strong>${a.pct}%</strong></td><td style="display:flex;gap:5px;flex-wrap:wrap"><button class="act-btn act-edit" onclick="editAbsensi(${origIdx})"><svg viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>Edit</button><button class="act-btn act-edit" onclick="lihatDetailAbsensi(${origIdx})"><svg viewBox="0 0 24 24"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/><circle cx="12" cy="12" r="3"/></svg>Detail</button><button class="act-btn act-del" onclick="delAbsensi(${origIdx})"><svg viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg></button></td></tr>`; }).join('');
    }

    function collectAbsensiPayload() {
        const kelas = document.getElementById('absensi-kelas').value; const tgl = document.getElementById('absensi-tgl').value;
        if (!kelas || !tgl) { toast('Pilih kelas dan tanggal terlebih dahulu.', 'error'); return null; }
        const rows = document.querySelectorAll('#absensi-siswa-list .absensi-row');
        if (!rows.length) { toast('Tidak ada siswa untuk diabsen.', 'error'); return null; }
        let hadir = 0, izin = 0, sakit = 0, alpa = 0; const detail = [];
        rows.forEach(row => {
            const studentId = row.dataset.studentId || ''; const name = row.dataset.studentName || row.querySelector('.absensi-name').textContent.trim();
            const sid = safeAbsId(studentId || name); const checked = document.querySelector(`input[name="abs_${sid}"]:checked`);
            const status = normalizeStatus(checked ? checked.value : 'hadir');
            detail.push({ student_id: studentId, siswa_id: studentId, student_name: name, nama: name, status });
            if (status === 'hadir') hadir++; else if (status === 'izin') izin++; else if (status === 'sakit') sakit++; else alpa++;
        });
        const total = hadir + izin + sakit + alpa; const pct = total > 0 ? Math.round((hadir / total) * 100) : 0;
        return { tanggal: tgl, tgl, class_name: kelas, kelas, hadir, izin, sakit, alpa, pct, detail };
    }

    function saveAbsensi() {
        const payload = collectAbsensiPayload(); if (!payload) return;
        const isEdit = !!editingAbsensiId; const url = isEdit ? `/attendances/${editingAbsensiId}` : '/attendances'; const method = isEdit ? 'PUT' : 'POST';
        fetch(url, { method, headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF(), 'Accept': 'application/json' }, body: JSON.stringify(payload) })
            .then(async r => { const t = await r.text(); if (!r.ok) throw new Error(t); return t ? JSON.parse(t) : {}; })
            .then(() => { closeModal('modal-absensi'); toast(isEdit ? `Absensi ${payload.class_name} berhasil diupdate!` : `Absensi ${payload.class_name} berhasil disimpan!`); setAbsensiModalMode('create'); loadAbsensi(); })
            .catch(e => { console.error(`${method} ${url} gagal:`, e.message); toast(isEdit ? 'Gagal update absensi ke database.' : 'Gagal menyimpan absensi ke database.', 'error'); });
    }

    function editAbsensi(i) {
        const item = db.absensi[i]; if (!item) return toast('Data absensi tidak ditemukan.', 'error');
        if (!item.id) return toast('Data ini belum tersimpan di database.', 'error');
        editingAbsensiId = item.id; setAbsensiModalMode('edit');
        document.getElementById('absensi-kelas').disabled = false; document.getElementById('absensi-tgl').disabled = false;
        document.getElementById('absensi-kelas').value = item.kelas; document.getElementById('absensi-tgl').value = item.tgl;
        document.getElementById('absensi-siswa-empty').textContent = 'Memuat daftar siswa untuk diedit...';
        document.getElementById('absensi-siswa-empty').style.display = 'flex'; document.getElementById('absensi-siswa-wrap').style.display = 'none'; document.getElementById('absensi-siswa-list').innerHTML = '';
        openModal('modal-absensi'); loadSiswaForAbsensi(item.detail);
    }

    function statusLabel(status) { const s = normalizeStatus(status); return `<span class="status-chip status-${s}">${s}</span>`; }

    function lihatDetailAbsensi(i) {
        const item = db.absensi[i]; if (!item) return toast('Data absensi tidak ditemukan.', 'error');
        const detail = normalizeAbsensiDetail(item.detail);
        document.getElementById('detail-absensi-info').textContent = `${item.kelas} • ${item.tgl} • Kehadiran ${item.pct}%`;
        document.getElementById('detail-hadir').textContent = item.hadir; document.getElementById('detail-izin').textContent = item.izin;
        document.getElementById('detail-sakit').textContent = item.sakit; document.getElementById('detail-alpa').textContent = item.alpa;
        const tbody = document.getElementById('detail-absensi-body');
        if (!detail.length) { tbody.innerHTML = `<tr class="empty-row"><td colspan="2">Detail siswa belum tersedia. Coba edit absensi ini lalu simpan ulang.</td></tr>`; }
        else { tbody.innerHTML = detail.map(d => `<tr><td><strong>${liveSiswaName(d.student_id, d.student_name || d.nama)}</strong></td><td>${statusLabel(d.status)}</td></tr>`).join(''); }
        openModal('modal-detail-absensi');
    }

    async function delAbsensi(i) {
        if (!(await confirmDialog({ title: 'Hapus Absensi?', message: 'Data absensi ini akan dihapus permanen.' }))) return;
        const item = db.absensi[i]; if (!item || !item.id) { toast('Data ini belum tersimpan di database.', 'error'); return; }
        fetch(`/attendances/${item.id}`, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': CSRF(), 'Accept': 'application/json' } })
            .then(r => { if (!r.ok) throw new Error('Gagal hapus absensi'); toast('Absensi berhasil dihapus.'); loadAbsensi(); })
            .catch(e => { console.error(e); toast('Gagal menghapus absensi dari database.', 'error'); });
    }

    /* ══ JADWAL ══ */
    const hariOrder = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    function renderJadwal() {
        let list = [...asArray(db.jadwal)];
        const hari = document.getElementById('filter-hari-jadwal')?.value; const kelas = document.getElementById('filter-kelas-jadwal')?.value;
        if (hari) list = list.filter(j => j.hari === hari); if (kelas) list = list.filter(j => j.kelas === kelas);
        const tbody = document.getElementById('tbody-jadwal');
        if (!list.length) { tbody.innerHTML = `<tr class="empty-row"><td colspan="6">Belum ada jadwal terdaftar.</td></tr>`; return; }
        tbody.innerHTML = list.map((j, i) => `<tr style="animation:fadeUp .3s ${i * .04}s both"><td><span class="badge-hari">${j.hari || '-'}</span></td><td>${j.mulai || '-'}</td><td>${j.selesai || '-'}</td><td><strong>${j.mapel || '-'}</strong></td><td>${j.kelas || '-'}</td><td>${j.ruang || '-'}</td></tr>`).join('');
    }

    /* ══ PENGUMUMAN ══ */
    function renderPengumuman() {
        const q = (document.getElementById('search-pengumuman')?.value || '').toLowerCase();
        let list = [...asArray(db.pengumuman)];
        if (q) list = list.filter(a => String(a.judul || '').toLowerCase().includes(q) || String(a.isi || '').toLowerCase().includes(q));
        const empty = document.getElementById('ann-empty'); const wrap = document.getElementById('ann-list');
        if (!list.length) { empty.style.display = 'flex'; wrap.innerHTML = ''; return; }
        empty.style.display = 'none';
        wrap.innerHTML = list.map((a, i) => `<div class="panel" style="animation:fadeUp .3s ${i * .05}s both"><div class="panel-head" style="margin-bottom:.5rem"><h3>${a.judul || '-'}</h3><span class="badge-hari">${a.target || 'Semua'}</span></div><p style="font-size:13px;color:var(--muted);line-height:1.6">${a.isi || '-'}</p>${a.tanggal ? `<div style="font-size:11px;color:var(--muted);margin-top:8px">${a.tanggal}</div>` : ''}</div>`).join('');
    }

    /* ══ SEARCH ══ */
    function hl(text, query) { if (!query) return text; const escaped = query.replace(/[.*+?^${}()|[\]\\]/g, '\\$&'); return text.replace(new RegExp(escaped, 'gi'), m => `<mark class="hl">${m}</mark>`); }
    function closeSearch() { const dd = document.getElementById('search-dd'); if (dd) dd.classList.remove('open'); const input = document.querySelector('.topbar-search input'); if (input) input.value = ''; }

    function runSearch(q) {
        const dd = document.getElementById('search-dd'); if (!dd) return;
        if (!q || q.length < 1) { dd.classList.remove('open'); dd.innerHTML = ''; return; }
        const ql = q.toLowerCase(); const sections = [];
        const ICO = {
            siswa:  '<svg viewBox="0 0 24 24"><path d="M22 10 12 5 2 10l10 5z"/><path d="M6 12v5c3 2.5 9 2.5 12 0v-5"/></svg>',
            kelas:  '<svg viewBox="0 0 24 24"><path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/></svg>',
            mapel:  '<svg viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>',
            jadwal: '<svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>',
            ann:    '<svg viewBox="0 0 24 24"><path d="M22 17H2a3 3 0 0 0 3-3V9a7 7 0 0 1 14 0v5a3 3 0 0 0 3 3zm-8.27 4a2 2 0 0 1-3.46 0"/></svg>',
            raport: '<svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>'
        };
        const siswaHits = asArray(db.siswa).filter(s => String(s.name || '').toLowerCase().includes(ql) || String(s.class_name || '').toLowerCase().includes(ql)).slice(0, 5);
        if (siswaHits.length) sections.push({ label: 'Siswa', items: siswaHits.map(s => ({ ico: ICO.siswa, icoClass: 'green', main: s.name || '-', sub: s.class_name || '-', tag: s.status || 'Aktif', action: () => { go('nilai'); closeSearch(); } })) });
        const kelasHits = asArray(db.kelas).filter(k => String(k.name || '').toLowerCase().includes(ql)).slice(0, 3);
        if (kelasHits.length) sections.push({ label: 'Kelas', items: kelasHits.map(k => ({ ico: ICO.kelas, icoClass: 'blue', main: k.name || '-', sub: k.session || k.rombel || '-', tag: 'Kelas', action: () => { go('absensi'); closeSearch(); } })) });
        const mapelHits = asArray(db.mapel).filter(m => String(m.name || '').toLowerCase().includes(ql) || String(m.kode || '').toLowerCase().includes(ql)).slice(0, 3);
        if (mapelHits.length) sections.push({ label: 'Mata Pelajaran', items: mapelHits.map(m => ({ ico: ICO.mapel, icoClass: 'blue', main: m.name || '-', sub: m.kode || '-', tag: 'Mapel', action: () => { go('nilai'); closeSearch(); } })) });
        const jadwalHits = asArray(db.jadwal).filter(j => String(j.mapel || '').toLowerCase().includes(ql) || String(j.kelas || '').toLowerCase().includes(ql) || String(j.hari || '').toLowerCase().includes(ql)).slice(0, 3);
        if (jadwalHits.length) sections.push({ label: 'Jadwal', items: jadwalHits.map(j => ({ ico: ICO.jadwal, icoClass: 'gold', main: `${j.mapel || '-'} — ${j.kelas || '-'}`, sub: `${j.hari || '-'} · ${j.mulai || '-'}–${j.selesai || '-'}`, tag: j.hari || 'Jadwal', action: () => { go('jadwal'); closeSearch(); } })) });
        const annHits = asArray(db.pengumuman).filter(a => String(a.judul || '').toLowerCase().includes(ql) || String(a.isi || '').toLowerCase().includes(ql)).slice(0, 2);
        if (annHits.length) sections.push({ label: 'Pengumuman', items: annHits.map(a => ({ ico: ICO.ann, icoClass: 'red', main: a.judul || '-', sub: String(a.isi || '').substring(0, 60), tag: a.target || 'Semua', action: () => { go('pengumuman'); closeSearch(); } })) });
        const nilaiHits = asArray(db.nilai).map(normalizeNilai).filter(n => String(n.siswa || '').toLowerCase().includes(ql) || String(n.kelas || '').toLowerCase().includes(ql) || String(n.tahunAjaran || '').toLowerCase().includes(ql)).slice(0, 3);
        if (nilaiHits.length) sections.push({ label: 'Nilai', items: nilaiHits.map(n => { const avg = nilaiAvgOverall(n.bidangStudi); const [pred] = avg !== null ? getPredikat(avg) : ['-']; return { ico: ICO.raport, icoClass: 'green', main: n.siswa || '-', sub: `${n.kelas || '-'} · TA ${n.tahunAjaran || '-'} · Avg ${avg ?? '-'} (${pred})`, tag: n.tahunAjaran || '-', action: () => { go('nilai'); closeSearch(); } }; }) });
        if (!sections.length) { dd.innerHTML = `<div class="sd-empty">Tidak ada hasil untuk "<strong>${q}</strong>"</div>`; dd.classList.add('open'); return; }
        const flatItems = []; let html = '';
        sections.forEach(sec => {
            html += `<div class="sd-section-label">${sec.label}</div>`;
            sec.items.forEach(item => { const idx = flatItems.length; flatItems.push(item); html += `<button class="sd-item" type="button" data-flat="${idx}"><span class="sd-ico ${item.icoClass}">${item.ico}</span><span class="sd-text"><span class="sd-main">${hl(String(item.main || ''), q)}</span><span class="sd-sub">${hl(String(item.sub || ''), q)}</span></span><span class="sd-tag">${item.tag || '-'}</span></button>`; });
        });
        dd.innerHTML = html;
        dd.querySelectorAll('.sd-item').forEach(btn => btn.addEventListener('click', () => { const item = flatItems[parseInt(btn.dataset.flat)]; if (item) item.action(); }));
        dd.classList.add('open');
    }

    /* ══ DARK / LIGHT MODE ══ */
    const html = document.documentElement;
    const themeToggle = document.getElementById('themeToggle');

    function applyTheme(theme) {
        html.setAttribute('data-theme', theme);
        localStorage.setItem('theme', theme);
    }

    (function initTheme() {
        const saved = localStorage.getItem('theme');
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        applyTheme(saved || (prefersDark ? 'dark' : 'light'));
    })();

    themeToggle?.addEventListener('click', () => {
        const current = html.getAttribute('data-theme');
        const next = current === 'dark' ? 'light' : 'dark';
        applyTheme(next);
        toast(next === 'dark' ? 'Mode gelap aktif' : 'Mode terang aktif', 'success');
    });

    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', e => {
        if (!localStorage.getItem('theme')) applyTheme(e.matches ? 'dark' : 'light');
    });

    function initSearch() {
        const wrap = document.querySelector('.topbar-search'); if (!wrap) return;
        const input = wrap.querySelector('input'); const dd = document.getElementById('search-dd'); if (!input || !dd) return;
        let focusIdx = -1;
        input.addEventListener('input', () => { focusIdx = -1; runSearch(input.value.trim()); });
        input.addEventListener('focus', () => { if (input.value.trim().length >= 1) runSearch(input.value.trim()); });
        input.addEventListener('keydown', (e) => {
            const items = dd.querySelectorAll('.sd-item');
            if (e.key === 'ArrowDown') { e.preventDefault(); focusIdx = Math.min(focusIdx + 1, items.length - 1); items.forEach((el, i) => el.classList.toggle('focused', i === focusIdx)); items[focusIdx]?.scrollIntoView({ block: 'nearest' }); }
            else if (e.key === 'ArrowUp') { e.preventDefault(); focusIdx = Math.max(focusIdx - 1, 0); items.forEach((el, i) => el.classList.toggle('focused', i === focusIdx)); items[focusIdx]?.scrollIntoView({ block: 'nearest' }); }
            else if (e.key === 'Enter' && focusIdx >= 0) { e.preventDefault(); items[focusIdx]?.click(); }
            else if (e.key === 'Escape') { closeSearch(); input.blur(); }
        });
        document.addEventListener('click', (e) => { if (!wrap.contains(e.target)) closeSearch(); });
    }

    function toggleProfileDropdown() {
        const dd = document.getElementById('profileDropdown'); const trigger = document.getElementById('profileTrigger');
        if (!dd || !trigger) return;
        const isOpen = dd.classList.contains('open');
        dd.classList.toggle('open', !isOpen); trigger.classList.toggle('open', !isOpen);
    }
    function closeProfileDropdown() {
        const dd = document.getElementById('profileDropdown'); const trigger = document.getElementById('profileTrigger');
        if (dd) dd.classList.remove('open'); if (trigger) trigger.classList.remove('open');
    }
    document.addEventListener('click', function (e) { const wrapper = document.getElementById('profileWrapper'); if (wrapper && !wrapper.contains(e.target)) closeProfileDropdown(); });
    const PW_EYE = '<svg viewBox="0 0 24 24"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/><circle cx="12" cy="12" r="3"/></svg>';
    const PW_EYE_OFF = '<svg viewBox="0 0 24 24"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';
    function togglePw(inputId, btn) {
        const el = document.getElementById(inputId);
        el.type = el.type === 'password' ? 'text' : 'password';
        btn.innerHTML = el.type === 'password' ? PW_EYE : PW_EYE_OFF;
    }
    function openProfileModal() {
        closeProfileDropdown();
        openModal('modal-profil');
    }
    function saveProfile() {
        const name   = document.getElementById('profil-name').value.trim();
        const email  = document.getElementById('profil-email').value.trim();
        const phone  = document.getElementById('profil-phone').value.trim();
        const pwLama = document.getElementById('profil-pw-lama').value;
        const pwBaru = document.getElementById('profil-pw-baru').value;
        if (!name || !email) return toast('Nama dan email wajib diisi.', 'error');
        const payload = { name, email, phone };
        if (pwBaru) { payload.current_password = pwLama; payload.new_password = pwBaru; }
        fetch('/user/profile', { method: 'PUT', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF(), 'Accept': 'application/json' }, body: JSON.stringify(payload) })
            .then(async r => { const t = await r.text(); if (!r.ok) { toast(JSON.parse(t)?.message || 'Gagal menyimpan profil.', 'error'); throw new Error(t); } return JSON.parse(t); })
            .then(res => {
                const u = res.user;
                const initial = u.name.charAt(0).toUpperCase();
                db.guruName = u.name;
                applyGuruProfile();
                document.getElementById('profil-av-letter').textContent = initial;
                document.getElementById('profil-display-name').textContent = u.name;
                document.getElementById('profil-display-email').textContent = u.email + ' · Guru';
                document.getElementById('profil-pw-lama').value = '';
                document.getElementById('profil-pw-baru').value = '';
                closeModal('modal-profil');
                toast('Profil berhasil diperbarui!');
            })
            .catch(e => console.error(e));
    }

    /* ══ SIDEBAR STAGGER ══ */
    document.querySelectorAll('.nav-item,.nav-label').forEach((el, i) => { el.style.opacity = '0'; el.style.transform = 'translateX(-10px)'; setTimeout(() => { el.style.transition = 'all .4s cubic-bezier(.22,1,.36,1)'; el.style.opacity = '1'; el.style.transform = 'translateX(0)'; }, 300 + i * 45); });

    /* ══ INIT ══ */
    loadGuruProfile();
    loadSiswa();
    loadKelas();
    loadMapel();
    loadJadwal();
    loadNilai();
    loadAbsensi();
    loadPengumuman();
    initSearch();
</script>
