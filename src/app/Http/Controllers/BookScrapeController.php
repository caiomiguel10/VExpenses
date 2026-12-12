<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookFilterRequest;
use App\Http\Resources\BookResource;
use App\Services\BookService;


class BookScrapeController extends Controller
{
      public function __construct(
        private readonly BookService $service
    ) {}

    public function index(BookFilterRequest $request)
    {
       $filters = $request->validated();

        $perPage = (int) ($filters['per_page'] ?? 15);

        $books = $this->service->paginate(
            $filters,
            $perPage
        );

        return BookResource::collection($books);
    }


     public function show(int $id)
    {
        $book = $this->service->findById($id);

        if (!$book) {
            return response()->json([
                'message' => 'Book not found',
            ], 404);
        }

        return new BookResource($book);
    }

}
