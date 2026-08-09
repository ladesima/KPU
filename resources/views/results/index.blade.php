@extends('layouts.app')

@section('title', 'Hasil Polling Realtime - KPU GenBI Sulsel')

@section('content')
<div x-data="{
    totalVoters: {{ $totalVoters }},
    totalCandidates: {{ $totalCandidates }},
    totalWilayahVotes: {{ $totalWilayahVotes }},
    candidatesWilayah: {{ json_encode($candidatesWilayah) }},
    komisariatResults: {{ json_encode($komisariatResults) }},
    chartWilayah: null,
    chartKomisariat: null,
    lastUpdated: 'Baru saja',
    isRefreshing: false,

    async fetchLatestData() {
        this.isRefreshing = true;
        try {
            // Append Date.now() timestamp to guarantee NO BROWSER CACHING!
            let res = await fetch('{{ route('results.api-data') }}?t=' + Date.now(), {
                headers: {
                    'Cache-Control': 'no-cache, no-store, must-revalidate',
                    'Pragma': 'no-cache'
                }
            });
            let data = await res.json();
            
            // Reactively update Alpine state variables
            this.totalVoters = data.totalVoters;
            this.totalCandidates = data.totalCandidates;
            this.totalWilayahVotes = data.totalWilayahVotes;
            this.candidatesWilayah = data.candidatesWilayah;
            this.komisariatResults = data.komisariatResults;

            // Live update Chart.js datasets
            this.updateCharts();
            this.lastUpdated = new Date().toLocaleTimeString('id-ID');
        } catch (e) {
            console.error('Error fetching live polling results:', e);
        } finally {
            setTimeout(() => { this.isRefreshing = false; }, 200);
        }
    },

    initCharts() {
        // 1. Wilayah Pie Chart Initialization
        const ctxWilayah = document.getElementById('chartWilayah').getContext('2d');
        this.chartWilayah = new Chart(ctxWilayah, {
            type: 'pie',
            data: {
                labels: this.candidatesWilayah.map(c => {
                    let numStr = c.nomor_urut ? ('0' + c.nomor_urut).slice(-2) + '. ' : '';
                    return numStr + c.name + ' (' + c.votes_count + ' suara)';
                }),
                datasets: [{
                    data: this.candidatesWilayah.map(c => parseInt(c.votes_count) || 0),
                    backgroundColor: ['#F59E0B', '#2563EB', '#10B981', '#8B5CF6', '#EC4899', '#F43F5E'],
                    borderWidth: 2,
                    borderColor: '#0f172a'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: { duration: 400 },
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: '#94a3b8', font: { family: 'Plus Jakarta Sans', size: 12, weight: 'bold' } }
                    }
                }
            }
        });

        // 2. Komisariat Doughnut Chart Initialization
        const ctxKomisariat = document.getElementById('chartKomisariat').getContext('2d');
        let uinamCount = parseInt(this.komisariatResults['uinam']?.total_votes) || 0;
        let unmCount = parseInt(this.komisariatResults['unm']?.total_votes) || 0;
        let unhasCount = parseInt(this.komisariatResults['unhas']?.total_votes) || 0;

        this.chartKomisariat = new Chart(ctxKomisariat, {
            type: 'doughnut',
            data: {
                labels: [
                    'UINAM (' + uinamCount + ' suara)',
                    'UNM (' + unmCount + ' suara)',
                    'UNHAS (' + unhasCount + ' suara)'
                ],
                datasets: [{
                    data: [uinamCount, unmCount, unhasCount],
                    backgroundColor: ['#10B981', '#9333EA', '#F43F5E'],
                    borderWidth: 2,
                    borderColor: '#0f172a'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: { duration: 400 },
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: '#94a3b8', font: { family: 'Plus Jakarta Sans', size: 12, weight: 'bold' } }
                    }
                }
            }
        });
    },

    updateCharts() {
        if (this.chartWilayah && this.candidatesWilayah) {
            // Force update labels with live vote count
            this.chartWilayah.data.labels = this.candidatesWilayah.map(c => {
                let numStr = c.nomor_urut ? ('0' + c.nomor_urut).slice(-2) + '. ' : '';
                return numStr + c.name + ' (' + c.votes_count + ' suara)';
            });

            // Force update dataset array values
            this.chartWilayah.data.datasets[0].data = this.candidatesWilayah.map(c => parseInt(c.votes_count) || 0);
            this.chartWilayah.update(); // Trigger slice re-draw
        }

        if (this.chartKomisariat && this.komisariatResults) {
            let uinamCount = parseInt(this.komisariatResults['uinam']?.total_votes) || 0;
            let unmCount = parseInt(this.komisariatResults['unm']?.total_votes) || 0;
            let unhasCount = parseInt(this.komisariatResults['unhas']?.total_votes) || 0;

            this.chartKomisariat.data.labels = [
                'UINAM (' + uinamCount + ' suara)',
                'UNM (' + unmCount + ' suara)',
                'UNHAS (' + unhasCount + ' suara)'
            ];

            this.chartKomisariat.data.datasets[0].data = [uinamCount, unmCount, unhasCount];
            this.chartKomisariat.update(); // Trigger slice re-draw
        }
    },

    init() {
        this.$nextTick(() => {
            this.initCharts();
        });

        // Instant Live Auto-Sync every 1 second (1000ms) with Cache-Busting!
        setInterval(() => {
            this.fetchLatestData();
        }, 1000);
    }
}" class="space-y-8">

    <!-- Header Banner -->
    <div class="glass-card p-6 sm:p-8 rounded-3xl border border-emerald-500/20 flex flex-col md:flex-row items-center justify-between gap-6 relative overflow-hidden">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-400 text-xs font-bold mb-3 border border-emerald-500/30">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-ping"></span> Live Instant Sync (1 Detik)
            </div>
            <h1 class="text-3xl font-extrabold text-white tracking-tight">Hasil Perolehan Suara Pemilu</h1>
            <p class="text-slate-300 text-sm mt-1">Pemilihan Ketua Wilayah & Ketua Komisariat GenBI Sulawesi Selatan 2026/2027</p>
        </div>

        <div class="flex items-center gap-4">
            <button @click="fetchLatestData()" class="bg-slate-900 hover:bg-slate-800 text-slate-200 border border-slate-700 px-4 py-2.5 rounded-xl text-xs font-bold flex items-center gap-2 shadow">
                <i class="fa-solid fa-arrows-rotate" :class="isRefreshing ? 'animate-spin text-emerald-400' : ''"></i> 
                <span>Sync Now</span>
            </button>
            <span class="text-xs text-slate-400 bg-slate-900/80 px-3 py-2 rounded-xl border border-slate-800">
                Update: <strong x-text="lastUpdated" class="text-emerald-400"></strong>
            </span>
        </div>
    </div>

    <!-- Overall Metrics Stats Cards (Reactive) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Card 1: Total Pemilih -->
        <div class="glass-card p-6 rounded-3xl border border-blue-500/20 flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-blue-500/20 text-blue-400 flex items-center justify-center text-2xl shadow-lg border border-blue-500/30">
                <i class="fa-solid fa-users text-blue-400"></i>
            </div>
            <div>
                <p class="text-xs text-slate-400 font-bold uppercase tracking-wider">Total Pemilih</p>
                <h3 class="text-2xl font-black text-white mt-1">
                    <span x-text="totalVoters"></span> <span class="text-xs font-normal text-slate-400">suara</span>
                </h3>
            </div>
        </div>

        <!-- Card 2: Total Calon -->
        <div class="glass-card p-6 rounded-3xl border border-amber-500/20 flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-amber-500/20 text-amber-400 flex items-center justify-center text-2xl shadow-lg border border-amber-500/30">
                <i class="fa-solid fa-user-tie text-amber-400"></i>
            </div>
            <div>
                <p class="text-xs text-slate-400 font-bold uppercase tracking-wider">Total Paslon</p>
                <h3 class="text-2xl font-black text-white mt-1">
                    <span x-text="totalCandidates"></span> <span class="text-xs font-normal text-slate-400">kandidat</span>
                </h3>
            </div>
        </div>

        <!-- Card 3: Suara Wilayah -->
        <div class="glass-card p-6 rounded-3xl border border-emerald-500/20 flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-2xl shadow-lg border border-emerald-500/30">
                <i class="fa-solid fa-box-archive text-emerald-400"></i>
            </div>
            <div>
                <p class="text-xs text-slate-400 font-bold uppercase tracking-wider">Suara Wilayah</p>
                <h3 class="text-2xl font-black text-white mt-1">
                    <span x-text="totalWilayahVotes"></span> <span class="text-xs font-normal text-slate-400">suara</span>
                </h3>
            </div>
        </div>

        <!-- Card 4: Status Polling -->
        <div class="glass-card p-6 rounded-3xl border border-purple-500/20 flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-purple-500/20 text-purple-400 flex items-center justify-center text-2xl shadow-lg border border-purple-500/30">
                <i class="fa-solid fa-bolt text-emerald-400 animate-pulse"></i>
            </div>
            <div>
                <p class="text-xs text-slate-400 font-bold uppercase tracking-wider">Status Pemilu</p>
                <h3 class="text-base font-black text-emerald-400 mt-1">INSTANT LIVE 1S</h3>
            </div>
        </div>
    </div>


    <!-- CHARTS SECTION: PIE CHARTS VISUALIZATION -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <!-- Pie Chart 1: Ketua Wilayah GenBI Sulsel -->
        <div class="glass-card p-6 sm:p-8 rounded-3xl border border-slate-800 space-y-6">
            <div class="flex items-center justify-between border-b border-slate-800 pb-4">
                <div>
                    <h3 class="text-lg font-bold text-white flex items-center gap-2">
                        <i class="fa-solid fa-chart-pie text-amber-400"></i> Pie Chart Ketua Wilayah
                    </h3>
                    <p class="text-xs text-slate-400">Persentase Perolehan Suara Calon Ketua Wilayah GenBI Sulsel</p>
                </div>
            </div>

            <div class="relative h-72 flex items-center justify-center">
                <canvas id="chartWilayah"></canvas>
            </div>
        </div>

        <!-- Pie Chart 2: Ketua Komisariat Kampus -->
        <div class="glass-card p-6 sm:p-8 rounded-3xl border border-slate-800 space-y-6">
            <div class="flex items-center justify-between border-b border-slate-800 pb-4">
                <div>
                    <h3 class="text-lg font-bold text-white flex items-center gap-2">
                        <i class="fa-solid fa-chart-pie text-emerald-400"></i> Pie Chart Ketua Komisariat
                    </h3>
                    <p class="text-xs text-slate-400">Perolehan Suara Calon Komisariat per Kampus (UINAM, UNM, UNHAS)</p>
                </div>
            </div>

            <div class="relative h-72 flex items-center justify-center">
                <canvas id="chartKomisariat"></canvas>
            </div>
        </div>

    </div>


    <!-- REALTIME RESULTS TABLES (Reactive Alpine Iteration) -->
    <div class="space-y-8">
        
        <!-- Table 1: Ketua Wilayah Results Table -->
        <div class="glass-card p-6 sm:p-8 rounded-3xl border border-slate-800 space-y-6">
            <div class="flex items-center justify-between border-b border-slate-800 pb-4">
                <div>
                    <h3 class="text-xl font-bold text-white flex items-center gap-2">
                        <i class="fa-solid fa-check-double text-blue-400"></i> Perolehan Suara Calon Ketua Wilayah GenBI Sulsel
                    </h3>
                    <p class="text-xs text-slate-400 mt-0.5">Tabel hasil polling resmi ter-update otomatis tanpa refresh</p>
                </div>
                <span class="text-xs bg-blue-500/10 text-blue-400 font-bold px-3 py-1 rounded-full border border-blue-500/20">
                    Total: <span x-text="totalWilayahVotes"></span> Suara
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-800 text-xs font-bold text-slate-400 uppercase tracking-wider">
                            <th class="py-3 px-4">No. Urut</th>
                            <th class="py-3 px-4">Kandidat Calon</th>
                            <th class="py-3 px-4">Asal Fakultas</th>
                            <th class="py-3 px-4 text-center">Jumlah Suara</th>
                            <th class="py-3 px-4">Persentase</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60 text-sm">
                        <template x-for="(c, idx) in candidatesWilayah" :key="c.id">
                            <tr class="hover:bg-slate-800/40 transition-colors">
                                <td class="py-4 px-4">
                                    <div class="w-9 h-9 rounded-xl bg-amber-400 text-navy-950 font-black flex items-center justify-center text-sm shadow"
                                         x-text="c.nomor_urut ? (c.nomor_urut < 10 ? '0' + c.nomor_urut : c.nomor_urut) : '-'">
                                    </div>
                                </td>
                                <td class="py-4 px-4">
                                    <div class="flex items-center gap-3">
                                        <img :src="c.photo_url" class="w-12 h-12 rounded-xl object-cover border border-slate-700">
                                        <div>
                                            <p class="font-extrabold text-white" x-text="c.name"></p>
                                            <p class="text-xs text-slate-400">Calon Ketua Wilayah</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-4 text-slate-300 text-xs font-medium" x-text="c.faculty || '-'"></td>
                                <td class="py-4 px-4 text-center">
                                    <span class="font-black text-amber-400 text-base" x-text="c.votes_count"></span>
                                    <span class="text-xs text-slate-500"> suara</span>
                                </td>
                                <td class="py-4 px-4 w-48">
                                    <div class="space-y-1">
                                        <div class="flex justify-between text-xs font-bold">
                                            <span class="text-slate-300" x-text="c.percentage + '%'"></span>
                                        </div>
                                        <div class="w-full h-3 rounded-full bg-slate-800 overflow-hidden">
                                            <div class="h-full bg-gradient-to-r from-blue-500 to-amber-400 rounded-full transition-all duration-500" 
                                                 :style="'width: ' + c.percentage + '%'"></div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Table 2: Ketua Komisariat Results per Campus (UINAM, UNM, UNHAS) -->
        <template x-for="(kom, key) in komisariatResults" :key="key">
            <div class="glass-card p-6 sm:p-8 rounded-3xl border border-slate-800 space-y-6">
                <div class="flex items-center justify-between border-b border-slate-800 pb-4">
                    <div>
                        <h3 class="text-xl font-bold text-white flex items-center gap-2">
                            <i class="fa-solid fa-building-columns text-emerald-400"></i> Perolehan Suara Komisariat <span x-text="kom.label"></span>
                        </h3>
                        <p class="text-xs text-slate-400 mt-0.5">Hasil voting calon ketua komisariat di <span x-text="kom.label"></span></p>
                    </div>
                    <span class="text-xs bg-emerald-500/10 text-emerald-400 font-bold px-3 py-1 rounded-full border border-emerald-500/20">
                        Total: <span x-text="kom.total_votes"></span> Suara
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-800 text-xs font-bold text-slate-400 uppercase tracking-wider">
                                <th class="py-3 px-4">No. Urut</th>
                                <th class="py-3 px-4">Kandidat Calon</th>
                                <th class="py-3 px-4">Fakultas</th>
                                <th class="py-3 px-4 text-center">Jumlah Suara</th>
                                <th class="py-3 px-4">Persentase</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/60 text-sm">
                            <template x-for="(c, idx) in kom.candidates" :key="c.id">
                                <tr class="hover:bg-slate-800/40 transition-colors">
                                    <td class="py-4 px-4">
                                        <div class="w-9 h-9 rounded-xl bg-emerald-400 text-slate-950 font-black flex items-center justify-center text-sm shadow"
                                             x-text="c.nomor_urut ? (c.nomor_urut < 10 ? '0' + c.nomor_urut : c.nomor_urut) : '-'">
                                        </div>
                                    </td>
                                    <td class="py-4 px-4">
                                        <div class="flex items-center gap-3">
                                            <img :src="c.photo_url" class="w-12 h-12 rounded-xl object-cover border border-slate-700">
                                            <div>
                                                <p class="font-extrabold text-white" x-text="c.name"></p>
                                                <p class="text-xs text-slate-400">Komisariat <span x-text="key.toUpperCase()"></span></p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4 text-slate-300 text-xs font-medium" x-text="c.faculty || '-'"></td>
                                    <td class="py-4 px-4 text-center">
                                        <span class="font-black text-emerald-400 text-base" x-text="c.votes_count"></span>
                                        <span class="text-xs text-slate-500"> suara</span>
                                    </td>
                                    <td class="py-4 px-4 w-48">
                                        <div class="space-y-1">
                                            <div class="flex justify-between text-xs font-bold">
                                                <span class="text-slate-300" x-text="c.percentage + '%'"></span>
                                            </div>
                                            <div class="w-full h-3 rounded-full bg-slate-800 overflow-hidden">
                                                <div class="h-full bg-gradient-to-r from-emerald-500 to-teal-300 rounded-full transition-all duration-500" 
                                                     :style="'width: ' + c.percentage + '%'"></div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </template>

    </div>

</div>
@endsection
