<div class="modal-overlay" id="modal-absensi">
    <div class="modal">
        <div class="modal-head">
            <h2 id="modal-absensi-title">Edit Absensi Siswa</h2>
            <button class="modal-close" onclick="closeModal('modal-absensi')"><svg viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
        </div>
        <div class="modal-body">
            <div class="form-row">
                <div class="form-group"><label>Kelas <span class="req">*</span></label><select class="form-control"
                        id="absensi-kelas">
                        <option value="">-- Pilih Kelas --</option>
                    </select></div>
                <div class="form-group"><label>Tanggal <span class="req">*</span></label><input type="date"
                        class="form-control" id="absensi-tgl"></div>
            </div>
            <div class="form-row">
                <div class="form-group"><label>Hadir</label><input type="number" class="form-control"
                        id="absensi-hadir" min="0" placeholder="0"></div>
                <div class="form-group"><label>Izin</label><input type="number" class="form-control"
                        id="absensi-izin" min="0" placeholder="0"></div>
            </div>
            <div class="form-row">
                <div class="form-group"><label>Sakit</label><input type="number" class="form-control"
                        id="absensi-sakit" min="0" placeholder="0"></div>
                <div class="form-group"><label>Alpa</label><input type="number" class="form-control"
                        id="absensi-alpa" min="0" placeholder="0"></div>
            </div>
        </div>
        <div class="modal-foot">
            <button class="btn btn-secondary" onclick="closeModal('modal-absensi')">Batal</button>
            <button type="button" class="btn btn-primary" onclick="saveAbsensi()"><svg viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>Simpan</button>
        </div>
    </div>
</div>
