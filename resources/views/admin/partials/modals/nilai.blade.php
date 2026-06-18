<div class="modal-overlay" id="modal-nilai">
    <div class="modal modal-wide">
        <div class="modal-head">
            <h2 id="modal-nilai-title">Input Nilai Siswa</h2>
            <button class="modal-close" onclick="closeModal('modal-nilai')"><svg viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
        </div>
        <div class="modal-body">
            <div class="form-row-3">
                <div class="form-group">
                    <label>Kelas</label>
                    <select class="form-control" id="nilai-kelas" onchange="loadSiswaForNilaiModal()">
                        <option value="">-- Semua Kelas --</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Siswa <span class="req">*</span></label>
                    <select class="form-control" id="nilai-siswa">
                        <option value="">-- Pilih Siswa --</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Tahun Ajaran</label>
                    <input type="text" class="form-control" id="nilai-tahun-ajaran" placeholder="2024/2025">
                </div>
            </div>

            <div class="modal-tabs">
                <button class="modal-tab-btn active" onclick="switchNilaiTab('akademik',this)"><svg viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>Nilai Akademik</button>
                <button class="modal-tab-btn" onclick="switchNilaiTab('hafalan',this)"><svg viewBox="0 0 24 24"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>Hafalan Surat</button>
                <button class="modal-tab-btn" onclick="switchNilaiTab('rekap',this)"><svg viewBox="0 0 24 24"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>Rekap</button>
            </div>

            {{-- TAB: Nilai Akademik --}}
            <div class="tab-pane active" id="tab-akademik">
                <div class="raport-table-wrap">
                    <table class="raport-table">
                        <thead>
                            <tr>
                                <th class="sn">No</th>
                                <th>Bidang Studi</th>
                                <th style="width:72px;text-align:center">Sem I</th>
                                <th style="width:72px;text-align:center">Sem II</th>
                                <th>Saran Peningkatan</th>
                            </tr>
                        </thead>
                        <tbody id="raport-bidang-body"></tbody>
                        <tfoot>
                            <tr>
                                <td colspan="2" style="text-align:right;font-size:11px;color:var(--muted)">Jumlah Nilai</td>
                                <td id="total-sem1" style="text-align:center">-</td>
                                <td id="total-sem2" style="text-align:center">-</td>
                                <td></td>
                            </tr>
                            <tr>
                                <td colspan="2" style="text-align:right;font-size:11px;color:var(--muted)">Rata-rata</td>
                                <td id="avg-sem1" style="text-align:center;color:var(--leaf)">-</td>
                                <td id="avg-sem2" style="text-align:center;color:var(--leaf)">-</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            {{-- TAB: Hafalan Surat --}}
            <div class="tab-pane" id="tab-hafalan">
                <div class="raport-table-wrap">
                    <table class="raport-table">
                        <thead>
                            <tr>
                                <th class="sn">No</th>
                                <th>Nama Surat</th>
                                <th style="width:130px">Semester I</th>
                                <th style="width:130px">Semester II</th>
                            </tr>
                        </thead>
                        <tbody id="raport-hafalan-body"></tbody>
                    </table>
                </div>
            </div>

            {{-- TAB: Rekap --}}
            <div class="tab-pane" id="tab-rekap">
                <div class="form-row">
                    <div class="form-group">
                        <label>Ranking Semester I</label>
                        <input type="text" class="form-control" id="rekap-ranking-sem1" placeholder="contoh: 3">
                    </div>
                    <div class="form-group">
                        <label>Ranking Semester II</label>
                        <input type="text" class="form-control" id="rekap-ranking-sem2" placeholder="contoh: 2">
                    </div>
                </div>
                <div class="form-group">
                    <label>Praktek Ibadah / Sholat</label>
                    <input type="text" class="form-control" id="rekap-praktek" placeholder="contoh: Baik">
                </div>
                <div class="form-row-3">
                    <div class="form-group">
                        <label>Sakit (hari)</label>
                        <input type="number" class="form-control" id="rekap-sakit" min="0" placeholder="0">
                    </div>
                    <div class="form-group">
                        <label>Izin (hari)</label>
                        <input type="number" class="form-control" id="rekap-izin" min="0" placeholder="0">
                    </div>
                    <div class="form-group">
                        <label>Alpa (hari)</label>
                        <input type="number" class="form-control" id="rekap-alpa" min="0" placeholder="0">
                    </div>
                </div>
                <div class="form-group">
                    <label>Catatan / Saran Umum</label>
                    <textarea class="form-control" id="rekap-saran" rows="3" placeholder="Catatan untuk orang tua..."></textarea>
                </div>
            </div>
        </div>
        <div class="modal-foot">
            <button class="btn btn-secondary" onclick="closeModal('modal-nilai')">Batal</button>
            <button type="button" class="btn btn-primary" onclick="saveNilai()"><svg viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>Simpan Nilai</button>
        </div>
    </div>
</div>
