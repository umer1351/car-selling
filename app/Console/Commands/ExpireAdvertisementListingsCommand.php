<?php

namespace App\Console\Commands;

use App\Services\AdvertisementListingExpiryService;
use Illuminate\Console\Command;

class ExpireAdvertisementListingsCommand extends Command
{
    protected $signature = 'advertisements:expire';

    protected $description = 'Mark expired active advertisement listings';

    public function handle(AdvertisementListingExpiryService $expiryService): int
    {
        $count = $expiryService->expireDueAdvertisements();
        $this->info("Expired {$count} advertisement listing(s).");

        return self::SUCCESS;
    }
}