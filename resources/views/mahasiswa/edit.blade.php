@extends('layouts.app')

@section('title', 'Edit Mahasiswa')
@section('header', 'Edit Mahasiswa')

@section('content')
<div class="bg-white rounded-lg shadow-sm">
    <div class="p-6 border-b border-gray-200">
        <h2 class="text-lg font-semibold text-gray-800">Form Edit Mahasiswa: {{ $mahasiswa->nama }}</h2>
    </div>
    
    <div class="p-6">
        <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- NIM -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">NIM *</label>
                    <input type="text" name="nim" value="{{ old('nim', $mahasiswa->nim) }}" required class="w-full rounded border border-gray-300 px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('nim') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                
                <!-- Nama -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap *</label>
                    <input type="text" name="nama" value="{{ old('nama', $mahasiswa->nama) }}" required class="w-full rounded border border-gray-300 px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('nama') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Jenis Kelamin -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin *</label>
                    <select name="jenis_kelamin" required class="w-full rounded border border-gray-300 px-3 py-2 focus:ring-blue-500 focus:border-blue-500 bg-white">
                        <option value="">Pilih...</option>
                        <option value="L" {{ old('jenis_kelamin', $mahasiswa->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki (L)</option>
                        <option value="P" {{ old('jenis_kelamin', $mahasiswa->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan (P)</option>
                    </select>
                    @error('jenis_kelamin') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Jurusan -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jurusan *</label>
                    <input type="text" name="jurusan" value="{{ old('jurusan', $mahasiswa->jurusan) }}" required class="w-full rounded border border-gray-300 px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('jurusan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Semester -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Semester *</label>
                    <input type="number" min="1" max="14" name="semester" value="{{ old('semester', $mahasiswa->semester) }}" required class="w-full rounded border border-gray-300 px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('semester') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Nomor Telepon -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon *</label>
                    <input type="text" name="nomor_telepon" value="{{ old('nomor_telepon', $mahasiswa->nomor_telepon) }}" required class="w-full rounded border border-gray-300 px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('nomor_telepon') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Alamat -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                    <textarea name="alamat" rows="3" class="w-full rounded border border-gray-300 px-3 py-2 focus:ring-blue-500 focus:border-blue-500">{{ old('alamat', $mahasiswa->alamat) }}</textarea>
                    @error('alamat') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('mahasiswa.index') }}" class="px-4 py-2 border border-gray-300 rounded text-gray-700 hover:bg-gray-50 transition">Batal</a>
                <button type="submit" class="px-4 py-2 bg-yellow-600 text-white rounded hover:bg-yellow-700 transition">Update Data</button>
            </div>
        </form>
    </div>
</div>
@endsection
