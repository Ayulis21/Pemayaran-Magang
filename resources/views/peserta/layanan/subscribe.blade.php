<div class="app-content-header">
    <!--begin::Container-->
    <div class="container-fluid">
        <!--begin::Row-->
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-3">Pendaftaran <?= $layanan->name ?></h3>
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
                <!-- Card Detail Layanan -->
                <div class="card card-primary card-outline mb-4" style="box-shadow:none;border-top: 3px solid #ff5733;">
                    <div class="card-header">
                        <div class="card-title">Detail Layanan</div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="40%">Nama Layanan</th>
                                        <td>: <?= $layanan->name ?></td>
                                    </tr>
                                    <tr>
                                        <th>Deskripsi</th>
                                        <td style="white-space: pre-wrap;">: <?= $layanan->description ?></td>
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
                                            echo $typeLabels[$layanan->type] ?? $layanan->type;
                                            ?>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="40%">Harga</th>
                                        <td>: Rp <?= number_format($layanan->price, 0, ',', '.') ?></td>
                                    </tr>
                                    <tr>
                                        <th>Rekening Pembayaran</th>
                                        <td>: <?= $layanan->rek_tujuan ?></td>
                                    </tr>
                                    <tr>
                                        <th>Durasi</th>
                                        <td>: 
                                            <?php if($layanan->duration): ?>
                                                <?= $layanan->duration ?> 
                                                <?php
                                                $durationUnit = [
                                                    'daily' => 'hari',
                                                    'weekly' => 'minggu',
                                                    'monthly' => 'bulan',
                                                    'yearly' => 'tahun'
                                                ];
                                                echo $durationUnit[$layanan->type] ?? '';
                                                ?>
                                                <span class="text-muted">(Tidak dapat diubah)</span>
                                            <?php else: ?>
                                                Fleksibel (dapat ditentukan)
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end::Detail Layanan-->

                <!-- Card Form Pendaftaran -->
                <div class="card card-primary card-outline mb-4" style="box-shadow:none;border-top: 3px solid #30645b;">
                    <!--begin::Header-->
                    <div class="card-header">
                        <div class="card-title">Formulir Pendaftaran</div>
                    </div>
                    <!--end::Header-->

                    <!--begin::Form-->
                    <form method="post" enctype="multipart/form-data" action="">
                        <input type="hidden" name="layanan_id" value="<?= $layanan->id ?>">
                        
                        <!--begin::Body-->
                        <div class="card-body">
                            <!-- Data Pribadi -->
                            <h5 class="mb-3" style="color: #30645b;">Data Pribadi</h5>
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="nama_lengkap" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="ttl" class="form-label">Tempat, Tanggal Lahir <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="ttl" name="ttl" required placeholder="Contoh: Jakarta, 01 Januari 1990">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="jenis_kelamin" class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                                        <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
                                            <option value="">Pilih Jenis Kelamin</option>
                                            <option value="L">Laki-laki</option>
                                            <option value="P">Perempuan</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="no_wa" class="form-label">Nomor WhatsApp <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="no_wa" name="no_wa" required placeholder="Contoh: 081234567890">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                        <input type="email" class="form-control" id="email" name="email" required>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="alamat" class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                                        <textarea class="form-control" id="alamat" name="alamat" rows="3" required></textarea>
                                    </div>
                                </div>
                            </div>

                            <!-- Data Layanan -->
                            <h5 class="mb-3" style="color: #30645b;">Data Layanan</h5>
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="start_date" class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" id="start_date" name="start_date" required>
                                        <small class="text-muted">Masukan tanggal kamu mau mulai</small>
                                    </div>
                                </div>
                                <?php if($layanan->duration): ?>
                                    <!-- Jika durasi sudah fixed (tidak null) -->
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="duration_fixed" class="form-label">Durasi Layanan <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control bg-light" id="duration_fixed" value="<?= $layanan->duration ?> <?= $durationUnit[$layanan->type] ?? '' ?>" readonly>
                                            <input type="hidden" name="duration" value="<?= $layanan->duration ?>">
                                            <small class="text-muted">Durasi sudah ditentukan untuk layanan ini</small>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <!-- Jika durasi fleksibel (null) -->
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="duration" class="form-label">Durasi (dalam bulan) <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control" id="duration" name="duration" required 
                                                   min="1" step="1" 
                                                   placeholder="Masukkan durasi dalam bulan">
                                            <small class="text-muted">Minimal 1 bulan</small>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                
                                <!-- Informasi durasi -->
                                <div>
                                    <div class="alert alert-light border">
                                        <h6 class="alert-heading" style="font-size: 0.9rem;">Informasi Durasi:</h6>
                                        <ul class="mb-0" style="font-size: 0.85rem;">
                                            <?php if($layanan->duration): ?>
                                                <li>Durasi layanan sudah ditetapkan</li>
                                                <li>Anda tidak dapat mengubah durasi</li>
                                            <?php else: ?>
                                                <li>Anda dapat menentukan durasi layanan</li>
                                                <li>Durasi minimal 1 bulan</li>
                                                <li>Harga akan disesuaikan dengan durasi</li>
                                            <?php endif; ?>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <!-- Data Pendidikan -->
                            <h5 class="mb-3" style="color: #30645b;">Data Pendidikan</h5>
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="pendidikan_terakhir" class="form-label">Pendidikan Terakhir <span class="text-danger">*</span></label>
                                        <select class="form-select" id="pendidikan_terakhir" name="pendidikan_terakhir" required>
                                            <option value="">Pilih Pendidikan Terakhir</option>
                                            <option value="sma">SMA</option>
                                            <option value="smk">SMK</option>
                                            <option value="diploma">Diploma</option>
                                            <option value="s1">S1</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="instansi_pendidikan" class="form-label">Instansi Pendidikan <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="instansi_pendidikan" name="instansi_pendidikan" required placeholder="Contoh: Universitas Indonesia">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="program_studi" class="form-label">Program Studi (Opsional)</label>
                                        <input type="text" class="form-control" id="program_studi" name="program_studi" placeholder="Contoh: Teknik Informatika">
                                    </div>
                                </div>
                            </div>

                            <!-- Upload Dokumen -->
                            <h5 class="mb-3" style="color: #30645b;">Upload Dokumen</h5>
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="scan_identitas" class="form-label">Scan Identitas (KTP/SIM) <span class="text-danger">*</span></label>
                                        <input type="file" class="form-control" id="scan_identitas" name="scan_identitas" accept=".pdf,.jpg,.jpeg,.png" required>
                                        <div class="preview-container mt-2 d-none" id="preview-scan_identitas">
                                            <img src="" alt="Preview Scan Identitas" class="img-thumbnail" style="max-height: 150px;">
                                        </div>
                                        <small class="text-muted">Format: PDF, JPG, JPEG, PNG. Maks: 2MB</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="cv" class="form-label">Curriculum Vitae (CV) <span class="text-danger">*</span></label>
                                        <input type="file" class="form-control" id="cv" name="cv" accept=".pdf,.doc,.docx" required>
                                        <div class="preview-container mt-2 d-none" id="preview-cv">
                                            <span class="badge bg-primary">File PDF/DOC terpilih</span>
                                        </div>
                                        <small class="text-muted">Format: PDF, DOC, DOCX. Maks: 5MB</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="surat_pengantar_magang" class="form-label">Surat Pengantar Magang (Opsional)</label>
                                        <input type="file" class="form-control" id="surat_pengantar_magang" name="surat_pengantar_magang" accept=".pdf,.jpg,.jpeg,.png">
                                        <div class="preview-container mt-2 d-none" id="preview-surat_pengantar_magang">
                                            <img src="" alt="Preview Surat Pengantar" class="img-thumbnail" style="max-height: 150px;">
                                        </div>
                                        <small class="text-muted">Format: PDF, JPG, JPEG, PNG. Maks: 2MB</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="pas_foto" class="form-label">Pas Foto (Opsional)</label>
                                        <input type="file" class="form-control" id="pas_foto" name="pas_foto" accept=".jpg,.jpeg,.png">
                                        <div class="preview-container mt-2 d-none" id="preview-pas_foto">
                                            <img src="" alt="Preview Pas Foto" class="img-thumbnail" style="max-height: 150px;">
                                        </div>
                                        <small class="text-muted">Format: JPG, JPEG, PNG. Maks: 1MB</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Catatan -->
                            <div class="alert alert-info">
                                <h6 class="alert-heading">Informasi:</h6>
                                <ul class="mb-0">
                                    <li>Field dengan tanda <span class="text-danger">*</span> wajib diisi</li>
                                    <li>Pastikan data yang diisi sesuai dengan dokumen asli</li>
                                    <li>File yang diupload harus jelas dan terbaca</li>
                                    <li>Setelah submit, proses verifikasi akan memakan waktu 1-3 hari kerja</li>
                                    <?php if($layanan->duration): ?>
                                        <li>Durasi layanan sudah ditetapkan dan tidak dapat diubah</li>
                                    <?php else: ?>
                                        <li>Durasi dapat Anda tentukan sendiri dengan minimal 1 bulan</li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        </div>
                        <!--end::Body-->

                        <!--begin::Footer-->
                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary btn-sm" style="background:#30645b;border-color:#30645b;">Daftar Sekarang</button>
                            <button type="reset" class="btn btn-secondary btn-sm">Reset Form</button>
                            <a type="button" class="btn btn-outline-secondary btn-sm" href="/peserta/layanan">Lihat Layanan Lain</a>
                        </div>
                        <!--end::Footer-->
                    </form>
                    <!--end::Form-->
                </div>
                <!--end::Form Pendaftaran-->
            </div>
            <!-- /.Start col -->
        </div>
        <!-- /.row (main row) -->
    </div>
    <!--end::Container-->
</div>
<!--end::App Content-->

<!-- JavaScript untuk Preview Gambar -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Fungsi untuk preview gambar
    function setupImagePreview(inputId, previewId) {
        const input = document.getElementById(inputId);
        const previewContainer = document.getElementById(previewId);
        
        if (input && previewContainer) {
            input.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    if (file.type.startsWith('image/')) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            const img = previewContainer.querySelector('img');
                            img.src = e.target.result;
                            previewContainer.classList.remove('d-none');
                        }
                        reader.readAsDataURL(file);
                    } else if (file.type === 'application/pdf') {
                        previewContainer.innerHTML = '<span class="badge bg-danger">File PDF terpilih: ' + file.name + '</span>';
                        previewContainer.classList.remove('d-none');
                    } else if (file.type.includes('document')) {
                        previewContainer.innerHTML = '<span class="badge bg-primary">File DOC terpilih: ' + file.name + '</span>';
                        previewContainer.classList.remove('d-none');
                    }
                } else {
                    previewContainer.classList.add('d-none');
                }
            });
        }
    }

    // Setup preview untuk semua file input
    setupImagePreview('scan_identitas', 'preview-scan_identitas');
    setupImagePreview('cv', 'preview-cv');
    setupImagePreview('surat_pengantar_magang', 'preview-surat_pengantar_magang');
    setupImagePreview('pas_foto', 'preview-pas_foto');

    // Validasi file size
    const fileInputs = document.querySelectorAll('input[type="file"]');
    fileInputs.forEach(input => {
        input.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const maxSize = this.accept.includes('.jpg,.jpeg,.png') ? 
                    (this.id === 'pas_foto' ? 1 : 2) * 1024 * 1024 : // 1MB untuk pas_foto, 2MB untuk lainnya
                    5 * 1024 * 1024; // 5MB untuk PDF/DOC
                
                if (file.size > maxSize) {
                    alert(`File ${file.name} terlalu besar. Maksimum ukuran: ${maxSize/(1024*1024)}MB`);
                    this.value = '';
                    const previewId = 'preview-' + this.id;
                    const previewContainer = document.getElementById(previewId);
                    if (previewContainer) {
                        previewContainer.classList.add('d-none');
                    }
                }
            }
        });
    });
});
</script>

<style>
.preview-container img {
    max-width: 100%;
    height: auto;
    border: 1px solid #dee2e6;
    border-radius: 5px;
}
.form-label {
    font-weight: 500;
    margin-bottom: 0.3rem;
}
</style>