@include('layouts.header')

<div class="text-center mb-4">
    <h1 class="fw-bold">👟 Sistem Manajemen Cuci Sepatu</h1>
    <p class="text-muted mb-0">Kelola pelanggan, layanan, dan pesanan dengan mudah</p>
</div>

<div class="row g-3">

    <div class="col-12 col-sm-6 col-lg-4">
        <div class="card shadow-sm h-100">
            <div class="card-body text-center d-flex flex-column">
                <h5 class="card-title">Pelanggan</h5>
                <p class="card-text text-muted">Kelola data pelanggan</p>
                <a href="/pelanggan" class="btn btn-primary mt-auto">Masuk</a>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-lg-4">
        <div class="card shadow-sm h-100">
            <div class="card-body text-center d-flex flex-column">
                <h5 class="card-title">Layanan</h5>
                <p class="card-text text-muted">Kelola layanan cuci sepatu</p>
                <a href="/layanan" class="btn btn-success mt-auto">Masuk</a>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-lg-4">
        <div class="card shadow-sm h-100">
            <div class="card-body text-center d-flex flex-column">
                <h5 class="card-title">Pesanan</h5>
                <p class="card-text text-muted">Kelola transaksi cuci sepatu</p>
                <a href="/pesanan" class="btn btn-warning mt-auto">Masuk</a>
            </div>
        </div>
    </div>

</div>

@include('layouts.footer')