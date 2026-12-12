<?php

namespace App\Contracts\Repository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Models\Book;
interface BookRepositoryContract
{
    public function save(array $data): book;

    public function findByUrl(string $url): ?book;

    public function findById(int $id): ?book;

      public function paginate(
        array $filters = [],
        int $perPage = 15
    ): LengthAwarePaginator;
}
