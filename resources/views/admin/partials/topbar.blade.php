<header class="topbar">
    <button class="menu-toggle" id="menuToggle" aria-label="Menu"><svg viewBox="0 0 24 24"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg></button>
    <div>
        <div class="page-title" id="pageTitle">Dashboard</div>
        <div class="page-sub" id="pageSub">Ringkasan sistem akademik</div>
    </div>
    <div style="flex:1"></div>
    <div class="topbar-search">
        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <circle cx="11" cy="11" r="7" />
            <path d="M21 21l-4-4" />
        </svg>
        <input type="text" placeholder="Cari siswa, guru, kelas..." autocomplete="off">
        <div class="search-dropdown" id="admin-search-dd"></div>
    </div>

    @include('partials.theme-toggle')

    {{-- <div class="topbar-icon" title="Notifikasi">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"
            stroke-linecap="round" stroke-linejoin="round">
            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" />
            <path d="M13.73 21a2 2 0 0 1-3.46 0" />
        </svg>
        <span class="dot"></span>
    </div> --}}

    <div class="topbar-profile" id="profileWrapper">
        <div class="profile-trigger" id="profileTrigger" onclick="toggleProfileDropdown()">
            <div class="profile-avatar" id="topbar-admin-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <div class="profile-meta">
                <span class="nm" id="topbar-admin-name">{{ auth()->user()->name }}</span>
                <span class="badge-admin">Admin</span>
            </div>
            <span class="profile-chevron"><svg viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg></span>
        </div>
        <div class="profile-dropdown" id="profileDropdown">
            <div class="dd-header">
                <div class="dd-avatar" id="dd-admin-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <div>
                    <div class="dh-name" id="dd-admin-name">{{ auth()->user()->name }}</div>
                    <div class="dh-email" id="dd-admin-email">{{ auth()->user()->email }}</div>
                    <span class="dh-badge"><svg viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>Admin</span>
                </div>
            </div>
            <div class="dd-list">
                <button class="dd-item" onclick="openProfileModal()">
                    <span class="dd-item-ico"><svg viewBox="0 0 24 24" stroke="currentColor">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg></span>Edit Profil
                </button>
                <button class="dd-item" onclick="closeProfileDropdown()">
                    <span class="dd-item-ico"><svg viewBox="0 0 24 24" stroke="currentColor">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                            <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                        </svg></span>Ubah Password
                </button>
                <div class="dd-divider"></div>
                <button class="dd-item dd-logout" onclick="logout()">
                    <span class="dd-item-ico"><svg viewBox="0 0 24 24" stroke="currentColor">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                            <polyline points="16 17 21 12 16 7" />
                            <line x1="21" y1="12" x2="9" y2="12" />
                        </svg></span>Keluar
                </button>
            </div>
        </div>
    </div>
</header>
