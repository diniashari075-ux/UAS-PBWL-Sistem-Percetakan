<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransaksiController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));
        $transaksi = Transaksi::with(['pelanggan', 'layanan'])
            ->when($q, function ($query) use ($q) {
                $query->whereHas('pelanggan', fn ($p) => $p->where('pel_nama', 'like', "%{$q}%"))
                    ->orWhereHas('layanan', fn ($l) => $l->where('lay_jenis', 'like', "%{$q}%"));
            })
            ->orderByDesc('trans_tgl_masuk')
            ->orderByDesc('trans_id')
            ->paginate(10)
            ->withQueryString();

        return view('transaksi.index', compact('transaksi', 'q'));
    }

    public function create(): View
    {
        $pelanggan = Pelanggan::orderBy('pel_nama')->get();
        $layanan = Layanan::orderBy('lay_jenis')->get();

        return view('transaksi.create', compact('pelanggan', 'layanan'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $layanan = Layanan::findOrFail($data['trans_id_layanan']);
        $data['trans_total'] = $data['trans_berat'] * $layanan->lay_harga;

        Transaksi::create($data);

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil ditambahkan.');
    }

    public function edit(Transaksi $transaksi): View
    {
        $pelanggan = Pelanggan::orderBy('pel_nama')->get();
        $layanan = Layanan::orderBy('lay_jenis')->get();

        return view('transaksi.edit', compact('transaksi', 'pelanggan', 'layanan'));
    }

    public function update(Request $request, Transaksi $transaksi): RedirectResponse
    {
        $data = $this->validatedData($request);
        $layanan = Layanan::findOrFail($data['trans_id_layanan']);
        $data['trans_total'] = $data['trans_berat'] * $layanan->lay_harga;

        $transaksi->update($data);

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(Transaksi $transaksi): RedirectResponse
    {
        $transaksi->delete();

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'trans_id_pelanggan' => ['required', 'integer', 'exists:tb_pelanggan,pel_id'],
            'trans_id_layanan' => ['required', 'integer', 'exists:tb_layanan,lay_id'],
            'trans_tgl_masuk' => ['required', 'date'],
            'trans_tgl_selesai' => ['required', 'date', 'after_or_equal:trans_tgl_masuk'],
            'trans_berat' => ['required', 'integer', 'min:1'],
        ], [
            'trans_tgl_selesai.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal masuk.',
            'trans_berat.min' => 'Jumlah cetak minimal 1 lembar.',
        ]);
    }
}
