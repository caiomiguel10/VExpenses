<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Bus\Batchable;
use App\Contracts\Http\BookScraperContract;
use App\Contracts\Repository\BookRepositoryContract;

class ProcessBooksJob implements ShouldQueue
{
    use Batchable, Queueable;

    public int $tries = 1;

    public int $timeout = 360;

    public bool $failOnTimeout = true;

    /**
     * Create a new job instance.
     */
    public function __construct( public array $urls)
    {}

    /**
     * Execute the job.
     */
    public function handle(
        BookScraperContract $scraper,
        BookRepositoryContract $repository): void
    {
        foreach ($this->urls as $url) {

            if ($this->batch()?->cancelled()) {
                return;
            }
            $data = $scraper->getBookDetails($url);

            $repository->save($data);
        }
    }
}
