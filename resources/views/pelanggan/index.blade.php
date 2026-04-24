@include('layouts.header')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Data Pelanggan</h4>
    <a href="{{ route('pelanggan.create') }}" class="btn btn-primary btn-sm">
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
                    <th>Nama</th>
                    <th>No HP</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pelanggan as $index => $p)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="fw-semibold">{{ $p->nama }}</td>
                    <td>{{ $p->no_hp }}</td>
                    <td>{{ $p->alamat }}</td>
                    <td>
                        <a href="{{ route('pelanggan.edit', $p->id) }}"
                           class="btn btn-outline-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('pelanggan.destroy', $p->id) }}"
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