<section class="section" id="pengumuman">
    <div class="toolbar">
        <div class="search-mini">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="11" cy="11" r="7" />
                <path d="M21 21l-4-4" />
            </svg>
            <input type="text" id="search-pengumuman" placeholder="Cari pengumuman..."
                oninput="renderPengumuman()">
        </div>
    </div>
    <div id="ann-empty" class="empty-state">Belum ada pengumuman.</div>
    <div id="ann-list" style="display:flex;flex-direction:column;gap:10px"></div>
</section>
