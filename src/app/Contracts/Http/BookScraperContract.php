<?php

namespace App\Contracts\Http;
interface  BookScraperContract
{
    public function getBookUrls(): array;
    public function getBookDetails(string $url): array;
   public function scrape(): int;
}
