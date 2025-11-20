<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Charge;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class ProcessChargePreparation extends Command
{
    protected $signature = 'charges:process-preparation';
    protected $description = 'Automatically move charges from Preparing to Awaiting Processing after 1 hour';

    public function handle()
{
    // Force Manila timezone at the PHP level
    date_default_timezone_set('Asia/Manila');
    
    $this->info("=== Forced Timezone Check ===");
    $this->info("PHP timezone: " . date_default_timezone_get());
    $this->info("Config timezone: " . config('app.timezone'));
    $this->info("Current time: " . now());
    
    $manilaTime = Carbon::now('Asia/Manila');
    $oneHourAgo = $manilaTime->copy()->subHour();
    
    $this->info("Manila time: " . $manilaTime);
    $this->info("One hour ago: " . $oneHourAgo);
    
    // Rest of your debug code...
    
    $chargesToProcess = Charge::whereNotNull('preparation_started_at')
        ->whereNull('billing_cycle')
        ->whereNull('processed_at')
        ->where('preparation_started_at', '<=', $oneHourAgo)
        ->get();

    $this->info("Found " . $chargesToProcess->count() . " charges to process");
    
    // Show all charges that are being considered
    $allPreparingCharges = Charge::whereNotNull('preparation_started_at')
        ->whereNull('billing_cycle')
        ->whereNull('processed_at')
        ->get();
        
    $this->info("All preparing charges:");
    foreach ($allPreparingCharges as $charge) {
        $isReady = $charge->preparation_started_at <= $oneHourAgo;
        $this->info(" - Charge ID: {$charge->id}, Started: {$charge->preparation_started_at}, Ready: " . ($isReady ? 'YES' : 'NO'));
    }
    
    $processedCount = 0;
    foreach ($chargesToProcess as $charge) {
        $billingCycleString = $manilaTime->format('Y-m-d H:i:s');
        
        $result = $charge->update([
            'billing_cycle' => $billingCycleString,
            'preparation_started_at' => null
        ]);
        
        $this->info("✅ Updated charge ID: {$charge->id}");
        $processedCount++;
    }

    if ($processedCount > 0) {
        $this->info("✅ Successfully moved {$processedCount} charges from Preparing to Awaiting Processing");
    } else {
        $this->info("❌ No charges found ready for automatic processing");
    }

    return Command::SUCCESS;
}
}