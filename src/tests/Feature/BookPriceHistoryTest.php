<?php

namespace Tests\Feature;

use App\Contracts\Repository\BookRepositoryContract;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class BookPriceHistoryTest extends TestCase
{
    /**
     * A basic feature test example.
     */
   use RefreshDatabase;

    public function test_price_change_creates_history(): void
    {
        $repository = app(BookRepositoryContract::class);

        $data = [
            'title' => 'Test Book',
            'price' => '51.77',
            'stock' => 22,
            'rating' => 3,
            'category' => 'Poetry',
            'url' => 'https://books.toscrape.com/test-book',
        ];

        $book = $repository->save($data);

        $this->assertDatabaseCount(
            'book_price_histories', 0
        );

        $data['price'] = '79.90';

        $repository->save($data);

        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'price' => 79.90,
        ]);

        $this->assertDatabaseHas('book_price_histories', [
            'book_id' => $book->id,
            'previous_price' => 51.77,
            'new_price' => 79.90,
        ]);

        $this->assertDatabaseCount('books', 1);
        $this->assertDatabaseCount('book_price_histories', 1);

        // Reprocessamento sem alteração de preco.
        $repository->save($data);

        $this->assertDatabaseCount('books', 1);
        $this->assertDatabaseCount('book_price_histories', 1);
    }
}
