<section class="section" id="absensi">
    <div class="toolbar">
        <select class="select" id="filter-kelas-absensi" onchange="renderAbsensi()">
            <option value="">Semua Kelas</option>
        </select>
        <input type="date" class="select" id="filter-tgl-dari" onchange="renderAbsensi()">
        <input type="date" class="select" id="filter-tgl-sampai" onchange="renderAbsensi()">
        <button class="btn-add" onclick="openModalAbsensi()">+ Isi Absensi</button>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Kelas</th>
                    <th>Hadir</th>
                    <th>Izin</th>
                    <th>Sakit</th>
                    <th>Alpa</th>
                    <th>% Hadir</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="tbody-absensi">
                <tr class="empty-row">
                    <td colspan="8">Belum ada data absensi.</td>
                </tr>
            </tbody>
        </table>
        <div class="table-foot"><span id="info-absensi">Menampilkan 0 data</span>
            <div class="pager"><button><svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg></button><button class="on">1</button><button><svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg></button>
            </div>
        </div>
    </div>
</section>
