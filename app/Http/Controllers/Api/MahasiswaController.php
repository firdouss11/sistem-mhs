<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        // Jika diakses lewat browser biasa (meminta HTML), arahkan ke halaman web CRUD
        if (str_contains($request->header('Accept'), 'text/html')) {
            return redirect('/mahasiswa');
        }

        $mahasiswa = Mahasiswa::all();
        return response()->json([
            'status' => 'success',
            'data' => $mahasiswa
        ]);
    }

    public function show(Request $request, $id)
    {
        // Jika diakses lewat browser biasa (meminta HTML), arahkan ke halaman detail web
        if (str_contains($request->header('Accept'), 'text/html')) {
            return redirect('/mahasiswa/' . $id);
        }

        $mahasiswa = Mahasiswa::find($id);
        if (!$mahasiswa) {
            return response()->json(['status' => 'error', 'message' => 'Mahasiswa tidak ditemukan'], 404);
        }
        return response()->json([
            'status' => 'success',
            'data' => $mahasiswa
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim' => 'required|unique:mahasiswas',
            'nama' => 'required',
            'jenis_kelamin' => 'required',
            'jurusan' => 'required',
            'semester' => 'required',
            'alamat' => 'nullable',
            'nomor_telepon' => 'required'
        ]);

        $mahasiswa = Mahasiswa::create($validated);
        return response()->json([
            'status' => 'success',
            'message' => 'Data mahasiswa berhasil ditambahkan',
            'data' => $mahasiswa
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $mahasiswa = Mahasiswa::find($id);
        if (!$mahasiswa) {
            return response()->json(['status' => 'error', 'message' => 'Mahasiswa tidak ditemukan'], 404);
        }

        $validated = $request->validate([
            'nim' => 'required|unique:mahasiswas,nim,' . $mahasiswa->id,
            'nama' => 'required',
            'jenis_kelamin' => 'required',
            'jurusan' => 'required',
            'semester' => 'required',
            'alamat' => 'nullable',
            'nomor_telepon' => 'required'
        ]);

        $mahasiswa->update($validated);
        return response()->json([
            'status' => 'success',
            'message' => 'Data mahasiswa berhasil diubah',
            'data' => $mahasiswa
        ]);
    }

    public function destroy($id)
    {
        $mahasiswa = Mahasiswa::find($id);
        if (!$mahasiswa) {
            return response()->json(['status' => 'error', 'message' => 'Mahasiswa tidak ditemukan'], 404);
        }

        $mahasiswa->delete();
        return response()->json([
            'status' => 'success',
            'message' => 'Data mahasiswa berhasil dihapus'
        ]);
    }
}
