<div class="app-content-header"> <!--begin::Container-->
    <div class="container-fluid"> <!--begin::Row-->
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-3">Layanan</h3>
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
                        <h3 class="card-title">Daftar Layanan</h3>
                    </div>
                    <div class="card-body">
                        <table id="myTable" class="display">
                            <thead>
                                <tr>
                                    <th style="width:100px !important;">No</th>
                                    <th>Nama Layanan</th>
                                    <th>Deskripsi</th>
                                    <th>Harga</th>
                                    <th>Tipe</th>
                                    <th>Durasi</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $index = 0; ?>
                                <?php foreach($layanans as $item): ?>
                                <?php $index += 1; ?>
                                <tr>
                                    <td style="width:100px !important;"><?= $index ?></td>
                                    <td><?= $item['name'] ?></td>
                                    <td style="white-space: pre-wrap;"><?= $item['description'] ?></td>
                                    <td>Rp <?= number_format($item['price']) ?></td>
                                    <td><?= $item['type'] ?></td>
                                    <td><?= $item['duration'] ? $item['duration'] . ' Bulan' : 'Flexible (min: 1 bulan)' ?></td>
                                    <td><?= $item['subscribed'] ? 'Berlangganan' : ($item['status_registration'] === 'open' ? 'Registrasi Dibuka' : 'Registrasi Ditutup') ?></td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <?php if(!$item['subscribed']): ?>
                                            <?php if($item['status_registration'] === 'open'): ?>
                                                <a href="/peserta/layanan?t=subscribe&id=<?= $item['id'] ?>">
                                                    <button class="btn btn-primary btn-sm">
                                                        <i class="bi bi-plus"></i> Mulai Berlangganan
                                                    </button>
                                                </a>
                                            <?php endif ?>
                                            <?php else: ?>
                                            <a href="/peserta/layanan?t=unsubscribe&id=<?= $item['id'] ?>">
                                                <button class="btn btn-danger btn-sm">
                                                    <i class="bi bi-x"></i> Berhenti Berlangganan
                                                </button>
                                            </a>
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