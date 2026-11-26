<?php

namespace App\Http\Controllers;

use App\Models\DaftarService;
use App\Models\Pelanggan;
use App\Models\Kendaraan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DaftarServiceController extends Controller
{
    public function index()
    {
        $daftarServices = DaftarService::with(['pelanggan', 'kendaraan'])
            ->latest()->get();

        return view('daftar_service.index', compact('daftarServices'));
    }

    public function create()
    {
        $pelanggans = Pelanggan::orderBy('nama_lengkap')->get();
        $kendaraans = Kendaraan::with('pelanggan')->orderBy('no_plat')->get();

        return view('daftar_service.create', compact('pelanggans', 'kendaraans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'kendaraan_id' => [
                'required',
                Rule::exists('kendaraans', 'id')->where(
                    fn ($query) => $query->where('pelanggan_id', $request->pelanggan_id)
                ),
            ],
            'keluhan_kendaraan' => 'required|string',
            'tanggal_service' => 'required|date',
            'status' => ['required', Rule::in([
                'Menunggu', 'Sedang Dikerjakan', 'Selesai', 'Diambil'
            ])],
        ]);

        DaftarService::create($validated);

        return redirect()->route('daftar-service.index')
            ->with('success', 'Pendaftaran service berhasil ditambahkan.');
    }

    public function show(DaftarService $daftarService)
    {
        $daftarService->load(['pelanggan', 'kendaraan', 'dataService', 'pembayaran']);
        return view('daftar_service.show', compact('daftarService'));
    }

    public function edit(DaftarService $daftarService)
    {
        $pelanggans = Pelanggan::orderBy('nama_lengkap')->get();
        $kendaraans = Kendaraan::with('pelanggan')->orderBy('no_plat')->get();

        return view('daftar_service.edit', compact(
            'daftarService', 'pelanggans', 'kendaraans'
        ));
    }

    public function update(Request $request, DaftarService $daftarService)
    {
        $validated = $request->validate([
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'kendaraan_id' => [
                'required',
                Rule::exists('kendaraans', 'id')->where(
                    fn ($query) => $query->where('pelanggan_id', $request->pelanggan_id)
                ),
            ],
            'keluhan_kendaraan' => 'required|string',
            'tanggal_service' => 'required|date',
            'status' => ['required', Rule::in([
                'Menunggu', 'Sedang Dikerjakan', 'Selesai', 'Diambil'
            ])],
        ]);

        $daftarService->update($validated);

        return redirect()->route('daftar-service.index')
            ->with('success', 'Pendaftaran service berhasil diperbarui.');
    }

    public function destroy(DaftarService $daftarService)
    {
        $daftarService->delete();

        return redirect()->route('daftar-service.index')
            ->with('success', 'Pendaftaran service berhasil dihapus.');
    }
}
