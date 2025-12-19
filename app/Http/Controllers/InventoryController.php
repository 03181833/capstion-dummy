<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Project;
use App\Models\Floor;
use App\Models\Product;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    // Inventory List
    public function index()
    {
        $inventories = Inventory::with(['project', 'floor', 'products'])->orderBy('created_at', 'desc')->paginate(10);
        return view('inventories.index', compact('inventories'));
    }

    // Show create form
    public function create()
    {
        $projects = Project::all();
        $products = Product::select('id', 'name')->active()->get(); // fetch products for multi-select
        return view('inventories.create', compact('projects', 'products'));
    }

    // Store inventory
    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'floor_id' => 'required|exists:floors,id',
            'inventory_name' => 'required|string|max:255',
            'rate_per_sqft' => 'required|numeric',
            'total_sqft' => 'required|numeric',
            'total_amount' => 'nullable|numeric',
            'is_active' => 'required|boolean',
            'product_ids' => 'nullable|array',
            'product_ids.*' => 'exists:products,id',
        ]);

        $validated['total_amount'] = $validated['rate_per_sqft'] * $validated['total_sqft'];
        $inventory = Inventory::create($validated);

        // Attach products (if any)
        if(isset($validated['product_ids'])) {
            $inventory->products()->sync($validated['product_ids']);
        }

        return redirect()->route('inventories.index')->with('success', 'Inventory added successfully.');
    }

    // Show inventory
    public function show($id)
    {
        $inventory = Inventory::with(['project', 'floor', 'products'])->findOrFail($id);
        return view('inventories.show', compact('inventory'));
    }

    // Edit inventory
    public function edit($id)
    {
        $inventory = Inventory::findOrFail($id);
        $projects = Project::all();
        $floors = Floor::where('project_id', $inventory->project_id)->get();
        $products = Product::all();

        return view('inventories.edit', compact('inventory', 'projects', 'floors', 'products'));
    }

    // Update inventory
    public function update(Request $request, $id)
    {
        $inventory = Inventory::findOrFail($id);

        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'floor_id' => 'required|exists:floors,id',
            'inventory_name' => 'required|string|max:255',
            'rate_per_sqft' => 'required|numeric',
            'total_sqft' => 'required|numeric',
            'total_amount' => 'nullable|numeric',
            'is_active' => 'required|boolean',
            'product_ids' => 'nullable|array',
            'product_ids.*' => 'exists:products,id',
        ]);

        $validated['total_amount'] = $validated['rate_per_sqft'] * $validated['total_sqft'];
        $inventory->update($validated);

        if(isset($validated['product_ids'])) {
            $inventory->products()->sync($validated['product_ids']);
        }

        return redirect()->route('inventories.index')->with('success', 'Inventory updated successfully.');
    }

    // Delete inventory
    public function destroy($id)
    {
        $inventory = Inventory::findOrFail($id);
        $inventory->products()->detach();
        $inventory->delete();

        return redirect()->route('inventories.index')->with('success', 'Inventory deleted successfully.');
    }

    // AJAX: fetch floors by project
    public function getFloors($projectId)
    {
        $floors = Floor::where('project_id', $projectId)->get();
        return response()->json($floors);
    }
   public function report()
{
    $inventories = Inventory::with([
        'project:id,name,gross_area,net_area,type', // only required columns
        'floor:id,project_id,name,gross_area,net_area,status,type', // select only needed columns
        'products:id,name,type,no_of_installments,max_rental_percentage' // select only needed columns
    ])->get();

   // check the array

    return view('inventories.report', compact('inventories'));
}


}
