<?php

namespace App\Console\Commands;

use App\Models\Rental;
use Carbon\Carbon;
use Illuminate\Console\Command;

class RecalculateRentalPrices extends Command
{
    protected $signature = 'rentals:recalculate-prices';

    protected $description = 'Recalculate all rental prices based on correct date calculation';

    public function handle(): int
    {
        $rentals = Rental::with('camera')->get();
        
        $this->info('Recalculating rental prices...');
        
        foreach ($rentals as $rental) {
            $rentalDate = Carbon::parse($rental->rental_date);
            $returnDate = Carbon::parse($rental->return_date);
            $days = $rentalDate->diffInDays($returnDate) + 1;
            
            $oldPrice = $rental->total_price;
            $newPrice = $days * $rental->camera->price_per_day;
            
            $rental->update(['total_price' => $newPrice]);
            
            $this->line("Rental #{$rental->id}: {$oldPrice} -> {$newPrice} ({$days} days)");
        }
        
        $this->info('All rental prices have been recalculated!');
        
        return 0;
    }
}
