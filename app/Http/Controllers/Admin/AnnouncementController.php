<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index(Request $request)
    {
        $query = Announcement::with('author');

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $announcements = $query->orderBy('published_at', 'desc')->paginate(10)->withQueryString();
        return view('admin.announcements.index', compact('announcements'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category' => 'required|in:akademik,sdm,umum,pelatihan,event,sistem',
            'priority' => 'required|in:penting,info',
        ]);

        Announcement::create(array_merge($validated, [
            'created_by' => auth()->id(),
            'is_published' => true,
            'published_at' => now(),
        ]));

        return redirect()->route('announcements.index')->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    public function edit(Announcement $announcement)
    {
        return view('admin.announcements.edit', compact('announcement'));
    }

    public function update(Request $request, Announcement $announcement)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category' => 'required|in:akademik,sdm,umum,pelatihan,event,sistem',
            'priority' => 'required|in:penting,info',
        ]);

        $announcement->update($validated);
        return redirect()->route('announcements.index')->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement)
    {
        $announcement->delete();
        return redirect()->route('announcements.index')->with('success', 'Pengumuman berhasil dihapus.');
    }
}
