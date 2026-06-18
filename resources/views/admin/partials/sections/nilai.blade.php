<section class="section" id="nilai">
    <div class="toolbar reveal">
        <select class="select" id="filter-kelas-nilai" onchange="renderNilai()">
            <option value="">Semua Kelas</option>
        </select>
        <input type="text" class="select" id="filter-tahun-nilai" placeholder="Tahun ajaran..." style="max-width:160px" oninput="renderNilai()">
        <button class="btn-add" onclick="openModalNilai()">＋ Input Nilai</button>
    </div>
    <div class="table-wrap reveal stagger-1">
        <table>
            <thead>
                <tr>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Tahun Ajaran</th>
                    <th>Rata-rata Sem I</th>
                    <th>Rata-rata Sem II</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="tbody-nilai">
                <tr class="empty-row">
                    <td colspan="6">Belum ada data nilai.</td>
                </tr>
            </tbody>
        </table>
    </div>
</section>
