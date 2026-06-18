<section class="section" id="jadwal">
    <div class="toolbar">
        <select class="select" id="filter-hari-jadwal" onchange="renderJadwal()">
            <option value="">Semua Hari</option>
            <option>Senin</option>
            <option>Selasa</option>
            <option>Rabu</option>
            <option>Kamis</option>
            <option>Jumat</option>
            <option>Sabtu</option>
        </select>
        <select class="select" id="filter-kelas-jadwal" onchange="renderJadwal()">
            <option value="">Semua Kelas</option>
        </select>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Hari</th>
                    <th>Jam Mulai</th>
                    <th>Jam Selesai</th>
                    <th>Mata Pelajaran</th>
                    <th>Kelas</th>
                    <th>Ruang</th>
                </tr>
            </thead>
            <tbody id="tbody-jadwal">
                <tr class="empty-row">
                    <td colspan="6">Belum ada jadwal terdaftar.</td>
                </tr>
            </tbody>
        </table>
    </div>
</section>
