<section class="section" id="kelas">
    <div class="empty-note reveal">ℹ️ Data kelas dikelola berdasarkan sesi Pagi, Siang, Sore dan rombel A, B, C.</div>
    <div class="toolbar reveal">
        <div class="search-mini"><svg width="14" height="14" fill="none" stroke="currentColor"
                stroke-width="2" viewBox="0 0 24 24">
                <circle cx="11" cy="11" r="7" />
                <path d="M21 21l-4-4" />
            </svg><input type="text" id="search-kelas" placeholder="Cari kelas..."></div>
        <button class="btn-add" onclick="openModal('modal-kelas')">＋ Tambah Kelas</button>
    </div>
    <div class="table-wrap reveal stagger-1">
        <table>
            <thead>
                <tr>
                    <th>Nama Kelas</th>
                    <th>Sesi</th>
                    <th>Rombel</th>
                    <th>Wali Kelas</th>
                    <th>Jumlah Siswa</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="tbody-kelas">
                <tr class="empty-row">
                    <td colspan="6">Belum ada data kelas.</td>
                </tr>
            </tbody>
        </table>
        <div class="table-foot"><span id="info-kelas">Menampilkan 0 data kelas</span>
            <div class="pager"><button>‹</button><button class="on">1</button><button>›</button></div>
        </div>
    </div>
</section>
