<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\DaftarService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PembayaranController extends Controller
{
    public function index()
    {
        $pembayarans = Pembayaran::with('daftarService')->latest()->get();
        return view('pembayaran.index', compact('pembayarans'));
    }

    public function create()
    {
        $daftarServices = DaftarService::with('pelanggan', 'kendaraan')
            ->whereDoesntHave('pembayaran')
            ->latest()->get();

        return view('pembayaran.create', compact('daftarServices'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'daftar_service_id' => 'required|exists:daftar_services,id|unique:pembayarans,daftar_service_id',
            'jumlah_biaya' => 'required|numeric|min:0',
            'jenis_pembayaran' => [
                'required',
                Rule::in(['Cash/Tunai', 'Non Tunai']),
            ],
            'tanggal_pembayaran' => 'required|date',
            'keterangan' => 'nullable|string|max:255',
        ]);

        Pembayaran::create($validated);

        return redirect()->route('pembayaran.index')
            ->with('success', 'Pembayaran berhasil ditambahkan.');
    }

    public function show(Pembayaran $pembayaran)
    {
        $pembayaran->load('daftarService.pelanggan', 'daftarService.kendaraan');
        return view('pembayaran.show', compact('pembayaran'));
    }

    public function edit(Pembayaran $pembayaran)
    {
        $daftarServices = DaftarService::with('pelanggan', 'kendaraan')->get();
        return view('pembayaran.edit', compact('pembayaran', 'daftarServices'));
    }

    public function update(Request $request, Pembayaran $pembayaran)
    {
        $validated = $request->validate([
            'daftar_service_id' => 'required|exists:daftar_services,id|unique:pembayarans,daftar_service_id,'.$pembayaran->id,
            'jumlah_biaya' => 'required|numeric|min:0',
            'jenis_pembayaran' => [
                'required',
                Rule::in(['Cash/Tunai', 'Non Tunai']),
            ],
            'tanggal_pembayaran' => 'required|date',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $pembayaran->update($validated);

        return redirect()->route('pembayaran.index')
            ->with('success', 'Pembayaran berhasil diperbarui.');
    }

    public function destroy(Pembayaran $pembayaran)
    {
        $pembayaran->delete();

        return redirect()->route('pembayaran.index')
            ->with('success', 'Pembayaran berhasil dihapus.');
    }
}
