@include('layouts.header')

<div class="card shadow-sm">
    <div class="card-body">

        <h5 class="fw-bold mb-3">Edit Pelanggan</h5>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('pelanggan.update', $pelanggan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="nama" class="form-control"
                       value="{{ old('nama', $pelanggan->nama) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">No HP</label>
                <input type="text" name="no_hp" class="form-control"
                       value="{{ old('no_hp', $pelanggan->no_hp) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" rows="3">{{ old('alamat', $pelanggan->alamat) }}</textarea>
            </div>

            <div class="d-flex gap-2">
                <button class="btn btn-primary btn-sm">Update</button>
                <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
            </div>

        </form>

    </div>
</div>

@include('layouts.footer')