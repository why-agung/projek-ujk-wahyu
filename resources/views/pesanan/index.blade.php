@include('layouts.header')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Data Pesanan</h4>
    <a href="{{ route('pesanan.create') }}" class="btn btn-warning btn-sm">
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
                    <th>Pelanggan</th>
                    <th>Layanan</th>
                    <th>Sepatu</th>
                    <th>Jumlah</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pesanan as $index => $p)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="fw-semibold">{{ $p->pelanggan->nama }}</td>
                    <td>{{ $p->layanan->nama_layanan }}</td>
                    <td>{{ $p->nama_sepatu }}</td>
                    <td>{{ $p->jumlah }}</td>
                    <td>Rp {{ number_format($p->total_harga, 0, ',', '.') }}</td>
                    <td>
                        @if($p->status == 'antri')
                            <span class="badge bg-secondary">Antri</span>
                        @elseif($p->status == 'proses')
                            <span class="badge bg-info">Proses</span>
                        @elseif($p->status == 'selesai')
                            <span class="badge bg-success">Selesai</span>
                        @else
                            <span class="badge bg-dark">Diambil</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('pesanan.edit', $p->id) }}"
                           class="btn btn-outline-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('pesanan.destroy', $p->id) }}"
                              method="POST"
                              class="d-inline">
                            @csrf
                            @method('DELETE')

                            <button onclick="return confirm('Yakin hapus?')"
                                    class="btn btn-outline-danger btn-sm">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-muted">Belum ada data</td>
                </tr>
                @endforelse
            </tbody>

        </table>
    </div>
</div>

@include('layouts.footer')