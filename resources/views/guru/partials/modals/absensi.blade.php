<div class="modal-overlay" id="modal-absensi">
    <div class="modal">
        <div class="modal-head">
            <h2 id="modal-absensi-title">Isi Absensi Siswa</h2>
            <button class="modal-close" onclick="closeModal('modal-absensi')"><svg viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
        </div>
        <div class="modal-body">
            <div class="form-row">
                <div class="form-group"><label>Kelas <span class="req">*</span></label><select class="form-control"
                        id="absensi-kelas" onchange="loadSiswaForAbsensi()">
                        <option value="">-- Pilih Kelas --</option>
                    </select></div>
                <div class="form-group"><label>Tanggal <span class="req">*</span></label><input type="date"
                        class="form-control" id="absensi-tgl"></div>
            </div>
            <div id="absensi-siswa-wrap" style="display:none">
                <div class="form-section-title">Status Kehadiran Siswa</div>
                <div class="siswa-list-absensi" id="absensi-siswa-list"></div>
            </div>
            <div id="absensi-siswa-empty" class="empty-state" style="min-height:70px;margin-top:.5rem">Pilih kelas
                untuk menampilkan daftar siswa.</div>
        </div>
        <div class="modal-foot">
            <button class="btn btn-secondary" onclick="closeModal('modal-absensi')">Batal</button>
            <button type="button" class="btn btn-primary" id="btn-save-absensi" onclick="saveAbsensi()"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>Simpan
                Absensi</button>
        </div>
    </div>
</div>
