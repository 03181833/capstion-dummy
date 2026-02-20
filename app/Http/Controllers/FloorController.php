<?php

namespace App\Http\Controllers;

use App\Models\Floor;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FloorController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        $query = Floor::with('project');

        if ($q) {
            $query->where('name', 'like', "%{$q}%")
                  ->orWhere('type', 'like', "%{$q}%")
                  ->orWhere('status', 'like', "%{$q}%");
        }

        $floors = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return view('floor.index', compact('floors', 'q'));
    }

    public function create()
    {
        $projects = Project::all(); // dropdown
        return view('floor.create', compact('projects'));
    }

   public function store(Request $request)
{
    $validated = $request->validate([
        'project_id' => 'required|exists:projects,id',
        'name' => 'required|string|max:255',
        'gross_area' => 'required|numeric',
        'net_area' => 'required|numeric',
        'status' => 'required|in:pending,inprogress,complete',
        'type' => 'required|string',
        'description' => 'nullable|string',
        'image' => 'nullable|image|max:2048',
    ]);

    if ($request->hasFile('image')) {
        $path = $request->file('image')->store('public/images', ['disk' => 'public']);
        $validated['image'] = basename($path);
    }
    $log = Floor::log(); // Example usage of new log method
    $floor = Floor::create($validated);

    // ✅ Return JSON for AJAX
    return response()->json([
        'success' => true,
        'message' => 'Floor added successfully!',
        'data' => $floor
    ]);
}


    public function show($id)
    {
        $floor = Floor::with('project')->findOrFail($id);
        return view('floor.show', compact('floor'));
    }

    public function edit($id)
    {
        $floor = Floor::findOrFail($id);
        $projects = Project::all();
        return view('floor.edit', compact('floor', 'projects'));
    }

    public function update(Request $request, $id)
    {
        $floor = Floor::findOrFail($id);

        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'name' => 'required|string|max:255',
            'gross_area' => 'required|numeric',
            'net_area' => 'required|numeric',
            'status' => 'required|in:pending,inprogress,complete',
            'type' => 'required|string',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {

            if ($floor->image && Storage::disk('public')->exists('public/images/' . $floor->image)) {
                Storage::disk('public')->delete('public/images/' . $floor->image);
            }

            $path = $request->file('image')->store('public/images', ['disk' => 'public']);
            $validated['image'] = basename($path);
        }

        $floor->update($validated);

        return redirect()->route('floors.index')->with('success', 'Floor updated successfully.');
    }

    public function destroy($id)
    {
        $floor = Floor::findOrFail($id);

        if ($floor->image && Storage::exists('public/images/' . $floor->image)) {
            Storage::delete('public/images/' . $floor->image);
        }

        $floor->delete();

        return redirect()->route('floors.index')->with('success', 'Floor deleted successfully.');
    }
}
