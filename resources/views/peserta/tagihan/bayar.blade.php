<div class="app-content-header"> <!--begin::Container-->
    <div class="container-fluid"> <!--begin::Row-->
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-3">Bayar Tagihan</h3>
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
                        <div class="card-title">Detail data tagihan</div>
                    </div> <!--end::Header--> <!--begin::Form-->
                    <form method="post" enctype="multipart/form-data"> <!--begin::Body-->
                        <div class="card-body">
                            <div class="mb-3"> <label for="name" class="form-label">Nama Layanan</label> <input type="text" class="form-control" id="name" aria-describedby="emailHelp" value="<?= $tagihan->langganan->layanan->name ?>" readonly>
                            </div>
                            <div class="mb-3"> <label for="name" class="form-label">Deskripsi Layanan</label> <input type="text" class="form-control" id="name" aria-describedby="emailHelp" value="<?= $tagihan->langganan->layanan->description ?>" readonly>
                            </div>
                            <div class="mb-3"> <label for="name" class="form-label">Tipe Layanan</label> <input type="text" class="form-control" id="name" aria-describedby="emailHelp" value="<?= $tagihan->langganan->layanan->type ?>" readonly>
                            </div>
                            <div class="mb-3"> <label for="name" class="form-label">Harga Layanan</label> <input type="text" class="form-control" id="name" aria-describedby="emailHelp" value="Rp <?= number_format($tagihan->langganan->layanan->price) ?>" readonly>
                            </div>
                            <div class="mb-3"> <label for="durasi" class="form-label">Durasi</label> <input type="text" class="form-control" id="durasi" aria-describedby="emailHelp" value="<?= $tagihan->langganan->duration ?> bulan" readonly>
                            </div>
                            <div class="mb-3"> <label for="total_tagihan" class="form-label">Total Tagihan</label> <input type="text" class="form-control" id="total_tagihan" aria-describedby="emailHelp" value="Rp <?= number_format($tagihan->langganan->total_tagihan) ?>" readonly>
                            </div>
                            <div class="mb-3"> <label for="tagihan_dibayar" class="form-label">Tagihan Dibayar</label> <input type="text" class="form-control" id="tagihan_dibayar" aria-describedby="emailHelp" value="Rp <?= number_format($tagihan->langganan->total_dibayar) ?>" readonly>
                            </div>
                            <div class="mb-3"> <label for="sisah_tagihan" class="form-label">Sisah Tagihan</label> <input type="text" class="form-control" id="sisah_tagihan" aria-describedby="emailHelp" value="Rp <?= number_format($tagihan->langganan->sisah_tagihan) ?>" readonly>
                            </div>
                            <div class="mb-3"> <label for="name" class="form-label">Status Langganan</label> <input type="text" class="form-control" id="name" aria-describedby="emailHelp" value="<?= strtoupper($tagihan->langganan->status) ?>" readonly>
                            </div>
                            <div class="mb-3"> <label for="name" class="form-label">Waktu Langganan</label> <input type="text" class="form-control" id="name" aria-describedby="emailHelp" value="<?= $tagihan->langganan->start_date ?> sampai <?= $tagihan->langganan->end_date ?>" readonly>
                            </div>
                            <div class="mb-3"> <label for="name" class="form-label">Status Pembayaran</label> <input type="text" class="form-control" id="name" aria-describedby="emailHelp" value="<?= strtoupper($tagihan->status) ?>" readonly>
                            </div>
                            <div class="mb-3"> <label for="name" class="form-label">Rekening Pembayaran</label> <input type="text" class="form-control" id="name" aria-describedby="emailHelp" value="<?= strtoupper($tagihan->langganan->layanan->rek_tujuan) ?>" readonly>
                            </div>
                            <div class="mb-3"> <label for="bukti_pembayaran" class="form-label">Upload Bukti Pembayaran</label> <input type="file" class="form-control" id="bukti_pembayaran" aria-describedby="emailHelp" name="bukti_pembayaran">
                            </div>
                            <div class="mb-3"> <label for="nominal" class="form-label">Nominal Dibayar</label> <input type="number" class="form-control" id="nominal" aria-describedby="emailHelp" name="nominal" value="<?= $tagihan->nominal ?>" <?= $tagihan->status === 'pending' || $tagihan->status === 'canceled' ? '' : 'readonly' ?> required>
                            </div>
                            <?php if(isset($tagihan->payment_url)): ?>
                            <div class="mb-3">
                                <label for="bukti_pembayaran_gambar" class="form-label">Bukti Pembayaran</label>
                                <div>
                                    <img src="/uploads/<?= $tagihan->payment_url ?>">
                                </div>
                            </div>
                            <?php endif ?>
                        </div> <!--end::Body--> <!--begin::Footer-->
                        <div class="card-footer"> <button type="submit" class="btn btn-primary btn-sm" style="background:#30645b;border-color:#30645b;">Simpan</button>                            <a type="submit" class="btn btn-secondary btn-sm" href="/peserta/tagihan">Kembali</a> </div> <!--end::Footer-->
                    </form> <!--end::Form-->
                </div> <!--end::Quick Example-->
            </div> <!-- /.Start col -->
        </div> <!-- /.row (main row) -->
    </div> <!--end::Container-->
</div> <!--end::App Content-->