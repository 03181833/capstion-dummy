<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Inventory;

class UpdateInventoryStatus extends Command
{       
    // Command name and argument
    protected $signature = 'inventory:update-status {status : The new status (active/inactive)}';

    protected $description = 'Update status of all inventories to active or inactive';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        // Get the status argument
        $status = $this->argument('status');

        // Convert human-friendly status to boolean
        if ($status === 'active') {
            $isActive = 1;
        } elseif ($status === 'inactive') {
            $isActive = 0;
        } else {
            $this->error("Invalid status. Use 'active' or 'inactive'.");
            return 1; // exit code for error
        }

        // Update all inventories
        Inventory::query()->update(['is_active' => $isActive]);

        $this->info("All inventories have been marked as $status.");

        return 0; // success
    }
}
