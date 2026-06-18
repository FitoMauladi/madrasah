<div class="modal-overlay" id="modal-guru">
    <div class="modal">
        <div class="modal-head">
            <h2 id="modal-guru-title">Tambah Data Guru</h2>
            <button class="modal-close" onclick="closeModal('modal-guru')"><svg viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
        </div>
        <div class="modal-body">
            <div class="form-section-title">Data Diri</div>
            <div class="form-group"><label>Nama Lengkap <span class="req">*</span></label><input type="text"
                    class="form-control" id="guru-name" placeholder="Contoh: Budi Santoso, S.Pd"></div>
            <div class="form-group"><label>Nomor Induk Pegawai (NIP)</label><input type="text"
                    class="form-control" id="guru-nomor_induk" placeholder="Contoh: 198501012010011001"></div>
            <div class="form-row">
                <div class="form-group"><label>Jenis Kelamin <span class="req">*</span></label><select
                        class="form-control" id="guru-gender">
                        <option value="">-- Pilih --</option>
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select></div>
                <div class="form-group"><label>No. HP / WhatsApp</label><input type="text" class="form-control"
                        id="guru-phone" placeholder="08xxxxxxxxxx"></div>
            </div>
            <div class="form-group"><label>Mata Pelajaran Diampu</label><select class="form-control"
                    id="guru-mapel">
                    <option value="">-- Pilih Mata Pelajaran --</option>
                </select></div>
            <div class="form-group"><label>Alamat</label><textarea class="form-control" id="guru-address"
                    placeholder="Alamat lengkap..."></textarea></div>
            <div class="form-group"><label>Status</label><select class="form-control" id="guru-status">
                    <option value="Aktif">Aktif</option>
                    <option value="Tidak Aktif">Tidak Aktif</option>
                </select></div>
            <div class="form-section-title">Akun Login</div>
            <div class="cred-box">
                <div class="cred-note"><svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>Catat dan sampaikan kepada yang bersangkutan.</div>
                <div class="form-group" style="margin-bottom:.8rem"><label>Email <span
                            class="req">*</span></label><input type="email" class="form-control" id="guru-email"
                        placeholder="contoh@email.com"></div>
                <div class="form-row">
                    <div class="form-group" style="margin-bottom:0"><label>Username <span
                                class="req">*</span></label><input type="text" class="form-control"
                            id="guru-username" placeholder="username_guru">
                        <div class="form-hint">Tanpa spasi, huruf kecil.</div>
                    </div>
                    <div class="form-group" style="margin-bottom:0"><label>Password <span
                                class="req">*</span></label>
                        <div class="pw-wrap"><input type="password" class="form-control" id="guru-password"
                                placeholder="Min. 6 karakter"><button type="button" class="pw-toggle"
                                onclick="togglePw('guru-password',this)"><svg viewBox="0 0 24 24"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/><circle cx="12" cy="12" r="3"/></svg></button></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-foot">
            <button class="btn btn-secondary" onclick="closeModal('modal-guru')">Batal</button>
            <button type="button" class="btn btn-primary" onclick="saveGuru()"><svg viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>Simpan</button>
        </div>
    </div>
</div>
