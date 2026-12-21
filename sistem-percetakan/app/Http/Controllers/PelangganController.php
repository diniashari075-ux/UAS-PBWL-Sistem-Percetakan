<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PelangganController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));
        $pelanggan = Pelanggan::query()
            ->when($q, fn ($query) => $query->where('pel_nama', 'like', "%{$q}%")
                ->orWhere('pel_hp', 'like', "%{$q}%"))
            ->orderBy('pel_nama')
            ->paginate(10)
            ->withQueryString();

        return view('pelanggan.index', compact('pelanggan', 'q'));
    }

    public function create(): View
    {
        return view('pelanggan.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'pel_nama' => ['required', 'string', 'max:100'],
            'pel_alamat' => ['required', 'string'],
            'pel_hp' => ['required', 'string', 'max:30'],
        ]);

        Pelanggan::create($data);

        return redirect()->route('pelanggan.index')->with('success', 'Data pelanggan berhasil ditambahkan.');
    }

    public function edit(Pelanggan $pelanggan): View
    {
        return view('pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, Pelanggan $pelanggan): RedirectResponse
    {
        $data = $request->validate([
            'pel_nama' => ['required', 'string', 'max:100'],
            'pel_alamat' => ['required', 'string'],
            'pel_hp' => ['required', 'string', 'max:30'],
        ]);

        $pelanggan->update($data);

        return redirect()->route('pelanggan.index')->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function destroy(Pelanggan $pelanggan): RedirectResponse
    {
        try {
            $pelanggan->delete();
            return redirect()->route('pelanggan.index')->with('success', 'Data pelanggan berhasil dihapus.');
        } catch (QueryException) {
            return redirect()->route('pelanggan.index')->with('error', 'Pelanggan tidak dapat dihapus karena masih memiliki transaksi.');
        }
    }
}
