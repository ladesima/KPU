@extends('layouts.app')

@section('title', 'Bilik Pemilihan Suara - KPU GenBI Sulsel')

@section('content')
<div x-data="{
    step: 1, // 1: Wilayah, 2: Pilih Kampus, 3: Komisariat
    selectedWilayah: null,
    selectedCampus: '',
    selectedKomisariat: null,
    viewDetailModal: false,
    detailCandidate: {},
    isSubmitting: false,
    voteTokenResult: '',
    showSuccessModal: false,

    selectWilayahCandidate(candidate) {
        this.selectedWilayah = candidate;
        // Advance immediately to Step 2 (Pilih Kampus)
        this.step = 2;
    },

    selectCampus(campusKey) {
        this.selectedCampus = campusKey;
        this.selectedKomisariat = null;
        // Advance immediately to Step 3 (Pilih Ketua Komisariat)
        this.step = 3;
    },

    selectKomisariatCandidate(candidate) {
        this.selectedKomisariat = candidate;
    },

    async submitFullProcedure() {
        if (!this.selectedWilayah || !this.selectedCampus || !this.selectedKomisariat) {
            alert('Mohon tuntaskan seluruh prosedur pemilihan (Ketua Wilayah & Ketua Komisariat)!');
            return;
        }

        this.isSubmitting = true;

        try {
            let response = await fetch('{{ route('voting.submit') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    wilayah_candidate_id: this.selectedWilayah.id,
                    campus: this.selectedCampus,
                    komisariat_candidate_id: this.selectedKomisariat.id
                })
            });

            let res = await response.json();
            if (res.status === 'success') {
                this.voteTokenResult = res.voter_token;
                this.showSuccessModal = true;
            } else {
                alert('Gagal menyimpan suara: ' + (res.message || 'Error server'));
            }
        } catch (e) {
            alert('Kesalahan jaringan: ' + e.message);
        } finally {
            this.isSubmitting = false;
        }
    },

    resetToFirstStep() {
        this.selectedWilayah = null;
        this.selectedCampus = '';
        this.selectedKomisariat = null;
        this.showSuccessModal = false;
        this.step = 1; // Kembali ke Pemilihan Ketua Wilayah awal untuk proses pemilih baru
    },

    getCampusName(key) {
        return {
            'uinam': 'UIN Alauddin Makassar (UINAM)',
            'unm': 'Universitas Negeri Makassar (UNM)',
            'unhas': 'Universitas Hasanuddin (UNHAS)'
        }[key] || '';
    },

    getCampusLogo(key) {
        return {
            'uinam': '{{ asset('images/logo_uinam.png') }}',
            'unm': '{{ asset('images/logo_unm.png') }}',
            'unhas': '{{ asset('images/logo_unhas.jpg') }}'
        }[key] || '';
    }
}" class="max-w-5xl mx-auto space-y-8">

    <!-- Stepper Navigation Status Bar (Read Only) -->
    <div class="glass-card p-4 sm:p-6 rounded-3xl border border-blue-500/20">
        <div class="flex items-center justify-between relative">
            <div class="absolute left-0 right-0 top-1/2 -translate-y-1/2 h-1 bg-slate-800 -z-0"></div>
            
            <!-- Step 1 Indicator -->
            <div class="relative z-10 flex flex-col items-center gap-2">
                <div class="w-10 h-10 rounded-2xl flex items-center justify-center font-bold text-sm transition-all shadow-md"
                     :class="step === 1 ? 'bg-blue-600 text-white ring-4 ring-blue-500/30' : (step > 1 ? 'bg-emerald-500 text-white' : 'bg-slate-900 text-slate-500 border border-slate-700')">
                    <i x-show="step > 1" class="fa-solid fa-check text-xs"></i>
                    <span x-show="step <= 1">1</span>
                </div>
                <span class="text-xs font-semibold" :class="step === 1 ? 'text-blue-400' : 'text-slate-400'">1. Ketua Wilayah</span>
            </div>

            <!-- Step 2 Indicator -->
            <div class="relative z-10 flex flex-col items-center gap-2">
                <div class="w-10 h-10 rounded-2xl flex items-center justify-center font-bold text-sm transition-all shadow-md"
                     :class="step === 2 ? 'bg-amber-500 text-slate-950 ring-4 ring-amber-500/30' : (step > 2 ? 'bg-emerald-500 text-white' : 'bg-slate-900 text-slate-500 border border-slate-700')">
                    <i x-show="step > 2" class="fa-solid fa-check text-xs"></i>
                    <span x-show="step <= 2">2</span>
                </div>
                <span class="text-xs font-semibold" :class="step === 2 ? 'text-amber-400' : 'text-slate-400'">2. Pilih Kampus</span>
            </div>

            <!-- Step 3 Indicator -->
            <div class="relative z-10 flex flex-col items-center gap-2">
                <div class="w-10 h-10 rounded-2xl flex items-center justify-center font-bold text-sm transition-all shadow-md"
                     :class="step === 3 ? 'bg-purple-600 text-white ring-4 ring-purple-500/30' : 'bg-slate-900 text-slate-500 border border-slate-700'">
                    <span>3</span>
                </div>
                <span class="text-xs font-semibold" :class="step === 3 ? 'text-purple-400' : 'text-slate-400'">3. Ketua Komisariat</span>
            </div>
        </div>
    </div>


    <!-- STEP 1: PEMILIHAN KETUA WILAYAH GENBI SULSEL -->
    <div x-show="step === 1" x-transition class="space-y-6">
        <div class="glass-card-gold p-6 rounded-3xl border border-amber-500/30 text-center space-y-2">
            <span class="px-3 py-1 rounded-full bg-amber-500/20 text-amber-300 text-xs font-extrabold border border-amber-500/30 uppercase tracking-wider">
                Prosedur Pemilihan 1 dari 3
            </span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-white">Pilih Bakal Calon Ketua Wilayah GenBI Sulsel</h2>
            <p class="text-xs sm:text-sm text-slate-300">Pilihlah 1 calon Ketua Wilayah. Suara akan resmi terinput setelah seluruh prosedur pemilihan tuntas.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($candidatesWilayah as $c)
            <div class="bg-slate-900/90 border-2 rounded-3xl p-6 relative flex flex-col justify-between transition-all duration-300 hover:scale-[1.02]"
                 :class="selectedWilayah?.id === {{ $c->id }} ? 'border-amber-400 shadow-2xl shadow-amber-500/20 bg-slate-900' : 'border-slate-800 hover:border-slate-700'">
                
                <!-- Ballot Number -->
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-2xl bg-amber-400 text-navy-950 font-black text-xl flex items-center justify-center shadow-lg">
                        {{ $c->nomor_urut ? sprintf('%02d', $c->nomor_urut) : sprintf('%02d', $loop->iteration) }}
                    </div>
                    <span class="text-xs font-bold text-blue-400 bg-blue-500/10 px-3 py-1 rounded-full border border-blue-500/20">
                        Wilayah Sulsel
                    </span>
                </div>

                <!-- Candidate Photo & Name -->
                <div class="text-center space-y-3 my-3">
                    <img src="{{ $c->photo_url }}" class="w-28 h-28 mx-auto rounded-3xl object-cover border-4 border-slate-700 shadow-xl">
                    <div>
                        <h3 class="text-lg font-black text-white leading-tight">{{ $c->name }}</h3>
                        <p class="text-xs text-slate-400 mt-1 font-medium">{{ $c->faculty }}</p>
                    </div>
                </div>

                <!-- Slogan -->
                <p class="text-xs text-slate-300 bg-slate-950/80 p-3 rounded-2xl border border-slate-800 text-center italic my-3 min-h-[3.5rem] flex items-center justify-center">
                    "{{ $c->slogan ?? $c->vision }}"
                </p>

                <!-- Vision/Mission & Select Button -->
                <div class="space-y-3 pt-3 border-t border-slate-800">
                    <button @click="detailCandidate = {{ json_encode($c) }}; viewDetailModal = true"
                            class="w-full text-xs font-semibold text-slate-400 hover:text-white py-1.5 flex items-center justify-center gap-1">
                        <i class="fa-solid fa-circle-info"></i> Lihat Visi & Misi Complete
                    </button>

                    <button @click="selectWilayahCandidate({{ json_encode($c) }})"
                            class="w-full py-3.5 rounded-2xl font-extrabold text-sm flex items-center justify-center gap-2 transition-all"
                            :class="selectedWilayah?.id === {{ $c->id }} ? 'gold-gradient-btn' : 'bg-slate-800 hover:bg-amber-500 hover:text-slate-950 text-white'">
                        <i class="fa-solid fa-check-circle text-base"></i>
                        <span x-text="selectedWilayah?.id === {{ $c->id }} ? 'Pilihan Terpilih' : 'Pilih Calon Ini'"></span>
                    </button>
                </div>
            </div>
            @endforeach
        </div>
    </div>


    <!-- STEP 2: PEMILIHAN KAMPUS KOMISARIAT (WITH OFFICIAL CAMPUS LOGOS) -->
    <div x-show="step === 2" x-transition class="space-y-6">
        <div class="glass-card-gold p-6 rounded-3xl border border-amber-500/30 text-center space-y-2">
            <span class="px-3 py-1 rounded-full bg-amber-500/20 text-amber-300 text-xs font-extrabold border border-amber-500/30 uppercase tracking-wider">
                Prosedur Pemilihan 2 dari 3
            </span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-white">Pilih Kampus Komisariat Anda</h2>
            <p class="text-xs sm:text-sm text-slate-300">Pilihlah salah satu dari 3 kampus GenBI Sulawesi Selatan di bawah ini</p>
        </div>

        <!-- 3 Campus Cards Selection with Official Logos -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- 1. UINAM (UIN Alauddin Makassar) -->
            <div @click="selectCampus('uinam')" 
                 class="glass-card p-8 rounded-3xl border-2 border-slate-800 hover:border-emerald-400 transition-all cursor-pointer hover:scale-[1.03] text-center space-y-5 shadow-xl group">
                <div class="w-24 h-24 mx-auto rounded-3xl bg-white/95 p-3 flex items-center justify-center shadow-2xl border-2 border-emerald-500/30 group-hover:scale-110 transition-transform">
                    <img src="{{ asset('images/logo_uinam.png') }}" alt="Logo UINAM" class="w-full h-full object-contain">
                </div>
                <div>
                    <h3 class="text-xl font-extrabold text-white group-hover:text-emerald-400 transition-colors">Komisariat UINAM</h3>
                    <p class="text-xs text-slate-400 mt-1 font-medium">UIN Alauddin Makassar</p>
                </div>
                <div class="pt-1">
                    <span class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-extrabold bg-emerald-600 text-white shadow-lg group-hover:bg-emerald-500">
                        Pilih Kampus Ini <i class="fa-solid fa-arrow-right"></i>
                    </span>
                </div>
            </div>

            <!-- 2. UNM (Universitas Negeri Makassar) -->
            <div @click="selectCampus('unm')" 
                 class="glass-card p-8 rounded-3xl border-2 border-slate-800 hover:border-purple-400 transition-all cursor-pointer hover:scale-[1.03] text-center space-y-5 shadow-xl group">
                <div class="w-24 h-24 mx-auto rounded-3xl bg-white/95 p-3 flex items-center justify-center shadow-2xl border-2 border-purple-500/30 group-hover:scale-110 transition-transform">
                    <img src="{{ asset('images/logo_unm.png') }}" alt="Logo UNM" class="w-full h-full object-contain">
                </div>
                <div>
                    <h3 class="text-xl font-extrabold text-white group-hover:text-purple-400 transition-colors">Komisariat UNM</h3>
                    <p class="text-xs text-slate-400 mt-1 font-medium">Universitas Negeri Makassar</p>
                </div>
                <div class="pt-1">
                    <span class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-extrabold bg-purple-600 text-white shadow-lg group-hover:bg-purple-500">
                        Pilih Kampus Ini <i class="fa-solid fa-arrow-right"></i>
                    </span>
                </div>
            </div>

            <!-- 3. UNHAS (Universitas Hasanuddin) -->
            <div @click="selectCampus('unhas')" 
                 class="glass-card p-8 rounded-3xl border-2 border-slate-800 hover:border-rose-400 transition-all cursor-pointer hover:scale-[1.03] text-center space-y-5 shadow-xl group">
                <div class="w-24 h-24 mx-auto rounded-3xl bg-white/95 p-3 flex items-center justify-center shadow-2xl border-2 border-rose-500/30 group-hover:scale-110 transition-transform">
                    <img src="{{ asset('images/logo_unhas.jpg') }}" alt="Logo UNHAS" class="w-full h-full object-contain">
                </div>
                <div>
                    <h3 class="text-xl font-extrabold text-white group-hover:text-rose-400 transition-colors">Komisariat UNHAS</h3>
                    <p class="text-xs text-slate-400 mt-1 font-medium">Universitas Hasanuddin</p>
                </div>
                <div class="pt-1">
                    <span class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-extrabold bg-rose-600 text-white shadow-lg group-hover:bg-rose-500">
                        Pilih Kampus Ini <i class="fa-solid fa-arrow-right"></i>
                    </span>
                </div>
            </div>
        </div>
    </div>


    <!-- STEP 3: PEMILIHAN KETUA KOMISARIAT & TOMBOL SIMPAN KE DB -->
    <div x-show="step === 3" x-transition class="space-y-6">
        <div class="glass-card-gold p-6 rounded-3xl border border-amber-500/30 flex items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <!-- Campus Logo Pill in Step 3 Header -->
                <div class="w-14 h-14 bg-white/95 p-2 rounded-2xl flex items-center justify-center shadow-lg border border-white/20">
                    <img :src="getCampusLogo(selectedCampus)" class="w-full h-full object-contain">
                </div>
                <div>
                    <span class="px-3 py-1 rounded-full bg-amber-500/20 text-amber-300 text-xs font-extrabold border border-amber-500/30 uppercase tracking-wider">
                        Prosedur Pemilihan Final 3 dari 3
                    </span>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-white mt-1">Bakal Calon Ketua Komisariat <span class="text-amber-400" x-text="selectedCampus.toUpperCase()"></span></h2>
                    <p class="text-xs text-slate-300">Pilihlah 1 calon Ketua Komisariat di <span x-text="getCampusName(selectedCampus)"></span></p>
                </div>
            </div>
        </div>

        <!-- Dynamic Candidates list per campus -->
        @foreach(['uinam', 'unm', 'unhas'] as $campKey)
        <div x-show="selectedCampus === '{{ $campKey }}'" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($candidatesKomisariat[$campKey] as $c)
            <div class="bg-slate-900/90 border-2 rounded-3xl p-6 relative flex flex-col justify-between transition-all duration-300 hover:scale-[1.02]"
                 :class="selectedKomisariat?.id === {{ $c->id }} ? 'border-amber-400 shadow-2xl shadow-amber-500/20 bg-slate-900' : 'border-slate-800 hover:border-slate-700'">
                
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-2xl bg-amber-400 text-navy-950 font-black text-xl flex items-center justify-center shadow-lg">
                        {{ $c->nomor_urut ? sprintf('%02d', $c->nomor_urut) : sprintf('%02d', $loop->iteration) }}
                    </div>
                    <span class="text-xs font-bold text-amber-400 bg-amber-500/10 px-3 py-1 rounded-full border border-amber-500/20 uppercase flex items-center gap-1.5">
                        <img src="{{ asset('images/logo_' . $campKey . ($campKey === 'unhas' ? '.jpg' : '.png')) }}" class="w-4 h-4 object-contain">
                        Komisariat {{ $campKey }}
                    </span>
                </div>

                <div class="text-center space-y-3 my-3">
                    <img src="{{ $c->photo_url }}" class="w-28 h-28 mx-auto rounded-3xl object-cover border-4 border-slate-700 shadow-xl">
                    <div>
                        <h3 class="text-lg font-black text-white leading-tight">{{ $c->name }}</h3>
                        <p class="text-xs text-slate-400 mt-1 font-medium">{{ $c->faculty }}</p>
                    </div>
                </div>

                <p class="text-xs text-slate-300 bg-slate-950/80 p-3 rounded-2xl border border-slate-800 text-center italic my-3 min-h-[3.5rem] flex items-center justify-center">
                    "{{ $c->slogan ?? $c->vision }}"
                </p>

                <div class="space-y-3 pt-3 border-t border-slate-800">
                    <button @click="detailCandidate = {{ json_encode($c) }}; viewDetailModal = true"
                            class="w-full text-xs font-semibold text-slate-400 hover:text-white py-1.5 flex items-center justify-center gap-1">
                        <i class="fa-solid fa-circle-info"></i> Lihat Visi & Misi Complete
                    </button>

                    <button @click="selectKomisariatCandidate({{ json_encode($c) }})"
                            class="w-full py-3.5 rounded-2xl font-extrabold text-sm flex items-center justify-center gap-2 transition-all"
                            :class="selectedKomisariat?.id === {{ $c->id }} ? 'gold-gradient-btn ring-4 ring-amber-400/40' : 'bg-slate-800 hover:bg-amber-500 hover:text-slate-950 text-white'">
                        <i class="fa-solid fa-check-circle text-base"></i>
                        <span x-text="selectedKomisariat?.id === {{ $c->id }} ? 'Calon Terpilih' : 'Pilih Calon Ini'"></span>
                    </button>
                </div>
            </div>
            @empty
            <div class="col-span-full py-12 text-center text-slate-500">Belum ada calon untuk kampus {{ strtoupper($campKey) }}.</div>
            @endforelse
        </div>
        @endforeach

        <!-- Final Submit Bar: Simpan Suara Ke Database & Kembali ke Pemilihan Ketua Wilayah -->
        <div x-show="selectedWilayah && selectedCampus && selectedKomisariat" x-transition
             class="sticky bottom-6 glass-card-gold p-6 rounded-3xl border-2 border-amber-400 shadow-2xl flex flex-col sm:flex-row items-center justify-between gap-6">
            <div>
                <span class="px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 text-xs font-bold border border-emerald-500/30">
                    <i class="fa-solid fa-check-double mr-1"></i> Prosedur Lengkap & Siap Disimpan
                </span>
                <h4 class="text-base font-extrabold text-white mt-2">
                    Wilayah: <span x-text="selectedWilayah?.name" class="text-amber-400"></span> • 
                    Komisariat: <span x-text="selectedKomisariat?.name" class="text-amber-400"></span>
                </h4>
            </div>

            <button @click="submitFullProcedure()" :disabled="isSubmitting" 
                    class="gold-gradient-btn px-8 py-4 rounded-2xl text-sm font-black flex items-center gap-3 shadow-2xl hover:scale-105 transition-all disabled:opacity-50 whitespace-nowrap">
                <i class="fa-solid" :class="isSubmitting ? 'fa-spinner animate-spin' : 'fa-floppy-disk text-lg'"></i>
                <span>Simpan Suara & Kembali ke Pemilihan Ketua Wilayah</span>
            </button>
        </div>
    </div>


    <!-- Candidate Detail Modal (Visi & Misi) -->
    <div x-show="viewDetailModal" x-transition class="fixed inset-0 z-50 bg-black/80 backdrop-blur-md flex items-center justify-center p-4">
        <div @click.outside="viewDetailModal = false" class="glass-card-gold w-full max-w-xl p-6 sm:p-8 rounded-3xl space-y-6 relative max-h-[90vh] overflow-y-auto">
            <button @click="viewDetailModal = false" class="absolute top-6 right-6 text-slate-400 hover:text-white">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>

            <div class="flex items-center gap-4">
                <img :src="detailCandidate.photo_url" class="w-16 h-16 rounded-2xl object-cover border-2 border-amber-400">
                <div>
                    <h3 class="text-xl font-bold text-white" x-text="detailCandidate.name"></h3>
                    <p class="text-xs text-amber-400 font-semibold" x-text="detailCandidate.type === 'wilayah' ? 'Calon Ketua Wilayah GenBI Sulsel' : 'Calon Ketua Komisariat ' + (detailCandidate.campus || '').toUpperCase()"></p>
                </div>
            </div>

            <div class="space-y-4 text-sm text-slate-300">
                <div>
                    <h4 class="font-bold text-amber-300 text-xs tracking-wider uppercase mb-1">Visi Utama</h4>
                    <p class="bg-slate-900/80 p-4 rounded-2xl border border-slate-800 leading-relaxed whitespace-pre-line" x-text="detailCandidate.vision"></p>
                </div>

                <div>
                    <h4 class="font-bold text-amber-300 text-xs tracking-wider uppercase mb-1">Misi Program Kerja</h4>
                    <p class="bg-slate-900/80 p-4 rounded-2xl border border-slate-800 leading-relaxed whitespace-pre-line" x-text="detailCandidate.mission"></p>
                </div>
            </div>
        </div>
    </div>


    <!-- SUCCESS MODAL RECEIPT -->
    <div x-show="showSuccessModal" x-transition class="fixed inset-0 z-50 bg-black/90 backdrop-blur-lg flex items-center justify-center p-4">
        <div class="glass-card-gold w-full max-w-lg p-8 rounded-3xl text-center space-y-6 border-2 border-emerald-400 relative">
            
            <div class="w-20 h-20 mx-auto rounded-full bg-emerald-500/20 border-2 border-emerald-400 flex items-center justify-center text-emerald-400 text-4xl shadow-xl">
                <i class="fa-solid fa-circle-check"></i>
            </div>

            <div>
                <h2 class="text-2xl font-black text-white">Seluruh Suara Berhasil Disimpan!</h2>
                <p class="text-xs text-slate-300 mt-2">Seluruh prosedur pemilihan telah selesai. Suara Anda telah masuk ke database & hasil realtime!</p>
            </div>

            <div class="bg-slate-950 p-4 rounded-2xl border border-slate-800 space-y-1">
                <p class="text-[11px] text-slate-500 uppercase tracking-widest font-bold">Kode Struk Bukti Pemilihan</p>
                <p class="font-mono text-lg font-black text-amber-400 tracking-wider" x-text="voteTokenResult"></p>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 pt-2">
                <button @click="resetToFirstStep()" class="flex-1 gold-gradient-btn py-3.5 rounded-xl font-bold text-xs flex items-center justify-center gap-2 shadow-lg">
                    <i class="fa-solid fa-rotate-left"></i> Kembali ke Pemilihan Ketua Wilayah (Pemilih Baru)
                </button>
                <a href="{{ route('results.index') }}" class="flex-1 blue-gradient-btn py-3.5 rounded-xl font-bold text-xs text-white flex items-center justify-center gap-2 shadow-lg">
                    <i class="fa-solid fa-chart-pie"></i> Lihat Hasil Realtime
                </a>
            </div>
        </div>
    </div>

</div>
@endsection
