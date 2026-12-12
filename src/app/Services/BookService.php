<?php

namespace App\Services;

use App\Models\Book;
use App\Contracts\Repository\BookRepositoryContract;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class BookService
{
    public function __construct(
        private readonly BookRepositoryContract $repository
    ) {}

    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator {

        return $this->repository->paginate(
            $filters,
            $perPage
        );
    }

    public function findById(int $id): ?Book
    {
        return $this->repository->findById($id);
    }
}
