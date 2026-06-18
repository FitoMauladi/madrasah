<section class="section active" id="dashboard">
    <div class="greeting">
        <h1>Assalamu'alaikum, <em id="dash-nama">Bapak/Ibu</em><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><line x1="9" y1="9" x2="9.01" y2="9"/><line x1="15" y1="9" x2="15.01" y2="9"/></svg></h1>
        <p id="todayDate">Memuat tanggal...</p>
    </div>
    <div class="stat-row">
        <div class="stat-box loading">
            <div class="top">
                <div class="stat-ico green"><svg viewBox="0 0 24 24"><path d="M22 10 12 5 2 10l10 5z"/><path d="M6 12v5c3 2.5 9 2.5 12 0v-5"/></svg></div><span class="stat-pill pill-green">Aktif</span>
            </div>
            <div class="val" id="cnt-siswa">—</div>
            <div class="cap">Siswa Saya</div>
        </div>
        <div class="stat-box loading">
            <div class="top">
                <div class="stat-ico blue"><svg viewBox="0 0 24 24"><path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/></svg></div><span class="stat-pill pill-blue">Kelas</span>
            </div>
            <div class="val" id="cnt-kelas">—</div>
            <div class="cap">Kelas Diampu</div>
        </div>
        <div class="stat-box loading">
            <div class="top">
                <div class="stat-ico gold"><svg viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4z"/></svg></div><span class="stat-pill pill-gold">Entri</span>
            </div>
            <div class="val" id="cnt-nilai">—</div>
            <div class="cap">Nilai Diinput</div>
        </div>
        <div class="stat-box loading">
            <div class="top">
                <div class="stat-ico green"><svg viewBox="0 0 24 24"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg></div><span class="stat-pill pill-green">Hari ini</span>
            </div>
            <div class="val" id="cnt-hadir-pct">—</div>
            <div class="cap">% Hadir Hari Ini</div>
        </div>
    </div>
    <div class="dash-charts">
        <div class="panel">
            <div class="panel-head">
                <h3>Rata-rata Nilai per Kelas</h3><a onclick="go('nilai')">Lihat detail <svg viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></a>
            </div>
            <div class="chart-container"><canvas id="chart-nilai" style="display:none"></canvas>
                <div class="empty-state" id="chart-nilai-empty">Belum ada data nilai. Silakan input nilai
                    terlebih dahulu.</div>
            </div>
        </div>
        <div class="panel">
            <div class="panel-head">
                <h3>Jadwal Hari Ini</h3><a onclick="go('jadwal')">Semua <svg viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></a>
            </div>
            <div id="dash-jadwal-empty" class="empty-state">Tidak ada jadwal hari ini.</div>
            <div class="jadwal-list" id="dash-jadwal-list"></div>
        </div>
    </div>
    <div class="dash-bottom">
        <div class="panel">
            <div class="panel-head">
                <h3>Nilai Terbaru Diinput</h3><a onclick="go('nilai')">Lihat semua <svg viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></a>
            </div>
            <div id="dash-nilai-empty" class="empty-state">Belum ada data nilai.</div>
            <table class="recent-table" id="dash-nilai-table" style="display:none">
                <thead>
                    <tr>
                        <th>Siswa</th>
                        <th>Kelas</th>
                        <th>Mapel</th>
                        <th>Nilai</th>
                    </tr>
                </thead>
                <tbody id="dash-nilai-body"></tbody>
            </table>
        </div>
        <div class="panel">
            <div class="panel-head">
                <h3>Absensi Terkini</h3><a onclick="go('absensi')">Detail <svg viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></a>
            </div>
            <div id="dash-absensi-empty" class="empty-state">Belum ada data absensi.</div>
            <div id="dash-absensi-list"></div>
        </div>
    </div>
</section>
