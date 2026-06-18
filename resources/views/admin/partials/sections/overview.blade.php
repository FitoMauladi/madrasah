<section class="section active" id="dashboard">
    <div class="greeting reveal">
        <h1>Assalamu'alaikum, <em>Admin</em><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><line x1="9" y1="9" x2="9.01" y2="9"/><line x1="15" y1="9" x2="15.01" y2="9"/></svg></h1>
        <p id="todayDate">Memuat tanggal...</p>
    </div>
    <div class="stat-row">
        <div class="stat-box loading reveal stagger-1">
            <div class="top">
                <div class="stat-ico green"><svg viewBox="0 0 24 24">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg></div><span class="stat-pill pill-green">Aktif</span>
            </div>
            <div class="val" id="cnt-siswa">0</div>
            <div class="cap">Total Siswa</div>
        </div>
        <div class="stat-box loading reveal stagger-2">
            <div class="top">
                <div class="stat-ico gold"><svg viewBox="0 0 24 24">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg></div><span class="stat-pill pill-green">Aktif</span>
            </div>
            <div class="val" id="cnt-guru">0</div>
            <div class="cap">Total Guru</div>
        </div>
        <div class="stat-box loading reveal stagger-3">
            <div class="top">
                <div class="stat-ico blue"><svg viewBox="0 0 24 24">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                        <polyline points="9 22 9 12 15 12 15 22" />
                    </svg></div><span class="stat-pill pill-gold">Kelas</span>
            </div>
            <div class="val" id="cnt-kelas">0</div>
            <div class="cap">Total Kelas</div>
        </div>
        <div class="stat-box loading reveal stagger-4">
            <div class="top">
                <div class="stat-ico red"><svg viewBox="0 0 24 24">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" />
                    </svg></div><span class="stat-pill pill-gold">Tersedia</span>
            </div>
            <div class="val" id="cnt-mapel">0</div>
            <div class="cap">Mata Pelajaran</div>
        </div>
    </div>
    <div class="dash-charts">
        <div class="panel reveal-left stagger-5">
            <div class="panel-head">
                <h3>Distribusi Siswa per Kelas</h3><a onclick="go('siswa')">Lihat detail <svg viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></a>
            </div>
            <div class="chart-container">
                <canvas id="chart-kelas"></canvas>
                <div class="empty-state" id="chart-kelas-empty" style="height:100%">Tambah data siswa &amp;
                    kelas untuk melihat grafik.</div>
            </div>
        </div>
        <div class="panel reveal-right stagger-6">
            <div class="panel-head">
                <h3>Status Siswa</h3><a onclick="go('siswa')">Detail <svg viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></a>
            </div>
            <div class="donut-wrap">
                <canvas id="chart-status"></canvas>
                <div class="donut-center">
                    <div class="dc-val" id="donut-total">0</div>
                    <div class="dc-lbl">Total</div>
                </div>
            </div>
            <div class="donut-legend" id="donut-legend">
                <div class="legend-item"><span class="legend-dot"
                        style="background:#3abf7a"></span>Aktif<strong id="leg-aktif">0</strong></div>
                <div class="legend-item"><span class="legend-dot" style="background:#e8b830"></span>Tidak
                    Aktif<strong id="leg-nonaktif">0</strong></div>
                <div class="legend-item"><span class="legend-dot"
                        style="background:#5b8ff7"></span>Alumni<strong id="leg-alumni">0</strong></div>
            </div>
        </div>
    </div>
    <div class="dash-bottom">
        <div class="panel reveal stagger-7">
            <div class="panel-head">
                <h3>Siswa Terbaru</h3><a onclick="go('siswa')">Lihat semua <svg viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></a>
            </div>
            <div id="dash-siswa-empty" class="empty-state">Belum ada data siswa.</div>
            <table class="recent-table" id="dash-siswa-table" style="display:none">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="dash-siswa-body"></tbody>
            </table>
        </div>
        <div class="panel reveal stagger-8">
            <div class="panel-head">
                <h3>Jadwal Hari Ini</h3><a onclick="go('jadwal')">Kelola <svg viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></a>
            </div>
            <div id="dash-jadwal-empty" class="empty-state">Belum ada jadwal hari ini.</div>
            <div class="jadwal-list" id="dash-jadwal-list"></div>
        </div>
    </div>
</section>
