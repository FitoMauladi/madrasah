<section class="section" id="absensi">
    <div class="toolbar reveal">
        <select class="select" id="filter-kelas-absensi" onchange="filterAbsensiAdmin()">
            <option value="">Semua Kelas</option>
        </select>
        <input type="date" class="select" id="filter-absensi-dari" title="Tanggal dari"
            onchange="filterAbsensiAdmin()">
        <input type="date" class="select" id="filter-absensi-sampai" title="Tanggal sampai"
            onchange="filterAbsensiAdmin()">
        <button class="btn btn-secondary" onclick="resetFilterAbsensiAdmin()">Reset</button>
        <button class="btn-add"
            onclick="toast('Admin hanya bisa edit absensi yang sudah diinput guru.', 'error')">Absensi dari Guru</button>
    </div>
    <div class="table-wrap reveal stagger-1">
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Kelas</th>
                    <th>Guru</th>
                    <th>Hadir</th>
                    <th>Izin</th>
                    <th>Sakit</th>
                    <th>Alpa</th>
                    <th>Persentase</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="tbody-absensi">
                <tr class="empty-row">
                    <td colspan="9">Belum ada data absensi dari guru.</td>
                </tr>
            </tbody>
        </table>
    </div>
</section>
