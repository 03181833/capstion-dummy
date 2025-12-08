<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Project;
use App\Models\Floor;
use App\Models\Product;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        $inventories = Inventory::with(['project', 'floor'])->orderBy('created_at', 'desc')->paginate(10);
        return view('inventories.index', compact('inventories'));
    }

    public function create()
    {
        $projects = Project::all();
        $products = Product::all();
        return view('inventories.create', compact('projects', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'floor_id' => 'required|exists:floors,id',
            'inventory_name' => 'required|string|max:255',
            'rate_per_sqft' => 'required|numeric',
            'total_sqft' => 'required|numeric',
            'is_active' => 'sometimes|boolean',
            'product_ids' => 'nullable|array',
            'product_ids.*' => 'exists:products,id',
        ]);

        Inventory::create($validated);

        return redirect()->route('inventories.index')->with('success', 'Inventory added successfully!');
    }

    public function edit($id)
    {
        $inventory = Inventory::findOrFail($id);
        $projects = Project::all();
        $products = Product::all();
        $floors = Floor::where('project_id', $inventory->project_id)->get();
        return view('inventories.edit', compact('inventory', 'projects', 'products', 'floors'));
    }

    public function update(Request $request, $id)
    {
        $inventory = Inventory::findOrFail($id);

        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'floor_id' => 'required|exists:floors,id',
            'inventory_name' => 'required|string|max:255',
            'rate_per_sqft' => 'required|numeric',
            'total_sqft' => 'required|numeric',
            'is_active' => 'sometimes|boolean',
            'product_ids' => 'nullable|array',
            'product_ids.*' => 'exists:products,id',
        ]);

        $inventory->update($validated);

        return redirect()->route('inventories.index')->with('success', 'Inventory updated successfully!');
    }

    public function destroy($id)
    {
        Inventory::findOrFail($id)->delete();
        return redirect()->route('inventories.index')->with('success', 'Inventory deleted successfully!');
    }

    public function show($id)
    {
        $inventory = Inventory::with(['project', 'floor'])->findOrFail($id);
        return view('inventories.show', compact('inventory'));
    }

    // AJAX: Get Floors by Project
    public function getFloors($projectId)
    {
        $floors = Floor::where('project_id', $projectId)->get();
        return response()->json($floors);
    }
}
