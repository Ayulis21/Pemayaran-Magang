<div class="app-content-header"> <!--begin::Container-->
    <div class="container-fluid"> <!--begin::Row-->
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-3">Edit Layanan</h3>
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
                        <div class="card-title">Isi data layanan</div>
                    </div> <!--end::Header--> <!--begin::Form-->
                    <form method="post" enctype="multipart/form-data"> <!--begin::Body-->
                        <div class="card-body">
                            <div class="mb-3"> <label for="name" class="form-label">Nama Layanan</label> <input type="text" class="form-control" id="name" aria-describedby="emailHelp" name="name" required value="<?= $layanan->name ?>">
                            </div>
                            <div class="mb-3"><label for="deskripsi" class="form-label">Deskripsi</label> <textarea type="text" class="form-control" id="deskripsi" aria-describedby="emailHelp" name="description" required><?= $layanan->description ?></textarea>
                            </div>
                            <div class="mb-3"> <label for="price" class="form-label">Harga Layanan</label> <input type="number" class="form-control" id="price" aria-describedby="emailHelp" name="price" value="<?= $layanan->price ?>" required>
                            </div>
                            <div class="mb-3"> <label for="type" class="form-label">Tipe Layanan</label> 
                                <select class="form-select" id="type" name="type">
                                    <option value="daily" <?= $layanan->type === 'daily' ? 'selected' : '' ?>>Perhari</option>
                                    <option value="weekly" <?= $layanan->type === 'weekly' ? 'selected' : '' ?>>Perminggu</option>
                                    <option value="monthly" <?= $layanan->type === 'monthly' ? 'selected' : '' ?>>Perbulan</option>
                                    <option value="yearly" <?= $layanan->type === 'yearly' ? 'selected' : '' ?>>Pertahun</option>
                                </select>
                            </div>
                            <div class="mb-3"> <label for="duration" class="form-label">Durasi</label> <input type="number" class="form-control" id="duration" aria-describedby="emailHelp" name="duration" value="<?= $layanan->duration ?>">
                            </div>
                            <div class="mb-3"> <label for="rek_tujuan" class="form-label">Rekening Pembayaran</label> <input type="text" class="form-control" id="rek_tujuan" aria-describedby="emailHelp" name="rek_tujuan" required placeholder="BNI - 123456789" value="<?= $layanan->rek_tujuan ?>">
                            </div>
                            <div class="mb-3"> <label for="status_registration" class="form-label">Status Registration</label> 
                                <select class="form-select" id="status_registration" name="status_registration">
                                    <option value="open" <?= $layanan->status_registration === 'open' ? 'selected' : '' ?>>Open</option>
                                    <option value="closed" <?= $layanan->status_registration === 'closed' ? 'selected' : '' ?>>Closed</option>
                                </select>
                            </div>
                        </div> <!--end::Body--> <!--begin::Footer-->
                        <div class="card-footer"> <button type="submit" class="btn btn-primary btn-sm" style="background:#30645b;border-color:#30645b;">Simpan</button>                            
                            <a type="submit" class="btn btn-secondary btn-sm" href="/admin/layanan">Kembali</a> </div> <!--end::Footer-->
                    </form> <!--end::Form-->
                </div> <!--end::Quick Example-->
            </div> <!-- /.Start col -->
        </div> <!-- /.row (main row) -->
    </div> <!--end::Container-->
</div> <!--end::App Content-->