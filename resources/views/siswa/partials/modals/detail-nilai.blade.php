<div class="modal-overlay" id="modal-detail-nilai">
    <div class="modal modal-wide">
        <div class="modal-head">
            <h2 id="detail-nilai-title">Detail Nilai Siswa</h2>
            <button type="button" class="modal-close" onclick="closeModal('modal-detail-nilai')"><svg viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
        </div>
        <div class="modal-body">
            <div class="detail-info-bar">
                <div>
                    <span class="detail-label">Siswa</span>
                    <strong id="detail-siswa">-</strong>
                </div>
                <div>
                    <span class="detail-label">Kelas</span>
                    <strong id="detail-kelas">-</strong>
                </div>
                <div>
                    <span class="detail-label">Tahun Ajaran</span>
                    <strong id="detail-tahun">-</strong>
                </div>
            </div>

            <div class="modal-tabs">
                <button type="button" class="modal-tab-btn active" onclick="switchDetailTab('akademik',this)"><svg viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>Nilai Akademik</button>
                <button type="button" class="modal-tab-btn" onclick="switchDetailTab('hafalan',this)"><svg viewBox="0 0 24 24"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>Hafalan Surat</button>
                <button type="button" class="modal-tab-btn" onclick="switchDetailTab('rekap',this)"><svg viewBox="0 0 24 24"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>Rekap</button>
            </div>

            <div class="tab-pane active" id="detail-tab-akademik">
                <div class="raport-table-wrap">
                    <table class="raport-table">
                        <thead>
                            <tr>
                                <th class="sn">No</th>
                                <th>Bidang Studi</th>
                                <th style="width:90px;text-align:center">Sem I</th>
                                <th style="width:90px;text-align:center">Sem II</th>
                                <th>Saran Peningkatan</th>
                            </tr>
                        </thead>
                        <tbody id="detail-bidang-body"></tbody>
                        <tfoot>
                            <tr>
                                <td colspan="2" style="text-align:right;font-size:11px;color:var(--muted)">Rata-rata</td>
                                <td id="detail-avg1" style="text-align:center;color:var(--leaf);font-weight:700">-</td>
                                <td id="detail-avg2" style="text-align:center;color:var(--leaf);font-weight:700">-</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div class="tab-pane" id="detail-tab-hafalan">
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
                        <tbody id="detail-hafalan-body"></tbody>
                        <tfoot>
                            <tr>
                                <td colspan="2" style="text-align:right;font-size:11px;color:var(--muted)">Hafal Sem I</td>
                                <td id="detail-hfl1" style="text-align:center;color:var(--leaf);font-weight:700">0/30</td>
                                <td></td>
                            </tr>
                            <tr>
                                <td colspan="2" style="text-align:right;font-size:11px;color:var(--muted)">Hafal Sem II</td>
                                <td></td>
                                <td id="detail-hfl2" style="text-align:center;color:var(--leaf);font-weight:700">0/30</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div class="tab-pane" id="detail-tab-rekap">
                <div id="detail-rekap-body"></div>
            </div>
        </div>
        <div class="modal-foot">
            <button type="button" class="btn btn-secondary" onclick="closeModal('modal-detail-nilai')">Tutup</button>
        </div>
    </div>
</div>
