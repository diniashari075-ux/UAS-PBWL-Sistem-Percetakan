<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LayananController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));
        $layanan = Layanan::query()
            ->when($q, fn ($query) => $query->where('lay_jenis', 'like', "%{$q}%"))
            ->orderBy('lay_jenis')
            ->paginate(10)
            ->withQueryString();

        return view('layanan.index', compact('layanan', 'q'));
    }

    public function create(): View
    {
        return view('layanan.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'lay_jenis' => ['required', 'string', 'max:100'],
            'lay_harga' => ['required', 'integer', 'min:0'],
        ]);

        Layanan::create($data);

        return redirect()->route('layanan.index')->with('success', 'Data layanan berhasil ditambahkan.');
    }

    public function edit(Layanan $layanan): View
    {
        return view('layanan.edit', compact('layanan'));
    }

    public function update(Request $request, Layanan $layanan): RedirectResponse
    {
        $data = $request->validate([
            'lay_jenis' => ['required', 'string', 'max:100'],
            'lay_harga' => ['required', 'integer', 'min:0'],
        ]);

        $layanan->update($data);

        return redirect()->route('layanan.index')->with('success', 'Data layanan berhasil diperbarui.');
    }

    public function destroy(Layanan $layanan): RedirectResponse
    {
        try {
            $layanan->delete();
            return redirect()->route('layanan.index')->with('success', 'Data layanan berhasil dihapus.');
        } catch (QueryException) {
            return redirect()->route('layanan.index')->with('error', 'Layanan tidak dapat dihapus karena sudah digunakan dalam transaksi.');
        }
    }
}
