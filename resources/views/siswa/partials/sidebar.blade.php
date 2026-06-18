<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <span class="nav-logo" role="img" aria-label="Logo Madrasah Luru Ilmu"></span>
        <div class="brand-text">
            <span>Madrasah Luru Ilmu</span>
            <span>Portal Siswa</span>
        </div>
    </div>
    <nav class="nav-menu">
        <div class="nav-label">Menu</div>
        <button type="button" class="nav-item active" data-target="dashboard" onclick="go('dashboard');">
            <span class="nav-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg></span>
            Dashboard
        </button>
        <button type="button" class="nav-item" data-target="nilai" onclick="go('nilai');">
            <span class="nav-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg></span>
            Nilai Saya
        </button>
        <button type="button" class="nav-item" data-target="absensi" onclick="go('absensi');">
            <span class="nav-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg></span>
            Absensi
        </button>
        <button type="button" class="nav-item" data-target="pengumuman" onclick="go('pengumuman');">
            <span class="nav-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M22 17H2a3 3 0 0 0 3-3V9a7 7 0 0 1 14 0v5a3 3 0 0 0 3 3zm-8.27 4a2 2 0 0 1-3.46 0"/></svg></span>
            Pengumuman
        </button>
    </nav>
    <div class="sidebar-foot">
        <div class="siswa-info-card">
            <div class="si-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <div class="si-meta">
                <div class="si-name">{{ auth()->user()->name }}</div>
                <div class="si-role">Siswa</div>
            </div>
        </div>
        <button type="button" class="logout-btn" onclick="logout()">
            <svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
            Keluar
        </button>
        <div class="si-copy">Madrasah Luru Ilmu © 2025</div>
    </div>
</aside>
