<header class="topbar">
    <button type="button" class="menu-toggle" id="menuToggle" aria-label="Menu" onclick="openSidebarMobile()"><svg viewBox="0 0 24 24"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg></button>
    <div>
        <div class="page-title" id="pageTitle">Dashboard</div>
        <div class="page-sub" id="pageSub">Selamat datang di portal siswa</div>
    </div>
    <div style="flex:1"></div>
    @include('partials.theme-toggle')
    <div class="topbar-profile" id="profileWrapper">
        <div class="profile-trigger" id="profileTrigger" onclick="toggleProfileDropdown()">
            <div class="profile-avatar" id="topbar-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <div class="profile-meta">
                <span class="nm" id="topbar-nama">{{ auth()->user()->name }}</span>
                <span class="badge-siswa">Siswa</span>
            </div>
            <span class="profile-caret" style="color:var(--muted);margin-left:4px;display:flex"><svg viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg></span>
        </div>
        <div class="profile-dropdown" id="profileDropdown">
            <div class="dd-header">
                <div class="dd-avatar" id="dd-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <div>
                    <div class="dh-name" id="dd-name">{{ auth()->user()->name }}</div>
                    <div class="dh-email" id="dd-email">{{ auth()->user()->email }}</div>
                    <span class="dh-badge"><svg viewBox="0 0 24 24"><path d="M22 10 12 5 2 10l10 5z"/><path d="M6 12v5c3 2.5 9 2.5 12 0v-5"/></svg>Siswa</span>
                </div>
            </div>
            <div class="dd-list">
                <button type="button" class="dd-item" onclick="openProfileModal()">
                    <span class="dd-item-ico"><svg viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></span>
                    Edit Profil
                </button>
                <div class="dd-divider"></div>
                <button type="button" class="dd-item dd-logout" onclick="logout()">
                    <span class="dd-item-ico"><svg viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg></span>
                    Keluar
                </button>
            </div>
        </div>
    </div>
</header>
