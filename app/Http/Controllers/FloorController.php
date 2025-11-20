<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Floor;
use App\Models\Project;

class FloorController extends Controller
{
    // Show floor list (AJAX)
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $floor= Floor::with('project')->get()->map(function($floor){
                return [
                    'id' => $floor->id,
                    'project_name' => $floor->project->name,
                    'name' => $floor->name,
                    'gross_area' => $floor->gross_area,
                    'net_area' => $floor->net_area,
                    'status' => $floor->status,
                    'type' => json_decode($floor->type),
                    'image' => $floor->image
                ];
            });
            
            return response()->json($floor);
        }

        return view('floor.index');
    }

    // Show create floor form
    public function create()
    {
        $projects = Project::all();
        return view('floor.create', compact('projects'));
    }

    // Store new floor (AJAX)
    public function store(Request $request)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'name' => 'required|string|max:255',
            'gross_area' => 'required|numeric',
            'net_area' => 'required|numeric',
            'status' => 'required|string',
            'type' => 'required|array',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $floor = new Floor();
        $floor->project_id = $request->project_id;
        $floor->name = $request->name;
        $floor->gross_area = $request->gross_area;
        $floor->net_area = $request->net_area;
        $floor->status = $request->status;
        $floor->type = json_encode($request->type);
        $floor->description = $request->description;

        if ($request->hasFile('image')) {
            $floor->image = $request->file('image')->store('floor','public');
        }

        $floor->save();

        return response()->json(['success' => 'Floor added successfully!']);
    }
 
    // Show edit form
    public function edit(Floor $floor)
    {
        $projects = Project::all();
        return view('floor.edit', compact('floor','projects'));
    }

    // Update floor (AJAX)
    public function update(Request $request, Floor $floor)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'name' => 'required|string|max:255',
            'gross_area' => 'required|numeric',
            'net_area' => 'required|numeric',
            'status' => 'required|string',
            'type' => 'required|array',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $floor->project_id = $request->project_id;
        $floor->name = $request->name;
        $floor->gross_area = $request->gross_area;
        $floor->net_area = $request->net_area;
        $floor->status = $request->status;
        $floor->type = json_encode($request->type);
        $floor->description = $request->description;

        if ($request->hasFile('image')) {
            if($floor->image){
                \Storage::disk('public')->delete($floor->image);
            }
            $floor->image = $request->file('image')->store('floor','public');
        }

        $floor->save();

        return response()->json(['success' => 'Floor updated successfully!']);
    }

    // Delete floor (AJAX)
    public function destroy(Floor $floor)
    {
        if($floor->image){
            \Storage::disk('public')->delete($floor->image);
        }
        $floor->delete();
        return response()->json(['success' => 'Floor deleted successfully!']);
    }
}
