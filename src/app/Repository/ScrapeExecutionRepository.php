<?php

namespace App\Repository;

use App\Enums\ScrapeStatus;
use App\Models\ScrapeExecution;
use App\Contracts\Repository\ScrapeExecutionRepositoryContract;

class ScrapeExecutionRepository implements ScrapeExecutionRepositoryContract
{
    public function create(): ScrapeExecution
    {
        return ScrapeExecution::create([
            'status' => ScrapeStatus::PENDING,
        ])->refresh();
    }

    public function findById(int $id): ?ScrapeExecution
    {
        return ScrapeExecution::find($id);
    }

    public function update(int $id, array $data): ScrapeExecution
    {
        $execution = ScrapeExecution::findOrFail($id);

        $execution->update($data);

        return $execution;
    }
}
