<?php

namespace App\Contracts\Repository;

use App\Models\ScrapeExecution;

interface ScrapeExecutionRepositoryContract
{
    public function create(): ScrapeExecution;

    public function findById(int $id): ?ScrapeExecution;

    public function update(int $id, array $data): ScrapeExecution;
}
