<section class="section" id="siswa">
    <div class="toolbar reveal">
        <div class="search-mini"><svg width="14" height="14" fill="none" stroke="currentColor"
                stroke-width="2" viewBox="0 0 24 24">
                <circle cx="11" cy="11" r="7" />
                <path d="M21 21l-4-4" />
            </svg><input type="text" id="search-siswa" placeholder="Cari nama siswa..."></div>
        <select class="select" id="filter-kelas-siswa">
            <option value="">Semua Kelas</option>
        </select>
        <button class="btn-add" onclick="openModal('modal-siswa')">＋ Tambah Siswa</button>
    </div>
    <div class="table-wrap reveal stagger-1">
        <table>
            <thead>
                <tr>
                    <th>Nama Siswa</th>
                    <th>NIS</th>
                    <th>Kelas</th>
                    <th>Jenis Kelamin</th>
                    <th>Email</th>
                    <th>No. HP</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="tbody-siswa">
                <tr class="empty-row">
                    <td colspan="8">Belum ada data siswa.</td>
                </tr>
            </tbody>
        </table>
        <div class="table-foot"><span id="info-siswa">Menampilkan 0 data siswa</span>
            <div class="pager"><button>‹</button><button class="on">1</button><button>›</button></div>
        </div>
    </div>
</section>
