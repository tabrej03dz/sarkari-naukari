<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\LatestJob;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LatestJobController extends Controller
{
    public function index()
    {
        $latestJobs = LatestJob::latest()->paginate(15);
        return view('latest_jobs.index', compact('latestJobs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('latest_jobs.form', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */

public function store(Request $request)
{
    $request->validate([
        'category_id' => 'required|exists:categories,id',
        'title'       => 'required|string|max:255',
        'short_desc'  => 'required|string',
        'full_desc'   => 'required|string',
        'start_date'  => 'nullable|date',
        'end_date'    => 'nullable|date|after_or_equal:start_date',
        'exam_date'   => 'nullable|date',
        'status'      => 'required|in:open,closed',
    ]);

    // generate slug from title
    $slug = Str::slug($request->title);

    // make sure it's unique
    $count = LatestJob::where('slug', 'LIKE', $slug . '%')->count();
    if($count > 0){
        $slug .= '-' . ($count + 1);
    }

    LatestJob::create([
        'category_id' => $request->category_id,
        'title'       => $request->title,
        'slug'        => $slug,
        'short_desc'  => $request->short_desc,
        'full_desc'   => $request->full_desc,
        'start_date'  => $request->start_date,
        'end_date'    => $request->end_date,
        'exam_date'   => $request->exam_date,
        'status'      => $request->status,
    ]);

    return redirect()->route('latest_jobs.index')
        ->with('success','Job added successfully.');
}


    /**
     * Display the specified resource.
     */
    public function show(LatestJob $latestJob)
    {
        return view('latest_jobs.show', compact('latestJob'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(LatestJob $job)
    {
        $categories = Category::all();
        return view('latest_jobs.form', compact('job', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, LatestJob $job)
{
    $request->validate([
        'category_id' => 'required|exists:categories,id',
        'title'       => 'required|string|max:255',
        'short_desc'  => 'required|string',
        'full_desc'   => 'required|string',
        'start_date'  => 'nullable|date',
        'end_date'    => 'nullable|date|after_or_equal:start_date',
        'exam_date'   => 'nullable|date',
        'status'      => 'required|in:open,closed',
    ]);

    // generate new slug from title
    $slug = Str::slug($request->title);

    // make sure it's unique (excluding current record)
    $count = LatestJob::where('slug', 'LIKE', $slug . '%')
        ->where('id', '!=', $job->id)
        ->count();

    if($count > 0){
        $slug .= '-' . ($count + 1);
    }

    $job->update([
        'category_id' => $request->category_id,
        'title'       => $request->title,
        'slug'        => $slug,
        'short_desc'  => $request->short_desc,
        'full_desc'   => $request->full_desc,
        'start_date'  => $request->start_date,
        'end_date'    => $request->end_date,
        'exam_date'   => $request->exam_date,
        'status'      => $request->status,
    ]);


    return redirect()->route('latest_jobs.index')
        ->with('success', 'Job updated successfully.');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LatestJob $job)
    {
        $job->delete();
        return redirect()->route('latest_jobs.index')
            ->with('success','Job deleted successfully.');
    }
}
