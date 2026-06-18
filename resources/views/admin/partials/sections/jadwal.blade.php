<section class="section" id="jadwal">
    <div class="toolbar reveal">
        <select class="select" id="filter-kelas-jadwal">
            <option value="">Semua Kelas</option>
        </select>
        <select class="select" id="filter-hari-jadwal">
            <option value="">Semua Hari</option>
            <option>Senin</option>
            <option>Selasa</option>
            <option>Rabu</option>
            <option>Kamis</option>
            <option>Jumat</option>
            <option>Sabtu</option>
        </select>
        <button class="btn-add" onclick="openModal('modal-jadwal')">＋ Tambah Jadwal</button>
    </div>
    <div class="table-wrap reveal stagger-1">
        <table>
            <thead>
                <tr>
                    <th>Hari</th>
                    <th>Jam Mulai</th>
                    <th>Jam Selesai</th>
                    <th>Mata Pelajaran</th>
                    <th>Kelas</th>
                    <th>Guru Pengajar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="tbody-jadwal">
                <tr class="empty-row">
                    <td colspan="7">Belum ada data jadwal pelajaran.</td>
                </tr>
            </tbody>
        </table>
    </div>
</section>
