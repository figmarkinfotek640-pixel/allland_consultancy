<?php

namespace App\Console\Commands;

use App\Services\GooglePlacesService;
use Illuminate\Console\Command;

class SyncGoogleReviewsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reviews:sync';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Synchronize latest candidate reviews from Google Places API';

    /**
     * Execute the console command.
     */
    public function handle(GooglePlacesService $service): int
    {
        $this->info('Starting Google Places reviews synchronization...');

        $result = $service->sync();

        if ($result['success']) {
            $this->info($result['message']);
            return Command::SUCCESS;
        }

        $this->error($result['message']);
        return Command::FAILURE;
    }
}
