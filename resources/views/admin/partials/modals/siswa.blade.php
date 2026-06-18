<div class="modal-overlay" id="modal-siswa">
    <div class="modal">
        <div class="modal-head">
            <h2 id="modal-siswa-title">Tambah Data Siswa</h2>
            <button class="modal-close" onclick="closeModal('modal-siswa')"><svg viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
        </div>
        <div class="modal-body">
            <div class="form-section-title">Data Diri</div>
            <div class="form-group"><label>Nama Lengkap <span class="req">*</span></label><input type="text"
                    class="form-control" id="siswa-name" placeholder="Contoh: Ahmad Fauzi"></div>
            <div class="form-group"><label>Nomor Induk Siswa (NIS)</label><input type="text"
                    class="form-control" id="siswa-nomor_induk" placeholder="Contoh: 2024001"></div>
            <div class="form-row">
                <div class="form-group"><label>Jenis Kelamin <span class="req">*</span></label><select
                        class="form-control" id="siswa-gender">
                        <option value="">-- Pilih --</option>
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select></div>
                <div class="form-group"><label>Kelas</label><select class="form-control" id="siswa-class">
                        <option value="">-- Pilih Kelas --</option>
                    </select></div>
            </div>
            <div class="form-row">
                <div class="form-group"><label>No. HP / WhatsApp</label><input type="text" class="form-control"
                        id="siswa-phone" placeholder="08xxxxxxxxxx"></div>
                <div class="form-group"><label>Status</label><select class="form-control" id="siswa-status">
                        <option value="Aktif">Aktif</option>
                        <option value="Tidak Aktif">Tidak Aktif</option>
                        <option value="Alumni">Alumni</option>
                    </select></div>
            </div>
            <div class="form-group"><label>Alamat</label><textarea class="form-control" id="siswa-address"
                    placeholder="Alamat lengkap..."></textarea></div>
            <div class="form-section-title">Akun Login</div>
            <div class="cred-box">
                <div class="cred-note"><svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>Catat dan sampaikan kepada yang bersangkutan.</div>
                <div class="form-group" style="margin-bottom:.8rem"><label>Email <span
                            class="req">*</span></label><input type="email" class="form-control" id="siswa-email"
                        placeholder="contoh@email.com"></div>
                <div class="form-row">
                    <div class="form-group" style="margin-bottom:0"><label>Username <span
                                class="req">*</span></label><input type="text" class="form-control"
                            id="siswa-username" placeholder="username_siswa">
                        <div class="form-hint">Tanpa spasi, huruf kecil.</div>
                    </div>
                    <div class="form-group" style="margin-bottom:0"><label>Password <span
                                class="req">*</span></label>
                        <div class="pw-wrap"><input type="password" class="form-control" id="siswa-password"
                                placeholder="Min. 6 karakter"><button type="button" class="pw-toggle"
                                onclick="togglePw('siswa-password',this)"><svg viewBox="0 0 24 24"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/><circle cx="12" cy="12" r="3"/></svg></button></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-foot">
            <button class="btn btn-secondary" onclick="closeModal('modal-siswa')">Batal</button>
            <button type="button" class="btn btn-primary" onclick="saveSiswa()"><svg viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>Simpan</button>
        </div>
    </div>
</div>
