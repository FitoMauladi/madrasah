<section class="section" id="mapel">
    <div class="empty-note reveal">ℹ️ Daftar mata pelajaran menjadi acuan untuk pengisian nilai dan penyusunan jadwal.</div>
    <div class="toolbar reveal">
        <div class="search-mini"><svg width="14" height="14" fill="none" stroke="currentColor"
                stroke-width="2" viewBox="0 0 24 24">
                <circle cx="11" cy="11" r="7" />
                <path d="M21 21l-4-4" />
            </svg><input type="text" id="search-mapel" placeholder="Cari mata pelajaran..."></div>
        <button class="btn-add" onclick="openModalMapel()">＋ Tambah Mapel</button>
    </div>
    <div class="table-wrap reveal stagger-1">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Mata Pelajaran</th>
                    <th>Kelompok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="tbody-mapel">
                <tr class="empty-row">
                    <td colspan="4">Belum ada data mata pelajaran.</td>
                </tr>
            </tbody>
        </table>
        <div class="table-foot"><span id="info-mapel">Menampilkan 0 data</span></div>
    </div>
</section>
