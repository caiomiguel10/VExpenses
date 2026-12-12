<?php

return
    [
        'base_url' => env('BASE_URL_REQUEST_BOOKS'),
        'chunk_size' => env('BOOK_SCRAPE_CHUNK_SIZE', 20),
        'lock_key' => 'books:scrape:lock',
        'lock_ttl' => env('BOOK_SCRAPE_LOCK_TTL', 10800),
    ];
