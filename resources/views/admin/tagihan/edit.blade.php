<div class="app-content-header"> <!--begin::Container-->
    <div class="container-fluid"> <!--begin::Row-->
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-3">Detail Tagihan</h3>
            </div>
        </div> <!--end::Row-->
    </div> <!--end::Container-->
</div> <!--end::App Content Header--> <!--begin::App Content-->
<div class="app-content"> <!--begin::Container-->
    <div class="container-fluid">
        <!--begin::Row-->
        <div class="row"> <!-- Start col -->
            <div class="col-lg-12 col-12 connectedSortable">
                <div class="card card-primary card-outline mb-4" style="box-shadow:none;border-top: 3px solid #ff5733;"> <!--begin::Header-->
                    <div class="card-header">
                        <div class="card-title">Informasi Tagihan</div>
                    </div> <!--end::Header--> <!--begin::Form-->
                    <form method="post" enctype="multipart/form-data"> <!--begin::Body-->
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Nama Peserta</label>
                                <input type="text" class="form-control" value="<?= $tagihan['langganan']['user']['name'] ?>" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="text" class="form-control" value="<?= $tagihan['langganan']['user']['email'] ?>" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nomor WhatsApp</label>
                                <input type="text" class="form-control" value="<?= $tagihan['langganan']['user']['wa_number'] ?>" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Layanan</label>
                                <input type="text" class="form-control" value="<?= $tagihan['langganan']['layanan']['name'] ?>" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Deskripsi Layanan</label>
                                <textarea class="form-control" readonly><?= $tagihan['langganan']['layanan']['description'] ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Harga</label>
                                <input type="text" class="form-control" value="Rp <?= number_format($tagihan['langganan']['layanan']['price'], 0, ',', '.') ?>" readonly>
                            </div>
                            <div class="mb-3"> <label for="durasi" class="form-label">Durasi</label> <input type="text" class="form-control" aria-describedby="emailHelp" value="<?= $tagihan['langganan']['duration'] ?> bulan" readonly>
                            </div>
                            <div class="mb-3"> <label for="total_tagihan" class="form-label">Total Tagihan</label> <input type="text" class="form-control" aria-describedby="emailHelp" value="Rp <?= number_format($tagihan['langganan']['total_tagihan']) ?>" readonly>
                            </div>
                            <div class="mb-3"> <label for="tagihan_dibayar" class="form-label">Tagihan Dibayar</label> <input type="text" class="form-control" aria-describedby="emailHelp" value="Rp <?= number_format($tagihan['langganan']['total_dibayar']) ?>" readonly>
                            </div>
                            <div class="mb-3"> <label for="sisah_tagihan" class="form-label">Sisah Tagihan</label> <input type="text" class="form-control" aria-describedby="emailHelp" value="Rp <?= number_format($tagihan['langganan']['sisah_tagihan']) ?>" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Periode Langganan</label>
                                <input type="text" class="form-control" value="<?= date('d M Y', strtotime($tagihan['langganan']['start_date'])) ?> - <?= date('d M Y', strtotime($tagihan['langganan']['end_date'])) ?>" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Status Langganan</label>
                                <input type="text" class="form-control" value="<?= $tagihan['langganan']['status'] === 'nonactive' ? 'Tidak Aktif' : 'Aktif' ?>" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Status Pembayaran</label>
                                <input type="text" class="form-control" value="<?= ucfirst($tagihan['status']) ?>" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tanggal Pembuatan</label>
                                <input type="text" class="form-control" value="<?= $tagihan['created_at'] ?>" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tanggal Update</label>
                                <input type="text" class="form-control" value="<?= $tagihan['updated_at'] ?>" readonly>
                            </div>
                            <?php if(isset($tagihan['payment_url'])): ?>
                            <div class="mb-3">
                                <label class="form-label">Nominal Dibayar</label>
                                <input type="text" class="form-control" value="Rp <?= number_format($tagihan['nominal']) ?>" readonly>
                            </div>
                            <div class="mb-3">
                                <label for="bukti_pembayaran_gambar" class="form-label">Bukti Pembayaran</label>
                                <div>
                                    <img src="/uploads/<?= $tagihan['payment_url'] ?>">
                                </div>
                            </div>
                            <?php endif ?>
                            <!-- Admin Status Update Section -->
                            <div class="mb-3" name="status_update_section">
                                <label for="status" class="form-label">Update Status Pembayaran</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="pending" <?= $tagihan['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                                    <option value="success" <?= $tagihan['status'] === 'success' ? 'selected' : '' ?>>Success</option>
                                    <option value="canceled" <?= $tagihan['status'] === 'canceled' ? 'selected' : '' ?>>Canceled</option>
                                </select>
                            </div>
                        </div> <!--end::Body--> <!--begin::Footer-->
                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary btn-sm" style="background:#30645b;border-color:#30645b;">Simpan Perubahan</button>
                            <a type="submit" class="btn btn-secondary btn-sm" href="/admin/tagihan">Kembali</a>
                        </div> <!--end::Footer-->
                    </form> <!--end::Form-->
                </div> <!--end::Quick Example-->
            </div> <!-- /.Start col -->
        </div> <!-- /.row (main row) -->
    </div> <!--end::Container-->
</div> <!--end::App Content-->