@extends('layouts.app')

@section('title', 'Input Calon Ketua - KPU GenBI Sulsel')

@section('content')
<div x-data="{ 
    type: 'wilayah',
    showForm: true,
    viewVisionModal: false,
    modalCandidate: {} 
}" class="space-y-8">

    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 glass-card p-6 rounded-3xl border border-blue-500/20">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-500/10 text-blue-400 text-xs font-semibold mb-2">
                <i class="fa-solid fa-user-plus"></i> Tahap 1: Registrasi Calon
            </div>
            <h1 class="text-3xl font-extrabold text-white tracking-tight">Input Data Calon Ketua</h1>
            <p class="text-slate-400 text-sm mt-1">Pendaftaran Bakal Calon Ketua Wilayah GenBI Sulsel & Ketua Komisariat (UINAM, UNM, UNHAS) Periode 2026/2027</p>
        </div>
        <button @click="showForm = !showForm" class="blue-gradient-btn text-white px-5 py-2.5 rounded-2xl text-sm font-bold flex items-center gap-2 self-start md:self-auto">
            <i class="fa-solid" :class="showForm ? 'fa-eye-slash' : 'fa-plus'"></i>
            <span x-text="showForm ? 'Sembunyikan Form' : 'Tambah Calon Baru'"></span>
        </button>
    </div>

    <!-- Form Section -->
    <div x-show="showForm" x-transition class="glass-card-gold p-6 sm:p-8 rounded-3xl relative overflow-hidden">
        <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <h2 class="text-xl font-bold text-white mb-6 flex items-center gap-3 border-b border-slate-800 pb-4">
            <span class="w-8 h-8 rounded-lg bg-amber-500/20 flex items-center justify-center text-amber-400 text-sm">
                <i class="fa-solid fa-pen-to-square"></i>
            </span>
            Form Pendaftaran Calon Ketua
        </h2>

        <form action="{{ route('candidates.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Position Type Selector -->
            <div>
                <label class="block text-sm font-semibold text-slate-300 mb-2">Kategori Jabatan Calon <span class="text-amber-400">*</span></label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <label class="cursor-pointer p-4 rounded-2xl border transition-all flex items-center gap-4"
                           :class="type === 'wilayah' ? 'bg-blue-600/20 border-blue-500 text-white' : 'bg-slate-900/50 border-slate-800 text-slate-400 hover:border-slate-700'">
                        <input type="radio" name="type" value="wilayah" x-model="type" class="hidden">
                        <div class="w-10 h-10 rounded-xl bg-blue-500/20 flex items-center justify-center text-blue-400">
                            <i class="fa-solid fa-map-location-dot text-lg"></i>
                        </div>
                        <div>
                            <p class="font-bold text-sm text-white">Calon Ketua Wilayah</p>
                            <p class="text-xs text-slate-400">GenBI Sulawesi Selatan (Sulsel)</p>
                        </div>
                    </label>

                    <label class="cursor-pointer p-4 rounded-2xl border transition-all flex items-center gap-4"
                           :class="type === 'komisariat' ? 'bg-amber-500/20 border-amber-500 text-white' : 'bg-slate-900/50 border-slate-800 text-slate-400 hover:border-slate-700'">
                        <input type="radio" name="type" value="komisariat" x-model="type" class="hidden">
                        <div class="w-10 h-10 rounded-xl bg-amber-500/20 flex items-center justify-center text-amber-400">
                            <i class="fa-solid fa-building-columns text-lg"></i>
                        </div>
                        <div>
                            <p class="font-bold text-sm text-white">Calon Ketua Komisariat</p>
                            <p class="text-xs text-slate-400">Pilih Kampus (UINAM, UNM, UNHAS)</p>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Conditional Campus Dropdown -->
            <div x-show="type === 'komisariat'" x-transition>
                <label class="block text-sm font-semibold text-slate-300 mb-2">Pilih Kampus Komisariat <span class="text-amber-400">*</span></label>
                <select name="campus" class="w-full bg-slate-900/80 border border-slate-700 text-white rounded-xl px-4 py-3 focus:outline-none focus:border-amber-500">
                    <option value="">-- Pilih Kampus --</option>
                    <option value="uinam">UIN Alauddin Makassar (UINAM)</option>
                    <option value="unm">Universitas Negeri Makassar (UNM)</option>
                    <option value="unhas">Universitas Hasanuddin (UNHAS)</option>
                </select>
            </div>

            <!-- Input Fields Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-300 mb-2">Nama Lengkap Calon <span class="text-amber-400">*</span></label>
                    <input type="text" name="name" required placeholder="Contoh: Muhammad Ammar, S.T." 
                           class="w-full bg-slate-900/80 border border-slate-700 text-white rounded-xl px-4 py-3 focus:outline-none focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-300 mb-2">NIM / Nomor Induk Mahasiswa</label>
                    <input type="text" name="nim" placeholder="Contoh: 60200121099" 
                           class="w-full bg-slate-900/80 border border-slate-700 text-white rounded-xl px-4 py-3 focus:outline-none focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-300 mb-2">Fakultas & Jurusan</label>
                    <input type="text" name="faculty" placeholder="Contoh: Teknik Informatika / FT" 
                           class="w-full bg-slate-900/80 border border-slate-700 text-white rounded-xl px-4 py-3 focus:outline-none focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-300 mb-2">Slogan / Tagline Calon</label>
                    <input type="text" name="slogan" placeholder="Contoh: Bersama GenBI, Berdampak Nyata!" 
                           class="w-full bg-slate-900/80 border border-slate-700 text-white rounded-xl px-4 py-3 focus:outline-none focus:border-blue-500">
                </div>
            </div>

            <!-- Photo Upload & URL -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-300 mb-2">Upload Foto Calon (File Gambar)</label>
                    <input type="file" name="photo" accept="image/*" 
                           class="w-full bg-slate-900/80 border border-slate-700 text-slate-300 rounded-xl px-4 py-2.5 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-700">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-300 mb-2">Atau URL Foto Calon (Web Image Link)</label>
                    <input type="url" name="photo_url" placeholder="https://images.unsplash.com/..." 
                           class="w-full bg-slate-900/80 border border-slate-700 text-white rounded-xl px-4 py-3 focus:outline-none focus:border-blue-500">
                </div>
            </div>

            <!-- Visi & Misi -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-300 mb-2">Visi Calon <span class="text-amber-400">*</span></label>
                    <textarea name="vision" required rows="4" placeholder="Tuliskan Visi Utama Calon..." 
                              class="w-full bg-slate-900/80 border border-slate-700 text-white rounded-xl p-4 focus:outline-none focus:border-blue-500"></textarea>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-300 mb-2">Misi Calon <span class="text-amber-400">*</span></label>
                    <textarea name="mission" required rows="4" placeholder="1. Misi Pertama&#10;2. Misi Kedua..." 
                              class="w-full bg-slate-900/80 border border-slate-700 text-white rounded-xl p-4 focus:outline-none focus:border-blue-500"></textarea>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end pt-4">
                <button type="submit" class="gold-gradient-btn px-8 py-3.5 rounded-2xl text-sm font-extrabold flex items-center gap-2 shadow-lg">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Data Calon
                </button>
            </div>
        </form>
    </div>

    <!-- Candidate List Header & Filter -->
    <div class="glass-card p-6 rounded-3xl">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
            <div>
                <h3 class="text-xl font-bold text-white flex items-center gap-2">
                    <i class="fa-solid fa-users text-amber-400"></i> Daftar Calon Terdaftar ({{ $candidates->count() }})
                </h3>
                <p class="text-xs text-slate-400 mt-1">Daftar calon yang sudah diinput dan siap diacak nomor urutnya</p>
            </div>

            <!-- Filters -->
            <form action="{{ route('candidates.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
                <select name="filter_type" onchange="this.form.submit()" class="bg-slate-900 border border-slate-700 text-slate-300 text-xs rounded-xl px-3 py-2">
                    <option value="all" {{ request('filter_type') == 'all' ? 'selected' : '' }}>Semua Jabatan</option>
                    <option value="wilayah" {{ request('filter_type') == 'wilayah' ? 'selected' : '' }}>Ketua Wilayah</option>
                    <option value="komisariat" {{ request('filter_type') == 'komisariat' ? 'selected' : '' }}>Ketua Komisariat</option>
                </select>

                <select name="filter_campus" onchange="this.form.submit()" class="bg-slate-900 border border-slate-700 text-slate-300 text-xs rounded-xl px-3 py-2">
                    <option value="all" {{ request('filter_campus') == 'all' ? 'selected' : '' }}>Semua Kampus</option>
                    <option value="uinam" {{ request('filter_campus') == 'uinam' ? 'selected' : '' }}>UINAM</option>
                    <option value="unm" {{ request('filter_campus') == 'unm' ? 'selected' : '' }}>UNM</option>
                    <option value="unhas" {{ request('filter_campus') == 'unhas' ? 'selected' : '' }}>UNHAS</option>
                </select>
            </form>
        </div>

        <!-- Candidates Grid Cards -->
        @if($candidates->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($candidates as $c)
            <div class="bg-slate-900/90 border border-slate-800 hover:border-slate-700 rounded-2xl p-5 relative flex flex-col justify-between transition-all hover:-translate-y-1">
                
                <!-- Badge Position -->
                <div class="flex items-center justify-between mb-4">
                    @if($c->type === 'wilayah')
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-500/20 text-blue-400 border border-blue-500/30">
                            <i class="fa-solid fa-map-pin mr-1"></i> Ketua Wilayah
                        </span>
                    @else
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-500/20 text-amber-400 border border-amber-500/30">
                            <i class="fa-solid fa-graduation-cap mr-1"></i> Komisariat {{ strtoupper($c->campus) }}
                        </span>
                    @endif

                    <!-- Ballot Number Badge if available -->
                    @if($c->nomor_urut)
                        <span class="w-8 h-8 rounded-full bg-amber-400 text-navy-950 font-black text-sm flex items-center justify-center shadow-lg" title="Nomor Urut Resmi">
                            {{ sprintf('%02d', $c->nomor_urut) }}
                        </span>
                    @else
                        <span class="text-[10px] text-slate-500 italic bg-slate-800 px-2 py-1 rounded-lg">Belum ada nomor</span>
                    @endif
                </div>

                <!-- Candidate Info -->
                <div class="flex items-start gap-4">
                    <img src="{{ $c->photo_url }}" alt="{{ $c->name }}" class="w-16 h-16 rounded-2xl object-cover border-2 border-slate-700 shadow-md">
                    <div>
                        <h4 class="font-extrabold text-white text-base leading-snug">{{ $c->name }}</h4>
                        <p class="text-xs text-slate-400 mt-0.5">{{ $c->faculty ?? 'Mahasiswa GenBI' }}</p>
                        @if($c->nim)
                            <p class="text-[11px] text-slate-500 mt-0.5">NIM: {{ $c->nim }}</p>
                        @endif
                    </div>
                </div>

                @if($c->slogan)
                <div class="mt-3 p-2.5 rounded-xl bg-slate-800/60 text-xs italic text-amber-300 border border-amber-500/10">
                    "{{ $c->slogan }}"
                </div>
                @endif

                <!-- Actions -->
                <div class="mt-5 pt-4 border-t border-slate-800/80 flex items-center justify-between gap-2">
                    <button @click="modalCandidate = {{ json_encode($c) }}; viewVisionModal = true" 
                            class="text-xs font-semibold text-blue-400 hover:text-blue-300 flex items-center gap-1">
                        <i class="fa-solid fa-eye"></i> Lihat Visi & Misi
                    </button>

                    <form action="{{ route('candidates.destroy', $c->id) }}" method="POST" onsubmit="return confirm('Hapus calon ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs text-red-400 hover:text-red-300 p-2 rounded-lg hover:bg-red-500/10">
                            <i class="fa-solid fa-trash-can"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-12 border border-dashed border-slate-800 rounded-2xl">
            <i class="fa-solid fa-users-slash text-4xl text-slate-600 mb-3"></i>
            <p class="text-slate-400 font-medium">Belum ada calon yang diinput.</p>
            <p class="text-xs text-slate-500 mt-1">Gunakan form di atas untuk menambah calon Ketua Wilayah & Komisariat.</p>
        </div>
        @endif
    </div>

    <!-- Vision Mission Modal -->
    <div x-show="viewVisionModal" x-transition class="fixed inset-0 z-50 bg-black/80 backdrop-blur-md flex items-center justify-center p-4">
        <div @click.outside="viewVisionModal = false" class="glass-card-gold w-full max-w-xl p-6 sm:p-8 rounded-3xl space-y-6 relative max-h-[90vh] overflow-y-auto">
            <button @click="viewVisionModal = false" class="absolute top-6 right-6 text-slate-400 hover:text-white">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>

            <div class="flex items-center gap-4">
                <img :src="modalCandidate.photo_url" class="w-16 h-16 rounded-2xl object-cover border-2 border-amber-400">
                <div>
                    <h3 class="text-xl font-bold text-white" x-text="modalCandidate.name"></h3>
                    <p class="text-xs text-amber-400 font-semibold" x-text="modalCandidate.type === 'wilayah' ? 'Calon Ketua Wilayah GenBI Sulsel' : 'Calon Ketua Komisariat ' + (modalCandidate.campus || '').toUpperCase()"></p>
                </div>
            </div>

            <div class="space-y-4 text-sm text-slate-300">
                <div>
                    <h4 class="font-bold text-amber-300 text-xs tracking-wider uppercase mb-1">Visi Utama</h4>
                    <p class="bg-slate-900/80 p-4 rounded-2xl border border-slate-800 leading-relaxed whitespace-pre-line" x-text="modalCandidate.vision"></p>
                </div>

                <div>
                    <h4 class="font-bold text-amber-300 text-xs tracking-wider uppercase mb-1">Misi Program Kerja</h4>
                    <p class="bg-slate-900/80 p-4 rounded-2xl border border-slate-800 leading-relaxed whitespace-pre-line" x-text="modalCandidate.mission"></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
