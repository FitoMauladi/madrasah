<section class="section active" id="dashboard">
    <div class="greeting">
        <h1>Halo, {{ auth()->user()->name }}!<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><line x1="9" y1="9" x2="9.01" y2="9"/><line x1="15" y1="9" x2="15.01" y2="9"/></svg></h1>
        <p id="todayDate">Selamat datang di portal siswa.</p>
    </div>
    <div class="stat-row">
        <div class="stat-box">
            <div class="stat-ico">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                    <polyline points="9 22 9 12 15 12 15 22"/>
                </svg>
            </div>
            <div class="stat-val">{{ $student?->class_name ?? '-' }}</div>
            <div class="stat-cap">Kelas</div>
        </div>
        <div class="stat-box loading">
            <div class="stat-ico">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>
                </svg>
            </div>
            <div class="stat-val" id="stat-avg1">-</div>
            <div class="stat-cap">Rata-rata Sem I</div>
        </div>
        <div class="stat-box loading">
            <div class="stat-ico">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>
                </svg>
            </div>
            <div class="stat-val" id="stat-avg2">-</div>
            <div class="stat-cap">Rata-rata Sem II</div>
        </div>
        <div class="stat-box loading">
            <div class="stat-ico">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M22 17H2a3 3 0 0 0 3-3V9a7 7 0 0 1 14 0v5a3 3 0 0 0 3 3zm-8.27 4a2 2 0 0 1-3.46 0"/>
                </svg>
            </div>
            <div class="stat-val" id="stat-pengumuman">0</div>
            <div class="stat-cap">Pengumuman</div>
        </div>
    </div>
    <div class="dash-grid">
        <div class="panel">
            <div class="panel-head">
                <span class="ph-title"><svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>Nilai Terbaru</span>
            </div>
            <div class="panel-body" id="dash-nilai-list">
                <div style="text-align:center;color:var(--muted);padding:1.5rem;font-size:13px">Belum ada data nilai.</div>
            </div>
        </div>
        <div class="panel">
            <div class="panel-head">
                <span class="ph-title"><svg viewBox="0 0 24 24"><path d="M22 17H2a3 3 0 0 0 3-3V9a7 7 0 0 1 14 0v5a3 3 0 0 0 3 3zm-8.27 4a2 2 0 0 1-3.46 0"/></svg>Pengumuman Terbaru</span>
            </div>
            <div class="panel-body" id="dash-ann-list">
                <div style="text-align:center;color:var(--muted);padding:1.5rem;font-size:13px">Belum ada pengumuman.</div>
            </div>
        </div>
    </div>
</section>
