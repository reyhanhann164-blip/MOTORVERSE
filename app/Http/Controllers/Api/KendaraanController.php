<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kendaraan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KendaraanController extends Controller
{
    // GET: Menampilkan seluruh kendaraan
    public function index()
    {
        return response()->json(
            Kendaraan::with('pelanggan')->get(),
            200
        );
    }

    // POST: Menambahkan kendaraan
    public function store(Request $request)
    {
        $validated = $request->validate([
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'no_plat' => 'required|string|max:20|unique:kendaraans,no_plat',
            'jenis_kendaraan' => 'required|in:Matic,Manual Transmisi',
            'no_stnk' => 'nullable|string|max:255',
            'tahun_pembuatan' => 'nullable|integer|min:1900|max:' . date('Y'),
            'nama_pemilik' => 'required|string|max:255',
            'warna_kendaraan' => 'nullable|string|max:255',
        ]);

        $kendaraan = Kendaraan::create($validated);

        return response()->json([
            'message' => 'Kendaraan berhasil ditambahkan',
            'data' => $kendaraan
        ], 201);
    }

    // GET: Menampilkan satu kendaraan
    public function show($id)
    {
        $kendaraan = Kendaraan::with('pelanggan')->find($id);

        if (!$kendaraan) {
            return response()->json([
                'message' => 'Kendaraan tidak ditemukan'
            ], 404);
        }

        return response()->json($kendaraan, 200);
    }

    // PUT: Mengubah kendaraan
    public function update(Request $request, $id)
    {
        $kendaraan = Kendaraan::find($id);

        if (!$kendaraan) {
            return response()->json([
                'message' => 'Kendaraan tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'no_plat' => [
                'required',
                'string',
                'max:20',
                Rule::unique('kendaraans', 'no_plat')->ignore($id),
            ],
            'jenis_kendaraan' => 'required|in:Matic,Manual Transmisi',
            'no_stnk' => 'nullable|string|max:255',
            'tahun_pembuatan' => 'nullable|integer|min:1900|max:' . date('Y'),
            'nama_pemilik' => 'required|string|max:255',
            'warna_kendaraan' => 'nullable|string|max:255',
        ]);

        $kendaraan->update($validated);

        return response()->json([
            'message' => 'Kendaraan berhasil diperbarui',
            'data' => $kendaraan
        ], 200);
    }

    // DELETE: Menghapus kendaraan
    public function destroy($id)
    {
        $kendaraan = Kendaraan::find($id);

        if (!$kendaraan) {
            return response()->json([
                'message' => 'Kendaraan tidak ditemukan'
            ], 404);
        }

        $kendaraan->delete();

        return response()->json([
            'message' => 'Kendaraan berhasil dihapus'
        ], 200);
    }
}