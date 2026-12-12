<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

use App\Models\Book;
use App\Models\Category;

class BookControllerTest extends TestCase
{

    use RefreshDatabase;
    /**
     * A basic feature test example.
     */
     protected function setUp(): void
    {
        parent::setUp();

        $category = Category::create([
            'name' => 'Poetry',
        ]);

        Book::create([
            'title' => 'A Light in the Attic',
            'price' => 51.77,
            'stock' => 22,
            'rating' => 3,
            'category_id' => $category->id,
            'url' => 'https://books.toscrape.com/book-1',
        ]);
    }

    public function test_list_books(): void
    {
         $response = $this->getJson('/api/books');

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'A Light in the Attic');
    }

     public function test_find_book_by_id(): void
    {
        $book = Book::firstOrFail();

        $response = $this->getJson(
            "/api/books/{$book->id}"
        );

        $response->assertOk()
            ->assertJsonPath('data.id', $book->id)
            ->assertJsonPath('data.category', 'Poetry');
    }

     public function test_book_not_found(): void
    {
        $response = $this->getJson('/api/books/999999');

        $response->assertNotFound();
    }

     public function test_filter_books_by_category(): void
    {
        $response = $this->getJson(
            '/api/books?category=Poetry'
        );

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.category', 'Poetry');

        $this->getJson('/api/books?category=Science')
            ->assertOk()
            ->assertJsonCount(0, 'data');
    }

    public function test_filter_books_by_price(): void
    {
        $this->getJson('/api/books?min_price=10&max_price=60')
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->getJson('/api/books?max_price=30')
            ->assertOk()
            ->assertJsonCount(0, 'data');
    }

    public function test_filter_books_by_rating(): void
    {
        $this->getJson('/api/books?min_rating=3')
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->getJson('/api/books?min_rating=5')
            ->assertOk()
            ->assertJsonCount(0, 'data');
    }

    public function test_invalid_rating_filter(): void
    {
        $this->getJson('/api/books?min_rating=10')
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['min_rating']);
    }

    public function test_books_pagination(): void
    {
        $this->getJson('/api/books?per_page=1')
            ->assertOk()
            ->assertJsonPath('meta.per_page', 1)
            ->assertJsonPath('meta.total', 1);
    }


}
