<div class="modal-overlay" id="modal-kelas">
    <div class="modal">
        <div class="modal-head">
            <h2 id="modal-kelas-title">Tambah Data Kelas</h2>
            <button class="modal-close" onclick="closeModal('modal-kelas')"><svg viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
        </div>
        <div class="modal-body">
            <div class="form-row">
                <div class="form-group"><label>Sesi Kelas <span class="req">*</span></label><select
                        class="form-control" id="kelas-session">
                        <option value="">-- Pilih Sesi --</option>
                        <option value="Pagi">Pagi</option>
                        <option value="Siang">Siang</option>
                        <option value="Sore">Sore</option>
                    </select></div>
                <div class="form-group"><label>Rombel <span class="req">*</span></label><select class="form-control"
                        id="kelas-rombel">
                        <option value="">-- Pilih Rombel --</option>
                        <option value="A">A</option>
                        <option value="B">B</option>
                        <option value="C">C</option>
                    </select></div>
            </div>
            <div class="form-group"><label>Wali Kelas</label><select class="form-control" id="kelas-wali">
                    <option value="">-- Pilih Guru --</option>
                </select>
                <div class="form-hint">Pilih guru yang menjadi wali kelas.</div>
            </div>
            <div class="cred-box">
                <div class="cred-note">ℹ️ Nama kelas dibuat otomatis dari sesi dan rombel.</div>
                <div class="form-group" style="margin-bottom:0"><label>Preview Nama Kelas</label><input type="text"
                        class="form-control" id="kelas-preview" readonly placeholder="Contoh: Pagi A"></div>
            </div>
        </div>
        <div class="modal-foot">
            <button class="btn btn-secondary" onclick="closeModal('modal-kelas')">Batal</button>
            <button type="button" class="btn btn-primary" onclick="saveKelas()"><svg viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>Simpan</button>
        </div>
    </div>
</div>
