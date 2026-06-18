<div class="modal-overlay" id="modal-profil">
    <div class="modal">
        <div class="modal-head">
            <h2>Edit Profil</h2>
            <button type="button" class="modal-close" onclick="closeModal('modal-profil')"><svg viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
        </div>
        <div class="modal-body">
            <div class="profil-top">
                <div class="profil-av" id="profil-av-letter">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <div>
                    <div class="profil-meta-name" id="profil-display-name">{{ auth()->user()->name }}</div>
                    <div class="profil-meta-role" id="profil-display-email">{{ auth()->user()->email }} · Siswa</div>
                </div>
            </div>
            <div class="form-section-title">Informasi Akun</div>
            <div class="form-group">
                <label>Nama Lengkap <span class="req">*</span></label>
                <input type="text" class="form-control" id="profil-name" value="{{ auth()->user()->name }}">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Email <span class="req">*</span></label>
                    <input type="email" class="form-control" id="profil-email" value="{{ auth()->user()->email }}">
                </div>
                <div class="form-group">
                    <label>No. HP</label>
                    <input type="text" class="form-control" id="profil-phone" value="{{ auth()->user()->phone ?? '' }}" placeholder="08xxxxxxxxxx">
                </div>
            </div>
            <div class="form-section-title">Ubah Password</div>
            <div class="cred-box">
                <div class="cred-note"><svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>Kosongkan jika tidak ingin mengubah password.</div>
                <div class="form-row">
                    <div class="form-group" style="margin-bottom:0">
                        <label>Password Lama</label>
                        <div class="pw-wrap">
                            <input type="password" class="form-control" id="profil-pw-lama" placeholder="Password saat ini">
                            <button type="button" class="pw-toggle" onclick="togglePw('profil-pw-lama',this)"><svg viewBox="0 0 24 24"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/><circle cx="12" cy="12" r="3"/></svg></button>
                        </div>
                    </div>
                    <div class="form-group" style="margin-bottom:0">
                        <label>Password Baru</label>
                        <div class="pw-wrap">
                            <input type="password" class="form-control" id="profil-pw-baru" placeholder="Min. 6 karakter">
                            <button type="button" class="pw-toggle" onclick="togglePw('profil-pw-baru',this)"><svg viewBox="0 0 24 24"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/><circle cx="12" cy="12" r="3"/></svg></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-foot">
            <button type="button" class="btn btn-secondary" onclick="closeModal('modal-profil')">Batal</button>
            <button type="button" class="btn btn-primary" onclick="saveProfile()"><svg viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>Simpan Perubahan</button>
        </div>
    </div>
</div>
