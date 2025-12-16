<div class="container-fluid">
    <div class="row mb-2">
        <div class="col-md-12">
            <h1>Dashboard Admin</h1>
        </div>
    </div>
    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <i class="bi bi-layers"></i> Total Peserta
                </div>
                <div class="card-body">
                    <h2><?= number_format($peserta) ?> Perserta</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <i class="bi bi-layers"></i> Total Layanan
                </div>
                <div class="card-body">
                    <h2><?= number_format($layanan) ?> Layanan</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <i class="bi bi-layers"></i> Total Langganan Aktif
                </div>
                <div class="card-body">
                    <h2><?= number_format($langganan) ?> Langganan</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <i class="bi bi-layers"></i> Total Tagihan Pending
                </div>
                <div class="card-body">
                    <h2><?= number_format($tagihan) ?> Tagihan</h2>
                </div>
            </div>
        </div>
    </div>
</div>
