<div class="modal-overlay" id="modal-detail-absensi">
    <div class="modal">
        <div class="modal-head">
            <h2>Detail Absensi Siswa</h2>
            <button class="modal-close" onclick="closeModal('modal-detail-absensi')"><svg viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
        </div>
        <div class="modal-body">
            <div class="form-group">
                <label>Informasi Absensi</label>
                <div class="form-hint" id="detail-absensi-info">-</div>
            </div>
            <div class="absensi-detail-grid">
                <div class="absensi-detail-card">
                    <div class="num" id="detail-hadir">0</div>
                    <div class="lbl">Hadir</div>
                </div>
                <div class="absensi-detail-card">
                    <div class="num" id="detail-izin">0</div>
                    <div class="lbl">Izin</div>
                </div>
                <div class="absensi-detail-card">
                    <div class="num" id="detail-sakit">0</div>
                    <div class="lbl">Sakit</div>
                </div>
                <div class="absensi-detail-card">
                    <div class="num" id="detail-alpa">0</div>
                    <div class="lbl">Alpa</div>
                </div>
            </div>
            <div class="absensi-detail-table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Nama Siswa</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="detail-absensi-body">
                        <tr class="empty-row">
                            <td colspan="2">Belum ada detail siswa.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="modal-foot">
            <button class="btn btn-secondary" onclick="closeModal('modal-detail-absensi')">Tutup</button>
        </div>
    </div>
</div>
