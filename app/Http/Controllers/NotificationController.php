<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;


class NotificationController extends Controller
{
        public function index()
    {
        $notifications = Notification::orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(12);

        return view('notifications.index', compact('notifications'));
    }

    /**
     * Show create form.
     */
    public function create()
    {
        return view('notifications.create');
    }

    /**
     * Store new notification.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'content'      => 'required|string',
            'published_at' => 'required|date',
        ]);

        $validated['slug'] = $this->generateUniqueSlug($validated['title']);

        Notification::create($validated);

        return redirect()
            ->route('notifications.index')
            ->with('success', 'Notification created successfully.');
    }

    /**
     * Show a single notification.
     * Uses slug-based route model binding (see model below).
     */
    public function show(Notification $notification)
    {
        return view('notifications.show', compact('notification'));
    }

    /**
     * Show edit form.
     */
    public function edit(Notification $notification)
    {
        return view('notifications.edit', compact('notification'));
    }

    /**
     * Update notification.
     */
    public function update(Request $request, Notification $notification)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'content'      => 'required|string',
            'published_at' => 'required|date',
        ]);

        // Regenerate slug only if title changed
        if ($validated['title'] !== $notification->title) {
            $validated['slug'] = $this->generateUniqueSlug($validated['title'], $notification->id);
        }

        $notification->update($validated);

        return redirect()
            ->route('notifications.index')
            ->with('success', 'Notification updated successfully.');
    }

    /**
     * Delete notification.
     */
    public function destroy(Notification $notification)
    {
        $notification->delete();

        return redirect()
            ->route('notifications.index')
            ->with('success', 'Notification deleted successfully.');
    }

    /**
     * Make a unique slug from title.
     */
    protected function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'n';
        $slug = $base;

        $query = Notification::where('slug', $slug);
        if ($ignoreId) $query->where('id', '!=', $ignoreId);

        $i = 2;
        while ($query->exists()) {
            $slug = "{$base}-{$i}";
            $query = Notification::where('slug', $slug);
            if ($ignoreId) $query->where('id', '!=', $ignoreId);
            $i++;
        }

        return $slug;
    }
}
