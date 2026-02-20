<?php

namespace App\Jobs;

use App\Models\Inventory;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class HandleInventoryCreated implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public Inventory $inventory;

    /**
     * Create a new job instance.
     */
    public function __construct(Inventory $inventory)
    {
        $this->inventory = $inventory;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Example background tasks
        Log::info('Inventory created', [
            'inventory_id' => $this->inventory->id,
            'project_id' => $this->inventory->project_id,
            'total_amount' => $this->inventory->total_amount,
        ]);

        // Future examples:
        // Mail::to(...)->send(...)
        // Sync to ERP
        // Generate report
    }
}
