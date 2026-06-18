<section class="section" id="pengumuman">
    <div class="toolbar reveal">
        <div class="search-mini"><svg width="14" height="14" fill="none" stroke="currentColor"
                stroke-width="2" viewBox="0 0 24 24">
                <circle cx="11" cy="11" r="7" />
                <path d="M21 21l-4-4" />
            </svg><input type="text" id="search-pengumuman" placeholder="Cari pengumuman..."></div>
        <button class="btn-add" onclick="openModal('modal-pengumuman')">＋ Buat Pengumuman</button>
    </div>
    <div id="ann-list-wrap" class="reveal stagger-1">
        <div class="empty-state" id="ann-empty">Belum ada pengumuman.</div>
        <div class="ann-list" id="ann-list"></div>
    </div>
</section>
