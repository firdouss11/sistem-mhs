@extends('layouts.app')

@section('title', 'Data Mahasiswa')
@section('header', 'Manajemen Data Mahasiswa')

@section('content')
<div x-data="mahasiswaPage()">

    <!-- Dashboard Ringkasan (Stats) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-blue-500 flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold text-gray-500 uppercase">Total Mahasiswa</p>
                <h3 class="text-2xl font-bold text-gray-800">{{ $stats['total'] }}</h3>
            </div>
            <div class="p-3 bg-blue-50 rounded-full text-blue-500"><i class="fa-solid fa-users text-xl w-6 text-center"></i></div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-emerald-500 flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold text-gray-500 uppercase">Mahasiswa Aktif</p>
                <h3 class="text-2xl font-bold text-gray-800">{{ $stats['aktif'] }}</h3>
            </div>
            <div class="p-3 bg-emerald-50 rounded-full text-emerald-500"><i class="fa-solid fa-user-check text-xl w-6 text-center"></i></div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-indigo-500 flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold text-gray-500 uppercase">Laki-laki</p>
                <h3 class="text-2xl font-bold text-gray-800">{{ $stats['laki'] }}</h3>
            </div>
            <div class="p-3 bg-indigo-50 rounded-full text-indigo-500"><i class="fa-solid fa-mars text-xl w-6 text-center"></i></div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-pink-500 flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold text-gray-500 uppercase">Perempuan</p>
                <h3 class="text-2xl font-bold text-gray-800">{{ $stats['perempuan'] }}</h3>
            </div>
            <div class="p-3 bg-pink-50 rounded-full text-pink-500"><i class="fa-solid fa-venus text-xl w-6 text-center"></i></div>
        </div>
    </div>

    <!-- Data Mahasiswa Section -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        
        <!-- Toolbar (Search, Filters, Actions) -->
        <div class="p-6 border-b border-gray-100 bg-gray-50 flex flex-col md:flex-row md:items-center justify-between gap-4">
            
            <form action="{{ route('mahasiswa.index') }}" method="GET" class="flex flex-col md:flex-row gap-3 w-full md:w-auto flex-1">
                <div class="relative flex-1 max-w-sm">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fa-solid fa-search text-gray-400"></i>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari NIM atau Nama..." class="pl-10 w-full rounded-lg border-gray-300 px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500">
                </div>
                
                <select name="jurusan" class="rounded-lg border-gray-300 px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500 bg-white">
                    <option value="">Semua Jurusan</option>
                    @foreach($jurusans as $j)
                        <option value="{{ $j }}" {{ request('jurusan') == $j ? 'selected' : '' }}>{{ $j }}</option>
                    @endforeach
                </select>

                <select name="semester" class="rounded-lg border-gray-300 px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500 bg-white">
                    <option value="">Semua Sem.</option>
                    @foreach($semesters as $s)
                        <option value="{{ $s }}" {{ request('semester') == $s ? 'selected' : '' }}>Semester {{ $s }}</option>
                    @endforeach
                </select>

                <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-lg text-sm hover:bg-gray-900 transition flex items-center justify-center">
                    Filter
                </button>
                <a href="{{ route('mahasiswa.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm hover:bg-gray-300 transition flex items-center justify-center" title="Refresh Data">
                    <i class="fa-solid fa-arrows-rotate"></i>
                </a>
            </form>

            <div class="flex gap-2">
                <a href="#" class="bg-green-600 text-white px-3 py-2 rounded-lg text-sm hover:bg-green-700 transition flex items-center shadow-sm" title="Export Excel (Coming Soon)">
                    <i class="fa-solid fa-file-excel"></i>
                </a>
                <a href="#" class="bg-red-600 text-white px-3 py-2 rounded-lg text-sm hover:bg-red-700 transition flex items-center shadow-sm" title="Cetak PDF (Coming Soon)">
                    <i class="fa-solid fa-file-pdf"></i>
                </a>
                <button @click="openCreateModal = true" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700 transition flex items-center shadow-sm">
                    <i class="fa-solid fa-plus mr-2"></i> Tambah Data
                </button>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-white text-gray-500 uppercase text-xs border-b border-gray-100">
                        <th class="px-6 py-4 font-semibold">No</th>
                        <th class="px-6 py-4 font-semibold">NIM</th>
                        <th class="px-6 py-4 font-semibold">Nama Mahasiswa</th>
                        <th class="px-6 py-4 font-semibold">L/P</th>
                        <th class="px-6 py-4 font-semibold">Jurusan</th>
                        <th class="px-6 py-4 font-semibold text-center">Smstr</th>
                        <th class="px-6 py-4 font-semibold text-center">Status</th>
                        <th class="px-6 py-4 font-semibold">Tgl Dibuat</th>
                        <th class="px-6 py-4 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-gray-700">
                    @forelse($mahasiswas as $index => $mhs)
                    <tr class="border-b border-gray-50 hover:bg-gray-50 transition">
                        <td class="px-6 py-4">{{ $mahasiswas->firstItem() + $index }}</td>
                        <td class="px-6 py-4 font-medium text-gray-900">{{ $mhs->nim }}</td>
                        <td class="px-6 py-4">
                            <div class="font-medium text-gray-900">{{ $mhs->nama }}</div>
                            <div class="text-xs text-gray-500">{{ $mhs->nomor_telepon }}</div>
                        </td>
                        <td class="px-6 py-4">{{ $mhs->jenis_kelamin }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $mhs->jurusan }}</td>
                        <td class="px-6 py-4 text-center">{{ $mhs->semester }}</td>
                        <td class="px-6 py-4 text-center">
                            @if($mhs->status == 'Aktif')
                                <span class="px-2.5 py-1 bg-emerald-100 text-emerald-800 text-xs rounded-full font-medium border border-emerald-200">Aktif</span>
                            @elseif($mhs->status == 'Cuti')
                                <span class="px-2.5 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full font-medium border border-yellow-200">Cuti</span>
                            @elseif($mhs->status == 'Lulus')
                                <span class="px-2.5 py-1 bg-blue-100 text-blue-800 text-xs rounded-full font-medium border border-blue-200">Lulus</span>
                            @else
                                <span class="px-2.5 py-1 bg-red-100 text-red-800 text-xs rounded-full font-medium border border-red-200">{{ $mhs->status }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-xs text-gray-500">{{ $mhs->created_at->format('d M Y') }}</td>
                        <td class="px-6 py-4">
                            <div class="flex justify-center space-x-2">
                                <button @click="showDetail({{ json_encode($mhs) }})" class="text-blue-500 hover:text-blue-700 px-2 py-1 bg-blue-50 hover:bg-blue-100 rounded transition" title="Detail">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                                <a href="{{ route('mahasiswa.edit', $mhs->id) }}" class="text-yellow-500 hover:text-yellow-700 px-2 py-1 bg-yellow-50 hover:bg-yellow-100 rounded transition" title="Edit">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <button type="button" @click="confirmDelete('{{ route('mahasiswa.destroy', $mhs->id) }}')" class="text-red-500 hover:text-red-700 px-2 py-1 bg-red-50 hover:bg-red-100 rounded transition" title="Hapus">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fa-solid fa-folder-open text-4xl text-gray-300 mb-3"></i>
                                <p class="text-gray-500 font-medium">Data mahasiswa tidak ditemukan</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="p-4 border-t border-gray-100 bg-gray-50">
            {{ $mahasiswas->links('pagination::tailwind') }}
        </div>
    </div>

    <!-- Hidden Form for Delete -->
    <form id="deleteForm" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>

    <!-- Modal Tambah Data -->
    <div x-show="openCreateModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto overflow-x-hidden bg-black bg-opacity-50 backdrop-blur-sm transition-opacity" x-transition.opacity>
        <div @click.away="openCreateModal = false" class="relative w-full max-w-2xl p-4 md:h-auto" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
            <div class="relative bg-white rounded-xl shadow-xl">
                <!-- Modal header -->
                <div class="flex items-center justify-between p-5 border-b border-gray-100 rounded-t">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Tambah Data Mahasiswa
                    </h3>
                    <button @click="openCreateModal = false" type="button" class="text-gray-400 bg-transparent hover:bg-gray-100 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center transition">
                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>
                </div>
                <!-- Modal body -->
                <div class="p-6 space-y-6">
                    <form action="{{ route('mahasiswa.store') }}" method="POST" id="createForm">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">NIM <span class="text-red-500">*</span></label>
                                <input type="text" name="nim" value="{{ old('nim') }}" required class="w-full rounded-lg border-gray-300 px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500 bg-gray-50 focus:bg-white transition">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                                <input type="text" name="nama" value="{{ old('nama') }}" required class="w-full rounded-lg border-gray-300 px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500 bg-gray-50 focus:bg-white transition">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin <span class="text-red-500">*</span></label>
                                <select name="jenis_kelamin" required class="w-full rounded-lg border-gray-300 px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500 bg-gray-50 focus:bg-white transition">
                                    <option value="">Pilih...</option>
                                    <option value="L">Laki-laki (L)</option>
                                    <option value="P">Perempuan (P)</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Jurusan <span class="text-red-500">*</span></label>
                                <input type="text" name="jurusan" value="{{ old('jurusan') }}" required class="w-full rounded-lg border-gray-300 px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500 bg-gray-50 focus:bg-white transition">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Semester <span class="text-red-500">*</span></label>
                                <input type="number" min="1" max="14" name="semester" value="{{ old('semester') }}" required class="w-full rounded-lg border-gray-300 px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500 bg-gray-50 focus:bg-white transition">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Status <span class="text-red-500">*</span></label>
                                <select name="status" required class="w-full rounded-lg border-gray-300 px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500 bg-gray-50 focus:bg-white transition">
                                    <option value="Aktif">Aktif</option>
                                    <option value="Cuti">Cuti</option>
                                    <option value="Lulus">Lulus</option>
                                    <option value="Drop Out">Drop Out</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon <span class="text-red-500">*</span></label>
                                <input type="text" name="nomor_telepon" value="{{ old('nomor_telepon') }}" required class="w-full rounded-lg border-gray-300 px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500 bg-gray-50 focus:bg-white transition">
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                                <textarea name="alamat" rows="2" class="w-full rounded-lg border-gray-300 px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500 bg-gray-50 focus:bg-white transition">{{ old('alamat') }}</textarea>
                            </div>
                        </div>
                    </form>
                </div>
                <!-- Modal footer -->
                <div class="flex items-center justify-end p-5 border-t border-gray-100 rounded-b space-x-3 bg-gray-50">
                    <button @click="openCreateModal = false" type="button" class="text-gray-600 bg-white border border-gray-300 hover:bg-gray-100 font-medium rounded-lg text-sm px-5 py-2.5 transition">Batal</button>
                    <button type="submit" form="createForm" class="text-white bg-blue-600 hover:bg-blue-700 font-medium rounded-lg text-sm px-5 py-2.5 transition shadow-sm">Simpan Data</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Detail Mahasiswa -->
    <div x-show="openDetailModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto overflow-x-hidden bg-black bg-opacity-50 backdrop-blur-sm transition-opacity" x-transition.opacity>
        <div @click.away="openDetailModal = false" class="relative w-full max-w-md p-4 md:h-auto" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
            <div class="relative bg-white rounded-xl shadow-xl">
                <!-- Header -->
                <div class="flex items-center justify-between p-5 border-b border-gray-100">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Detail Mahasiswa
                    </h3>
                    <button @click="openDetailModal = false" type="button" class="text-gray-400 hover:text-gray-900 transition">
                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>
                </div>
                <!-- Body -->
                <div class="p-6">
                    <div class="flex items-center space-x-4 mb-6">
                        <div class="w-16 h-16 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-xl font-bold shadow-sm">
                            <span x-text="detailData.nama ? detailData.nama.substring(0,2).toUpperCase() : ''"></span>
                        </div>
                        <div>
                            <h4 class="text-lg font-bold text-gray-900" x-text="detailData.nama"></h4>
                            <p class="text-sm text-gray-500" x-text="detailData.nim"></p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="flex flex-col">
                            <span class="text-xs text-gray-500 uppercase font-semibold">Jurusan / Semester</span>
                            <span class="text-sm font-medium text-gray-800" x-text="detailData.jurusan + ' (Semester ' + detailData.semester + ')'"></span>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-xs text-gray-500 uppercase font-semibold">Jenis Kelamin</span>
                            <span class="text-sm font-medium text-gray-800" x-text="detailData.jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan'"></span>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-xs text-gray-500 uppercase font-semibold">Status</span>
                            <div>
                                <span class="px-2.5 py-0.5 bg-gray-100 text-gray-800 text-xs rounded-full font-medium" x-text="detailData.status"></span>
                            </div>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-xs text-gray-500 uppercase font-semibold">Nomor Telepon</span>
                            <span class="text-sm font-medium text-gray-800" x-text="detailData.nomor_telepon"></span>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-xs text-gray-500 uppercase font-semibold">Alamat</span>
                            <span class="text-sm font-medium text-gray-800" x-text="detailData.alamat || '-'"></span>
                        </div>
                    </div>
                </div>
                <!-- Footer -->
                <div class="p-5 border-t border-gray-100 bg-gray-50 rounded-b text-right">
                    <button @click="openDetailModal = false" class="px-4 py-2 bg-gray-800 text-white text-sm rounded-lg hover:bg-gray-900 transition">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('mahasiswaPage', () => ({
            openCreateModal: {{ $errors->any() ? 'true' : 'false' }},
            openDetailModal: false,
            detailData: {},

            showDetail(data) {
                this.detailData = data;
                this.openDetailModal = true;
            },

            confirmDelete(url) {
                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Data mahasiswa yang dihapus tidak dapat dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        let form = document.getElementById('deleteForm');
                        form.action = url;
                        form.submit();
                    }
                })
            }
        }))
    })
</script>
@endsection
