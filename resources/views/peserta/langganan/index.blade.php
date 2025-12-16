<div class="app-content-header"> <!--begin::Container-->
    <div class="container-fluid"> <!--begin::Row-->
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-3">Langganan</h3>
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
                        <h3 class="card-title">Daftar Langganan</h3>
                    </div>
                    <div class="card-body">
                        <table id="myTable" class="display">
                            <thead>
                                <tr>
                                    <th style="width:100px !important;">No</th>
                                    <th>Tanggal Berlanggan</th>
                                    <th>Tanggal Berakhir</th>
                                    <th>Nama Layanan</th>
                                    <th>Tipe</th>
                                    <th>Status</th>
                                    <th>Harga</th>
                                    <th>Durasi</th>
                                    <th>Total Tagihan</th>
                                    <th>Tagihan Dibayar</th>
                                    <th>Sisah Tagihan</th>
                                    <th>Status Tagihan</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $index = 0; ?>
                                <?php foreach($langganan as $item): ?>
                                <?php $index += 1; ?>
                                <tr>
                                    <td style="width:100px !important;"><?= $index ?></td>
                                    <td><?= $item['start_date'] ?></td>
                                    <td><?= $item['end_date'] ?></td>
                                    <td><?= $item['layanan']['name'] ?></td>
                                    <td><?= $item['layanan']['type'] ?></td>
                                    <td><?= $item['status']     ?></td>
                                    <td>Rp <?= number_format($item['layanan']['price']) ?></td>
                                    <td><?= $item['duration'] ?> bulan</td>
                                    <td>Rp <?= number_format($item['total_tagihan']) ?></td>
                                    <td>Rp <?= number_format($item['tagihan_dibayar']) ?></td>
                                    <td>Rp <?= number_format($item['sisah_tagihan']) ?></td>
                                    <td><?= $item['sisah_tagihan'] > 0 ? 'Belum Lunas' : 'Lunas' ?></td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="/peserta/langganan?t=unsubscribe&id=<?= $item['layanan']['id'] ?>">
                                                <button class="btn btn-danger btn-sm">
                                                    <i class="bi bi-x"></i> Berhenti Berlangganan
                                                </button>
                                            </a>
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