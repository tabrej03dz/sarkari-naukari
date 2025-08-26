<?php

namespace App\Http\Controllers;

use App\Models\AnswerKey;
use App\Models\LatestJob;
use Illuminate\Http\Request;

class AnswerKeyController extends Controller
{
    public function index()
    {
        $answerKeys = AnswerKey::with('latestJob')
            ->latest('release_date')
            ->paginate(12);

        return view('answer_keys.index', compact('answerKeys'));
    }

    /**
     * Show the form for creating a new answer key.
     */
    public function create()
    {
        $latestJobs = LatestJob::orderBy('title')->get(['id','title']);
        return view('answer_keys.create', compact('latestJobs'));
    }

    /**
     * Store a newly created answer key in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'latest_job_id' => 'required|exists:latest_jobs,id',
            'title'         => 'required|string|max:255',
            'release_date'  => 'required|date',
            'pdf_link'      => 'required|url|max:2048',
        ]);

        AnswerKey::create($validated);

        return redirect()
            ->route('answer_keys.index')
            ->with('success', 'Answer key created successfully.');
    }

    /**
     * Display the specified answer key.
     * Route-model binding param: {answer_key}
     */
    public function show(AnswerKey $answer_key)
    {
        $answer_key->load('latestJob');
        return view('answer_keys.show', compact('answer_key'));
    }

    /**
     * Show the form for editing the specified answer key.
     */
    public function edit(AnswerKey $answer_key)
    {
        $latestJobs = LatestJob::orderBy('title')->get(['id','title']);
        return view('answer_keys.edit', compact('answer_key', 'latestJobs'));
    }

    /**
     * Update the specified answer key in storage.
     */
    public function update(Request $request, AnswerKey $answer_key)
    {
        $validated = $request->validate([
            'latest_job_id' => 'required|exists:latest_jobs,id',
            'title'         => 'required|string|max:255',
            'release_date'  => 'required|date',
            'pdf_link'      => 'required|url|max:2048',
        ]);

        $answer_key->update($validated);

        return redirect()
            ->route('answer_keys.index')
            ->with('success', 'Answer key updated successfully.');
    }

    /**
     * Remove the specified answer key from storage.
     */
    public function destroy(AnswerKey $answer_key)
    {
        $answer_key->delete();

        return redirect()
            ->route('answer_keys.index')
            ->with('success', 'Answer key deleted successfully.');
    }
}
