@include('layouts.header')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0 fw-bold">Data Layanan</h4>
    <a href="{{ route('layanan.create') }}" class="btn btn-success btn-sm">
        + Tambah
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle text-center mb-0">

            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Layanan</th>
                    <th>Harga</th>
                    <th>Estimasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($layanan as $index => $l)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="fw-semibold">{{ $l->nama_layanan }}</td>
                    <td>Rp {{ number_format($l->harga, 0, ',', '.') }}</td>
                    <td>{{ $l->estimasi_hari }} hari</td>
                    <td>
                        <a href="{{ route('layanan.edit', $l->id) }}"
                           class="btn btn-outline-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('layanan.destroy', $l->id) }}"
                              method="POST"
                              class="d-inline">
                            @csrf
                            @method('DELETE')

                            <button onclick="return confirm('Yakin hapus data?')"
                                    class="btn btn-outline-danger btn-sm">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-muted">Belum ada data</td>
                </tr>
                @endforelse
            </tbody>

        </table>
    </div>
</div>

@include('layouts.footer')