<div class="container-fluid">
    <div class="row mb-2">
        <div class="col-md-12">
            <h1>Dashboard Peserta</h1>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <i class="bi bi-layers"></i> Total Langganan
                </div>
                <div class="card-body">
                    <h2><?= number_format($langganan) ?> Langganan</h2>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <i class="bi bi-layers"></i> Total Tagihan
                </div>
                <div class="card-body">
                    <h2><?= number_format($tagihan) ?> Tagihan</h2>
                </div>
            </div>
        </div>
    </div>
</div>
