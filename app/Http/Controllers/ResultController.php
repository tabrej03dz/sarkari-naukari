<?php

namespace App\Http\Controllers;

use App\Models\LatestJob;
use App\Models\Result;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ResultController extends Controller
{
    public function index()
    {
        $results = Result::with('job')->latest()->paginate(10);
        return view('results.index', compact('results'));
    }

    /**
     * Show the form for creating a new result.
     */
    public function create()
    {
        $latestJobs = LatestJob::all();
        return view('results.form', compact('latestJobs'));
    }

    /**
     * Store a newly created result in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'latest_job_id'      => 'required|exists:latest_jobs,id',
            'title'       => 'required|string|max:255',
            'result_date' => 'required|date',
            'pdf_link'    => 'required|url',
            'description' => 'nullable|string',
        ]);

        $slug = Str::slug($request->title);

        Result::create([
            'latest_job_id'      => $request->latest_job_id,
            'title'       => $request->title,
            'slug'        => $slug, // if you add slug column
            'result_date' => $request->result_date,
            'pdf_link'    => $request->pdf_link,
            'description' => $request->description,
        ]);

        return redirect()->route('results.index')->with('success', 'Result created successfully.');
    }

    /**
     * Display the specified result.
     */
    public function show(Result $result)
    {
        return view('results.show', compact('result'));
    }

    /**
     * Show the form for editing the specified result.
     */
    public function edit(Result $result)
    {
        $latestJobs = LatestJob::all();
        return view('results.form', compact('result', 'latestJobs'));
    }

    /**
     * Update the specified result in storage.
     */
    public function update(Request $request, Result $result)
    {
        $request->validate([
            'latest_job_id'      => 'required|exists:latest_jobs,id',
            'title'       => 'required|string|max:255',
            'result_date' => 'required|date',
            'pdf_link'    => 'required|url',
            'description' => 'nullable|string',
        ]);

        $slug = Str::slug($request->title);

        $result->update([
            'latest_job_id'      => $request->latest_job_id,
            'title'       => $request->title,
            'slug'        => $slug, // if you add slug column
            'result_date' => $request->result_date,
            'pdf_link'    => $request->pdf_link,
            'description' => $request->description,
        ]);

        return redirect()->route('results.index')->with('success', 'Result updated successfully.');
    }

    /**
     * Remove the specified result from storage.
     */
    public function destroy(Result $result)
    {
        $result->delete();
        return redirect()->route('results.index')->with('success', 'Result deleted successfully.');
    }
}
