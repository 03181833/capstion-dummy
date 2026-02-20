<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{ 
    public function index(Request $request)  
    {
        // optional   arch query: ?q=...
        $q = $request->query('q');
        $query = Project::query();

        if ($q) {
            $query->where('name', 'like', "%{$q}%")
                  ->orWhere('type', 'like', "%{$q}%");
        }

        // pagination (5 per page, change as needed)
        $projects = $query->orderBy('created_at', 'desc')->paginate(5)->withQueryString();

        return view('project.index', compact('projects', 'q'));
    }

    public function create()
    {
        return view('project.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'gross_area' => 'required|numeric',
            'net_area' => 'required|numeric',
            'lat' => 'nullable|numeric',
            'lng' => 'nullable|numeric',
            'type' => 'required|array',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);


        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('public/images', [
                'disk' => 'public'
            ]);
            $validatedData['image'] = basename($path);
        }

        if (isset($validatedData['description'])) {
            $validatedData['desc'] = $validatedData['description'];
            unset($validatedData['description']);
        }

        if (isset($validatedData['type']) && is_array($validatedData['type'])) {
            $validatedData['type'] = implode(',', $validatedData['type']);
        }
        
        // $project = new Project();
        // $project->name = $validatedData['name'];
        // $project->gross_area = $validatedData['gross_area'];
        // $project->net_area = $validatedData['net_area'];
        // $project->lat = $validatedData['lat'] ?? null;
        // $project->lng = $validatedData['lng'] ?? null;
        // $project->type = $validatedData['type'];
        // $project->desc = $validatedData['desc'] ?? null;
        // $project->image = $validatedData['image'] ?? null;
        // $project->save();

     $project = Project::create($validatedData);

event(new \App\Events\ProjectCreated($project));


        // redirect to list so user can see the created item
        return redirect()->route('projects.index')->with('success', 'Project created successfully.');
    }

    public function show($id)
    {
        $project = Project::with('floors')->findOrFail($id);
        return view('project.show', compact('project'));
    }

    public function edit($id)
{
    $project = Project::findOrFail($id);

    // Convert stored string ("residential,shops") into array
    $project->type = explode(',', $project->type);

    return view('project.edit', compact('project'));
}

    public function update(Request $request, $id)
    {
        $project = Project::findOrFail($id);

        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'gross_area' => 'required|numeric',
            'net_area' => 'required|numeric',
            'lat' => 'nullable|numeric',
            'lng' => 'nullable|numeric',
             'type' => 'required|array',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // delete old image if exists
            if ($project->image && Storage::disk('public')->exists('public/images/' . $project->image)) {
                Storage::disk('public')->delete('public/images/' . $project->image);
            }
            $path = $request->file('image')->store('public/images', [ 
                'disk' => 'public'
            ]);
            $validatedData['image'] = basename($path);
        }

        if (isset($validatedData['description'])) {
            $validatedData['desc'] = $validatedData['description'];
            unset($validatedData['description']);
        }
       if (isset($validatedData['type']) && is_array($validatedData['type'])) {
        $validatedData['type'] = implode(',', $validatedData['type']);
    }
        $project->update($validatedData);

        return redirect()->route('projects.index')->with('success', 'Project updated successfully.');
    }

    public function destroy($id)
    {
        $project = Project::findOrFail($id);

        // delete image file if exists
        if ($project->image && Storage::exists('public/images/' . $project->image)) {
            Storage::delete('public/images/' . $project->image);
        }

        $project->delete();

        return redirect()->route('projects.index')->with('success', 'Project deleted successfully.');
    }
}
