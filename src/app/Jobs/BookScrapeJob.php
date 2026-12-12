<?php

namespace App\Jobs;

use App\Contracts\Http\BookScraperContract;
use App\Contracts\Repository\ScrapeExecutionRepositoryContract;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Bus\Batch;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class BookScrapeJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 1;

    public int $timeout = 900;

    public bool $failOnTimeout = true;

    /**
     * Create a new job instance.
     */
    public function __construct(public int $executionId, public string $lockOwner)
    {}
    /**
     * Execute the job.
     */
    public function handle(
        BookScraperContract $scraper,
        ScrapeExecutionRepositoryContract $repository): void
    {
        $executionId = $this->executionId;

        $lockOwner = $this->lockOwner;

        $repository->update($this->executionId, [
            'status' => 'processing',
            'started_at' => now(),
        ]);

        $urls = array_values(
            array_unique($scraper->getBookUrls())
        );

        if (empty($urls)) {
            throw new RuntimeException('No books found');
        }

        $chunks = array_chunk($urls,config('book.chunk_size'));

        $jobs = [];

        foreach ($chunks as $chunk) {
            $jobs[] = new ProcessBooksJob($chunk);
        }

        $executionId = $this->executionId;

        $batch = Bus::batch($jobs)

            ->name("Book Scraping #{$executionId}")

            ->onConnection('redis')

            ->onQueue('scraper')

            ->then(static function (Batch $batch) use ($executionId) {

                $repository = app(
                    ScrapeExecutionRepositoryContract::class
                );

                $repository->update($executionId, [
                    'status' => 'completed',
                    'finished_at' => now(),
                ]);

                Log::channel('scraper')->info(
                    'Scraping completed',
                    [
                        'execution_id' => $executionId,
                        'batch_id' => $batch->id,
                    ]
                );

            })

            ->catch(static function (
                Batch $batch,
                Throwable $exception
            ) use ($executionId) {

                $repository = app(
                    ScrapeExecutionRepositoryContract::class
                );

                $repository->update($executionId, [
                    'status' => 'failed',
                    'finished_at' => now(),
                    'error_message' => $exception->getMessage(),
                ]);

                Log::channel('scraper_errors')->error(
                    'Batch failed',
                    [
                        'execution_id' => $executionId,
                        'batch_id' => $batch->id,
                        'error' => $exception->getMessage(),
                    ]
                );

            })
           ->finally(static function (Batch $batch) use ($lockOwner) {

                Cache::restoreLock(
                    config('book.lock_key'),
                    $lockOwner
                )->release();

            })
            ->dispatch();

        $repository->update($executionId, [
            'batch_id' => $batch->id,
        ]);
    }

    public function failed(?Throwable $exception): void
    {
        $repository = app(ScrapeExecutionRepositoryContract::class);

        try {

            $repository->update($this->executionId, [
                'status' => 'failed',
                'finished_at' => now(),
                'error_message' => $exception?->getMessage(),
            ]);

            Log::channel('scraper_errors')->error(
                'Scraping initialization failed',
                [
                    'execution_id' => $this->executionId,
                    'error' => $exception?->getMessage(),
                ]
            );

        } finally {

            Cache::restoreLock(
                config('book.lock_key'),
                $this->lockOwner
            )->release();
        }
    }
}
