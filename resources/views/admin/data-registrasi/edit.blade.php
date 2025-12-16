<div class="app-content-header">
    <!--begin::Container-->
    <div class="container-fluid">
        <!--begin::Row-->
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-3">Detail Registrasi #<?= $langganan->id ?></h3>
            </div>
        </div>
        <!--end::Row-->
    </div>
    <!--end::Container-->
</div>
<!--end::App Content Header-->

<!--begin::App Content-->
<div class="app-content">
    <!--begin::Container-->
    <div class="container-fluid">
        <!--begin::Row-->
        <div class="row">
            <!-- Start col -->
            <div class="col-lg-12 col-12 connectedSortable">
                <!-- Card Info Status -->
                <div class="card mb-4" style="box-shadow:none;border-top: 3px solid #ff5733;">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="40%">Nama Peserta</th>
                                        <td>: <?= $langganan->nama_lengkap ?></td>
                                    </tr>
                                    <tr>
                                        <th>Layanan</th>
                                        <td>: <?= $langganan->layanan->name ?></td>
                                    </tr>
                                    <tr>
                                        <th>Tanggal Daftar</th>
                                        <td>: <?= date('d-m-Y', strtotime($langganan->created_at)) ?></td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="40%">ID Pendaftaran</th>
                                        <td>: <?= $langganan->id ?></td>
                                    </tr>
                                    <tr>
                                        <th>Total Tagihan</th>
                                        <td>: Rp <?= number_format($langganan->total_tagihan, 0, ',', '.') ?></td>
                                    </tr>
                                    <tr>
                                        <th>Durasi</th>
                                        <td>: <?= $langganan->duration ?> bulan</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card Detail Layanan -->
                <div class="card card-primary card-outline mb-4" style="box-shadow:none;border-top: 3px solid #30645b;">
                    <div class="card-header">
                        <div class="card-title">Detail Layanan</div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="40%">Nama Layanan</th>
                                        <td>: <?= $langganan->layanan->name ?></td>
                                    </tr>
                                    <tr>
                                        <th>Deskripsi</th>
                                        <td style="white-space: pre-wrap;">: <?= $langganan->layanan->description ?></td>
                                    </tr>
                                    <tr>
                                        <th>Tipe Layanan</th>
                                        <td>: 
                                            <?php
                                            $typeLabels = [
                                                'daily' => 'Perhari',
                                                'weekly' => 'Perminggu', 
                                                'monthly' => 'Perbulan',
                                                'yearly' => 'Pertahun'
                                            ];
                                            echo $typeLabels[$langganan->layanan->type] ?? $langganan->layanan->type;
                                            ?>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="40%">Harga Perbulan</th>
                                        <td>: Rp <?= number_format($langganan->layanan->price, 0, ',', '.') ?></td>
                                    </tr>
                                    <tr>
                                        <th>Rekening Pembayaran</th>
                                        <td>: <?= $langganan->layanan->rek_tujuan ?></td>
                                    </tr>
                                    <tr>
                                        <th>Periode Magang</th>
                                        <td>: 
                                            <?= date('d-m-Y', strtotime($langganan->start_date)) ?> 
                                            s/d 
                                            <?= date('d-m-Y', strtotime($langganan->end_date)) ?>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end::Detail Layanan-->

                <!-- Card Data Pendaftaran -->
                <div class="card card-primary card-outline mb-4" style="box-shadow:none;border-top: 3px solid #30645b;">
                    <!--begin::Header-->
                    <div class="card-header">
                        <div class="card-title">Data Pendaftaran</div>
                    </div>
                    <!--end::Header-->

                    <!--begin::Form-->
                    <form method="post">
                        <!--begin::Body-->
                        <div class="card-body">
                            <!-- Data Pribadi -->
                            <h5 class="mb-3" style="color: #30645b;">Data Pribadi</h5>
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Nama Lengkap</label>
                                        <input type="text" class="form-control bg-light" value="<?= $langganan->nama_lengkap ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Tempat, Tanggal Lahir</label>
                                        <input type="text" class="form-control bg-light" value="<?= $langganan->ttl ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Jenis Kelamin</label>
                                        <input type="text" class="form-control bg-light" 
                                               value="<?= $langganan->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Nomor WhatsApp</label>
                                        <input type="text" class="form-control bg-light" value="<?= $langganan->no_wa ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="text" class="form-control bg-light" value="<?= $langganan->email ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Alamat Lengkap</label>
                                        <textarea class="form-control bg-light" rows="3" readonly><?= $langganan->alamat ?></textarea>
                                    </div>
                                </div>
                            </div>

                            <!-- Status Pendaftaran (Bisa diubah) -->
                            <h5 class="mb-3" style="color: #30645b;">Status Pendaftaran</h5>
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                        <select class="form-select" id="status" name="status" required>
                                            <option value="pending" <?= $langganan->status == 'active' ? 'selected' : '' ?>>Active</option>
                                            <option value="pending" <?= $langganan->status == 'nonactive' ? 'selected' : '' ?>>Nonactive</option>
                                            <option value="pending" <?= $langganan->status == 'pending' ? 'selected' : '' ?>>Pending</option>
                                            <option value="approved" <?= $langganan->status == 'approved' ? 'selected' : '' ?>>Approved</option>
                                            <option value="rejected" <?= $langganan->status == 'rejected' ? 'selected' : '' ?>>Rejected</option>
                                        </select>
                                        <small class="text-muted">Admin dapat mengubah status pendaftaran</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="alert alert-info">
                                        <h6 class="alert-heading" style="font-size: 0.9rem;">Informasi Status:</h6>
                                        <ul class="mb-0" style="font-size: 0.85rem;">
                                            <li><strong>Pending</strong>: Menunggu verifikasi</li>
                                            <li><strong>Approved</strong>: Diterima, menunggu pembayaran</li>
                                            <li><strong>Rejected</strong>: Ditolak</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <!-- Data Pendidikan -->
                            <h5 class="mb-3" style="color: #30645b;">Data Pendidikan</h5>
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Pendidikan Terakhir</label>
                                        <?php
                                        $pendidikanLabels = [
                                            'sma' => 'SMA',
                                            'smk' => 'SMK',
                                            'diploma' => 'Diploma',
                                            's1' => 'S1'
                                        ];
                                        $pendidikan = $pendidikanLabels[$langganan->pendidikan_terakhir] ?? ucfirst($langganan->pendidikan_terakhir);
                                        ?>
                                        <input type="text" class="form-control bg-light" value="<?= $pendidikan ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Instansi Pendidikan</label>
                                        <input type="text" class="form-control bg-light" value="<?= $langganan->instansi_pendidikan ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Program Studi</label>
                                        <input type="text" class="form-control bg-light" value="<?= $langganan->program_studi ?>" readonly>
                                    </div>
                                </div>
                            </div>

                            <!-- Dokumen Pendaftaran -->
                            <h5 class="mb-3" style="color: #30645b;">Dokumen Pendaftaran</h5>
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Scan Identitas (KTP/SIM)</label>
                                        <?php if($langganan->scan_identitas): ?>
                                            <div class="input-group">
                                                <input type="text" class="form-control bg-light" value="<?= $langganan->scan_identitas ?>" readonly>
                                                <a href="/uploads/<?= $langganan->scan_identitas ?>" target="_blank" class="btn btn-outline-primary btn_">
                                                    <i class="bi bi-eye"></i> Lihat
                                                </a>
                                            </div>
                                        <?php else: ?>
                                            <input type="text" class="form-control bg-light" value="Belum diupload" readonly>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Curriculum Vitae (CV)</label>
                                        <?php if($langganan->cv): ?>
                                            <div class="input-group">
                                                <input type="text" class="form-control bg-light" value="<?= $langganan->cv ?>" readonly>
                                                <a href="/uploads/<?= $langganan->cv ?>" target="_blank" class="btn btn-outline-primary btn_">
                                                    <i class="bi bi-eye"></i> Lihat
                                                </a>
                                            </div>
                                        <?php else: ?>
                                            <input type="text" class="form-control bg-light" value="Belum diupload" readonly>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Surat Pengantar Magang</label>
                                        <?php if($langganan->surat_pengantar_magang): ?>
                                            <div class="input-group">
                                                <input type="text" class="form-control bg-light" value="<?= $langganan->surat_pengantar_magang ?>" readonly>
                                                <a href="/uploads/<?= $langganan->surat_pengantar_magang ?>" target="_blank" class="btn btn-outline-primary btn_">
                                                    <i class="bi bi-eye"></i> Lihat
                                                </a>
                                            </div>
                                        <?php else: ?>
                                            <input type="text" class="form-control bg-light" value="Tidak diupload" readonly>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Pas Foto</label>
                                        <?php if($langganan->pas_foto): ?>
                                            <div class="input-group">
                                                <input type="text" class="form-control bg-light" value="<?= $langganan->pas_foto ?>" readonly>
                                                <a href="/uploads/<?= $langganan->pas_foto ?>" target="_blank" class="btn btn-outline-primary btn_">
                                                    <i class="bi bi-eye"></i> Lihat
                                                </a>
                                            </div>
                                        <?php else: ?>
                                            <input type="text" class="form-control bg-light" value="Tidak diupload" readonly>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Data User -->
                            <h5 class="mb-3" style="color: #30645b;">Data Akun User</h5>
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Username</label>
                                        <input type="text" class="form-control bg-light" value="<?= $langganan->user->username ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Email User</label>
                                        <input type="text" class="form-control bg-light" value="<?= $langganan->user->email ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Role</label>
                                        <input type="text" class="form-control bg-light" value="<?= ucfirst($langganan->user->role) ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Status Akun</label>
                                        <input type="text" class="form-control bg-light" value="<?= ucfirst($langganan->user->status) ?>" readonly>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--end::Body-->

                        <!--begin::Footer-->
                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary btn-sm" style="background:#30645b;border-color:#30645b;">
                                <i class="fas fa-save"></i> Update Status
                            </button>
                            <a type="button" class="btn btn-outline-secondary btn-sm" href="/admin/registrasi">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                        <!--end::Footer-->
                    </form>
                    <!--end::Form-->
                </div>
                <!--end::Data Pendaftaran-->
            </div>
            <!-- /.Start col -->
        </div>
        <!-- /.row (main row) -->
    </div>
    <!--end::Container-->
</div>
<!--end::App Content-->

<style>
.form-label {
    font-weight: 500;
    margin-bottom: 0.3rem;
}
.input-group .btn {
    border-top-left-radius: 0;
    border-bottom-left-radius: 0;
}
.btn_{
    display: flex;
    gap: 5px;
    align-items: center;
}
</style>