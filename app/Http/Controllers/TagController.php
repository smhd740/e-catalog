<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Tags;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TagController extends Controller
{
    public function index(Request $request)
{
    $tags =Tags::when($request->search_field, function ($query, $search) {
        $query->where('name', 'like', "%{$search}%");
    })->latest()->paginate(10);

    return view('admin.tags.index', compact('tags'));
}

    public function create()
    {
        return view('admin.tags.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
        'name' => 'required|string|max:255|unique:tags,name',
        'slug' => 'nullable|string|max:255|unique:tags,slug',
    ], [
        'name.unique' => 'This tag name already exists, please choose a different name.',
    ]);

        $validated['slug'] = $validated['slug'] ?? Str::slug($validated['name']);

        Tags::create($validated);

        return redirect()->route('admin.tags.index')->with('success', 'Tag added successfully');
    }

    public function edit(Tags $tag)
    {
        return view('admin.tags.edit', compact('tag'));
    }

    public function update(Request $request, Tags $tag)
    {
        $validated = $request->validate([
        'name' => 'required|string|max:255|unique:tags,name,' . $tag->id,
        'slug' => 'nullable|string|max:255|unique:tags,slug,' . $tag->id,
    ], [
        'name.unique' => 'This tag name already exists, please choose a different name.',
    ]);

        $validated['slug'] = $validated['slug'] ?? Str::slug($validated['name']);

        $tag->update($validated);

        return redirect()->route('admin.tags.index')->with('success', 'The tag has been successfully edited.');
    }

    public function destroy(Tags $tag)
    {
        $tag->delete();

        return redirect()->route('admin.tags.index')->with('success', 'The tag has been successfully deleted.');
    }
}
