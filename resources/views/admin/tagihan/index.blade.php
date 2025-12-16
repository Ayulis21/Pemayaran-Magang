<div class="app-content-header"> <!--begin::Container-->
    <div class="container-fluid"> <!--begin::Row-->
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-3">Tagihan</h3>
            </div>
        </div> <!--end::Row-->
    </div> <!--end::Container-->
</div> <!--end::App Content Header--> <!--begin::App Content-->
<div class="app-content"> <!--begin::Container-->
    <div class="container-fluid">
        <!--begin::Row-->
        <div class="row"> <!-- Start col -->
            <div class="col-lg-12 col-12 connectedSortable">
                <div class="card mb-4" style="box-shadow:none;">
                    <div class="p-3 d-flex justify-content-between align-items-center" style="border-bottom:1px solid gainsboro;">
                        <h3 class="card-title">Daftar Tagihan</h3>
                    </div>
                    <div class="card-body">
                        <table id="myTable" class="display">
                            <thead>
                                <tr>
                                    <th style="width:100px !important;">No</th>
                                    <th>Tanggal Tagihan</th>
                                    <th>Tanggal Diubah</th>
                                    <th>Nama Layanan</th>
                                    <th>Nama Peserta</th>
                                    <th>Nominal Bayar</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $index = 0; ?>
                                <?php foreach($tagihan as $item): ?>
                                <?php $index += 1; ?>
                                <tr>
                                    <td style="width:100px !important;"><?= $index ?></td>
                                    <td><?= $item['created_at'] ?></td>
                                    <td><?= $item['updated_at'] ?></td>
                                    <td><?= $item['langganan']['layanan']['name'] ?></td>
                                    <td><?= $item['langganan']['user']['name'] ?></td>
                                    <td>Rp <?= number_format($item['nominal']) ?></td>
                                    <td><?= $item['status'] ?></td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="/admin/tagihan?t=detail&id=<?= $item['id'] ?>">
                                                <button class="btn btn-primary btn-sm">
                                                    <i class="bi bi-eye"></i> Detail Tagihan
                                                </button>
                                            </a>
                                            <!-- <a href="/admin/tagihan?t=delete&id=<?= $item['id'] ?>">
                                                <button class="btn btn-danger btn-sm">
                                                    <i class="bi bi-trash"></i> Hapus Tagihan
                                                </button>
                                            </a> -->
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div> <!-- /.card -->
            </div> <!-- /.Start col -->
        </div> <!-- /.row (main row) -->
    </div> <!--end::Container-->
</div> <!--end::App Content-->
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.css" />
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script>
<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function () {
        let table = new DataTable('#myTable', {});
    });
</script>