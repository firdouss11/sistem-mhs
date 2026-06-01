@extends('layouts.app')

@section('title', 'Dashboard')
@section('header', 'Dashboard Sistem Mahasiswa')

@section('content')
<!-- Welcome Banner -->
<div class="mb-8 rounded-2xl bg-gradient-to-r from-blue-600 to-indigo-700 p-8 shadow-lg text-white flex items-center justify-between relative overflow-hidden">
    <div class="relative z-10">
        <h2 class="text-3xl font-bold mb-2">Selamat Datang, {{ Auth::user()->name }}! 👋</h2>
        <p class="text-blue-100 max-w-xl text-lg">Kelola data mahasiswa dengan mudah dan efisien melalui dashboard interaktif ini.</p>
    </div>
    <div class="absolute right-0 top-0 opacity-20 transform translate-x-8 -translate-y-8">
        <i class="fa-solid fa-graduation-cap text-9xl"></i>
    </div>
</div>

<!-- Quick Stats -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-blue-500 hover:shadow-md transition duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-1">Total Mahasiswa</p>
                <h3 class="text-3xl font-bold text-gray-800">{{ $totalMahasiswa }}</h3>
            </div>
            <div class="p-4 rounded-full bg-blue-50 text-blue-500">
                <i class="fa-solid fa-users text-2xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-emerald-500 hover:shadow-md transition duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-1">Mahasiswa Baru (Bulan Ini)</p>
                <h3 class="text-3xl font-bold text-gray-800">{{ $recentMahasiswas->count() }}</h3>
            </div>
            <div class="p-4 rounded-full bg-emerald-50 text-emerald-500">
                <i class="fa-solid fa-user-plus text-2xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-purple-500 hover:shadow-md transition duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-1">Sistem Status</p>
                <h3 class="text-xl font-bold text-gray-800 flex items-center"><span class="w-3 h-3 bg-green-500 rounded-full mr-2 animate-pulse"></span> Online</h3>
            </div>
            <div class="p-4 rounded-full bg-purple-50 text-purple-500">
                <i class="fa-solid fa-server text-2xl"></i>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Quick Add Form -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100 h-full">
            <div class="bg-gray-50 border-b border-gray-100 p-5">
                <h3 class="font-bold text-gray-800 flex items-center">
                    <i class="fa-solid fa-bolt text-yellow-500 mr-2"></i> Input Cepat Mahasiswa
                </h3>
            </div>
            <div class="p-6">
                <form action="{{ route('mahasiswa.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="redirect_to" value="dashboard">
                    
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1">NIM *</label>
                        <input type="text" name="nim" value="{{ old('nim') }}" required class="w-full rounded-lg border-gray-300 bg-gray-50 px-4 py-2 text-gray-800 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-inner">
                        @error('nim') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1">Nama Lengkap *</label>
                        <input type="text" name="nama" value="{{ old('nama') }}" required class="w-full rounded-lg border-gray-300 bg-gray-50 px-4 py-2 text-gray-800 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-inner">
                        @error('nama') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1">L/P *</label>
                            <select name="jenis_kelamin" required class="w-full rounded-lg border-gray-300 bg-gray-50 px-4 py-2 text-gray-800 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-inner">
                                <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1">Semester *</label>
                            <input type="number" min="1" max="14" name="semester" value="{{ old('semester') }}" required class="w-full rounded-lg border-gray-300 bg-gray-50 px-4 py-2 text-gray-800 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-inner">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1">Jurusan *</label>
                        <input type="text" name="jurusan" value="{{ old('jurusan') }}" required class="w-full rounded-lg border-gray-300 bg-gray-50 px-4 py-2 text-gray-800 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-inner">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1">Nomor Telepon *</label>
                        <input type="text" name="nomor_telepon" value="{{ old('nomor_telepon') }}" required class="w-full rounded-lg border-gray-300 bg-gray-50 px-4 py-2 text-gray-800 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-inner">
                    </div>

                    <button type="submit" class="w-full mt-2 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold py-3 px-4 rounded-lg shadow-md transition duration-300 transform hover:-translate-y-0.5">
                        <i class="fa-solid fa-save mr-2"></i> Simpan Data Baru
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Recent Data Table -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100 h-full flex flex-col">
            <div class="bg-gray-50 border-b border-gray-100 p-5 flex justify-between items-center">
                <h3 class="font-bold text-gray-800 flex items-center">
                    <i class="fa-solid fa-clock-rotate-left text-blue-500 mr-2"></i> Mahasiswa Terbaru
                </h3>
                <a href="{{ route('mahasiswa.index') }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium transition">
                    Lihat Semua <i class="fa-solid fa-arrow-right ml-1 text-xs"></i>
                </a>
            </div>
            
            <div class="p-0 flex-1">
                @if($recentMahasiswas->count() > 0)
                <div class="overflow-x-auto h-full">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-white text-gray-400 uppercase text-xs border-b border-gray-100">
                                <th class="px-6 py-4 font-semibold">NIM</th>
                                <th class="px-6 py-4 font-semibold">Nama Mahasiswa</th>
                                <th class="px-6 py-4 font-semibold">Jurusan</th>
                                <th class="px-6 py-4 font-semibold text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm text-gray-700">
                            @foreach($recentMahasiswas as $mhs)
                            <tr class="border-b border-gray-50 hover:bg-gray-50/50 transition duration-150">
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                        {{ $mhs->nim }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-8 w-8 rounded-full bg-gradient-to-br from-blue-100 to-indigo-100 flex items-center justify-center text-blue-700 font-bold text-xs border border-blue-200">
                                            {{ substr($mhs->nama, 0, 2) }}
                                        </div>
                                        <div class="ml-3">
                                            <p class="font-medium text-gray-900">{{ $mhs->nama }}</p>
                                            <p class="text-xs text-gray-500">Semester {{ $mhs->semester }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-gray-600">{{ $mhs->jurusan }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex justify-center space-x-2 opacity-70 hover:opacity-100 transition">
                                        <a href="{{ route('mahasiswa.show', $mhs->id) }}" class="text-blue-600 hover:text-blue-900 bg-blue-50 p-2 rounded-md hover:bg-blue-100 transition" title="Detail">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="flex flex-col items-center justify-center h-full p-12 text-center">
                    <div class="w-24 h-24 bg-gray-50 rounded-full flex items-center justify-center mb-4">
                        <i class="fa-regular fa-folder-open text-4xl text-gray-300"></i>
                    </div>
                    <h4 class="text-lg font-medium text-gray-800 mb-1">Belum ada data</h4>
                    <p class="text-gray-500 text-sm max-w-sm">Tambahkan data mahasiswa pertama Anda menggunakan form di sebelah kiri untuk melihatnya di sini.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
