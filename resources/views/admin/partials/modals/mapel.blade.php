<div class="modal-overlay" id="modal-mapel">
    <div class="modal">
        <div class="modal-head">
            <h2 id="modal-mapel-title">Tambah Mata Pelajaran</h2>
            <button class="modal-close" onclick="closeModal('modal-mapel')"><svg viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
        </div>
        <div class="modal-body">
            <div class="form-row">
                <div class="form-group"><label>Kode Mapel <span class="req">*</span></label><input type="text"
                        class="form-control" id="mapel-kode" placeholder="Contoh: QH"></div>
                <div class="form-group"><label>Nama Mata Pelajaran <span class="req">*</span></label><input
                        type="text" class="form-control" id="mapel-name" placeholder="Contoh: Quran Hadits"></div>
            </div>
            <div class="form-group"><label>Kelompok</label><select class="form-control" id="mapel-kelompok">
                    <option value="">-- Pilih Kelompok --</option>
                    <option>Agama</option>
                    <option>Bahasa</option>
                    <option>Umum</option>
                    <option>Muatan Lokal</option>
                </select>
                <div class="form-hint">Kelompok PAI: Quran Hadits, Akidah Akhlak, Fiqih, SKI, Bahasa Arab.</div>
            </div>
        </div>
        <div class="modal-foot">
            <button class="btn btn-secondary" onclick="closeModal('modal-mapel')">Batal</button>
            <button type="button" class="btn btn-primary" onclick="saveMapel()"><svg viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>Simpan</button>
        </div>
    </div>
</div>
