<script>
    /* ══ STATE ══ */
    const db = {
        nilai:      @json($grades ?? []),
        absensi:    @json($attendances ?? []),
        pengumuman: @json($announcements ?? []),
    };
    const siswaInfo = {
        name:   '{{ addslashes(auth()->user()->name) }}',
        kelas:  '{{ addslashes($student?->class_name ?? '') }}',
        gender: '{{ addslashes($student?->gender ?? '') }}',
        status: '{{ addslashes($student?->status ?? 'Aktif') }}',
    };

    /* ══ HELPERS ══ */
    const CSRF = () => document.querySelector('meta[name="csrf-token"]').content;

    function asArray(data) {
        if (Array.isArray(data)) return data;
        if (Array.isArray(data?.data)) return data.data;
        if (Array.isArray(data?.items)) return data.items;
        if (Array.isArray(data?.results)) return data.results;
        if (Array.isArray(data?.announcements)) return data.announcements;
        if (Array.isArray(data?.grades)) return data.grades;
        if (Array.isArray(data?.attendances)) return data.attendances;
        return [];
    }

    function onlyDate(value) {
        if (!value) return '';
        return String(value).slice(0, 10);
    }

    function numOf(value, fallback = 0) {
        return Number(value ?? fallback) || fallback;
    }

    function getPredikat(n) {
        if (n >= 9)   return ['A', 'predikat-a'];
        if (n >= 7.5) return ['B', 'predikat-b'];
        if (n >= 6)   return ['C', 'predikat-c'];
        return ['D', 'predikat-d'];
    }

    /* ══ NILAI CONSTANTS ══ */
    const HAFALAN_SURAT = [
        'Al Fatihah','An Nas','Al Falaq','Al Ikhlas','Al Lahab','Al Nasr',
        'Al Kausar','Al Kafirun','Al Maun','Al Quroisy','Al Fiil','Al Ashr',
        'Al Humazah','Al Takasur','Al Qoriah','Al Adiyat','Al Zalzalah',
        'Al Bayyinah','Al Qodr','Al Alaq','Al Tiin','Al Insyirah','Ad-Dhuha',
        'Al Lail','Asy-Syams','Al Balad','Al Fajr','Al Ghasyiyah','Al A\'la','At-Thariq'
    ];

    function normalizeNilai(n) {
        if (n.bidangStudi) return n;
        return {
            id:          n.id,
            siswa:       n.student_name ?? n.siswa ?? '',
            kelas:       n.class_name ?? n.kelas ?? '',
            tahunAjaran: n.tahun_ajaran ?? n.tahunAjaran ?? '',
            bidangStudi: n.bidang_studi ?? [],
            hafalanSurat: n.hafalan_surat ?? [],
            rekap:       n.rekap ?? {}
        };
    }

    function nilaiAvg(bidang, sem) {
        const vals = (bidang ?? []).map(b => parseFloat(b[sem])).filter(v => !isNaN(v));
        return vals.length ? Math.round(vals.reduce((a, b) => a + b, 0) / vals.length * 100) / 100 : null;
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

    function hafalanCount(hafalan, sem) {
        return (hafalan ?? []).filter(h => h[sem] === 'Hafal').length;
    }

    /* ══ THEME ══ */
    const htmlEl = document.documentElement;

    function applyTheme(t) {
        htmlEl.setAttribute('data-theme', t);
        localStorage.setItem('theme', t);
    }

    function toggleTheme() {
        const current = htmlEl.getAttribute('data-theme');
        const next = current === 'dark' ? 'light' : 'dark';
        applyTheme(next);
        toast(next === 'dark' ? 'Mode gelap aktif' : 'Mode terang aktif', 'success');
    }

    (function initTheme() {
        const saved = localStorage.getItem('theme');
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        applyTheme(saved || (prefersDark ? 'dark' : 'light'));
    })();

    document.getElementById('themeToggle')?.addEventListener('click', toggleTheme);

    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', e => {
        if (!localStorage.getItem('theme')) applyTheme(e.matches ? 'dark' : 'light');
    });

    /* ══ TOAST ══ */
    function toast(msg, type = 'success') {
        const el = document.createElement('div');
        el.className = 'toast ' + type;
        const icon = type === 'success'
            ? '<svg viewBox="0 0 24 24"><path d="M20 6L9 17l-5-5"/></svg>'
            : '<svg viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>';
        el.innerHTML = icon + '<span></span>';
        el.querySelector('span').textContent = msg;
        document.getElementById('toast-container').appendChild(el);
        setTimeout(() => {
            el.style.transition = 'opacity .3s ease, transform .3s ease';
            requestAnimationFrame(() => {
                el.style.opacity = '0';
                el.style.transform = 'translateX(20px)';
            });
            setTimeout(() => el.remove(), 350);
        }, 3000);
    }

    /* ══ PROGRESS BAR ══ */
    function startProgress() {
        const bar = document.getElementById('progress-bar');
        bar.style.opacity = '1';
        bar.style.width = '0';
        let w = 0;
        const iv = setInterval(() => {
            w += Math.random() * 15;
            if (w > 85) clearInterval(iv);
            bar.style.width = Math.min(w, 85) + '%';
        }, 120);
        return () => {
            clearInterval(iv);
            bar.style.width = '100%';
            setTimeout(() => { bar.style.opacity = '0'; bar.style.width = '0'; }, 400);
        };
    }

    /* ══ MODAL ══ */
    function openModal(id) {
        const el = document.getElementById(id);
        el.classList.add('open');
        const m = el.querySelector('.modal');
        if (m) { m.style.animation = 'none'; requestAnimationFrame(() => { m.style.animation = 'slideUp .28s cubic-bezier(.22,1,.36,1)'; }); }
    }

    function closeModal(id) {
        document.getElementById(id).classList.remove('open');
    }

    document.querySelectorAll('.modal-overlay').forEach(o => {
        o.addEventListener('click', e => { if (e.target === o) o.classList.remove('open'); });
    });

    /* ══ NAVIGATION ══ */
    const pageTitles = {
        dashboard:  ['Dashboard',   'Selamat datang di portal siswa'],
        nilai:      ['Nilai Saya',  'Lihat nilai akademik'],
        absensi:    ['Absensi',     'Rekap kehadiran kelas'],
        pengumuman: ['Pengumuman',  'Informasi dari sekolah'],
    };

    function go(target) {
        const done = startProgress();
        document.querySelectorAll('.nav-item').forEach(i => i.classList.toggle('active', i.dataset.target === target));
        document.querySelectorAll('.section').forEach(s => s.classList.toggle('active', s.id === target));
        document.querySelectorAll('.mob-nav-item').forEach(b => b.classList.toggle('active', b.dataset.target === target));
        const tEl = document.getElementById('pageTitle');
        const sEl = document.getElementById('pageSub');
        tEl.style.opacity = '0'; sEl.style.opacity = '0';
        setTimeout(() => {
            tEl.textContent = pageTitles[target]?.[0] ?? target;
            sEl.textContent = pageTitles[target]?.[1] ?? '';
            tEl.style.transition = 'all .3s'; sEl.style.transition = 'all .3s';
            tEl.style.opacity = '1'; sEl.style.opacity = '1';
        }, 180);
        window.scrollTo({ top: 0, behavior: 'smooth' });
        document.getElementById('sidebar')?.classList.remove('open');
        document.getElementById('overlay')?.classList.remove('show');
        setTimeout(() => done(), 300);
    }

    function setMobNav(el) {
        document.querySelectorAll('.mob-nav-item').forEach(b => b.classList.remove('active'));
        if (el) el.classList.add('active');
    }

    /* ══ SIDEBAR MOBILE ══ */
    function openSidebarMobile() {
        document.getElementById('sidebar')?.classList.add('open');
        document.getElementById('overlay')?.classList.add('show');
    }

    function closeSidebarMobile() {
        document.getElementById('sidebar')?.classList.remove('open');
        document.getElementById('overlay')?.classList.remove('show');
    }

    /* ══ PROFILE DROPDOWN ══ */
    function toggleProfileDropdown() {
        const dd = document.getElementById('profileDropdown');
        const trigger = document.getElementById('profileTrigger');
        if (!dd || !trigger) return;
        const isOpen = dd.classList.contains('open');
        dd.classList.toggle('open', !isOpen);
        trigger.classList.toggle('open', !isOpen);
    }

    function closeProfileDropdown() {
        document.getElementById('profileDropdown')?.classList.remove('open');
        document.getElementById('profileTrigger')?.classList.remove('open');
    }

    document.addEventListener('click', function (e) {
        const wrapper = document.getElementById('profileWrapper');
        if (wrapper && !wrapper.contains(e.target)) closeProfileDropdown();
    });

    /* ══ PROFILE MODAL ══ */
    function openProfileModal() {
        closeProfileDropdown();
        openModal('modal-profil');
    }

    const PW_EYE = '<svg viewBox="0 0 24 24"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/><circle cx="12" cy="12" r="3"/></svg>';
    const PW_EYE_OFF = '<svg viewBox="0 0 24 24"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';
    function togglePw(inputId, btn) {
        const el = document.getElementById(inputId);
        el.type = el.type === 'password' ? 'text' : 'password';
        btn.innerHTML = el.type === 'password' ? PW_EYE : PW_EYE_OFF;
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
        fetch('/user/profile', {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF(), 'Accept': 'application/json' },
            body: JSON.stringify(payload)
        })
        .then(async r => {
            const t = await r.text();
            if (!r.ok) { toast(JSON.parse(t)?.message || 'Gagal menyimpan profil.', 'error'); throw new Error(t); }
            return JSON.parse(t);
        })
        .then(res => {
            const u = res.user ?? res;
            const newName  = u.name ?? name;
            const newEmail = u.email ?? email;
            const initial  = newName.charAt(0).toUpperCase();
            document.getElementById('topbar-avatar').textContent  = initial;
            document.getElementById('dd-avatar').textContent      = initial;
            document.getElementById('topbar-nama').textContent    = newName;
            document.getElementById('dd-name').textContent        = newName;
            document.getElementById('dd-email').textContent       = newEmail;
            document.getElementById('profil-av-letter').textContent = initial;
            document.getElementById('profil-display-name').textContent = newName;
            document.getElementById('profil-display-email').textContent = newEmail + ' · Siswa';
            document.getElementById('profil-pw-lama').value = '';
            document.getElementById('profil-pw-baru').value = '';
            closeModal('modal-profil');
            toast('Profil berhasil diperbarui!');
        })
        .catch(e => console.error(e));
    }

    /* ══ LOGOUT ══ */
    function logout() {
        fetch('/logout', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': CSRF(), 'Accept': 'application/json' }
        })
        .then(() => window.location.href = '/login')
        .catch(() => window.location.href = '/login');
    }

    /* ══ NORMALIZE DB DATA ══ */
    function normalizeAbsensi(a) {
        return {
            id:    a.id,
            tgl:   onlyDate(a.tanggal ?? a.tgl ?? a.date ?? ''),
            kelas: a.class_name ?? a.kelas ?? '',
            hadir: numOf(a.hadir),
            izin:  numOf(a.izin),
            sakit: numOf(a.sakit),
            alpa:  numOf(a.alpa),
            pct:   numOf(a.pct ?? a.percentage),
        };
    }

    function normalizePengumuman(a) {
        return {
            id:      a.id,
            judul:   a.judul ?? a.title ?? '',
            isi:     a.isi ?? a.body ?? a.content ?? '',
            target:  a.target ?? a.audience ?? 'Semua',
            tanggal: onlyDate(a.tanggal ?? a.tgl ?? a.date ?? a.created_at ?? ''),
        };
    }

    /* ══ RENDER DASHBOARD ══ */
    function renderDashboard() {
        const nilaiList    = asArray(db.nilai).map(normalizeNilai);
        const annList      = asArray(db.pengumuman).map(normalizePengumuman);
        const filteredAnn  = annList.filter(a => a.target === 'Semua' || a.target === 'Siswa');

        /* stats */
        let allSem1 = [], allSem2 = [];
        nilaiList.forEach(n => {
            (n.bidangStudi ?? []).forEach(b => {
                const v1 = parseFloat(b.sem1); const v2 = parseFloat(b.sem2);
                if (!isNaN(v1)) allSem1.push(v1);
                if (!isNaN(v2)) allSem2.push(v2);
            });
        });

        const avg1El = document.getElementById('stat-avg1');
        const avg2El = document.getElementById('stat-avg2');
        const annEl  = document.getElementById('stat-pengumuman');

        if (avg1El) {
            avg1El.closest('.stat-box')?.classList.remove('loading');
            if (allSem1.length) animateCount(avg1El, allSem1.reduce((a, b) => a + b, 0) / allSem1.length, 1100, 2);
            else avg1El.textContent = '-';
        }
        if (avg2El) {
            avg2El.closest('.stat-box')?.classList.remove('loading');
            if (allSem2.length) animateCount(avg2El, allSem2.reduce((a, b) => a + b, 0) / allSem2.length, 1100, 2);
            else avg2El.textContent = '-';
        }
        if (annEl) {
            animateCount(annEl, filteredAnn.length);
        }

        /* recent nilai */
        const dashNilai = document.getElementById('dash-nilai-list');
        if (dashNilai) {
            if (!nilaiList.length) {
                dashNilai.innerHTML = '<div style="text-align:center;color:var(--muted);padding:1.5rem;font-size:13px">Belum ada data nilai.</div>';
            } else {
                const recent = nilaiList.slice(-3).reverse();
                dashNilai.innerHTML = recent.map((n, i) => {
                    const avg1 = nilaiAvg(n.bidangStudi, 'sem1');
                    const avg2 = nilaiAvg(n.bidangStudi, 'sem2');
                    const [p1, c1] = avg1 !== null ? getPredikat(avg1) : ['-', ''];
                    const [p2, c2] = avg2 !== null ? getPredikat(avg2) : ['-', ''];
                    return `<div style="padding:9px 0;border-bottom:1px solid var(--border);animation:fadeUp .3s ${i * .07}s both;display:flex;flex-direction:column;gap:4px">
                        <div style="display:flex;justify-content:space-between;align-items:center">
                            <div style="font-size:13px;font-weight:700;color:var(--ink)">${n.tahunAjaran || '-'}</div>
                            <div style="font-size:11px;color:var(--muted)">${n.kelas || '-'}</div>
                        </div>
                        <div style="display:flex;gap:6px;flex-wrap:wrap">
                            ${avg1 !== null ? `<span class="badge nilai-avg-badge ${c1}">Sem I: ${avg1} (${p1})</span>` : ''}
                            ${avg2 !== null ? `<span class="badge nilai-avg-badge ${c2}">Sem II: ${avg2} (${p2})</span>` : ''}
                        </div>
                    </div>`;
                }).join('');
            }
        }

        /* recent pengumuman */
        const dashAnn = document.getElementById('dash-ann-list');
        if (dashAnn) {
            const recentAnn = filteredAnn.slice(-3).reverse();
            if (!recentAnn.length) {
                dashAnn.innerHTML = '<div style="text-align:center;color:var(--muted);padding:1.5rem;font-size:13px">Belum ada pengumuman.</div>';
            } else {
                dashAnn.innerHTML = recentAnn.map((a, i) => `
                    <div style="padding:9px 0;border-bottom:1px solid var(--border);animation:fadeUp .3s ${i * .07}s both">
                        <div style="font-size:13px;font-weight:700;color:var(--ink);margin-bottom:3px">${a.judul || '-'}</div>
                        <div style="font-size:12px;color:var(--muted);line-height:1.5">${String(a.isi || '').substring(0, 80)}${(a.isi || '').length > 80 ? '…' : ''}</div>
                        <div style="font-size:11px;color:var(--muted);margin-top:4px">${a.tanggal || ''}</div>
                    </div>`).join('');
            }
        }
    }

    /* ══ RENDER NILAI ══ */
    function renderNilai() {
        const list = asArray(db.nilai).map((n, i) => ({ n: normalizeNilai(n), i }));
        const tbody = document.getElementById('tbody-nilai');
        const info  = document.getElementById('info-nilai');
        if (info) info.textContent = `Menampilkan ${list.length} data`;
        if (!list.length) {
            tbody.innerHTML = '<tr class="empty-row"><td colspan="5">Belum ada data nilai.</td></tr>';
            return;
        }
        tbody.innerHTML = list.map(({ n, i }, row) => {
            const avg1 = nilaiAvg(n.bidangStudi, 'sem1');
            const avg2 = nilaiAvg(n.bidangStudi, 'sem2');
            const [p1, c1] = avg1 !== null ? getPredikat(avg1) : ['-', ''];
            const [p2, c2] = avg2 !== null ? getPredikat(avg2) : ['-', ''];
            return `<tr style="animation:fadeUp .3s ${row * .04}s both">
                <td><strong>${n.tahunAjaran || '-'}</strong></td>
                <td>${n.kelas || '-'}</td>
                <td>${avg1 !== null ? `<span class="badge nilai-avg-badge ${c1}">${avg1} (${p1})</span>` : '-'}</td>
                <td>${avg2 !== null ? `<span class="badge nilai-avg-badge ${c2}">${avg2} (${p2})</span>` : '-'}</td>
                <td><button type="button" class="act-btn act-view" onclick="openDetailNilai(${i})"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg> Detail</button></td>
            </tr>`;
        }).join('');
    }

    /* ══ RENDER ABSENSI ══ */
    function renderAbsensi() {
        const myKelas = siswaInfo.kelas;
        let list = asArray(db.absensi).map(normalizeAbsensi);
        if (myKelas) list = list.filter(a => a.kelas === myKelas);
        list = list.sort((a, b) => b.tgl.localeCompare(a.tgl));

        const tbody = document.getElementById('tbody-absensi');
        const info  = document.getElementById('info-absensi');
        if (info) info.textContent = `Menampilkan ${list.length} data`;
        if (!list.length) {
            tbody.innerHTML = '<tr class="empty-row"><td colspan="7">Belum ada data absensi.</td></tr>';
            return;
        }
        tbody.innerHTML = list.map((a, i) => {
            const pctNum = numOf(a.pct);
            let pctClass = 'badge-hadir';
            if (pctNum < 75) pctClass = 'badge-absen';
            else if (pctNum < 90) pctClass = 'badge-izin';
            return `<tr style="animation:fadeUp .3s ${i * .04}s both">
                <td>${a.tgl || '-'}</td>
                <td><strong>${a.kelas || '-'}</strong></td>
                <td style="color:var(--leaf);font-weight:700">${a.hadir}</td>
                <td>${a.izin}</td>
                <td>${a.sakit}</td>
                <td style="color:var(--red)">${a.alpa}</td>
                <td><span class="badge ${pctClass}">${pctNum}%</span></td>
            </tr>`;
        }).join('');
    }

    /* ══ RENDER PENGUMUMAN ══ */
    function renderPengumuman() {
        const list = asArray(db.pengumuman)
            .map(normalizePengumuman)
            .filter(a => a.target === 'Semua' || a.target === 'Siswa')
            .sort((a, b) => b.tanggal.localeCompare(a.tanggal));

        const wrap = document.getElementById('ann-list');
        if (!wrap) return;
        if (!list.length) {
            wrap.innerHTML = '<div style="text-align:center;color:var(--muted);padding:2rem;font-size:13px">Belum ada pengumuman.</div>';
            return;
        }
        wrap.innerHTML = list.map((a, i) => `
            <div class="ann-card" style="animation:fadeUp .3s ${i * .05}s both">
                <div class="ann-card-head">
                    <span class="ann-title">${a.judul || '-'}</span>
                    <span class="ann-date">${a.tanggal || ''}</span>
                </div>
                <div class="ann-body">${a.isi || '-'}</div>
                <span class="ann-target">${a.target || 'Semua'}</span>
            </div>`).join('');
    }

    /* ══ DETAIL NILAI ══ */
    function switchDetailTab(tab, btn) {
        document.querySelectorAll('#modal-detail-nilai .tab-pane').forEach(p => p.classList.remove('active'));
        document.querySelectorAll('#modal-detail-nilai .modal-tab-btn').forEach(b => b.classList.remove('active'));
        document.getElementById('detail-tab-' + tab)?.classList.add('active');
        btn.classList.add('active');
    }

    function openDetailNilai(i) {
        const raw = db.nilai[i];
        if (!raw) return;
        const n = normalizeNilai(raw);

        document.getElementById('detail-nilai-title').textContent = 'Detail Nilai — ' + (n.siswa || siswaInfo.name || '-');
        document.getElementById('detail-siswa').textContent  = n.siswa || siswaInfo.name || '-';
        document.getElementById('detail-kelas').textContent  = n.kelas || '-';
        document.getElementById('detail-tahun').textContent  = n.tahunAjaran || '-';

        /* tab akademik */
        document.getElementById('detail-bidang-body').innerHTML = (n.bidangStudi ?? []).map((bs, idx) => {
            const v1 = bs.sem1 !== null && bs.sem1 !== '' && bs.sem1 !== undefined;
            const v2 = bs.sem2 !== null && bs.sem2 !== '' && bs.sem2 !== undefined;
            const [p1, c1] = v1 ? getPredikat(parseFloat(bs.sem1)) : ['-', ''];
            const [p2, c2] = v2 ? getPredikat(parseFloat(bs.sem2)) : ['-', ''];
            return `<tr>
                <td class="sn">${idx + 1}</td>
                <td class="bs-name">${bs.nama ?? '-'}</td>
                <td style="text-align:center">${v1 ? `<span class="nilai-avg-badge badge ${c1}">${bs.sem1}</span>` : '-'}</td>
                <td style="text-align:center">${v2 ? `<span class="nilai-avg-badge badge ${c2}">${bs.sem2}</span>` : '-'}</td>
                <td style="font-size:12px;color:var(--muted)">${bs.saran || '&#x2014;'}</td>
            </tr>`;
        }).join('');

        const avg1 = nilaiAvg(n.bidangStudi, 'sem1');
        const avg2 = nilaiAvg(n.bidangStudi, 'sem2');
        const [pa1, ca1] = avg1 !== null ? getPredikat(avg1) : ['-', ''];
        const [pa2, ca2] = avg2 !== null ? getPredikat(avg2) : ['-', ''];
        document.getElementById('detail-avg1').innerHTML = avg1 !== null ? `<span class="nilai-avg-badge badge ${ca1}">${avg1} (${pa1})</span>` : '-';
        document.getElementById('detail-avg2').innerHTML = avg2 !== null ? `<span class="nilai-avg-badge badge ${ca2}">${avg2} (${pa2})</span>` : '-';

        /* tab hafalan */
        document.getElementById('detail-hafalan-body').innerHTML = (n.hafalanSurat ?? []).map((h, idx) => {
            const c1 = h.sem1 === 'Hafal' ? 'h-hafal' : h.sem1 === 'Kurang Hafal' ? 'h-kurang' : h.sem1 === 'Belum Hafal' ? 'h-belum' : '';
            const c2 = h.sem2 === 'Hafal' ? 'h-hafal' : h.sem2 === 'Kurang Hafal' ? 'h-kurang' : h.sem2 === 'Belum Hafal' ? 'h-belum' : '';
            return `<tr>
                <td class="sn">${idx + 1}</td>
                <td class="bs-name">${h.nama ?? HAFALAN_SURAT[idx] ?? '-'}</td>
                <td><span class="hafalan-chip ${c1}">${h.sem1 || '&#x2014;'}</span></td>
                <td><span class="hafalan-chip ${c2}">${h.sem2 || '&#x2014;'}</span></td>
            </tr>`;
        }).join('');
        document.getElementById('detail-hfl1').textContent = hafalanCount(n.hafalanSurat, 'sem1') + '/' + HAFALAN_SURAT.length;
        document.getElementById('detail-hfl2').textContent = hafalanCount(n.hafalanSurat, 'sem2') + '/' + HAFALAN_SURAT.length;

        /* tab rekap */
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

        /* reset tabs */
        document.querySelectorAll('#modal-detail-nilai .modal-tab-btn').forEach((b, j) => b.classList.toggle('active', j === 0));
        document.querySelectorAll('#modal-detail-nilai .tab-pane').forEach((p, j) => p.classList.toggle('active', j === 0));

        openModal('modal-detail-nilai');
    }

    /* ══ DATE DISPLAY ══ */
    (function setTanggal() {
        const d = new Date();
        const hari  = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
        const bulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
        const str   = hari[d.getDay()] + ', ' + d.getDate() + ' ' + bulan[d.getMonth()] + ' ' + d.getFullYear();
        const el = document.getElementById('todayDate');
        if (el) el.textContent = 'Hari ini, ' + str + ' — semoga hari yang menyenangkan.';
    })();

    /* ══ SIDEBAR STAGGER ANIMATION ══ */
    document.querySelectorAll('.nav-item, .nav-label').forEach((el, i) => {
        el.style.opacity = '0';
        el.style.transform = 'translateX(-10px)';
        setTimeout(() => {
            el.style.transition = 'all .4s cubic-bezier(.22,1,.36,1)';
            el.style.opacity = '1';
            el.style.transform = 'translateX(0)';
        }, 300 + i * 55);
    });

    /* ══ INIT ══ */
    (function init() {
        /* normalize Blade-injected arrays */
        db.nilai      = asArray(db.nilai);
        db.absensi    = asArray(db.absensi);
        db.pengumuman = asArray(db.pengumuman);

        renderDashboard();
        renderNilai();
        renderAbsensi();
        renderPengumuman();
    })();
</script>
