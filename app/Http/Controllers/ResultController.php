<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Vote;
use Illuminate\Http\Request;

class ResultController extends Controller
{
    /**
     * Tampilan 3: Halaman Hasil Polling Realtime & Visualisasi Pemilu
     */
    public function index()
    {
        $data = $this->getResultsData();
        return view('results.index', $data);
    }

    /**
     * API JSON endpoint for real-time polling auto-refresh (No-Cache headers)
     */
    public function apiData()
    {
        return response()
            ->json($this->getResultsData())
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    /**
     * Compute votes calculation and structure chart payloads
     */
    private function getResultsData()
    {
        // 1. Ketua Wilayah Results
        $totalWilayahVotes = Vote::where('category', 'wilayah')->count();
        $candidatesWilayah = Candidate::where('type', 'wilayah')
            ->withCount('votes')
            ->orderByRaw('ISNULL(nomor_urut), nomor_urut ASC')
            ->get()
            ->map(function ($c) use ($totalWilayahVotes) {
                $c->percentage = $totalWilayahVotes > 0 ? round(($c->votes_count / $totalWilayahVotes) * 100, 1) : 0;
                return $c;
            });

        // 2. Ketua Komisariat Results per Campus
        $komisariatResults = [];
        $campuses = ['uinam' => 'UINAM', 'unm' => 'UNM', 'unhas' => 'UNHAS'];

        foreach ($campuses as $key => $label) {
            $totalCampusVotes = Vote::where('category', 'komisariat')->where('campus', $key)->count();
            $candidates = Candidate::where('type', 'komisariat')
                ->where('campus', $key)
                ->withCount('votes')
                ->orderByRaw('ISNULL(nomor_urut), nomor_urut ASC')
                ->get()
                ->map(function ($c) use ($totalCampusVotes) {
                    $c->percentage = $totalCampusVotes > 0 ? round(($c->votes_count / $totalCampusVotes) * 100, 1) : 0;
                    return $c;
                });

            $komisariatResults[$key] = [
                'label' => $label,
                'total_votes' => $totalCampusVotes,
                'candidates' => $candidates
            ];
        }

        // Global metrics
        $totalVoters = Vote::where('category', 'wilayah')->count();
        if ($totalVoters === 0) {
            $totalVoters = Vote::select('voter_token')->distinct()->count();
        }
        $totalCandidates = Candidate::count();

        return compact(
            'totalWilayahVotes',
            'candidatesWilayah',
            'komisariatResults',
            'totalVoters',
            'totalCandidates'
        );
    }
}
