<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Project;
use App\Models\Floor;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Jobs\HandleInventoryCreated;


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

    if (isset($validated['product_ids'])) {
        $inventory->products()->sync($validated['product_ids']);
    }

    // ✅ Dispatch Queue Job
    // HandleInventoryCreated::dispatch($inventory);
    dispatch(new HandleInventoryCreated($inventory));


    return redirect()
        ->route('inventories.index')
        ->with('success', 'Inventory added successfully.');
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
public function reportQB()
{
    $rows = DB::table('inventories')
        ->leftJoin('projects', 'inventories.project_id', '=', 'projects.id')
        ->leftJoin('floors', 'inventories.floor_id', '=', 'floors.id')
        ->leftJoin('inventory_product', 'inventories.id', '=', 'inventory_product.inventory_id')
        ->leftJoin('products', 'inventory_product.product_id', '=', 'products.id')

        ->select(
            // Inventory
            'inventories.id as inventory_id',
            'inventories.total_sqft',
            'inventories.rate_per_sqft',
            'inventories.total_amount',
            'inventories.is_active',

            // Floor
            'floors.name as floor_name',
            'floors.status as floor_status',
            'floors.gross_area as floor_gross',
            'floors.net_area as floor_net',
            'floors.type as floor_type',

            // Project
            'projects.name as project_name',
            'projects.gross_area as project_gross',
            'projects.net_area as project_net',
            'projects.lat',
            'projects.lng',
            'projects.type as project_type',

            // Product
            'products.name as product_name',
            'products.type as product_type'
        )
        ->get();

    /*
     We need to GROUP products manually
     because QB returns FLAT rows
    */

    $inventories = $rows->groupBy('inventory_id')->map(function ($items) {

        $first = $items->first();

        return (object)[
            // Inventory
            'id' => $first->inventory_id,
            'total_sqft' => $first->total_sqft,
            'rate_per_sqft' => $first->rate_per_sqft,
            'total_amount' => $first->total_amount,
            'is_active' => $first->is_active,

            // Products
            'products' => $items->pluck('product_name')->filter()->unique()->implode(', '),
            'product_types' => $items->pluck('product_type')->filter()->unique()->implode(', '),

            // Floor
            'floor_name' => $first->floor_name,
            'floor_status' => $first->floor_status,
            'floor_gross' => $first->floor_gross,
            'floor_net' => $first->floor_net,
            'floor_type' => $first->floor_type,

            // Project
            'project_name' => $first->project_name,
            'project_gross' => $first->project_gross,
            'project_net' => $first->project_net,
            'lat' => $first->lat,
            'lng' => $first->lng,
            'project_type' => $first->project_type,
        ];
    });

    return view('inventories.report-qb', compact('inventories'));
}
}
