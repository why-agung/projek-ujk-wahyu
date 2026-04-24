@include('layouts.header')

<div class="card shadow-sm">
    <div class="card-body">

        <h5 class="fw-bold mb-3">Tambah Layanan</h5>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('layanan.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Layanan</label>
                <input type="text" name="nama_layanan" class="form-control"
                       value="{{ old('nama_layanan') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Harga</label>
                <input type="number" name="harga" class="form-control"
                       value="{{ old('harga') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Estimasi Hari</label>
                <input type="number" name="estimasi_hari" class="form-control"
                       value="{{ old('estimasi_hari') }}">
            </div>

            <div class="d-flex gap-2">
                <button class="btn btn-success btn-sm">Simpan</button>
                <a href="{{ route('layanan.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
            </div>

        </form>

    </div>
</div>

@include('layouts.footer')