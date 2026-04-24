<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Pelanggan;
use App\Models\Layanan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PesananController extends Controller
{
    public function index()
    {
        $pesanan = Pesanan::with(['pelanggan', 'layanan'])->latest()->get();
        return view('pesanan.index', compact('pesanan'));
    }

    public function create()
    {
        $pelanggan = Pelanggan::all();
        $layanan = Layanan::all();

        return view('pesanan.create', compact('pelanggan', 'layanan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pelanggan_id' => 'required',
            'layanan_id' => 'required',
            'nama_sepatu' => 'required',
            'jumlah' => 'required|numeric|min:1',
            'tanggal_masuk' => 'required|date',
        ]);

        $layanan = Layanan::findOrFail($request->layanan_id);

        $total = $layanan->harga * $request->jumlah;
        $tanggal_selesai = Carbon::parse($request->tanggal_masuk)
            ->addDays($layanan->estimasi_hari);

        Pesanan::create([
            'pelanggan_id' => $request->pelanggan_id,
            'layanan_id' => $request->layanan_id,
            'nama_sepatu' => $request->nama_sepatu,
            'jumlah' => $request->jumlah,
            'tanggal_masuk' => $request->tanggal_masuk,
            'tanggal_selesai' => $tanggal_selesai,
            'total_harga' => $total,
            'status' => 'antri',
        ]);

        return redirect()->route('pesanan.index')
            ->with('success', 'Pesanan berhasil ditambahkan');
    }

    public function show($id)
    {
        $pesanan = Pesanan::with(['pelanggan', 'layanan'])->findOrFail($id);
        return view('pesanan.show', compact('pesanan'));
    }

    public function edit($id)
    {
        $pesanan = Pesanan::findOrFail($id);
        $pelanggan = Pelanggan::all();
        $layanan = Layanan::all();

        return view('pesanan.edit', compact('pesanan', 'pelanggan', 'layanan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'pelanggan_id' => 'required',
            'layanan_id' => 'required',
            'nama_sepatu' => 'required',
            'jumlah' => 'required|numeric|min:1',
            'tanggal_masuk' => 'required|date',
            'status' => 'required',
        ]);

        $pesanan = Pesanan::findOrFail($id);
        $layanan = Layanan::findOrFail($request->layanan_id);

        $total = $layanan->harga * $request->jumlah;
        $tanggal_selesai = Carbon::parse($request->tanggal_masuk)
            ->addDays($layanan->estimasi_hari);

        $pesanan->update([
            'pelanggan_id' => $request->pelanggan_id,
            'layanan_id' => $request->layanan_id,
            'nama_sepatu' => $request->nama_sepatu,
            'jumlah' => $request->jumlah,
            'tanggal_masuk' => $request->tanggal_masuk,
            'tanggal_selesai' => $tanggal_selesai,
            'total_harga' => $total,
            'status' => $request->status,
        ]);

        return redirect()->route('pesanan.index')
            ->with('success', 'Pesanan berhasil diupdate');
    }

    public function destroy($id)
    {
        Pesanan::destroy($id);

        return redirect()->route('pesanan.index')
            ->with('success', 'Pesanan berhasil dihapus');
    }
    
}