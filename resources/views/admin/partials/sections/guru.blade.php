<section class="section" id="guru">
    <div class="toolbar reveal">
        <div class="search-mini"><svg width="14" height="14" fill="none" stroke="currentColor"
                stroke-width="2" viewBox="0 0 24 24">
                <circle cx="11" cy="11" r="7" />
                <path d="M21 21l-4-4" />
            </svg><input type="text" id="search-guru" placeholder="Cari nama guru..."></div>
        <button class="btn-add" onclick="openModal('modal-guru')">＋ Tambah Guru</button>
    </div>
    <div class="table-wrap reveal stagger-1">
        <table>
            <thead>
                <tr>
                    <th>Nama Guru</th>
                    <th>NIP</th>
                    <th>Mata Pelajaran</th>
                    <th>Email</th>
                    <th>No. HP</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="tbody-guru">
                <tr class="empty-row">
                    <td colspan="7">Belum ada data guru.</td>
                </tr>
            </tbody>
        </table>
        <div class="table-foot"><span id="info-guru">Menampilkan 0 data guru</span>
            <div class="pager"><button>‹</button><button class="on">1</button><button>›</button></div>
        </div>
    </div>
</section>
