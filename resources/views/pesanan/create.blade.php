@include('layouts.header')

<div class="card shadow-sm">
    <div class="card-body">

        <h5 class="fw-bold mb-3">Tambah Pesanan</h5>

        <form action="{{ route('pesanan.store') }}" method="POST">
            @csrf

            <!-- PELANGGAN -->
            <div class="mb-3">
                <label class="form-label">Pelanggan</label>
                <select name="pelanggan_id" class="form-select" required>
                    <option value="" selected disabled>-- Pilih Pelanggan --</option>
                    @foreach($pelanggan as $p)
                        <option value="{{ $p->id }}">{{ $p->nama }}</option>
                    @endforeach
                </select>
            </div>

            <!-- LAYANAN -->
            <div class="mb-3">
                <label class="form-label">Layanan</label>
                <select name="layanan_id" id="layanan" class="form-select" required>
                    <option value="" selected disabled>-- Pilih Layanan --</option>
                    @foreach($layanan as $l)
                        <option value="{{ $l->id }}" data-harga="{{ $l->harga }}">
                            {{ $l->nama_layanan }} - Rp {{ number_format($l->harga) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- NAMA SEPATU -->
            <div class="mb-3">
                <label class="form-label">Nama Sepatu</label>
                <input type="text" name="nama_sepatu" class="form-control" required>
            </div>

            <!-- JUMLAH -->
            <div class="mb-3">
                <label class="form-label">Jumlah</label>
                <input type="number" name="jumlah" id="jumlah" class="form-control" value="1" min="1" required>
            </div>

            <!-- TANGGAL -->
            <div class="mb-3">
                <label class="form-label">Tanggal Masuk</label>
                <input type="date" name="tanggal_masuk" class="form-control" required>
            </div>

            <!-- TOTAL -->
            <div class="mb-3">
                <label class="form-label">Total Harga</label>
                <input type="text" id="total" class="form-control text-center" placeholder="Rp 0" readonly>
            </div>

            <!-- BUTTON -->
            <div class="d-flex gap-2">
                <button class="btn btn-success btn-sm">Simpan</button>
                <a href="{{ route('pesanan.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
            </div>

        </form>

    </div>
</div>

<script>
function hitungTotal() {
    let layanan = document.getElementById('layanan');
    let selected = layanan.options[layanan.selectedIndex];

    // kalau belum pilih layanan
    if (!selected || !selected.dataset.harga) {
        document.getElementById('total').value = '';
        return;
    }

    let harga = parseInt(selected.dataset.harga);
    let jumlah = parseInt(document.getElementById('jumlah').value) || 0;

    let total = harga * jumlah;

    document.getElementById('total').value = "Rp " + total.toLocaleString();
}

document.getElementById('layanan').addEventListener('change', hitungTotal);
document.getElementById('jumlah').addEventListener('input', hitungTotal);
</script>

@include('layouts.footer')