<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Insight;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class InsightController extends Controller
{
    public function index()
    {
        $insights = Insight::latest()->paginate(10);
        return view('admin.insights.index', compact('insights'));
    }

    public function create()
    {
        return view('admin.insights.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $slug = Str::slug($request->title);
        // Ensure unique slug
        $count = Insight::where('slug', 'LIKE', "{$slug}%")->count();
        if ($count > 0) {
            $slug .= '-' . ($count + 1);
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('insights', 'public');
        }

        Insight::create([
            'title' => $request->title,
            'slug' => $slug,
            'content' => $request->content,
            'excerpt' => $request->excerpt ?? Str::limit(strip_tags($request->content), 150),
            'image' => $imagePath,
            'published_at' => now(), // Auto publish for now
            'is_featured' => $request->has('is_featured'),
        ]);

        return redirect()->route('admin.insights.index')->with('success', 'Insight created successfully.');
    }

    public function edit(Insight $insight)
    {
        return view('admin.insights.edit', compact('insight'));
    }

    public function update(Request $request, Insight $insight)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->title !== $insight->title) {
            $slug = Str::slug($request->title);
            $count = Insight::where('slug', 'LIKE', "{$slug}%")->where('id', '!=', $insight->id)->count();
            if ($count > 0) {
                $slug .= '-' . ($count + 1);
            }
            $insight->slug = $slug;
        }

        if ($request->hasFile('image')) {
            // Delete old image
            if ($insight->image) {
                Storage::disk('public')->delete($insight->image);
            }
            $insight->image = $request->file('image')->store('insights', 'public');
        }

        $insight->title = $request->title;
        $insight->content = $request->content;
        $insight->excerpt = $request->excerpt ?? Str::limit(strip_tags($request->content), 150);
        $insight->is_featured = $request->has('is_featured');
        $insight->save();

        return redirect()->route('admin.insights.index')->with('success', 'Insight updated successfully.');
    }

    public function destroy(Insight $insight)
    {
        if ($insight->image) {
            Storage::disk('public')->delete($insight->image);
        }
        $insight->delete();

        return redirect()->route('admin.insights.index')->with('success', 'Insight deleted successfully.');
    }
}
