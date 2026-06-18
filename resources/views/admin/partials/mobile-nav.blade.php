<nav class="mobile-nav" id="mobile-nav">
    <button class="mob-nav-item active" data-target="dashboard" onclick="go('dashboard');setMobNav(this)">
        <span class="mico"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg></span><span>Dashboard</span>
    </button>
    <button class="mob-nav-item" data-target="siswa" onclick="go('siswa');setMobNav(this)">
        <span class="mico"><svg viewBox="0 0 24 24"><path d="M22 10 12 5 2 10l10 5z"/><path d="M6 12v5c3 2.5 9 2.5 12 0v-5"/></svg></span><span>Siswa</span>
    </button>
    <button class="mob-nav-item" data-target="guru" onclick="go('guru');setMobNav(this)">
        <span class="mico"><svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></span><span>Guru</span>
    </button>
    <button class="mob-nav-item" data-target="nilai" onclick="go('nilai');setMobNav(this)">
        <span class="mico"><svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></span><span>Nilai</span>
    </button>
    <button class="mob-nav-item" onclick="openSidebarMobile()">
        <span class="mico"><svg viewBox="0 0 24 24"><circle cx="5" cy="12" r="1.6"/><circle cx="12" cy="12" r="1.6"/><circle cx="19" cy="12" r="1.6"/></svg></span><span>Lainnya</span>
    </button>
</nav>
