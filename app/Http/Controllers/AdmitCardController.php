<?php

namespace App\Http\Controllers;

use App\Models\AdmitCard;
use App\Models\LatestJob;
use Illuminate\Http\Request;
class AdmitCardController extends Controller
{
    public function index()
    {
        $admitCards = AdmitCard::with('latestJob')->latest()->paginate(12);
        return view('admit_cards.index', compact('admitCards'));
    }

    /**
     * Show the form for creating a new admit card.
     */
    public function create()
    {
        $latestJobs = LatestJob::orderBy('title')->get(['id','title']);
        return view('admit_cards.form', compact('latestJobs'));
    }

    /**
     * Store a newly created admit card in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'latest_job_id' => 'required|exists:latest_jobs,id',
            'title'         => 'required|string|max:255',
            'release_date'  => 'required|date',
            'download_link' => 'required|url|max:2048',
        ]);

        AdmitCard::create($validated);

        return redirect()
            ->route('admit_cards.index')
            ->with('success', 'Admit card created successfully.');
    }

    /**
     * Display the specified admit card.
     */
    public function show(AdmitCard $admit_card)
    {
        // Route-model binding uses {admit_card}
        $admit_card->load('latestJob');
        return view('admit_cards.show', compact('admit_card'));
    }

    /**
     * Show the form for editing the specified admit card.
     */
    public function edit(AdmitCard $admitCard)
    {
        $latestJobs = LatestJob::orderBy('title')->get(['id','title']);
        return view('admit_cards.form', compact('admitCard', 'latestJobs'));
    }

    /**
     * Update the specified admit card in storage.
     */
    public function update(Request $request, AdmitCard $admitCard)
    {
        $validated = $request->validate([
            'latest_job_id' => 'required|exists:latest_jobs,id',
            'title'         => 'required|string|max:255',
            'release_date'  => 'required|date',
            'download_link' => 'required|url|max:2048',
        ]);

        $admitCard->update($validated);

        return redirect()
            ->route('admit_cards.index')
            ->with('success', 'Admit card updated successfully.');
    }

    /**
     * Remove the specified admit card from storage.
     */
    public function destroy(AdmitCard $admitCard)
    {
        $admitCard->delete();

        return redirect()
            ->route('admit_cards.index')
            ->with('success', 'Admit card deleted successfully.');
    }
}
