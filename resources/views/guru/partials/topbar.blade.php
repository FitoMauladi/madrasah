<header class="topbar">
    <button class="menu-toggle" id="menuToggle" aria-label="Menu"><svg viewBox="0 0 24 24"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg></button>
    <div>
        <div class="page-title" id="pageTitle">Dashboard</div>
        <div class="page-sub" id="pageSub">Selamat datang di portal guru</div>
    </div>
    <div style="flex:1"></div>
    <div class="topbar-search">
        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <circle cx="11" cy="11" r="7" />
            <path d="M21 21l-4-4" />
        </svg>
        <input type="text" placeholder="Cari siswa, kelas, jadwal..." autocomplete="off">
        <div class="search-dropdown" id="search-dd"></div>
    </div>
    @include('partials.theme-toggle')
    {{-- <div class="topbar-icon" title="Notifikasi"><svg viewBox="0 0 24 24"><path d="M22 17H2a3 3 0 0 0 3-3V9a7 7 0 0 1 14 0v5a3 3 0 0 0 3 3zm-8.27 4a2 2 0 0 1-3.46 0"/></svg><span class="dot"></span></div> --}}
    <div class="topbar-profile" id="profileWrapper">
        <div class="profile-trigger" id="profileTrigger" onclick="toggleProfileDropdown()">
            <div class="profile-avatar" id="topbar-avatar">G</div>
            <div class="profile-meta">
                <span class="nm" id="topbar-nama">Guru</span>
                <span class="badge-guru">Pengajar</span>
            </div>
            <span class="profile-chevron"><svg viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg></span>
        </div>

        <div class="profile-dropdown" id="profileDropdown">
            <div class="dd-header">
                <div class="dd-avatar" id="dd-avatar">G</div>
                <div>
                    <div class="dh-name" id="dd-name">Guru</div>
                    <div class="dh-email" id="dd-email">guru@madrasah.sch.id</div>
                    <span class="dh-badge"><svg viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>Pengajar</span>
                </div>
            </div>

            <div class="dd-list">
                <button class="dd-item" onclick="openProfileModal()">
                    <span class="dd-item-ico">
                        <svg viewBox="0 0 24 24" stroke="currentColor">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                    </span>
                    Edit Profil
                </button>

                <button class="dd-item"
                    onclick="toast('Fitur ubah password belum tersedia.', 'error'); closeProfileDropdown()">
                    <span class="dd-item-ico">
                        <svg viewBox="0 0 24 24" stroke="currentColor">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                            <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                        </svg>
                    </span>
                    Ubah Password
                </button>

                <div class="dd-divider"></div>

                <button class="dd-item dd-logout" onclick="logout()">
                    <span class="dd-item-ico">
                        <svg viewBox="0 0 24 24" stroke="currentColor">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                            <polyline points="16 17 21 12 16 7" />
                            <line x1="21" y1="12" x2="9" y2="12" />
                        </svg>
                    </span>
                    Keluar
                </button>
            </div>
        </div>
    </div>
</header>
