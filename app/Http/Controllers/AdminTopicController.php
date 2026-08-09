<?php

namespace App\Http\Controllers;

use App\Models\Topic;
use Illuminate\Http\Request;

class AdminTopicController extends Controller
{
    /**
     * Display a listing of topics.
     */
    public function index()
    {
        $topics = Topic::orderBy('name', 'asc')->get();
        return view('admin.topics.index', compact('topics'));
    }

    /**
     * Store a newly created topic.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'slug'        => 'nullable|string|max:255|unique:topics,slug',
            'description' => 'nullable|string',
            'icon_url'    => 'nullable|string|max:1000',
        ]);

        Topic::create($validated);

        return redirect()->route('admin.topics.index')
            ->with('success', 'Topic tag created successfully!');
    }

    /**
     * Update the specified topic.
     */
    public function update(Request $request, Topic $topic)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'slug'        => 'required|string|max:255|unique:topics,slug,' . $topic->id,
            'description' => 'nullable|string',
            'icon_url'    => 'nullable|string|max:1000',
        ]);

        $topic->update($validated);

        return redirect()->route('admin.topics.index')
            ->with('success', 'Topic tag updated successfully!');
    }

    /**
     * Remove the specified topic.
     */
    public function destroy(Topic $topic)
    {
        $topic->delete();

        return redirect()->route('admin.topics.index')
            ->with('success', 'Topic tag deleted successfully!');
    }
}
