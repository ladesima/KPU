@extends('layouts.app')

@section('title', 'Pemberian & Acak Nomor Urut - KPU GenBI Sulsel')

@section('content')
<div x-data="{
    isShuffling: false,
    activeTab: 'all',
    shuffleMessage: '',
    cardNumbers: {},
    animatingCards: {},
    showSuccessToast: false,

    init() {
        // Initialize card numbers from initial DB state
        @foreach($candidatesWilayah as $c)
            this.cardNumbers[{{ $c->id }}] = '{{ $c->nomor_urut ? sprintf('%02d', $c->nomor_urut) : '?' }}';
        @endforeach
        @foreach($candidatesUinam as $c)
            this.cardNumbers[{{ $c->id }}] = '{{ $c->nomor_urut ? sprintf('%02d', $c->nomor_urut) : '?' }}';
        @endforeach
        @foreach($candidatesUnm as $c)
            this.cardNumbers[{{ $c->id }}] = '{{ $c->nomor_urut ? sprintf('%02d', $c->nomor_urut) : '?' }}';
        @endforeach
        @foreach($candidatesUnhas as $c)
            this.cardNumbers[{{ $c->id }}] = '{{ $c->nomor_urut ? sprintf('%02d', $c->nomor_urut) : '?' }}';
        @endforeach
    },

    playBeepSound() {
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.frequency.setValueAtTime(600, ctx.currentTime);
            gain.gain.setValueAtTime(0.08, ctx.currentTime);
            osc.start();
            osc.stop(ctx.currentTime + 0.05);
        } catch (e) {}
    },

    playVictorySound() {
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.frequency.setValueAtTime(880, ctx.currentTime);
            gain.gain.setValueAtTime(0.15, ctx.currentTime);
            osc.start();
            osc.stop(ctx.currentTime + 0.25);
        } catch (e) {}
    },

    async triggerShuffle(category = 'all') {
        if (this.isShuffling) return;

        this.isShuffling = true;
        this.shuffleMessage = 'Mengacak nomor urut calon...';

        // 1. Send AJAX Request to backend
        let assignPromise = fetch('{{ route('candidates.assign-random') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ category: category })
        }).then(res => res.json());

        // 2. Start rapid slot-machine spinning animation on all target cards
        let spinInterval = setInterval(() => {
            Object.keys(this.cardNumbers).forEach(id => {
                let randomNum = Math.floor(Math.random() * 9) + 1;
                this.cardNumbers[id] = '0' + randomNum;
                this.animatingCards[id] = true;
            });
            this.playBeepSound();
        }, 60);

        // 3. Minimum spin time 2.2 seconds for epic visual effect
        let delayPromise = new Promise(resolve => setTimeout(resolve, 2200));

        let [res] = await Promise.all([assignPromise, delayPromise]);

        clearInterval(spinInterval);

        if (res && res.status === 'success' && res.assigned) {
            // 4. Reveal assigned numbers card by card with a slight stagger
            let candidateIds = Object.keys(res.assigned);
            
            for (let i = 0; i < candidateIds.length; i++) {
                let id = candidateIds[i];
                let realNum = res.assigned[id];
                this.cardNumbers[id] = realNum < 10 ? '0' + realNum : realNum;
                this.animatingCards[id] = false;
                await new Promise(r => setTimeout(r, 90)); // Stagger reveal
            }

            this.playVictorySound();
            this.showSuccessToast = true;
            setTimeout(() => { this.showSuccessToast = false; }, 4000);
        } else {
            alert('Gagal mengacak nomor urut.');
        }

        this.isShuffling = false;
    }
}" class="space-y-8">

    <!-- Header Banner -->
    <div class="glass-card-gold p-8 rounded-3xl border border-amber-500/30 flex flex-col md:flex-row items-center justify-between gap-6 relative overflow-hidden">
        <div class="z-10">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/20 text-amber-300 text-xs font-bold mb-3 border border-amber-500/30">
                <i class="fa-solid fa-dice" :class="isShuffling ? 'animate-spin text-amber-400' : ''"></i> Tahap 2: Pengundian & Pemberian Nomor Urut
            </div>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">Pemberian Nomor Urut Calon</h1>
            <p class="text-slate-300 text-sm mt-2 max-w-2xl">
                Setiap calon Ketua Wilayah dan Ketua Komisariat (UINAM, UNM, UNHAS) akan mendapatkan **Nomor Urut Resmi (1, 2, 3, dst)** secara acak untuk surat suara pemilihan.
            </p>
        </div>

        <div class="z-10 flex flex-wrap gap-3">
            <!-- Shuffle All Button -->
            <button @click="triggerShuffle('all')" :disabled="isShuffling" 
                    class="gold-gradient-btn px-7 py-4 rounded-2xl text-sm font-black flex items-center gap-3 shadow-2xl hover:scale-105 transition-all disabled:opacity-50 relative overflow-hidden">
                <i class="fa-solid fa-dice text-xl" :class="isShuffling ? 'animate-spin' : ''"></i>
                <span x-text="isShuffling ? 'Sedang Mengacak...' : 'Acak Semua Nomor Urut '"></span>
            </button>

            <!-- Reset Button -->
            <form action="{{ route('candidates.reset-numbers') }}" method="POST" onsubmit="return confirm('Reset semua nomor urut calon?')">
                @csrf
                <button type="submit" class="bg-slate-900 hover:bg-red-500/20 text-red-400 border border-slate-700 hover:border-red-500/50 px-4 py-4 rounded-2xl text-xs font-bold flex items-center gap-2">
                    <i class="fa-solid fa-rotate-left"></i> Reset
                </button>
            </form>
        </div>
    </div>

    <!-- Live Toast Notification -->
    <div x-show="showSuccessToast" x-transition 
         class="fixed bottom-8 right-8 z-50 glass-card-gold p-5 rounded-2xl border-2 border-amber-400 shadow-2xl flex items-center gap-4 text-white">
        <div class="w-12 h-12 rounded-xl bg-amber-400 text-navy-950 font-black text-2xl flex items-center justify-center shadow">
            <i class="fa-solid fa-check"></i>
        </div>
        <div>
            <h4 class="font-extrabold text-sm text-white">Pengacakan Nomor Urut Selesai!</h4>
            <p class="text-xs text-amber-300">Nomor urut calon telah berhasil diperbarui di database.</p>
        </div>
    </div>

    <!-- Category Tabs -->
    <div class="flex items-center gap-2 overflow-x-auto pb-2 scrollbar-none">
        <button @click="activeTab = 'all'" 
                :class="activeTab === 'all' ? 'bg-amber-500 text-slate-950 font-black shadow-lg' : 'bg-slate-900 text-slate-400 hover:text-white border border-slate-800'"
                class="px-5 py-2.5 rounded-xl text-xs uppercase font-bold tracking-wider transition-all whitespace-nowrap">
            <i class="fa-solid fa-layer-group mr-1.5"></i> Semua Kategori
        </button>
        <button @click="activeTab = 'wilayah'" 
                :class="activeTab === 'wilayah' ? 'bg-blue-600 text-white font-bold shadow-lg' : 'bg-slate-900 text-slate-400 hover:text-white border border-slate-800'"
                class="px-5 py-2.5 rounded-xl text-xs uppercase font-bold tracking-wider transition-all whitespace-nowrap">
            <i class="fa-solid fa-map-location-dot mr-1.5"></i> Ketua Wilayah
        </button>
        <button @click="activeTab = 'uinam'" 
                :class="activeTab === 'uinam' ? 'bg-emerald-600 text-white font-bold shadow-lg' : 'bg-slate-900 text-slate-400 hover:text-white border border-slate-800'"
                class="px-5 py-2.5 rounded-xl text-xs uppercase font-bold tracking-wider transition-all whitespace-nowrap">
            Komisariat UINAM
        </button>
        <button @click="activeTab = 'unm'" 
                :class="activeTab === 'unm' ? 'bg-purple-600 text-white font-bold shadow-lg' : 'bg-slate-900 text-slate-400 hover:text-white border border-slate-800'"
                class="px-5 py-2.5 rounded-xl text-xs uppercase font-bold tracking-wider transition-all whitespace-nowrap">
            Komisariat UNM
        </button>
        <button @click="activeTab = 'unhas'" 
                :class="activeTab === 'unhas' ? 'bg-rose-600 text-white font-bold shadow-lg' : 'bg-slate-900 text-slate-400 hover:text-white border border-slate-800'"
                class="px-5 py-2.5 rounded-xl text-xs uppercase font-bold tracking-wider transition-all whitespace-nowrap">
            Komisariat UNHAS
        </button>
    </div>

    <!-- 1. Section: Ketua Wilayah -->
    <div x-show="activeTab === 'all' || activeTab === 'wilayah'" class="space-y-4">
        <div class="flex items-center justify-between border-b border-slate-800 pb-3">
            <h3 class="text-xl font-bold text-white flex items-center gap-2">
                <i class="fa-solid fa-crown text-amber-400"></i> Calon Ketua Wilayah GenBI Sulsel
            </h3>
            <button @click="triggerShuffle('wilayah')" :disabled="isShuffling" class="text-xs font-semibold text-amber-400 hover:text-amber-300 flex items-center gap-1">
                <i class="fa-solid fa-shuffle"></i> Acak Kategori Ini
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($candidatesWilayah as $c)
            <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 relative overflow-hidden flex flex-col justify-between transition-all duration-300 hover:border-amber-500/50"
                 :class="animatingCards[{{ $c->id }}] ? 'ring-4 ring-amber-400/50 scale-[1.03]' : ''">
                
                <div class="flex items-center justify-between gap-4 mb-4">
                    <!-- Animated Big Ballot Number Circle -->
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-amber-400 to-amber-600 text-navy-950 font-black text-3xl flex items-center justify-center shadow-xl border-2 border-amber-300 transition-all duration-200"
                         :class="animatingCards[{{ $c->id }}] ? 'animate-pulse scale-110' : ''">
                        <span x-text="cardNumbers[{{ $c->id }}] || '?'"></span>
                    </div>

                    <div class="text-right">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 bg-slate-800 px-3 py-1 rounded-full border border-slate-700">
                            Calon #{{ $loop->iteration }}
                        </span>
                    </div>
                </div>

                <div class="flex items-center gap-4 my-2">
                    <img src="{{ $c->photo_url }}" class="w-16 h-16 rounded-2xl object-cover border-2 border-slate-700">
                    <div>
                        <h4 class="font-extrabold text-white text-lg leading-tight">{{ $c->name }}</h4>
                        <p class="text-xs text-amber-400 mt-1 font-medium">{{ $c->faculty ?? 'GenBI Sulsel' }}</p>
                    </div>
                </div>

                <p class="text-xs text-slate-400 bg-slate-950/60 p-3 rounded-xl border border-slate-800/80 line-clamp-2 mt-3">
                    "{{ $c->slogan ?? $c->vision }}"
                </p>
            </div>
            @empty
            <div class="col-span-full py-8 text-center text-slate-500 text-sm">Belum ada calon Ketua Wilayah.</div>
            @endforelse
        </div>
    </div>

    <!-- 2. Section: Komisariat UINAM -->
    <div x-show="activeTab === 'all' || activeTab === 'uinam'" class="space-y-4 pt-6">
        <div class="flex items-center justify-between border-b border-slate-800 pb-3">
            <h3 class="text-xl font-bold text-white flex items-center gap-2">
                <i class="fa-solid fa-building-columns text-emerald-400"></i> Calon Ketua Komisariat UINAM
            </h3>
            <button @click="triggerShuffle('uinam')" :disabled="isShuffling" class="text-xs font-semibold text-emerald-400 hover:text-emerald-300 flex items-center gap-1">
                <i class="fa-solid fa-shuffle"></i> Acak Kategori Ini
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($candidatesUinam as $c)
            <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 relative overflow-hidden flex flex-col justify-between transition-all duration-300 hover:border-emerald-500/50"
                 :class="animatingCards[{{ $c->id }}] ? 'ring-4 ring-emerald-400/50 scale-[1.03]' : ''">
                
                <div class="flex items-center justify-between gap-4 mb-4">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-emerald-400 to-emerald-600 text-slate-950 font-black text-3xl flex items-center justify-center shadow-xl border-2 border-emerald-300 transition-all duration-200"
                         :class="animatingCards[{{ $c->id }}] ? 'animate-pulse scale-110' : ''">
                        <span x-text="cardNumbers[{{ $c->id }}] || '?'"></span>
                    </div>
                    <span class="text-[10px] font-bold uppercase text-emerald-400 bg-emerald-500/10 px-3 py-1 rounded-full border border-emerald-500/20">
                        UINAM
                    </span>
                </div>

                <div class="flex items-center gap-4 my-2">
                    <img src="{{ $c->photo_url }}" class="w-16 h-16 rounded-2xl object-cover border-2 border-slate-700">
                    <div>
                        <h4 class="font-extrabold text-white text-lg leading-tight">{{ $c->name }}</h4>
                        <p class="text-xs text-slate-400 mt-1 font-medium">{{ $c->faculty }}</p>
                    </div>
                </div>

                <p class="text-xs text-slate-400 bg-slate-950/60 p-3 rounded-xl border border-slate-800/80 line-clamp-2 mt-3">
                    "{{ $c->slogan ?? $c->vision }}"
                </p>
            </div>
            @empty
            <div class="col-span-full py-8 text-center text-slate-500 text-sm">Belum ada calon Komisariat UINAM.</div>
            @endforelse
        </div>
    </div>

    <!-- 3. Section: Komisariat UNM -->
    <div x-show="activeTab === 'all' || activeTab === 'unm'" class="space-y-4 pt-6">
        <div class="flex items-center justify-between border-b border-slate-800 pb-3">
            <h3 class="text-xl font-bold text-white flex items-center gap-2">
                <i class="fa-solid fa-graduation-cap text-purple-400"></i> Calon Ketua Komisariat UNM
            </h3>
            <button @click="triggerShuffle('unm')" :disabled="isShuffling" class="text-xs font-semibold text-purple-400 hover:text-purple-300 flex items-center gap-1">
                <i class="fa-solid fa-shuffle"></i> Acak Kategori Ini
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($candidatesUnm as $c)
            <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 relative overflow-hidden flex flex-col justify-between transition-all duration-300 hover:border-purple-500/50"
                 :class="animatingCards[{{ $c->id }}] ? 'ring-4 ring-purple-400/50 scale-[1.03]' : ''">
                
                <div class="flex items-center justify-between gap-4 mb-4">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-purple-400 to-purple-600 text-white font-black text-3xl flex items-center justify-center shadow-xl border-2 border-purple-300 transition-all duration-200"
                         :class="animatingCards[{{ $c->id }}] ? 'animate-pulse scale-110' : ''">
                        <span x-text="cardNumbers[{{ $c->id }}] || '?'"></span>
                    </div>
                    <span class="text-[10px] font-bold uppercase text-purple-400 bg-purple-500/10 px-3 py-1 rounded-full border border-purple-500/20">
                        UNM
                    </span>
                </div>

                <div class="flex items-center gap-4 my-2">
                    <img src="{{ $c->photo_url }}" class="w-16 h-16 rounded-2xl object-cover border-2 border-slate-700">
                    <div>
                        <h4 class="font-extrabold text-white text-lg leading-tight">{{ $c->name }}</h4>
                        <p class="text-xs text-slate-400 mt-1 font-medium">{{ $c->faculty }}</p>
                    </div>
                </div>

                <p class="text-xs text-slate-400 bg-slate-950/60 p-3 rounded-xl border border-slate-800/80 line-clamp-2 mt-3">
                    "{{ $c->slogan ?? $c->vision }}"
                </p>
            </div>
            @empty
            <div class="col-span-full py-8 text-center text-slate-500 text-sm">Belum ada calon Komisariat UNM.</div>
            @endforelse
        </div>
    </div>

    <!-- 4. Section: Komisariat UNHAS -->
    <div x-show="activeTab === 'all' || activeTab === 'unhas'" class="space-y-4 pt-6">
        <div class="flex items-center justify-between border-b border-slate-800 pb-3">
            <h3 class="text-xl font-bold text-white flex items-center gap-2">
                <i class="fa-solid fa-university text-rose-400"></i> Calon Ketua Komisariat UNHAS
            </h3>
            <button @click="triggerShuffle('unhas')" :disabled="isShuffling" class="text-xs font-semibold text-rose-400 hover:text-rose-300 flex items-center gap-1">
                <i class="fa-solid fa-shuffle"></i> Acak Kategori Ini
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($candidatesUnhas as $c)
            <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 relative overflow-hidden flex flex-col justify-between transition-all duration-300 hover:border-rose-500/50"
                 :class="animatingCards[{{ $c->id }}] ? 'ring-4 ring-rose-400/50 scale-[1.03]' : ''">
                
                <div class="flex items-center justify-between gap-4 mb-4">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-rose-400 to-rose-600 text-white font-black text-3xl flex items-center justify-center shadow-xl border-2 border-rose-300 transition-all duration-200"
                         :class="animatingCards[{{ $c->id }}] ? 'animate-pulse scale-110' : ''">
                        <span x-text="cardNumbers[{{ $c->id }}] || '?'"></span>
                    </div>
                    <span class="text-[10px] font-bold uppercase text-rose-400 bg-rose-500/10 px-3 py-1 rounded-full border border-rose-500/20">
                        UNHAS
                    </span>
                </div>

                <div class="flex items-center gap-4 my-2">
                    <img src="{{ $c->photo_url }}" class="w-16 h-16 rounded-2xl object-cover border-2 border-slate-700">
                    <div>
                        <h4 class="font-extrabold text-white text-lg leading-tight">{{ $c->name }}</h4>
                        <p class="text-xs text-slate-400 mt-1 font-medium">{{ $c->faculty }}</p>
                    </div>
                </div>

                <p class="text-xs text-slate-400 bg-slate-950/60 p-3 rounded-xl border border-slate-800/80 line-clamp-2 mt-3">
                    "{{ $c->slogan ?? $c->vision }}"
                </p>
            </div>
            @empty
            <div class="col-span-full py-8 text-center text-slate-500 text-sm">Belum ada calon Komisariat UNHAS.</div>
            @endforelse
        </div>
    </div>

</div>
@endsection
