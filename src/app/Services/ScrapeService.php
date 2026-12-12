<?php

namespace App\Services;

use App\Jobs\BookScrapeJob;
use App\Models\ScrapeExecution;
use App\Contracts\Repository\ScrapeExecutionRepositoryContract;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Cache;
use BackedEnum;
use Throwable;


class ScrapeService
{
    public function __construct(
        private readonly ScrapeExecutionRepositoryContract $repository
    ) {}

    public function start(): ?ScrapeExecution
    {
         $lock = Cache::lock(
        config('book.lock_key'),
        (int) config('book.lock_ttl')
    );

    if (!$lock->get()) {
        return null;
    }

    $execution = null;

    try {

        $execution = $this->repository->create();

        Bus::dispatch(
            (new BookScrapeJob(
                $execution->id,
                $lock->owner()
            ))
            ->onConnection('redis')
            ->onQueue('scraper')
        );

        return $execution;

    } catch (Throwable $exception) {

        try {
            if ($execution !== null) {
                $this->repository->update($execution->id, [
                    'status' => 'failed',
                    'finished_at' => now(),
                    'error_message' => $exception->getMessage(),
                ]);
            }
        } finally {
            $lock->release();
        }

        throw $exception;
    }
    }


   public function findById(int $id): ?array
  {
        $execution = $this->repository->findById($id);

        if (!$execution) {
            return null;
        }

        $batch = $execution->batch_id
            ? Bus::findBatch($execution->batch_id)
            : null;

        $status = $execution->status instanceof BackedEnum
            ? $execution->status->value
            : $execution->status;

        return [
            'id' => $execution->id,
            'batch_id' => $execution->batch_id,
            'status' => $status,

            'progress' => $batch?->progress()
                ?? match ($status) {
                    'completed' => 100,
                    'pending' => 0,
                    default => null,
                },

            'total_jobs' => $batch?->totalJobs,
            'processed_jobs' => $batch?->processedJobs(),
            'pending_jobs' => $batch?->pendingJobs,
            'failed_jobs' => $batch?->failedJobs,

            'started_at' => $execution->started_at,
            'finished_at' => $execution->finished_at,
            'error_message' => $execution->error_message,
        ];
    }
}
