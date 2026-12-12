<?php

namespace App\Repository;

use App\Contracts\Repository\BookRepositoryContract;
use Illuminate\Support\Facades\Log;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class BookRepository implements BookRepositoryContract
{
    public function save(array $data): Book
    {
        return DB::transaction(function () use ($data) {

            $category = Category::firstOrCreate([
            'name' => $data['category'],
        ]);

        $book = Book::firstOrNew([
            'url' => $data['url'],
        ]);

        $book->fill([
            'category_id' => $category->id,
            'title' => $data['title'],
            'price' => $data['price'],
            'stock' => $data['stock'],
            'rating' => $data['rating'],
        ]);

        if ($book->exists && $book->isDirty('price')) {

            $previousPrice = $book->getOriginal('price');

            $book->priceHistories()->create([
                'previous_price' => $previousPrice,
                'new_price' => $book->price,
            ]);

            $context = [
                'book_id' => $book->id,
                'title' => $book->title,
                'previous_price' => $previousPrice,
                'new_price' => $book->price,
                'url' => $book->url,
            ];

            DB::afterCommit(function () use ($context) {
                Log::channel('price_changes')
                    ->info('O preço do livro foi atualizado', $context);
            });
        }

        $book->save();

        return $book;
        });
    }

    public function findByUrl(string $url): ?Book
    {
        return Book::where('url', $url)->first();
    }

    public function findById(int $id): ?Book
    {
        return Book::with('category')->find($id);
    }

    public function paginate(array $filters = [],int $perPage = 15): LengthAwarePaginator
    {

        $query = Book::query()->with('category');

        if (isset($filters['category'])) {

            $query->whereHas('category', function ($query) use ($filters) {
                $query->where('name', $filters['category']);
            });
        }

        if (isset($filters['min_price'])) {
            $query->where('price', '>=', $filters['min_price']);
        }

        if (isset($filters['max_price'])) {
            $query->where('price', '<=', $filters['max_price']);
        }

        if (isset($filters['min_rating'])) {
            $query->where('rating', '>=', $filters['min_rating']);
        }

        return $query
            ->orderBy('id')
            ->paginate($perPage)
            ->withQueryString();
    }
}
