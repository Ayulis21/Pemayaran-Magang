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
                                    <th>Harga</th>
                                    <th>Nominal Dibayar</th>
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
                                    <td>Rp <?= number_format($item['langganan']['layanan']['price']) ?></td>
                                    <td>Rp <?= number_format($item['nominal']) ?></td>
                                    <td><?= $item['status'] ?></td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <?php if(!$item['payment_url']): ?>
                                            <a href="/peserta/tagihan?t=pay&id=<?= $item['id'] ?>">
                                                <button class="btn btn-primary btn-sm">
                                                    <i class="bi bi-credit-card"></i> Bayar Tagihan
                                                </button>
                                            </a>
                                            <?php else: ?>
                                            <a href="/peserta/tagihan?t=pay&id=<?= $item['id'] ?>">
                                                <button class="btn btn-primary btn-sm">
                                                    <i class="bi bi-credit-card"></i> Bayar Tagihan
                                                </button>
                                            </a>
                                            <!-- <a href="<?= $item['payment_url'] ?>" target="_blank">
                                                <button class="btn btn-primary btn-sm">
                                                    <i class="bi bi-credit-card"></i> Bayar Tagihan
                                                </button>
                                            </a> -->
                                            <?php if($item['status'] !== 'success' and false): ?>
                                            <a href="/peserta/tagihan?t=pay&id=<?= $item['id'] ?>" target="_blank">
                                                <button class="btn btn-secondary btn-sm">
                                                    <i class="bi bi-credit-card"></i> Req New Payment
                                                </button>
                                            </a>
                                            <?php endif ?>
                                            <?php endif ?>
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