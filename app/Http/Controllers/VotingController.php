<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Vote;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class VotingController extends Controller
{
    /**
     * Tampilan 2: Halaman Bilik Pemilihan
     */
    public function index()
    {
        // Fetch candidates for Wilayah (ordered by assigned ballot number)
        $candidatesWilayah = Candidate::where('type', 'wilayah')
            ->orderByRaw('ISNULL(nomor_urut), nomor_urut ASC')
            ->get();

        // Fetch candidates for each Komisariat campus
        $candidatesKomisariat = [
            'uinam' => Candidate::where('type', 'komisariat')->where('campus', 'uinam')->orderByRaw('ISNULL(nomor_urut), nomor_urut ASC')->get(),
            'unm'   => Candidate::where('type', 'komisariat')->where('campus', 'unm')->orderByRaw('ISNULL(nomor_urut), nomor_urut ASC')->get(),
            'unhas' => Candidate::where('type', 'komisariat')->where('campus', 'unhas')->orderByRaw('ISNULL(nomor_urut), nomor_urut ASC')->get(),
        ];

        return view('voting.index', compact('candidatesWilayah', 'candidatesKomisariat'));
    }

    /**
     * Simpan seluruh hasil suara (Ketua Wilayah & Ketua Komisariat) setelah semua prosedur selesai
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'wilayah_candidate_id' => 'required|exists:candidates,id',
            'campus' => 'required|in:uinam,unm,unhas',
            'komisariat_candidate_id' => 'required|exists:candidates,id',
        ]);

        $voterToken = 'GENBI-' . strtoupper(Str::random(6)) . '-' . time();
        $ipAddress = $request->ip();

        // Save vote for Ketua Wilayah
        Vote::create([
            'voter_token' => $voterToken,
            'candidate_id' => $validated['wilayah_candidate_id'],
            'category' => 'wilayah',
            'campus' => null,
            'ip_address' => $ipAddress,
        ]);

        // Save vote for Ketua Komisariat
        Vote::create([
            'voter_token' => $voterToken,
            'candidate_id' => $validated['komisariat_candidate_id'],
            'category' => 'komisariat',
            'campus' => $validated['campus'],
            'ip_address' => $ipAddress,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Seluruh prosedur pemilihan telah selesai! Suara Anda berhasil disimpan ke database.',
            'voter_token' => $voterToken
        ]);
    }
}
