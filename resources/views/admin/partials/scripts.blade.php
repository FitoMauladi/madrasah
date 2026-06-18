<script>
    /* ══ DARK / LIGHT MODE ══ */
    const html = document.documentElement;
    const themeToggle = document.getElementById('themeToggle');

    function applyTheme(theme) {
        html.setAttribute('data-theme', theme);
        localStorage.setItem('theme', theme);
        if (window.chartKelas || window.chartStatus) {
            setTimeout(() => { renderCharts() }, 50);
        }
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

    /* ══ MOBILE NAV ══ */
    function setMobNav(el) { document.querySelectorAll('.mob-nav-item').forEach(b => b.classList.remove('active')); if (el) el.classList.add('active') }
    function openSidebarMobile() { document.getElementById('sidebar').classList.add('open'); document.getElementById('overlay').classList.add('show') }
    function isMobile() { return window.innerWidth <= 768 }

    /* ══ PROGRESS BAR ══ */
    function startProgress() {
        const bar = document.getElementById('progress-bar');
        bar.style.opacity = '1'; bar.style.width = '0';
        let w = 0; const iv = setInterval(() => { w += Math.random() * 15; if (w > 85) clearInterval(iv); bar.style.width = Math.min(w, 85) + '%' }, 120);
        return () => { clearInterval(iv); bar.style.width = '100%'; setTimeout(() => { bar.style.opacity = '0'; bar.style.width = '0' }, 400) }
    }

    /* ══ INTERSECTION OBSERVER ══ */
    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('revealed'); revealObserver.unobserve(e.target) } });
    }, { threshold: .08, rootMargin: '0px 0px -20px 0px' });
    function observeReveals() { document.querySelectorAll('.reveal,.reveal-left,.reveal-right').forEach(el => revealObserver.observe(el)) }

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

    /* ══ NAV RIPPLE ══ */
    document.querySelectorAll('.nav-item').forEach(btn => {
        btn.addEventListener('click', function (e) {
            const dot = document.createElement('span');
            const rect = btn.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            dot.classList.add('ripple-dot');
            dot.style.cssText = `width:${size}px;height:${size}px;left:${e.clientX - rect.left - size / 2}px;top:${e.clientY - rect.top - size / 2}px`;
            btn.appendChild(dot);
            setTimeout(() => dot.remove(), 500);
        });
    });

    /* ══ KELAS PREVIEW ══ */
    document.addEventListener('change', function () {
        const sesi = document.getElementById('kelas-session');
        const rombel = document.getElementById('kelas-rombel');
        const preview = document.getElementById('kelas-preview');
        if (!sesi || !rombel || !preview) return;
        preview.value = (sesi.value && rombel.value) ? `${sesi.value} ${rombel.value}` : '';
    });

    /* ══ PROFILE DROPDOWN ══ */
    function toggleProfileDropdown() {
        const dd = document.getElementById('profileDropdown');
        const trigger = document.getElementById('profileTrigger');
        const isOpen = dd.classList.contains('open');
        dd.classList.toggle('open', !isOpen);
        trigger.classList.toggle('open', !isOpen);
    }
    function closeProfileDropdown() {
        document.getElementById('profileDropdown').classList.remove('open');
        document.getElementById('profileTrigger').classList.remove('open');
    }
    document.addEventListener('click', (e) => {
        const wrapper = document.getElementById('profileWrapper');
        if (wrapper && !wrapper.contains(e.target)) closeProfileDropdown();
    });
    function openProfileModal() { closeProfileDropdown(); openModal('modal-profil'); }
    function saveProfile() {
        const name  = document.getElementById('profil-name').value.trim();
        const email = document.getElementById('profil-email').value.trim();
        const phone = document.getElementById('profil-phone').value.trim();
        const pwLama = document.getElementById('profil-pw-lama').value;
        const pwBaru = document.getElementById('profil-pw-baru').value;
        if (!name || !email) return toast('Nama dan email wajib diisi.', 'error');
        const payload = { name, email, phone };
        if (pwBaru) { payload.current_password = pwLama; payload.new_password = pwBaru; }
        fetch('/user/profile', { method: 'PUT', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF(), 'Accept': 'application/json' }, body: JSON.stringify(payload) })
            .then(async r => { const t = await r.text(); if (!r.ok) { const msg = JSON.parse(t)?.message || 'Gagal menyimpan profil.'; toast(msg, 'error'); throw new Error(t); } return JSON.parse(t); })
            .then(res => {
                const u = res.user;
                const initial = u.name.charAt(0).toUpperCase();
                document.getElementById('profil-display-name').textContent = u.name;
                document.getElementById('profil-av-letter').textContent = initial;
                document.getElementById('topbar-admin-avatar').textContent = initial;
                document.getElementById('topbar-admin-name').textContent = u.name;
                document.getElementById('dd-admin-avatar').textContent = initial;
                document.getElementById('dd-admin-name').textContent = u.name;
                document.getElementById('dd-admin-email').textContent = u.email;
                document.getElementById('profil-pw-lama').value = '';
                document.getElementById('profil-pw-baru').value = '';
                closeModal('modal-profil');
                toast('Profil berhasil diperbarui!');
            })
            .catch(e => console.error(e));
    }

    /* ══ LOGOUT ══ */
    function logout() {
        closeProfileDropdown();
        fetch('/logout', { method: 'POST', headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' } }).then(() => window.location.href = '/login');
    }

    /* ══ STATE ══ */
    const db = {
        siswa: @json($students ?? []),
        guru: @json($teachers ?? []),
        kelas: @json($classes ?? []),
        mapel: @json($subjects ?? []),
        pengumuman: @json($announcements ?? []),
        nilai: @json($grades ?? []),
        absensi: @json($attendances ?? []),
        jadwal: []
    };

    function asArray(payload) {
        if (Array.isArray(payload)) return payload;
        if (payload && Array.isArray(payload.data)) return payload.data;
        if (payload && Array.isArray(payload.items)) return payload.items;
        if (payload && Array.isArray(payload.results)) return payload.results;
        return [];
    }

    function initDbArrays() {
        db.siswa = asArray(db.siswa);
        db.guru = asArray(db.guru);
        db.kelas = asArray(db.kelas);
        db.mapel = asArray(db.mapel);
        db.pengumuman = asArray(db.pengumuman);
        db.nilai = asArray(db.nilai);
        db.absensi = asArray(db.absensi);
        db.jadwal = asArray(db.jadwal);
    }

    initDbArrays();

    let editIndex = {
        siswa: -1,
        guru: -1,
        kelas: -1,
        mapel: -1,
        pengumuman: -1,
        absensi: -1
    };

    window.chartKelas = null;
    window.chartStatus = null;
    /* ══ CONFIRM DIALOG ══ */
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

    /* ══ TOAST ══ */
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

    /* ══ NAVIGATION ══ */
    const titles = {
        dashboard: ['Dashboard', 'Ringkasan sistem akademik'],
        siswa: ['Data Siswa', 'Kelola data seluruh siswa'],
        guru: ['Data Guru', 'Kelola data pendidik & tenaga'],
        kelas: ['Data Kelas', 'Kelola rombongan belajar'],
        mapel: ['Mata Pelajaran', 'Kelola daftar mata pelajaran'],
        nilai: ['Nilai Akademik', 'Rekap nilai siswa'],
        absensi: ['Absensi Siswa', 'Rekap kehadiran harian'],
        jadwal: ['Jadwal Pelajaran', 'Atur jadwal per kelas'],
        pengumuman: ['Pengumuman', 'Kelola informasi akademik']
    };
    function go(target) {
        const doneProgress = startProgress();
        document.querySelectorAll('.nav-item').forEach(i => i.classList.toggle('active', i.dataset.target === target));
        document.querySelectorAll('.section').forEach(s => s.classList.toggle('active', s.id === target));
        const titleEl = document.getElementById('pageTitle');
        const subEl = document.getElementById('pageSub');
        titleEl.style.opacity = '0'; titleEl.style.transform = 'translateY(-6px)'; subEl.style.opacity = '0';
        setTimeout(() => {
            titleEl.textContent = titles[target][0]; subEl.textContent = titles[target][1];
            titleEl.style.opacity = '1'; titleEl.style.transform = 'translateY(0)'; subEl.style.opacity = '1';
        }, 180);
        window.scrollTo({ top: 0, behavior: 'smooth' });
        document.getElementById('sidebar').classList.remove('open');
        document.getElementById('overlay').classList.remove('show');
        setTimeout(() => { observeReveals(); doneProgress() }, 50);
        if (['nilai', 'jadwal', 'absensi'].includes(target)) refreshSelects();
        if (target === 'dashboard') { renderCharts(); renderDashboardJadwal() }
    }
    document.querySelectorAll('.nav-item').forEach(i => i.addEventListener('click', () => go(i.dataset.target)));
    document.getElementById('menuToggle').addEventListener('click', () => { document.getElementById('sidebar').classList.add('open'); document.getElementById('overlay').classList.add('show') });
    document.getElementById('overlay').addEventListener('click', () => { document.getElementById('sidebar').classList.remove('open'); document.getElementById('overlay').classList.remove('show') });

    /* ══ DATE ══ */
    document.getElementById('todayDate').textContent = 'Hari ini, ' + new Date().toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }) + ' — selamat bertugas.';
    document.getElementById('absensi-tgl').value = new Date().toISOString().split('T')[0];
    document.getElementById('ann-tgl').value = new Date().toISOString().split('T')[0];
    document.getElementById('filter-absensi-dari').value = new Date().toISOString().split('T')[0];
    document.getElementById('filter-absensi-sampai').value = new Date().toISOString().split('T')[0];

    /* ══ MODAL HELPERS ══ */
    function openModal(id) {
        const el = document.getElementById(id);
        el.classList.add('open');
        el.querySelector('.modal').style.animation = 'none';
        requestAnimationFrame(() => { el.querySelector('.modal').style.animation = 'slideUp .28s cubic-bezier(.22,1,.36,1)' });
    }
    function closeModal(id) { document.getElementById(id).classList.remove('open') }
    document.querySelectorAll('.modal-overlay').forEach(o => o.addEventListener('click', e => { if (e.target === o) o.classList.remove('open') }));
    const PW_EYE = '<svg viewBox="0 0 24 24"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/><circle cx="12" cy="12" r="3"/></svg>';
    const PW_EYE_OFF = '<svg viewBox="0 0 24 24"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';
    function togglePw(inputId, btn) {
        const el = document.getElementById(inputId);
        el.type = el.type === 'password' ? 'text' : 'password';
        btn.innerHTML = el.type === 'password' ? PW_EYE : PW_EYE_OFF;
    }

    /* ══ COUNTERS ══ */
    function updateCounters() {
        const vals = {
            'cnt-siswa': asArray(db.siswa).filter(s => s.status === 'Aktif').length,
            'cnt-guru': asArray(db.guru).filter(g => g.status === 'Aktif').length,
            'cnt-kelas': asArray(db.kelas).length,
            'cnt-mapel': asArray(db.mapel).length
        };
        Object.entries(vals).forEach(([id, val]) => {
            const el = document.getElementById(id);
            if (el) el.closest('.stat-box')?.classList.remove('loading');
            animateCount(el, val);
        });
    }

    /* ══ CHARTS ══ */
    function getChartTheme() {
        const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
        return {
            gridColor: isDark ? 'rgba(255,255,255,.07)' : 'rgba(0,0,0,.05)',
            tickColor: isDark ? '#7aaa90' : '#6b8075',
            labelColor: isDark ? '#b8d4c4' : '#2c3e34',
            tooltipBg: isDark ? '#0a2218' : '#0f3d2a',
            bar1: isDark ? 'rgba(58,191,122,.7)' : 'rgba(46,168,107,.75)',
            bar2: isDark ? 'rgba(30,96,62,.8)' : 'rgba(26,92,62,.6)',
        };
    }

    function renderCharts() {
        const theme = getChartTheme();
        const counts = {};
        db.siswa.forEach(s => { if (s.class_name) counts[s.class_name] = (counts[s.class_name] || 0) + 1 });
        const labels = Object.keys(counts); const values = Object.values(counts);
        const emptyEl = document.getElementById('chart-kelas-empty');
        const canvasEl = document.getElementById('chart-kelas');
        if (!labels.length) {
            emptyEl.style.display = 'flex'; canvasEl.style.display = 'none';
            if (window.chartKelas) { window.chartKelas.destroy(); window.chartKelas = null }
        } else {
            emptyEl.style.display = 'none'; canvasEl.style.display = 'block';
            if (window.chartKelas) window.chartKelas.destroy();
            window.chartKelas = new Chart(canvasEl, {
                type: 'bar',
                data: { labels, datasets: [{ label: 'Jumlah Siswa', data: values, backgroundColor: labels.map((_, i) => i % 2 === 0 ? theme.bar1 : theme.bar2), borderRadius: 7, borderSkipped: false }] },
                options: { responsive: true, maintainAspectRatio: false, animation: { duration: 900, easing: 'easeOutQuart' }, plugins: { legend: { display: false }, tooltip: { backgroundColor: theme.tooltipBg, cornerRadius: 8 } }, scales: { y: { beginAtZero: true, grid: { color: theme.gridColor }, ticks: { font: { family: 'DM Sans', size: 11 }, color: theme.tickColor } }, x: { grid: { display: false }, ticks: { font: { family: 'DM Sans', size: 11, weight: '600' }, color: theme.labelColor } } } }
            });
        }
        const aktif = db.siswa.filter(s => s.status === 'Aktif').length;
        const nonaktif = db.siswa.filter(s => s.status === 'Tidak Aktif').length;
        const alumni = db.siswa.filter(s => s.status === 'Alumni').length;
        const total = db.siswa.length;
        animateCount(document.getElementById('donut-total'), total);
        animateCount(document.getElementById('leg-aktif'), aktif);
        animateCount(document.getElementById('leg-nonaktif'), nonaktif);
        animateCount(document.getElementById('leg-alumni'), alumni);
        const cv2 = document.getElementById('chart-status');
        if (window.chartStatus) window.chartStatus.destroy();
        window.chartStatus = new Chart(cv2, {
            type: 'doughnut',
            data: { labels: ['Aktif', 'Tidak Aktif', 'Alumni'], datasets: [{ data: total ? [aktif, nonaktif, alumni] : [1], backgroundColor: total ? ['#3abf7a', '#e8b830', '#5b8ff7'] : ['#2a4035'], borderWidth: 0, hoverOffset: 6 }] },
            options: { responsive: true, maintainAspectRatio: true, cutout: '68%', animation: { duration: 900, easing: 'easeOutQuart' }, plugins: { legend: { display: false }, tooltip: { backgroundColor: theme.tooltipBg, cornerRadius: 8 } } }
        });
    }

    /* ══ JADWAL HARI INI ══ */
    const hariToday = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'][new Date().getDay()];
    function renderDashboardJadwal() {
        const list = db.jadwal.filter(j => j.hari === hariToday);
        const empty = document.getElementById('dash-jadwal-empty');
        const wrap = document.getElementById('dash-jadwal-list');
        if (!list.length) { empty.style.display = 'flex'; wrap.innerHTML = ''; return }
        empty.style.display = 'none';
        wrap.innerHTML = list.sort((a, b) => a.mulai.localeCompare(b.mulai)).map(j => `
    <div class="jadwal-item">
        <div class="jadwal-time">${j.mulai} – ${j.selesai}</div>
        <div class="jadwal-info"><div class="jmap">${j.mapel}</div><div class="jkls">${j.kelas} · ${j.guru || '-'}</div></div>
        <span class="jadwal-chip">${j.hari}</span>
    </div>`).join('');
        wrap.querySelectorAll('.jadwal-item').forEach((el, i) => {
            el.style.opacity = '0'; el.style.transform = 'translateX(-12px)';
            setTimeout(() => { el.style.transition = 'all .35s cubic-bezier(.22,1,.36,1)'; el.style.opacity = '1'; el.style.transform = 'translateX(0)' }, i * 60 + 100);
        });
    }

    /* ══ REFRESH SELECTS ══ */
    function refreshSelects() {
        const kelasList = db.kelas.map(k => `<option value="${k.name}">${k.name}</option>`).join('');
        const mapelList = db.mapel.map(m => `<option value="${m.name}">${m.name}</option>`).join('');
        const siswaList = db.siswa.map(s => `<option value="${s.name}" data-id="${s.id}">${s.name}</option>`).join('');
        const guruList = db.guru.map(g => `<option value="${g.name}">${g.name}</option>`).join('');
        ['filter-kelas-siswa', 'filter-kelas-nilai', 'filter-kelas-absensi', 'filter-kelas-jadwal', 'nilai-kelas'].forEach(id => { const el = document.getElementById(id); if (el) el.innerHTML = `<option value="">-- Semua Kelas --</option>` + kelasList });
        const sc = document.getElementById('siswa-class'); if (sc) sc.innerHTML = `<option value="">-- Pilih Kelas --</option>` + kelasList;
        const kw = document.getElementById('kelas-wali'); if (kw) kw.innerHTML = `<option value="">-- Pilih Guru --</option>` + guruList;
        ['jadwal-mapel', 'guru-mapel'].forEach(id => { const el = document.getElementById(id); if (el) el.innerHTML = `<option value="">-- Pilih Mapel --</option>` + mapelList });
        const ns = document.getElementById('nilai-siswa'); if (ns) ns.innerHTML = `<option value="">-- Pilih Siswa --</option>` + siswaList;
        const jg = document.getElementById('jadwal-guru'); if (jg) jg.innerHTML = `<option value="">-- Pilih Guru --</option>` + guruList;
        const jk = document.getElementById('jadwal-kelas'); if (jk) jk.innerHTML = `<option value="">-- Pilih Kelas --</option>` + kelasList;
        const ak = document.getElementById('absensi-kelas'); if (ak) ak.innerHTML = `<option value="">-- Pilih Kelas --</option>` + kelasList;
    }

    const CSRF = () => document.querySelector('meta[name="csrf-token"]').content;

    /* ══ SISWA ══ */
    function loadSiswa() {
        fetch('/students').then(r => r.json()).then(data => {
            db.siswa = asArray(data).map(s => ({ id: s.id, name: s.name, nomor_induk: s.nomor_induk || '', gender: s.gender, class_name: s.class_name || '', phone: s.phone || '', email: s.email || '', username: s.username || '', address: s.address || '', status: s.status }));
            renderSiswa(); updateCounters(); refreshSelects(); renderDashboard(); renderCharts();
        }).catch(() => console.warn('Mode lokal aktif — siswa'));
    }
    function saveSiswa() {
        const name = document.getElementById('siswa-name').value.trim();
        const gender = document.getElementById('siswa-gender').value;
        const email = document.getElementById('siswa-email').value.trim();
        const username = document.getElementById('siswa-username').value.trim();
        const password = document.getElementById('siswa-password').value;
        if (!name || !gender) return toast('Nama dan jenis kelamin wajib diisi.', 'error');
        if (!email || !username) return toast('Email dan username wajib diisi.', 'error');
        if (editIndex.siswa < 0 && password.length < 6) return toast('Password minimal 6 karakter.', 'error');
        const data = { name, gender, email, username, ...(password ? { password } : {}), nomor_induk: document.getElementById('siswa-nomor_induk').value.trim(), class_name: document.getElementById('siswa-class').value, phone: document.getElementById('siswa-phone').value.trim(), address: document.getElementById('siswa-address').value.trim(), status: document.getElementById('siswa-status').value };
        const isEdit = editIndex.siswa >= 0; const id = isEdit ? db.siswa[editIndex.siswa].id : null;
        fetch(isEdit ? `/students/${id}` : '/students', { method: isEdit ? 'PUT' : 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF(), 'Accept': 'application/json' }, body: JSON.stringify(data) })
            .then(async r => { const t = await r.text(); if (!r.ok) { toast('Gagal simpan siswa.', 'error'); throw new Error(t) } return JSON.parse(t) })
            .then(() => { editIndex.siswa = -1; closeModal('modal-siswa'); clearForm('siswa'); loadSiswa(); toast('Data siswa berhasil disimpan!') })
            .catch(e => console.error(e));
    }
    function renderSiswa(list = db.siswa) {
        list = asArray(list);
        const tbody = document.getElementById('tbody-siswa');
        document.getElementById('info-siswa').textContent = `Menampilkan ${list.length} data siswa`;
        if (!list.length) { tbody.innerHTML = `<tr class="empty-row"><td colspan="8">Belum ada data siswa.</td></tr>`; return }
        tbody.innerHTML = list.map((s, i) => `<tr style="animation:fadeUp .3s ${i * .04}s both">
    <td><strong>${s.name}</strong></td><td>${s.nomor_induk || '-'}</td><td>${s.class_name || '-'}</td><td>${s.gender}</td><td>${s.email || '-'}</td><td>${s.phone || '-'}</td>
    <td><span class="badge ${s.status === 'Aktif' ? 'badge-aktif' : 'badge-nonaktif'}">${s.status}</span></td>
    <td style="display:flex;gap:6px"><button class="act-btn act-edit" onclick="editSiswa(${i})"><svg viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>Edit</button><button class="act-btn act-del" onclick="delSiswa(${i})"><svg viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg></button></td></tr>`).join('');
    }
    function editSiswa(i) {
        const s = db.siswa[i]; editIndex.siswa = i;
        ['name', 'nomor_induk', 'gender', 'phone', 'email', 'username', 'address', 'status'].forEach(k => { const el = document.getElementById(`siswa-${k}`); if (el) el.value = s[k] || '' });
        document.getElementById('siswa-class').value = s.class_name;
        document.getElementById('siswa-password').value = '';
        document.getElementById('modal-siswa-title').textContent = 'Edit Data Siswa';
        openModal('modal-siswa');
    }
    async function delSiswa(i) {
        if (!(await confirmDialog({ title: 'Hapus Siswa?', message: 'Data siswa beserta akun loginnya akan dihapus permanen.' }))) return;
        const id = db.siswa[i].id;
        fetch(`/students/${id}`, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': CSRF() } })
            .then(r => { if (!r.ok) throw new Error(); loadSiswa(); toast('Siswa dihapus.') })
            .catch(() => { db.siswa.splice(i, 1); renderSiswa(); updateCounters(); refreshSelects(); renderDashboard(); renderCharts(); toast('Siswa dihapus.') });
    }

    /* ══ GURU ══ */
    function loadGuru() {
        fetch('/teachers').then(r => r.json()).then(data => {
            db.guru = asArray(data).map(g => ({ id: g.id, name: g.name, nomor_induk: g.nomor_induk || '', gender: g.gender, mapel: g.mapel || '', phone: g.phone || '', email: g.email || '', username: g.username || '', address: g.address || '', status: g.status }));
            renderGuru(); updateCounters(); refreshSelects();
        }).catch(e => console.error('Gagal memuat guru:', e));
    }
    function saveGuru() {
        const name = document.getElementById('guru-name').value.trim();
        const gender = document.getElementById('guru-gender').value;
        const email = document.getElementById('guru-email').value.trim();
        const username = document.getElementById('guru-username').value.trim();
        const password = document.getElementById('guru-password').value;
        if (!name || !gender) return toast('Nama dan jenis kelamin wajib.', 'error');
        if (!email || !username) return toast('Email dan username wajib.', 'error');
        if (editIndex.guru < 0 && password.length < 6) return toast('Password minimal 6 karakter.', 'error');
        const data = { name, gender, email, username, ...(password ? { password } : {}), nomor_induk: document.getElementById('guru-nomor_induk').value.trim(), mapel: document.getElementById('guru-mapel').value, phone: document.getElementById('guru-phone').value.trim(), address: document.getElementById('guru-address').value.trim(), status: document.getElementById('guru-status').value };
        const isEdit = editIndex.guru >= 0; const id = isEdit ? db.guru[editIndex.guru].id : null;
        fetch(isEdit ? `/teachers/${id}` : '/teachers', { method: isEdit ? 'PUT' : 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF(), 'Accept': 'application/json' }, body: JSON.stringify(data) })
            .then(async r => { const t = await r.text(); if (!r.ok) { toast('Gagal simpan guru.', 'error'); throw new Error(t) } return JSON.parse(t) })
            .then(() => { editIndex.guru = -1; closeModal('modal-guru'); clearForm('guru'); loadGuru(); toast('Data guru berhasil disimpan!') })
            .catch(e => console.error(e));
    }
    function renderGuru(list = db.guru) {
        list = asArray(list);
        const tbody = document.getElementById('tbody-guru');
        document.getElementById('info-guru').textContent = `Menampilkan ${list.length} data guru`;
        if (!list.length) { tbody.innerHTML = `<tr class="empty-row"><td colspan="7">Belum ada data guru.</td></tr>`; return }
        tbody.innerHTML = list.map((g, i) => `<tr style="animation:fadeUp .3s ${i * .04}s both">
    <td><strong>${g.name}</strong></td><td>${g.nomor_induk || '-'}</td><td>${g.mapel || '-'}</td><td>${g.email || '-'}</td><td>${g.phone || '-'}</td>
    <td><span class="badge ${g.status === 'Aktif' ? 'badge-aktif' : 'badge-nonaktif'}">${g.status}</span></td>
    <td style="display:flex;gap:6px"><button class="act-btn act-edit" onclick="editGuru(${i})"><svg viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>Edit</button><button class="act-btn act-del" onclick="delGuru(${i})"><svg viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg></button></td></tr>`).join('');
    }
    function editGuru(i) {
        const g = db.guru[i]; editIndex.guru = i;
        ['name', 'nomor_induk', 'gender', 'mapel', 'phone', 'email', 'username', 'address', 'status'].forEach(k => { const el = document.getElementById(`guru-${k}`); if (el) el.value = g[k] || '' });
        document.getElementById('guru-password').value = '';
        document.getElementById('modal-guru-title').textContent = 'Edit Data Guru';
        openModal('modal-guru');
    }
    async function delGuru(i) {
        if (!(await confirmDialog({ title: 'Hapus Guru?', message: 'Data guru beserta akun loginnya akan dihapus permanen.' }))) return;
        const id = db.guru[i].id;
        fetch(`/teachers/${id}`, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': CSRF(), 'Accept': 'application/json' } })
            .then(r => { if (!r.ok) throw new Error('Gagal menghapus guru.'); loadGuru(); toast('Guru dihapus.') })
            .catch(e => toast(e.message || 'Terjadi kesalahan.', 'error'));
    }

    /* ══ KELAS ══ */
    function loadKelas() {
        fetch('/classes').then(r => r.json()).then(data => {
            db.kelas = asArray(data).map(k => ({ id: k.id, name: k.name, session: k.session, rombel: k.rombel, wali_kelas: k.wali_kelas || '' }));
            renderKelas(); updateCounters(); refreshSelects();
        }).catch(e => console.error('Gagal memuat kelas:', e));
    }
    function saveKelas() {
        const session = document.getElementById('kelas-session').value;
        const rombel = document.getElementById('kelas-rombel').value;
        const wali_kelas = document.getElementById('kelas-wali').value;
        if (!session || !rombel) return toast('Sesi dan rombel wajib dipilih.', 'error');
        const data = { session, rombel, wali_kelas };
        const isEdit = editIndex.kelas >= 0; const id = isEdit ? db.kelas[editIndex.kelas].id : null;
        fetch(isEdit ? `/classes/${id}` : '/classes', { method: isEdit ? 'PUT' : 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF(), 'Accept': 'application/json' }, body: JSON.stringify(data) })
            .then(async r => { const t = await r.text(); if (!r.ok) { toast('Gagal simpan kelas.', 'error'); throw new Error(t) } return JSON.parse(t) })
            .then(() => { editIndex.kelas = -1; closeModal('modal-kelas'); clearForm('kelas'); loadKelas(); toast('Data kelas berhasil disimpan!') })
            .catch(e => console.error(e));
    }
    function renderKelas(list = db.kelas) {
        list = asArray(list);
        const tbody = document.getElementById('tbody-kelas');
        document.getElementById('info-kelas').textContent = `Menampilkan ${list.length} data kelas`;
        if (!list.length) { tbody.innerHTML = `<tr class="empty-row"><td colspan="6">Belum ada data kelas.</td></tr>`; return }
        const counts = {}; db.siswa.forEach(s => { counts[s.class_name] = (counts[s.class_name] || 0) + 1 });
        tbody.innerHTML = list.map((k, i) => `<tr style="animation:fadeUp .3s ${i * .04}s both">
    <td><strong>${k.name}</strong></td><td>${k.session}</td><td>${k.rombel}</td>
    <td>${k.wali_kelas || '-'}</td><td>${counts[k.name] || 0} siswa</td>
    <td style="display:flex;gap:6px"><button class="act-btn act-edit" onclick="editKelas(${i})"><svg viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>Edit</button><button class="act-btn act-del" onclick="delKelas(${i})"><svg viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg></button></td></tr>`).join('');
    }
    function editKelas(i) {
        const k = db.kelas[i]; editIndex.kelas = i;
        document.getElementById('kelas-session').value = k.session;
        document.getElementById('kelas-rombel').value = k.rombel;
        document.getElementById('kelas-wali').value = k.wali_kelas;
        const pv = document.getElementById('kelas-preview'); if (pv) pv.value = k.name;
        document.getElementById('modal-kelas-title').textContent = 'Edit Data Kelas';
        openModal('modal-kelas');
    }
    async function delKelas(i) {
        if (!(await confirmDialog({ title: 'Hapus Kelas?', message: 'Data kelas ini akan dihapus permanen.' }))) return;
        const id = db.kelas[i].id;
        fetch(`/classes/${id}`, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': CSRF(), 'Accept': 'application/json' } })
            .then(r => { if (!r.ok) throw new Error('Gagal menghapus kelas.'); loadKelas(); toast('Kelas dihapus.') })
            .catch(e => toast(e.message || 'Terjadi kesalahan.', 'error'));
    }

    /* ══ MAPEL ══ */
    function loadMapel() {
        fetch('/subjects').then(r => r.json()).then(data => {
            db.mapel = asArray(data).map(m => ({ id: m.id, kode: m.kode, name: m.name, kelompok: m.kelompok || '' }));
            renderMapel(); updateCounters(); refreshSelects();
        }).catch(e => console.error('Gagal memuat mapel:', e));
    }
    function openModalMapel(i = -1) {
        editIndex.mapel = i;
        const m = i >= 0 ? db.mapel[i] : null;
        document.getElementById('modal-mapel-title').textContent = i >= 0 ? 'Edit Mata Pelajaran' : 'Tambah Mata Pelajaran';
        document.getElementById('mapel-kode').value = m?.kode ?? '';
        document.getElementById('mapel-name').value = m?.name ?? '';
        document.getElementById('mapel-kelompok').value = m?.kelompok ?? '';
        openModal('modal-mapel');
    }
    function saveMapel() {
        const kode = document.getElementById('mapel-kode').value.trim();
        const name = document.getElementById('mapel-name').value.trim();
        const kelompok = document.getElementById('mapel-kelompok').value;
        if (!kode || !name) return toast('Kode dan nama wajib diisi.', 'error');
        const isEdit = editIndex.mapel >= 0;
        const id = isEdit ? db.mapel[editIndex.mapel].id : null;
        const url = isEdit ? `/subjects/${id}` : '/subjects';
        const method = isEdit ? 'PUT' : 'POST';
        fetch(url, { method, headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF(), 'Accept': 'application/json' }, body: JSON.stringify({ kode, name, kelompok }) })
            .then(async r => { const t = await r.text(); if (!r.ok) { toast('Gagal simpan mapel.', 'error'); throw new Error(t) } return JSON.parse(t) })
            .then(() => { editIndex.mapel = -1; closeModal('modal-mapel'); clearForm('mapel'); loadMapel(); toast(isEdit ? 'Mata pelajaran diperbarui!' : 'Mata pelajaran berhasil disimpan!') })
            .catch(e => console.error(e));
    }
    function renderMapel(list = db.mapel) {
        list = asArray(list);
        const tbody = document.getElementById('tbody-mapel');
        document.getElementById('info-mapel').textContent = `Menampilkan ${list.length} data mata pelajaran`;
        if (!list.length) { tbody.innerHTML = `<tr class="empty-row"><td colspan="4">Belum ada data mata pelajaran.</td></tr>`; return }
        tbody.innerHTML = list.map((m, i) => `<tr style="animation:fadeUp .3s ${i * .04}s both">
    <td><strong>${m.kode}</strong></td><td>${m.name}</td><td>${m.kelompok || '-'}</td>
    <td style="display:flex;gap:5px">
        <button class="act-btn act-edit" onclick="openModalMapel(${i})"><svg viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>Edit</button>
        <button class="act-btn act-del" onclick="delMapel(${i})"><svg viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg></button>
    </td></tr>`).join('');
    }
    async function delMapel(i) {
        if (!(await confirmDialog({ title: 'Hapus Mapel?', message: 'Mata pelajaran ini akan dihapus permanen.' }))) return;
        fetch(`/subjects/${db.mapel[i].id}`, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': CSRF(), 'Accept': 'application/json' } })
            .then(r => { if (!r.ok) throw new Error('Gagal menghapus mapel.'); loadMapel(); toast('Mata pelajaran dihapus.') })
            .catch(e => toast(e.message || 'Terjadi kesalahan.', 'error'));
    }

    /* ══ NILAI / RAPORT ══ */
    const _BIDANG_STUDI_FALLBACK = ['Alqur\'an / Iqro','Tajwid','Fiqih','Tauhid','Aqidah Akhlak','Tarikh Islam / Sejarah','Hisab','Hafalan Surat Pendek','Hadits / Menulis','Bahasa Arab','Gambar','Hafalan Do\'a','Imla','Khot','Berhitung','Kreatif'];
    function getBidangStudi() { const n = (db?.mapel ?? []).map(m => m.name).filter(Boolean); return n.length ? n : _BIDANG_STUDI_FALLBACK; }
    const HAFALAN_SURAT = ['Al Fatihah','An Nas','Al Falaq','Al Ikhlas','Al Lahab','Al Nasr','Al Kausar','Al Kafirun','Al Maun','Al Quroisy','Al Fiil','Al Ashr','Al Humazah','Al Takasur','Al Qoriah','Al Adiyat','Al Zalzalah','Al Bayyinah','Al Qodr','Al Alaq','Al Tiin','Al Insyirah','Ad-Dhuha','Al Lail','Asy-Syams','Al Balad','Al Fajr','Al Ghasyiyah','Al A\'la','At-Thariq'];
    let editingNilaiIdx = -1;

    function getPredikat(n) {
        if (n >= 9) return ['A', 'predikat-a'];
        if (n >= 7.5) return ['B', 'predikat-b'];
        if (n >= 6) return ['C', 'predikat-c'];
        return ['D', 'predikat-d'];
    }

    function nilaiAvg(bidang, sem) {
        const vals = bidang.map(b => parseFloat(b[sem])).filter(v => !isNaN(v) && v !== null && v !== '');
        if (!vals.length) return null;
        return Math.round((vals.reduce((a, b) => a + b, 0) / vals.length) * 100) / 100;
    }

    function hafalanCount(hafalan, sem) {
        return (hafalan ?? []).filter(h => h[sem] === 'Hafal').length;
    }

    function normalizeNilai(n) {
        if (n.bidangStudi) return n; // already camelCase JS format
        // snake_case from DB or API response
        return {
            id: n.id,
            siswa: n.student_name ?? n.siswa ?? '',
            kelas: n.class_name ?? n.kelas ?? '',
            tahunAjaran: n.tahun_ajaran ?? n.tahunAjaran ?? '',
            bidangStudi: n.bidang_studi ?? getBidangStudi().map(nama => ({ nama, sem1: null, sem2: null, saran: '' })),
            hafalanSurat: n.hafalan_surat ?? HAFALAN_SURAT.map(nama => ({ nama, sem1: '', sem2: '' })),
            rekap: n.rekap ?? { rankingSem1: '', rankingSem2: '', praktekIbadah: '', sakit: 0, izin: 0, alpa: 0, saran: '' }
        };
    }

    function switchNilaiTab(tab, btn) {
        document.querySelectorAll('#modal-nilai .tab-pane').forEach(p => p.classList.remove('active'));
        document.querySelectorAll('#modal-nilai .modal-tab-btn').forEach(b => b.classList.remove('active'));
        document.getElementById('tab-' + tab).classList.add('active');
        btn.classList.add('active');
    }

    function updateRaportTotals() {
        let sum1 = 0, cnt1 = 0, sum2 = 0, cnt2 = 0;
        getBidangStudi().forEach((_, i) => {
            const v1 = parseFloat(document.getElementById('bs-sem1-' + i)?.value);
            const v2 = parseFloat(document.getElementById('bs-sem2-' + i)?.value);
            if (!isNaN(v1)) { sum1 += v1; cnt1++; }
            if (!isNaN(v2)) { sum2 += v2; cnt2++; }
        });
        document.getElementById('total-sem1').textContent = cnt1 ? sum1.toFixed(1) : '-';
        document.getElementById('total-sem2').textContent = cnt2 ? sum2.toFixed(1) : '-';
        document.getElementById('avg-sem1').textContent = cnt1 ? (sum1 / cnt1).toFixed(2) : '-';
        document.getElementById('avg-sem2').textContent = cnt2 ? (sum2 / cnt2).toFixed(2) : '-';
    }

    function renderNilaiRaportRows(prefill = null) {
        const tbody = document.getElementById('raport-bidang-body');
        tbody.innerHTML = getBidangStudi().map((nama, i) => {
            const bs = prefill?.bidangStudi?.find(b => b.nama === nama) ?? {};
            const v1 = bs.sem1 ?? ''; const v2 = bs.sem2 ?? ''; const sar = bs.saran ?? '';
            return `<tr>
                <td class="sn">${i + 1}</td>
                <td class="bs-name">${nama}</td>
                <td style="text-align:center"><input class="raport-num-input" id="bs-sem1-${i}" type="number" min="0" max="10" step="0.1" value="${v1}" placeholder="-" oninput="updateRaportTotals()"></td>
                <td style="text-align:center"><input class="raport-num-input" id="bs-sem2-${i}" type="number" min="0" max="10" step="0.1" value="${v2}" placeholder="-" oninput="updateRaportTotals()"></td>
                <td><input class="raport-saran-input" id="bs-saran-${i}" type="text" value="${sar}" placeholder="—"></td>
            </tr>`;
        }).join('');
        updateRaportTotals();
    }

    function updateHafalanSelColor(sel) {
        sel.className = 'hafalan-sel';
        if (sel.value === 'Hafal') sel.classList.add('h-hafal');
        else if (sel.value === 'Kurang Hafal') sel.classList.add('h-kurang');
        else if (sel.value === 'Belum Hafal') sel.classList.add('h-belum');
    }

    function renderHafalanRows(prefill = null) {
        const tbody = document.getElementById('raport-hafalan-body');
        tbody.innerHTML = HAFALAN_SURAT.map((nama, i) => {
            const h = prefill?.hafalanSurat?.[i] ?? {};
            const s1 = h.sem1 ?? ''; const s2 = h.sem2 ?? '';
            const opts = ['','Hafal','Kurang Hafal','Belum Hafal'].map(v => `<option value="${v}" ${v===s1?'selected':''}>${v||'—'}</option>`).join('');
            const opts2 = ['','Hafal','Kurang Hafal','Belum Hafal'].map(v => `<option value="${v}" ${v===s2?'selected':''}>${v||'—'}</option>`).join('');
            return `<tr>
                <td class="sn">${i + 1}</td>
                <td class="bs-name">${nama}</td>
                <td><select class="hafalan-sel" id="hfl-sem1-${i}" onchange="updateHafalanSelColor(this)">${opts}</select></td>
                <td><select class="hafalan-sel" id="hfl-sem2-${i}" onchange="updateHafalanSelColor(this)">${opts2}</select></td>
            </tr>`;
        }).join('');
        tbody.querySelectorAll('.hafalan-sel').forEach(updateHafalanSelColor);
    }

    function openModalNilai(idx = -1) {
        editingNilaiIdx = idx;
        document.getElementById('modal-nilai-title').textContent = idx >= 0 ? 'Edit Nilai Siswa' : 'Input Nilai Siswa';
        const prefill = idx >= 0 ? normalizeNilai(db.nilai[idx]) : null;
        document.getElementById('nilai-kelas').value = prefill?.kelas ?? '';
        loadSiswaForNilaiModal();
        setTimeout(() => { document.getElementById('nilai-siswa').value = prefill?.siswa ?? ''; }, 50);
        document.getElementById('nilai-tahun-ajaran').value = prefill?.tahunAjaran ?? '';
        ['rekap-ranking-sem1','rekap-ranking-sem2','rekap-praktek','rekap-saran'].forEach(id => {
            const key = id.replace('rekap-','').replace('-','');
            const map = {'rankingsem1':'rankingSem1','rankingsem2':'rankingSem2','praktekibadah':'praktekIbadah','saran':'saran'};
            // map id to rekap key
        });
        if (prefill?.rekap) {
            document.getElementById('rekap-ranking-sem1').value = prefill.rekap.rankingSem1 ?? '';
            document.getElementById('rekap-ranking-sem2').value = prefill.rekap.rankingSem2 ?? '';
            document.getElementById('rekap-praktek').value = prefill.rekap.praktekIbadah ?? '';
            document.getElementById('rekap-sakit').value = prefill.rekap.sakit ?? 0;
            document.getElementById('rekap-izin').value = prefill.rekap.izin ?? 0;
            document.getElementById('rekap-alpa').value = prefill.rekap.alpa ?? 0;
            document.getElementById('rekap-saran').value = prefill.rekap.saran ?? '';
        } else {
            ['rekap-ranking-sem1','rekap-ranking-sem2','rekap-praktek','rekap-saran'].forEach(id => document.getElementById(id).value = '');
            ['rekap-sakit','rekap-izin','rekap-alpa'].forEach(id => document.getElementById(id).value = 0);
        }
        // reset to first tab
        document.querySelectorAll('#modal-nilai .modal-tab-btn').forEach((b,i) => b.classList.toggle('active', i===0));
        document.querySelectorAll('#modal-nilai .tab-pane').forEach((p,i) => p.classList.toggle('active', i===0));
        renderNilaiRaportRows(prefill);
        renderHafalanRows(prefill);
        openModal('modal-nilai');
    }

    function loadSiswaForNilaiModal() {
        const kelas = document.getElementById('nilai-kelas').value;
        const list = kelas ? db.siswa.filter(s => s.class_name === kelas) : db.siswa;
        const sel = document.getElementById('nilai-siswa');
        sel.innerHTML = '<option value="">-- Pilih Siswa --</option>' + list.map(s => `<option value="${s.name}" data-id="${s.id}">${s.name}</option>`).join('');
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
            nama,
            sem1: document.getElementById('hfl-sem1-' + i)?.value ?? '',
            sem2: document.getElementById('hfl-sem2-' + i)?.value ?? ''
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
                closeModal('modal-nilai'); renderNilai(); toast(editingNilaiIdx >= 0 ? 'Nilai berhasil diperbarui!' : 'Nilai berhasil disimpan!');
            })
            .catch(() => {
                const entry = { id: existingId, siswa, kelas, tahunAjaran, bidangStudi, hafalanSurat, rekap };
                if (editingNilaiIdx >= 0) db.nilai[editingNilaiIdx] = entry; else db.nilai.unshift(entry);
                closeModal('modal-nilai'); renderNilai(); toast(editingNilaiIdx >= 0 ? 'Nilai diperbarui (mode lokal).' : 'Nilai disimpan (mode lokal).');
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
        if (!indexed.length) { tbody.innerHTML = `<tr class="empty-row"><td colspan="7">Belum ada data nilai.</td></tr>`; return; }
        tbody.innerHTML = indexed.map(({n, i, sid}, row) => {
            const avg1 = nilaiAvg(n.bidangStudi, 'sem1');
            const avg2 = nilaiAvg(n.bidangStudi, 'sem2');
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
                .then(r => { if (!r.ok) throw new Error(); db.nilai.splice(i, 1); renderNilai(); toast('Nilai dihapus.'); })
                .catch(() => { db.nilai.splice(i, 1); renderNilai(); toast('Nilai dihapus.'); });
        } else {
            db.nilai.splice(i, 1); renderNilai(); toast('Nilai dihapus.');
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
        // Nilai Akademik
        document.getElementById('detail-bidang-body').innerHTML = (n.bidangStudi ?? []).map((bs, idx) => {
            const v1 = (bs.sem1 !== null && bs.sem1 !== '' && bs.sem1 !== undefined);
            const v2 = (bs.sem2 !== null && bs.sem2 !== '' && bs.sem2 !== undefined);
            const [p1,c1] = v1 ? getPredikat(parseFloat(bs.sem1)) : ['-',''];
            const [p2,c2] = v2 ? getPredikat(parseFloat(bs.sem2)) : ['-',''];
            return `<tr><td class="sn">${idx+1}</td><td class="bs-name">${bs.nama}</td>
                <td style="text-align:center">${v1 ? `<span class="nilai-avg-badge badge ${c1}">${bs.sem1}</span>` : '-'}</td>
                <td style="text-align:center">${v2 ? `<span class="nilai-avg-badge badge ${c2}">${bs.sem2}</span>` : '-'}</td>
                <td style="font-size:12px;color:var(--muted)">${bs.saran || '—'}</td></tr>`;
        }).join('');
        const avg1 = nilaiAvg(n.bidangStudi, 'sem1'); const avg2 = nilaiAvg(n.bidangStudi, 'sem2');
        const [pa1,ca1] = avg1 !== null ? getPredikat(avg1) : ['-',''];
        const [pa2,ca2] = avg2 !== null ? getPredikat(avg2) : ['-',''];
        document.getElementById('detail-avg1').innerHTML = avg1 !== null ? `<span class="nilai-avg-badge badge ${ca1}">${avg1} (${pa1})</span>` : '-';
        document.getElementById('detail-avg2').innerHTML = avg2 !== null ? `<span class="nilai-avg-badge badge ${ca2}">${avg2} (${pa2})</span>` : '-';
        // Hafalan
        document.getElementById('detail-hafalan-body').innerHTML = (n.hafalanSurat ?? []).map((h, idx) => {
            const c1 = h.sem1==='Hafal'?'h-hafal':h.sem1==='Kurang Hafal'?'h-kurang':h.sem1==='Belum Hafal'?'h-belum':'';
            const c2 = h.sem2==='Hafal'?'h-hafal':h.sem2==='Kurang Hafal'?'h-kurang':h.sem2==='Belum Hafal'?'h-belum':'';
            return `<tr><td class="sn">${idx+1}</td><td class="bs-name">${h.nama}</td>
                <td><span class="hafalan-chip ${c1}">${h.sem1 || '—'}</span></td>
                <td><span class="hafalan-chip ${c2}">${h.sem2 || '—'}</span></td></tr>`;
        }).join('');
        document.getElementById('detail-hfl1').textContent = hafalanCount(n.hafalanSurat,'sem1') + '/' + HAFALAN_SURAT.length;
        document.getElementById('detail-hfl2').textContent = hafalanCount(n.hafalanSurat,'sem2') + '/' + HAFALAN_SURAT.length;
        // Rekap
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
        // reset tabs
        document.querySelectorAll('#modal-detail-nilai .modal-tab-btn').forEach((b,j) => b.classList.toggle('active', j===0));
        document.querySelectorAll('#modal-detail-nilai .tab-pane').forEach((p,j) => p.classList.toggle('active', j===0));
        openModal('modal-detail-nilai');
    }

    /* ══ ABSENSI ══ */
    function dateOnlyAbsensi(value) {
        if (!value) return '';
        const str = String(value);
        const iso = str.match(/^\d{4}-\d{2}-\d{2}/);
        if (iso) return iso[0];

        const dmy = str.match(/^(\d{2})[\/\-](\d{2})[\/\-](\d{4})$/);
        if (dmy) return `${dmy[3]}-${dmy[2]}-${dmy[1]}`;

        const d = new Date(str);
        return isNaN(d.getTime()) ? str : d.toISOString().split('T')[0];
    }

    function getHariFromDate(tgl) {
        const tanggal = dateOnlyAbsensi(tgl);
        if (!tanggal) return '-';
        return new Date(tanggal + 'T00:00:00').toLocaleDateString('id-ID', { weekday: 'long' });
    }

    function cariGuruAbsensi(kelas, tgl) {
        const hari = getHariFromDate(tgl);
        const jadwal = db.jadwal.find(j =>
            j.kelas === kelas &&
            String(j.hari || '').toLowerCase() === String(hari || '').toLowerCase()
        );

        return jadwal?.guru || '-';
    }

    function normalizeAbsensi(a) {
        const hadir = parseInt(a.hadir ?? a.present ?? a.jumlah_hadir ?? 0) || 0;
        const izin = parseInt(a.izin ?? a.permission ?? a.jumlah_izin ?? 0) || 0;
        const sakit = parseInt(a.sakit ?? a.sick ?? a.jumlah_sakit ?? 0) || 0;
        const alpa = parseInt(a.alpa ?? a.absent ?? a.jumlah_alpa ?? 0) || 0;
        const total = hadir + izin + sakit + alpa;
        const kelas = a.kelas ?? a.class_name ?? a.school_class?.name ?? a.kelas_nama ?? '';
        const tgl = dateOnlyAbsensi(a.tgl ?? a.date ?? a.attendance_date ?? a.created_at ?? '');
        const guru = a.guru ?? a.teacher_name ?? a.teacher?.name ?? cariGuruAbsensi(kelas, tgl);

        return {
            ...a,
            kelas,
            tgl,
            guru,
            hadir,
            izin,
            sakit,
            alpa,
            pct: parseInt(a.pct ?? a.persentase ?? (total > 0 ? Math.round((hadir / total) * 100) : 0)) || 0
        };
    }

    function LoadAbsensi() {
        db.absensi = asArray(db.absensi).map(normalizeAbsensi);
        filterAbsensiAdmin();
    }

    function filterAbsensiAdmin() {
        const kelas = document.getElementById('filter-kelas-absensi')?.value || '';
        const dari = document.getElementById('filter-absensi-dari')?.value || '';
        const sampai = document.getElementById('filter-absensi-sampai')?.value || '';

        if (dari && sampai && sampai < dari) {
            return toast('Tanggal sampai tidak boleh lebih kecil dari tanggal dari.', 'error');
        }

        let hasil = db.absensi || [];

        if (kelas) hasil = hasil.filter(a => a.kelas === kelas);
        if (dari) hasil = hasil.filter(a => dateOnlyAbsensi(a.tgl) >= dari);
        if (sampai) hasil = hasil.filter(a => dateOnlyAbsensi(a.tgl) <= sampai);

        renderAbsensi(hasil);
    }

    function resetFilterAbsensiAdmin() {
        document.getElementById('filter-kelas-absensi').value = '';
        document.getElementById('filter-absensi-dari').value = '';
        document.getElementById('filter-absensi-sampai').value = '';
        renderAbsensi(db.absensi);
    }

    function editAbsensi(i) {
        const a = db.absensi[i];
        if (!a) return toast('Data absensi tidak ditemukan.', 'error');

        editIndex.absensi = i;

        document.getElementById('absensi-kelas').value = a.kelas;
        document.getElementById('absensi-tgl').value = dateOnlyAbsensi(a.tgl);
        document.getElementById('absensi-hadir').value = a.hadir || 0;
        document.getElementById('absensi-izin').value = a.izin || 0;
        document.getElementById('absensi-sakit').value = a.sakit || 0;
        document.getElementById('absensi-alpa').value = a.alpa || 0;

        document.getElementById('modal-absensi-title').textContent = 'Edit Absensi Siswa';
        openModal('modal-absensi');
    }

    function saveAbsensi() {
        const i = editIndex.absensi;

        if (i < 0) {
            return toast('Admin hanya bisa edit absensi dari guru.', 'error');
        }

        const kelas = document.getElementById('absensi-kelas').value;
        const tgl = document.getElementById('absensi-tgl').value;

        if (!kelas || !tgl) {
            return toast('Kelas dan tanggal wajib diisi.', 'error');
        }

        const hadir = parseInt(document.getElementById('absensi-hadir').value) || 0;
        const izin = parseInt(document.getElementById('absensi-izin').value) || 0;
        const sakit = parseInt(document.getElementById('absensi-sakit').value) || 0;
        const alpa = parseInt(document.getElementById('absensi-alpa').value) || 0;

        const total = hadir + izin + sakit + alpa;
        const pct = total > 0 ? Math.round((hadir / total) * 100) : 0;
        const guru = cariGuruAbsensi(kelas, tgl);
        const current = db.absensi[i] || {};

        const payload = {
            tanggal: tgl,
            class_name: kelas,
            hadir,
            izin,
            sakit,
            alpa,
            pct,
            detail: current.detail || []
        };

        const applyLocal = (saved = null) => {
            db.absensi[i] = normalizeAbsensi({
                ...current,
                ...(saved || {}),
                kelas,
                class_name: kelas,
                tgl,
                tanggal: tgl,
                guru,
                hadir,
                izin,
                sakit,
                alpa,
                pct
            });

            editIndex.absensi = -1;
            closeModal('modal-absensi');
            filterAbsensiAdmin();
            toast('Absensi berhasil diperbarui admin!');
        };

        if (!current.id) {
            applyLocal();
            return;
        }

        fetch(`/attendances/${current.id}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CSRF(),
                'Accept': 'application/json'
            },
            body: JSON.stringify(payload)
        })
            .then(async r => {
                const text = await r.text();
                if (!r.ok) throw new Error(text || 'Gagal update absensi');
                return text ? JSON.parse(text) : null;
            })
            .then(saved => applyLocal(saved))
            .catch(e => {
                console.error(e);
                toast('Gagal menyimpan ke server, perubahan disimpan sementara di tampilan.', 'error');
                applyLocal();
            });
    }

    function renderAbsensi(list = db.absensi) {
        list = asArray(list);
        const tbody = document.getElementById('tbody-absensi');

        if (!list.length) {
            tbody.innerHTML = `<tr class="empty-row"><td colspan="9">Belum ada data absensi dari guru.</td></tr>`;
            return;
        }

        tbody.innerHTML = list.map((raw, i) => {
            const a = normalizeAbsensi(raw);
            const realIndex = db.absensi.indexOf(raw);
            const editIndexReal = realIndex >= 0 ? realIndex : i;

            return `
        <tr style="animation:fadeUp .3s ${i * .04}s both">
            <td>${dateOnlyAbsensi(a.tgl) || '-'}</td>
            <td><strong>${a.kelas || '-'}</strong></td>
            <td>${a.guru || '-'}</td>
            <td style="color:var(--leaf);font-weight:700">${a.hadir}</td>
            <td>${a.izin}</td>
            <td>${a.sakit}</td>
            <td style="color:var(--red)">${a.alpa}</td>
            <td><strong>${a.pct}%</strong></td>
            <td>
                <button class="act-btn act-edit" onclick="editAbsensi(${editIndexReal})"><svg viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>Edit</button>
            </td>
        </tr>
    `;
        }).join('');
    }

    /* ══ JADWAL ══ */
    function loadJadwal() {
        fetch('/schedules', { headers: { 'Accept': 'application/json' } })
            .then(r => r.json())
            .then(data => {
                db.jadwal = asArray(data).map(j => ({ id: j.id, hari: j.hari, mulai: j.jam_mulai, selesai: j.jam_selesai, mapel: j.mapel, kelas: j.kelas, guru: j.guru || '-', ruang: j.ruang || '-' }));
                renderJadwal(); renderDashboardJadwal();
            })
            .catch(e => console.error('Gagal memuat jadwal:', e));
    }
    function saveJadwal() {
        const kelas = document.getElementById('jadwal-kelas').value;
        const hari = document.getElementById('jadwal-hari').value;
        const mapel = document.getElementById('jadwal-mapel').value;
        const mulai = document.getElementById('jadwal-mulai').value;
        const selesai = document.getElementById('jadwal-selesai').value;
        if (!kelas || !hari || !mapel) return toast('Kelas, hari, dan mapel wajib diisi.', 'error');
        if (!mulai || !selesai) return toast('Jam mulai dan selesai wajib diisi.', 'error');
        const guru = document.getElementById('jadwal-guru').value;
        fetch('/schedules', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF(), 'Accept': 'application/json' }, body: JSON.stringify({ kelas, hari, jam_mulai: mulai, jam_selesai: selesai, mapel, guru }) })
            .then(async r => { const t = await r.text(); if (!r.ok) { toast('Gagal simpan jadwal.', 'error'); throw new Error(t) } return JSON.parse(t) })
            .then(() => { closeModal('modal-jadwal'); loadJadwal(); toast('Jadwal ditambahkan!') })
            .catch(e => console.error(e));
    }

    /* flatpickr time picker — init saat modal jadwal dibuka */
    (function initJadwalTimePicker() {
        const cfg = { enableTime: true, noCalendar: true, time_24hr: true, dateFormat: 'H:i', minuteIncrement: 5, disableMobile: false };
        flatpickr('#jadwal-mulai', cfg);
        flatpickr('#jadwal-selesai', cfg);
    })();
    const hariOrder = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    function renderJadwal(list = db.jadwal) {
        list = asArray(list);
        const tbody = document.getElementById('tbody-jadwal');
        if (!list.length) { tbody.innerHTML = `<tr class="empty-row"><td colspan="7">Belum ada data jadwal.</td></tr>`; return }
        const sorted = [...list].sort((a, b) => hariOrder.indexOf(a.hari) - hariOrder.indexOf(b.hari));
        tbody.innerHTML = sorted.map((j, i) => `<tr style="animation:fadeUp .3s ${i * .04}s both"><td><span class="badge-hari">${j.hari}</span></td><td>${j.mulai || '-'}</td><td>${j.selesai || '-'}</td><td><strong>${j.mapel}</strong></td><td>${j.kelas}</td><td>${j.guru || '-'}</td><td><button class="act-btn act-del" onclick="delJadwal(${i})"><svg viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg></button></td></tr>`).join('');
    }
    async function delJadwal(i) {
        if (!(await confirmDialog({ title: 'Hapus Jadwal?', message: 'Jadwal pelajaran ini akan dihapus permanen.' }))) return;
        const item = db.jadwal[i];
        if (!item?.id) { db.jadwal.splice(i, 1); renderJadwal(); renderDashboardJadwal(); return; }
        fetch(`/schedules/${item.id}`, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': CSRF(), 'Accept': 'application/json' } })
            .then(r => { if (!r.ok) throw new Error(); loadJadwal(); toast('Jadwal dihapus.') })
            .catch(() => toast('Gagal menghapus jadwal.', 'error'));
    }

    /* ══ PENGUMUMAN ══ */
    function savePengumuman() {
        const judul = document.getElementById('ann-judul').value.trim();
        const isi = document.getElementById('ann-isi').value.trim();

        if (!judul || !isi) {
            return toast('Judul dan isi wajib diisi.', 'error');
        }

        const data = {
            judul,
            isi,
            tgl: document.getElementById('ann-tgl').value,
            target: document.getElementById('ann-target').value
        };

        const isEdit = editIndex.pengumuman >= 0;
        const id = isEdit ? db.pengumuman[editIndex.pengumuman].id : null;

        fetch(isEdit ? `/announcements/${id}` : '/announcements', {
            method: isEdit ? 'PUT' : 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CSRF(),
                'Accept': 'application/json'
            },
            body: JSON.stringify(data)
        })
            .then(async r => {
                const t = await r.text();

                if (!r.ok) {
                    toast('Gagal menyimpan pengumuman.', 'error');
                    throw new Error(t);
                }

                return JSON.parse(t);
            })
            .then(saved => {
                if (isEdit) {
                    db.pengumuman[editIndex.pengumuman] = saved;
                    editIndex.pengumuman = -1;
                } else {
                    db.pengumuman.unshift(saved);
                }

                closeModal('modal-pengumuman');
                clearForm('pengumuman');
                renderPengumuman();
                updateCounters();
                toast('Pengumuman berhasil disimpan!');
            })
            .catch(e => console.error(e));
    }
    function renderPengumuman(list = db.pengumuman) {
        list = asArray(list);
        const empty = document.getElementById('ann-empty');
        const annList = document.getElementById('ann-list');
        if (!list.length) { empty.style.display = 'flex'; annList.innerHTML = ''; return }
        empty.style.display = 'none';
        annList.innerHTML = list.map((a, i) => `<div class="ann-card" style="animation:fadeUp .35s ${i * .06}s both"><div class="ann-card-head"><h4>${a.judul}</h4><span class="ann-date">${a.tgl ? new Date(a.tgl).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }) : '-'}</span></div><div class="ann-body">${a.isi}</div><div class="ann-actions"><button class="act-btn act-edit" onclick="editPengumuman(${i})"><svg viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>Edit</button><button class="act-btn act-del" onclick="delPengumuman(${i})"><svg viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>Hapus</button><span class="badge badge-aktif" style="margin-left:auto"><svg viewBox="0 0 24 24"><path d="M3 11l18-5v12L3 14v-3z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/></svg>${a.target}</span></div></div>`).join('');
    }
    function editPengumuman(i) {
        const a = db.pengumuman[i]; editIndex.pengumuman = i;
        document.getElementById('ann-judul').value = a.judul;
        document.getElementById('ann-isi').value = a.isi;
        document.getElementById('ann-tgl').value = a.tgl;
        document.getElementById('ann-target').value = a.target;
        document.getElementById('modal-pengumuman-title').textContent = 'Edit Pengumuman';
        openModal('modal-pengumuman');
    }
    async function delPengumuman(i) {
        if (!(await confirmDialog({ title: 'Hapus Pengumuman?', message: 'Pengumuman ini akan dihapus permanen.' }))) return;

        const id = db.pengumuman[i].id;

        fetch(`/announcements/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': CSRF(),
                'Accept': 'application/json'
            }
        })
            .then(r => {
                if (!r.ok) throw new Error('Gagal hapus pengumuman');
                db.pengumuman.splice(i, 1);
                renderPengumuman();
                updateCounters();
                toast('Pengumuman berhasil dihapus!');
            })
            .catch(e => {
                console.error(e);
                toast('Gagal menghapus pengumuman.', 'error');
            });
    }

    /* ══ DASHBOARD RENDER ══ */
    function renderDashboard() {
        const dse = document.getElementById('dash-siswa-empty');
        const dst = document.getElementById('dash-siswa-table');
        const dsb = document.getElementById('dash-siswa-body');
        const recent = db.siswa.slice(-5).reverse();
        if (!recent.length) { dse.style.display = 'flex'; dst.style.display = 'none' }
        else {
            dse.style.display = 'none'; dst.style.display = 'table';
            dsb.innerHTML = recent.map((s, i) => `<tr style="animation:fadeUp .3s ${i * .06}s both"><td><strong>${s.name}</strong></td><td>${s.class_name || '-'}</td><td><span class="badge ${s.status === 'Aktif' ? 'badge-aktif' : 'badge-nonaktif'}">${s.status}</span></td></tr>`).join('');
        }
    }

    /* ══ SEARCH ══ */
    function safeText(v) {
        return String(v ?? '').replace(/[&<>'"]/g, m => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#39;', '"': '&quot;' }[m]));
    }

    function hl(text, q) {
        const raw = safeText(text);
        const key = safeText(q);

        if (!key) return raw;

        const escaped = key.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');

        return raw.replace(
            new RegExp(`(${escaped})`, 'ig'),
            '<mark class="hl">$1</mark>'
        );
    }

    function closeAdminSearch() {
        const dd = document.getElementById('admin-search-dd');
        if (dd) {
            dd.classList.remove('open');
            dd.innerHTML = '';
        }
    }

    function runAdminSearch(q) {
        const dd = document.getElementById('admin-search-dd');
        if (!dd) return;
        if (!q || q.length < 1) {
            closeAdminSearch();
            return;
        }

        const ql = q.toLowerCase();
        const sections = [];
        const ICO = {
            siswa:  '<svg viewBox="0 0 24 24"><path d="M22 10 12 5 2 10l10 5z"/><path d="M6 12v5c3 2.5 9 2.5 12 0v-5"/></svg>',
            guru:   '<svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>',
            kelas:  '<svg viewBox="0 0 24 24"><path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/></svg>',
            mapel:  '<svg viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>',
            raport: '<svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>',
            absensi:'<svg viewBox="0 0 24 24"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>',
            jadwal: '<svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>',
            ann:    '<svg viewBox="0 0 24 24"><path d="M22 17H2a3 3 0 0 0 3-3V9a7 7 0 0 1 14 0v5a3 3 0 0 0 3 3zm-8.27 4a2 2 0 0 1-3.46 0"/></svg>'
        };
        const siswaData = asArray(db.siswa);
        const guruData = asArray(db.guru);
        const kelasData = asArray(db.kelas);
        const mapelData = asArray(db.mapel);
        const nilaiData = asArray(db.nilai).map(n => typeof normalizeNilai === 'function' ? normalizeNilai(n) : n);
        const absensiData = asArray(db.absensi).map(a => typeof normalizeAbsensi === 'function' ? normalizeAbsensi(a) : a);
        const annData = asArray(db.pengumuman);
        const jadwalData = asArray(db.jadwal);

        const siswaHits = siswaData.filter(s =>
            String(s.name || '').toLowerCase().includes(ql) ||
            String(s.class_name || '').toLowerCase().includes(ql) ||
            String(s.email || '').toLowerCase().includes(ql)
        ).slice(0, 5);
        if (siswaHits.length) sections.push({ label: 'Siswa', items: siswaHits.map(s => ({ ico: ICO.siswa, icoClass: 'green', main: s.name || '-', sub: `${s.class_name || '-'} · ${s.email || '-'}`, tag: s.status || 'Siswa', action: () => { go('siswa'); closeAdminSearch(); } })) });

        const guruHits = guruData.filter(g =>
            String(g.name || '').toLowerCase().includes(ql) ||
            String(g.mapel || '').toLowerCase().includes(ql) ||
            String(g.email || '').toLowerCase().includes(ql)
        ).slice(0, 5);
        if (guruHits.length) sections.push({ label: 'Guru', items: guruHits.map(g => ({ ico: ICO.guru, icoClass: 'blue', main: g.name || '-', sub: `${g.mapel || '-'} · ${g.email || '-'}`, tag: g.status || 'Guru', action: () => { go('guru'); closeAdminSearch(); } })) });

        const kelasHits = kelasData.filter(k => String(k.name || '').toLowerCase().includes(ql) || String(k.wali_kelas || '').toLowerCase().includes(ql)).slice(0, 4);
        if (kelasHits.length) sections.push({ label: 'Kelas', items: kelasHits.map(k => ({ ico: ICO.kelas, icoClass: 'blue', main: k.name || '-', sub: `Wali kelas: ${k.wali_kelas || '-'}`, tag: 'Kelas', action: () => { go('kelas'); closeAdminSearch(); } })) });

        const mapelHits = mapelData.filter(m => String(m.name || '').toLowerCase().includes(ql) || String(m.kode || '').toLowerCase().includes(ql)).slice(0, 4);
        if (mapelHits.length) sections.push({ label: 'Mata Pelajaran', items: mapelHits.map(m => ({ ico: ICO.mapel, icoClass: 'gold', main: m.name || '-', sub: m.kode || '-', tag: m.kelompok || 'Mapel', action: () => { go('mapel'); closeAdminSearch(); } })) });

        const nilaiHits = nilaiData.filter(n => String(n.siswa || '').toLowerCase().includes(ql) || String(n.kelas || '').toLowerCase().includes(ql) || String(n.tahunAjaran || '').toLowerCase().includes(ql)).slice(0, 4);
        if (nilaiHits.length) sections.push({ label: 'Nilai', items: nilaiHits.map(n => { const avg1 = nilaiAvg(n.bidangStudi ?? [], 'sem1'); return { ico: ICO.raport, icoClass: 'green', main: n.siswa || '-', sub: `${n.kelas || '-'} · ${n.tahunAjaran || '-'}${avg1 !== null ? ' · Avg: ' + avg1 : ''}`, tag: 'Nilai', action: () => { go('nilai'); closeAdminSearch(); } }; }) });

        const absensiHits = absensiData.filter(a => String(a.kelas || '').toLowerCase().includes(ql) || String(a.guru || '').toLowerCase().includes(ql) || String(a.tgl || '').toLowerCase().includes(ql)).slice(0, 4);
        if (absensiHits.length) sections.push({ label: 'Absensi', items: absensiHits.map(a => ({ ico: ICO.absensi, icoClass: 'green', main: a.kelas || '-', sub: `${a.tgl || '-'} · Hadir ${a.hadir || 0} · Alpa ${a.alpa || 0}`, tag: `${a.pct || 0}%`, action: () => { go('absensi'); closeAdminSearch(); } })) });

        const jadwalHits = jadwalData.filter(j => String(j.kelas || '').toLowerCase().includes(ql) || String(j.mapel || '').toLowerCase().includes(ql) || String(j.guru || '').toLowerCase().includes(ql) || String(j.hari || '').toLowerCase().includes(ql)).slice(0, 4);
        if (jadwalHits.length) sections.push({ label: 'Jadwal', items: jadwalHits.map(j => ({ ico: ICO.jadwal, icoClass: 'gold', main: `${j.mapel || '-'} — ${j.kelas || '-'}`, sub: `${j.hari || '-'} · ${j.mulai || '-'}-${j.selesai || '-'} · ${j.guru || '-'}`, tag: j.hari || 'Jadwal', action: () => { go('jadwal'); closeAdminSearch(); } })) });

        const annHits = annData.filter(a => String(a.judul || '').toLowerCase().includes(ql) || String(a.isi || '').toLowerCase().includes(ql)).slice(0, 3);
        if (annHits.length) sections.push({ label: 'Pengumuman', items: annHits.map(a => ({ ico: ICO.ann, icoClass: 'red', main: a.judul || '-', sub: (a.isi || '').substring(0, 70), tag: a.target || 'Info', action: () => { go('pengumuman'); closeAdminSearch(); } })) });

        if (!sections.length) {
            dd.innerHTML = `<div class="sd-empty">Tidak ada hasil untuk "<strong>${safeText(q)}</strong>"</div>`;
            dd.classList.add('open');
            return;
        }

        const flat = [];
        dd.innerHTML = sections.map(sec => {
            const items = sec.items.map(item => {
                const idx = flat.push(item) - 1;
                return `<button class="sd-item" type="button" data-idx="${idx}">
                    <span class="sd-ico ${item.icoClass}">${item.ico}</span>
                    <span class="sd-text"><span class="sd-main">${hl(item.main, q)}</span><span class="sd-sub">${hl(item.sub, q)}</span></span>
                    <span class="sd-tag">${safeText(item.tag)}</span>
                </button>`;
            }).join('');
            return `<div class="sd-section-label">${sec.label}</div>${items}`;
        }).join('');

        dd.querySelectorAll('.sd-item').forEach(btn => btn.addEventListener('click', () => {
            const item = flat[parseInt(btn.dataset.idx, 10)];
            if (item) item.action();
        }));
        dd.classList.add('open');
    }

    const adminTopSearch = document.querySelector('.topbar-search input');
    adminTopSearch?.addEventListener('input', e => runAdminSearch(e.target.value.trim()));
    adminTopSearch?.addEventListener('focus', e => { if (e.target.value.trim()) runAdminSearch(e.target.value.trim()); });
    document.addEventListener('click', e => { if (!e.target.closest('.topbar-search')) closeAdminSearch(); });

    document.getElementById('search-siswa')?.addEventListener('input', e => renderSiswa(asArray(db.siswa).filter(s => String(s.name || '').toLowerCase().includes(e.target.value.toLowerCase()))));
    document.getElementById('search-guru')?.addEventListener('input', e => renderGuru(asArray(db.guru).filter(g => String(g.name || '').toLowerCase().includes(e.target.value.toLowerCase()))));
    document.getElementById('search-pengumuman')?.addEventListener('input', e => renderPengumuman(asArray(db.pengumuman).filter(a => String(a.judul || '').toLowerCase().includes(e.target.value.toLowerCase()))));
    document.getElementById('search-kelas')?.addEventListener('input', e => renderKelas(asArray(db.kelas).filter(k => String(k.name || '').toLowerCase().includes(e.target.value.toLowerCase()))));
    document.getElementById('search-mapel')?.addEventListener('input', e => { const q = e.target.value.toLowerCase(); renderMapel(asArray(db.mapel).filter(m => String(m.name || '').toLowerCase().includes(q) || String(m.kode || '').toLowerCase().includes(q))) });

    /* ══ CLEAR FORMS ══ */
    function clearForm(type) {
        const fields = { siswa: ['siswa-name', 'siswa-nomor_induk', 'siswa-phone', 'siswa-address', 'siswa-email', 'siswa-username', 'siswa-password'], guru: ['guru-name', 'guru-nomor_induk', 'guru-phone', 'guru-address', 'guru-email', 'guru-username', 'guru-password'], kelas: ['kelas-preview'], mapel: ['mapel-kode', 'mapel-name'], pengumuman: ['ann-judul', 'ann-isi'] };
        (fields[type] || []).forEach(id => { const el = document.getElementById(id); if (el) el.value = '' });
        const selects = { siswa: ['siswa-gender', 'siswa-class', 'siswa-status'], guru: ['guru-gender', 'guru-mapel', 'guru-status'], kelas: ['kelas-session', 'kelas-rombel', 'kelas-wali'], mapel: ['mapel-kelompok'], pengumuman: ['ann-target'] };
        (selects[type] || []).forEach(id => { const el = document.getElementById(id); if (el) el.selectedIndex = 0 });
        if (type === 'siswa') document.getElementById('modal-siswa-title').textContent = 'Tambah Data Siswa';
        if (type === 'guru') document.getElementById('modal-guru-title').textContent = 'Tambah Data Guru';
        if (type === 'pengumuman') document.getElementById('modal-pengumuman-title').textContent = 'Buat Pengumuman';
    }

    /* ══ INIT ══ */
    setTimeout(() => observeReveals(), 200);
    document.querySelectorAll('.nav-item,.nav-label').forEach((el, i) => {
        el.style.opacity = '0'; el.style.transform = 'translateX(-10px)';
        setTimeout(() => { el.style.transition = 'all .4s cubic-bezier(.22,1,.36,1)'; el.style.opacity = '1'; el.style.transform = 'translateX(0)' }, 300 + i * 45);
    });
    loadSiswa();
    loadGuru();
    loadKelas();
    LoadAbsensi();
    renderCharts();
    loadMapel();
    loadJadwal();
    renderPengumuman();
    renderNilai();
</script>
