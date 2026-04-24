@include('layouts.header')

<div class="card shadow-sm">
    <div class="card-body">

        <h5 class="fw-bold mb-3">Edit Pesanan</h5>

        <form action="{{ route('pesanan.update', $pesanan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Pelanggan</label>
                <select name="pelanggan_id" class="form-select">
                    @foreach($pelanggan as $p)
                        <option value="{{ $p->id }}" {{ $p->id == $pesanan->pelanggan_id ? 'selected' : '' }}>
                            {{ $p->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Layanan</label>
                <select name="layanan_id" id="layanan" class="form-select">
                    @foreach($layanan as $l)
                        <option value="{{ $l->id }}" data-harga="{{ $l->harga }}"
                            {{ $l->id == $pesanan->layanan_id ? 'selected' : '' }}>
                            {{ $l->nama_layanan }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Sepatu</label>
                <input type="text" name="nama_sepatu" class="form-control"
                       value="{{ $pesanan->nama_sepatu }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Jumlah</label>
                <input type="number" name="jumlah" id="jumlah" class="form-control"
                       value="{{ $pesanan->jumlah }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Masuk</label>
                <input type="date" name="tanggal_masuk" class="form-control"
                    value="{{ $pesanan->tanggal_masuk }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="antri" {{ $pesanan->status == 'antri' ? 'selected' : '' }}>Antri</option>
                    <option value="proses" {{ $pesanan->status == 'proses' ? 'selected' : '' }}>Proses</option>
                    <option value="selesai" {{ $pesanan->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="diambil" {{ $pesanan->status == 'diambil' ? 'selected' : '' }}>Diambil</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Total Harga</label>
                <input type="text" id="total" class="form-control text-center" readonly>
            </div>

            <div class="d-flex gap-2">
                <button class="btn btn-primary btn-sm">Update</button>
                <a href="{{ route('pesanan.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
            </div>

        </form>

    </div>
</div>

<script>
function hitungTotal() {
    let layanan = document.getElementById('layanan');
    let harga = layanan.options[layanan.selectedIndex].dataset.harga;
    let jumlah = document.getElementById('jumlah').value;

    let total = harga * jumlah;
    document.getElementById('total').value = "Rp " + total.toLocaleString();
}

document.getElementById('layanan').addEventListener('change', hitungTotal);
document.getElementById('jumlah').addEventListener('input', hitungTotal);

hitungTotal();
</script>

@include('layouts.footer')