<?php
namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function index() {
        return response()->json(Pesanan::all());
    }

    public function store(Request $request) {
        $pesanan = new Pesanan();
        $pesanan->id_pesanan_produk = 'PO-' . time(); // Generate ID otomatis
        $pesanan->nama_pesanan_produk = $request->nama;
        $pesanan->tanggal_pesanan_produk = $request->tanggal;
        $pesanan->status_pengajuan = $request->status;
        $pesanan->save();

        return response()->json(['message' => 'Berhasil disimpan!']);
    }
}