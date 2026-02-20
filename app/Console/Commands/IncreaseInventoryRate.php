<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Inventory;

class IncreaseInventoryRate extends Command
{
    // Command signature with optional percentage argument
    protected $signature = 'inventory:increase-rate {percentage=20 : Percentage to increase rate_per_sqft}';

    protected $description = 'Increase rate_per_sqft of all inventories by a given percentage';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $percentage = $this->argument('percentage');

        // Validate percentage
        if (!is_numeric($percentage) || $percentage <= 0) {
            $this->error("Percentage must be a positive number.");
            return 1;
        }

        // Calculate multiplier
        $multiplier = 1 + ($percentage / 100);

        $inventories = Inventory::all();

        foreach ($inventories as $inventory) {
            $inventory->rate_per_sqft = round($inventory->rate_per_sqft * $multiplier, 2);
            $inventory->total_amount = round($inventory->rate_per_sqft * $inventory->total_sqft, 2);
            $inventory->save();
        }

        $this->info("All inventory rates increased by $percentage% successfully.");

        return 0;
    }
}
