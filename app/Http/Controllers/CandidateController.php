<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CandidateController extends Controller
{
    /**
     * Tampilan 1: Input Data Calon Ketua Wilayah & Ketua Komisariat
     */
    public function index(Request $request)
    {
        $query = Candidate::query();

        if ($request->has('filter_type') && $request->filter_type !== 'all') {
            $query->where('type', $request->filter_type);
        }

        if ($request->has('filter_campus') && $request->filter_campus !== 'all') {
            $query->where('campus', $request->filter_campus);
        }

        $candidates = $query->orderBy('type')
                            ->orderBy('campus')
                            ->orderByRaw('ISNULL(nomor_urut), nomor_urut ASC')
                            ->orderBy('created_at', 'desc')
                            ->get();

        return view('candidates.index', compact('candidates'));
    }

    /**
     * Simpan data calon baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:wilayah,komisariat',
            'campus' => 'nullable|required_if:type,komisariat|in:uinam,unm,unhas',
            'nim' => 'nullable|string|max:50',
            'faculty' => 'nullable|string|max:255',
            'vision' => 'required|string',
            'mission' => 'required|string',
            'slogan' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'photo_url' => 'nullable|string',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('candidates', 'public');
        } elseif ($request->filled('photo_url')) {
            $photoPath = $request->photo_url;
        }

        // Auto assign default avatar if no photo
        if (!$photoPath) {
            $genderSeed = urlencode($validated['name']);
            $photoPath = "https://api.dicebear.com/7.x/avataaars/svg?seed={$genderSeed}&backgroundColor=0a2540";
        }

        Candidate::create([
            'name' => $validated['name'],
            'type' => $validated['type'],
            'campus' => $validated['type'] === 'wilayah' ? null : $validated['campus'],
            'nim' => $validated['nim'],
            'faculty' => $validated['faculty'],
            'vision' => $validated['vision'],
            'mission' => $validated['mission'],
            'slogan' => $validated['slogan'],
            'photo' => $photoPath,
        ]);

        return redirect()->route('candidates.index')->with('success', 'Data Calon Ketua berhasil ditambahkan!');
    }

    /**
     * Hapus Calon
     */
    public function destroy(Candidate $candidate)
    {
        $candidate->delete();
        return redirect()->route('candidates.index')->with('success', 'Data calon berhasil dihapus.');
    }

    /**
     * Tampilan 4: Pemberian & Pengundian Nomor Urut Calon
     */
    public function drawNumberView()
    {
        $candidatesWilayah = Candidate::where('type', 'wilayah')
            ->orderByRaw('ISNULL(nomor_urut), nomor_urut ASC')
            ->get();

        $candidatesUinam = Candidate::where('type', 'komisariat')->where('campus', 'uinam')
            ->orderByRaw('ISNULL(nomor_urut), nomor_urut ASC')
            ->get();

        $candidatesUnm = Candidate::where('type', 'komisariat')->where('campus', 'unm')
            ->orderByRaw('ISNULL(nomor_urut), nomor_urut ASC')
            ->get();

        $candidatesUnhas = Candidate::where('type', 'komisariat')->where('campus', 'unhas')
            ->orderByRaw('ISNULL(nomor_urut), nomor_urut ASC')
            ->get();

        return view('candidates.draw_number', compact(
            'candidatesWilayah',
            'candidatesUinam',
            'candidatesUnm',
            'candidatesUnhas'
        ));
    }

    /**
     * Acak dan tetapkan nomor urut calon secara acak per kategori
     */
    public function assignRandomNumbers(Request $request)
    {
        $targetCategory = $request->input('category', 'all'); // all, wilayah, uinam, unm, unhas

        $categoriesToShuffle = [];
        if ($targetCategory === 'all') {
            $categoriesToShuffle = [
                ['type' => 'wilayah', 'campus' => null],
                ['type' => 'komisariat', 'campus' => 'uinam'],
                ['type' => 'komisariat', 'campus' => 'unm'],
                ['type' => 'komisariat', 'campus' => 'unhas'],
            ];
        } elseif ($targetCategory === 'wilayah') {
            $categoriesToShuffle[] = ['type' => 'wilayah', 'campus' => null];
        } else {
            $categoriesToShuffle[] = ['type' => 'komisariat', 'campus' => $targetCategory];
        }

        $assigned = [];

        foreach ($categoriesToShuffle as $cat) {
            $query = Candidate::where('type', $cat['type']);
            if ($cat['campus']) {
                $query->where('campus', $cat['campus']);
            }
            $candidates = $query->get();

            if ($candidates->count() > 0) {
                $numbers = range(1, $candidates->count());
                shuffle($numbers);

                foreach ($candidates as $index => $candidate) {
                    $assignedNum = $numbers[$index];
                    $candidate->update([
                        'nomor_urut' => $assignedNum
                    ]);
                    $assigned[(string)$candidate->id] = $assignedNum;
                }
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Nomor urut calon berhasil diacak & ditetapkkan secara resmi!',
            'assigned' => $assigned
        ]);
    }

    /**
     * Reset nomor urut
     */
    public function resetNumbers()
    {
        Candidate::query()->update(['nomor_urut' => null]);
        return redirect()->route('candidates.draw-number')->with('success', 'Nomor urut semua calon berhasil di-reset.');
    }
}
