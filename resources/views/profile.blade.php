<div class="app-content-header"> <!--begin::Container-->
    <div class="container-fluid"> <!--begin::Row-->
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-3">Edit Akun</h3>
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
                        <div class="card-title">Isi data akun</div>
                    </div> <!--end::Header--> <!--begin::Form-->
                    <form method="post" enctype="multipart/form-data"> <!--begin::Body-->
                        <div class="card-body">
                            <div class="mb-3"> <label for="name" class="form-label">Nama Lengkap</label> <input type="text" class="form-control" id="name" aria-describedby="emailHelp" name="name" value="<?= $akun->name ?>" required>
                            </div>
                            <div class="mb-3"> <label for="username" class="form-label">Username</label> <input type="text" class="form-control" id="username" aria-describedby="emailHelp" name="username" value="<?= $akun->username ?>" required>
                            </div>
                            <div class="mb-3"> <label for="password" class="form-label">Ganti Password?</label> <input type="text" class="form-control" id="password" aria-describedby="emailHelp" name="new_password">
                            </div>
                            <div class="mb-3"> <label for="email" class="form-label">Email</label> <input type="email" class="form-control" id="email" aria-describedby="emailHelp" name="email" required value="<?= $akun->email ?>">
                            </div>
                            <div class="mb-3"> <label for="wa_number" class="form-label">Nomor Whatsapp</label> <input type="number" class="form-control" id="wa_number" aria-describedby="emailHelp" name="wa_number" required value="<?= $akun->wa_number ?>">
                            </div>
                            <div class="mb-3"><label for="alamat_lengkap" class="form-label">Alamat Lengkap</label> <textarea type="text" class="form-control" id="alamat_lengkap" aria-describedby="emailHelp" name="alamat_lengkap" required><?= $akun->alamat_lengkap ?></textarea>
                            </div>
                            <div class="mb-3"> <label for="role" class="form-label">Role Akun</label> 
                                <select class="form-select" id="role" name="role" <?= $akun->role === 'peserta' ? 'disabled' : '' ?>>
                                    <option value="peserta" <?= $akun->role === 'peserta' ? 'selected' : '' ?>>Peserta</option>
                                    <option value="admin" <?= $akun->role === 'admin' ? 'selected' : '' ?>>Admin</option>
                                </select>
                            </div>
                            <div class="mb-3"> <label for="status" class="form-label">Status</label> 
                                <select class="form-select" id="status" name="status" <?= $akun->role === 'peserta' ? 'disabled' : '' ?>>
                                    <option value="active" <?= $akun->status === 'active' ? 'selected' : '' ?>>Aktif</option>
                                    <option value="nonactive" <?= $akun->status === 'nonactive' ? 'selected' : '' ?>>NonAktif</option>
                                </select>
                            </div>
                        </div> <!--end::Body--> <!--begin::Footer-->
                        <div class="card-footer"> <button type="submit" class="btn btn-primary btn-sm" style="background:#30645b;border-color:#30645b;">Simpan</button>                            <a type="submit" class="btn btn-secondary btn-sm" href="/">Kembali</a> </div> <!--end::Footer-->
                    </form> <!--end::Form-->
                </div> <!--end::Quick Example-->
            </div> <!-- /.Start col -->
        </div> <!-- /.row (main row) -->
    </div> <!--end::Container-->
</div> <!--end::App Content-->