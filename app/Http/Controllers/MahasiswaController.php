<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function dashboard()
    {
        $totalMahasiswa = Mahasiswa::count();
        $recentMahasiswas = Mahasiswa::orderBy('created_at', 'desc')->take(5)->get();
        return view('dashboard', compact('totalMahasiswa', 'recentMahasiswas'));
    }

    public function index(Request $request)
    {
        $query = Mahasiswa::query();

        // Pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nim', 'like', "%{$search}%");
            });
        }

        // Filter Jurusan
        if ($request->filled('jurusan')) {
            $query->where('jurusan', $request->jurusan);
        }

        // Filter Semester
        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }

        // Sorting
        $sort = $request->input('sort', 'created_at');
        $direction = $request->input('direction', 'desc');
        $query->orderBy($sort, $direction);

        $mahasiswas = $query->paginate(10)->withQueryString();

        // Statistik
        $stats = [
            'total' => Mahasiswa::count(),
            'aktif' => Mahasiswa::where('status', 'Aktif')->count(),
            'laki' => Mahasiswa::where('jenis_kelamin', 'L')->count(),
            'perempuan' => Mahasiswa::where('jenis_kelamin', 'P')->count(),
        ];
        
        // List of distinct jurusan and semester for filters
        $jurusans = Mahasiswa::select('jurusan')->distinct()->pluck('jurusan');
        $semesters = Mahasiswa::select('semester')->distinct()->orderBy('semester')->pluck('semester');

        return view('mahasiswa.index', compact('mahasiswas', 'stats', 'jurusans', 'semesters'));
    }

    public function create()
    {
        return view('mahasiswa.create');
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

        Mahasiswa::create($validated);
        
        if ($request->has('redirect_to') && $request->redirect_to == 'dashboard') {
            return redirect()->route('dashboard')->with('success', 'Data mahasiswa berhasil ditambahkan.');
        }
        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function show($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        return view('mahasiswa.show', compact('mahasiswa'));
    }

    public function edit($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    public function update(Request $request, $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        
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
        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil diubah.');
    }

    public function destroy($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $mahasiswa->delete();
        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil dihapus.');
    }
}
