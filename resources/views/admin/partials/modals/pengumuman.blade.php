<div class="modal-overlay" id="modal-pengumuman">
    <div class="modal">
        <div class="modal-head">
            <h2 id="modal-pengumuman-title">Buat Pengumuman</h2>
            <button class="modal-close" onclick="closeModal('modal-pengumuman')"><svg viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
        </div>
        <div class="modal-body">
            <div class="form-group"><label>Judul Pengumuman <span class="req">*</span></label><input type="text"
                    class="form-control" id="ann-judul" placeholder="Contoh: Libur Akhir Semester"></div>
            <div class="form-group"><label>Isi Pengumuman <span class="req">*</span></label><textarea
                    class="form-control" id="ann-isi" style="min-height:130px"
                    placeholder="Tuliskan isi pengumuman..."></textarea></div>
            <div class="form-row">
                <div class="form-group"><label>Tanggal</label><input type="date" class="form-control" id="ann-tgl">
                </div>
                <div class="form-group"><label>Ditujukan Kepada</label><select class="form-control" id="ann-target">
                        <option value="Semua">Semua</option>
                        <option value="Siswa">Siswa</option>
                        <option value="Guru">Guru</option>
                    </select></div>
            </div>
        </div>
        <div class="modal-foot">
            <button class="btn btn-secondary" onclick="closeModal('modal-pengumuman')">Batal</button>
            <button type="button" class="btn btn-primary" onclick="savePengumuman()"><svg viewBox="0 0 24 24"><path d="M3 11l18-5v12L3 14v-3z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/></svg>Publikasikan</button>
        </div>
    </div>
</div>
