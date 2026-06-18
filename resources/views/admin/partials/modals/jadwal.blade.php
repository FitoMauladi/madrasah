<div class="modal-overlay" id="modal-jadwal">
    <div class="modal">
        <div class="modal-head">
            <h2>Tambah Jadwal Pelajaran</h2>
            <button class="modal-close" onclick="closeModal('modal-jadwal')"><svg viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
        </div>
        <div class="modal-body">
            <div class="form-row">
                <div class="form-group"><label>Kelas <span class="req">*</span></label><select class="form-control"
                        id="jadwal-kelas">
                        <option value="">-- Pilih Kelas --</option>
                    </select></div>
                <div class="form-group"><label>Hari <span class="req">*</span></label><select class="form-control"
                        id="jadwal-hari">
                        <option value="">-- Pilih Hari --</option>
                        <option>Senin</option>
                        <option>Selasa</option>
                        <option>Rabu</option>
                        <option>Kamis</option>
                        <option>Jumat</option>
                        <option>Sabtu</option>
                    </select></div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Jam Mulai <span class="req">*</span></label>
                    <input type="text" class="form-control" id="jadwal-mulai" placeholder="07:00" readonly>
                </div>
                <div class="form-group">
                    <label>Jam Selesai <span class="req">*</span></label>
                    <input type="text" class="form-control" id="jadwal-selesai" placeholder="08:30" readonly>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group"><label>Mata Pelajaran <span class="req">*</span></label><select
                        class="form-control" id="jadwal-mapel">
                        <option value="">-- Pilih Mapel --</option>
                    </select></div>
                <div class="form-group"><label>Guru Pengajar</label><select class="form-control" id="jadwal-guru">
                        <option value="">-- Pilih Guru --</option>
                    </select></div>
            </div>
        </div>
        <div class="modal-foot">
            <button class="btn btn-secondary" onclick="closeModal('modal-jadwal')">Batal</button>
            <button type="button" class="btn btn-primary" onclick="saveJadwal()"><svg viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>Simpan</button>
        </div>
    </div>
</div>
