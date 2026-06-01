@extends('layouts.app')

@section('title', 'Detail Mahasiswa')
@section('header', 'Detail Mahasiswa')

@section('content')
<div class="bg-white rounded-lg shadow-sm">
    <div class="p-6 border-b border-gray-200">
        <h2 class="text-lg font-semibold text-gray-800">Informasi Mahasiswa</h2>
    </div>
    
    <div class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-y-4 gap-x-8">
            <div class="border-b border-gray-100 pb-2 md:border-none md:pb-0">
                <p class="text-sm text-gray-500 mb-1">NIM</p>
                <p class="font-medium text-gray-900">{{ $mahasiswa->nim }}</p>
            </div>
            
            <div class="border-b border-gray-100 pb-2 md:border-none md:pb-0">
                <p class="text-sm text-gray-500 mb-1">Nama Lengkap</p>
                <p class="font-medium text-gray-900">{{ $mahasiswa->nama }}</p>
            </div>
            
            <div class="border-b border-gray-100 pb-2 md:border-none md:pb-0">
                <p class="text-sm text-gray-500 mb-1">Jenis Kelamin</p>
                <p class="font-medium text-gray-900">
                    @if($mahasiswa->jenis_kelamin == 'L')
                        Laki-laki
                    @elseif($mahasiswa->jenis_kelamin == 'P')
                        Perempuan
                    @else
                        {{ $mahasiswa->jenis_kelamin }}
                    @endif
                </p>
            </div>
            
            <div class="border-b border-gray-100 pb-2 md:border-none md:pb-0">
                <p class="text-sm text-gray-500 mb-1">Jurusan</p>
                <p class="font-medium text-gray-900">{{ $mahasiswa->jurusan }}</p>
            </div>
            
            <div class="border-b border-gray-100 pb-2 md:border-none md:pb-0">
                <p class="text-sm text-gray-500 mb-1">Semester</p>
                <p class="font-medium text-gray-900">{{ $mahasiswa->semester }}</p>
            </div>
            
            <div class="border-b border-gray-100 pb-2 md:border-none md:pb-0">
                <p class="text-sm text-gray-500 mb-1">Nomor Telepon</p>
                <p class="font-medium text-gray-900">{{ $mahasiswa->nomor_telepon }}</p>
            </div>
            
            <div class="md:col-span-2">
                <p class="text-sm text-gray-500 mb-1">Alamat</p>
                <p class="font-medium text-gray-900">{{ $mahasiswa->alamat ?: '-' }}</p>
            </div>
        </div>
        
        <div class="mt-8 pt-6 border-t border-gray-200 flex justify-end space-x-3">
            <a href="{{ route('mahasiswa.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700 transition">
                <i class="fa-solid fa-arrow-left mr-2"></i> Kembali
            </a>
            <a href="{{ route('mahasiswa.edit', $mahasiswa->id) }}" class="px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600 transition">
                <i class="fa-solid fa-pen-to-square mr-2"></i> Edit
            </a>
        </div>
    </div>
</div>
@endsection
