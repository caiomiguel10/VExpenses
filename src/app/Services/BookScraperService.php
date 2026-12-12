<?php

namespace App\Services;

use App\Contracts\Http\BookScraperContract;

use App\Parsers\BookParser;
use Illuminate\Support\Facades\Http;
use Symfony\Component\DomCrawler\Crawler;
use App\Contracts\BookRepositoryInterface;
use App\Contracts\Repository\BookRepositoryContract;

class BookScraperService implements BookScraperContract
{
     private readonly string $baseUrl;

     public function __construct(
     private readonly BookParser $parser,
     private BookRepositoryContract $repository
     )
    {
        $this->baseUrl = config('book.base_url');
    }

    public function getBookUrls(): array
    {
        $urls = [];

        $currentUrl = $this->baseUrl;

        while ($currentUrl !== null)
        {

            $response = Http::get($currentUrl)->throw();

            $crawler = new Crawler(
                $response->body(),
                $currentUrl
            );

            $bookUrls = $crawler->filter('.product_pod h3 a')
                ->each(function (Crawler $node) {
                    return $node->link()->getUri();
                });

            $urls = array_merge($urls, $bookUrls);

            $nextPage = $crawler->filter('.next a');

            $currentUrl = $nextPage->count() > 0
                ? $nextPage->link()->getUri()
                : null;
        }

    return $urls;
    }

    public function getBookDetails(string $url): array
    {
        $response = Http::get($url)->throw();

        $crawler = new Crawler($response->body(), $url);

        return [
        'title' => $crawler
            ->filter('.product_main h1')->text(),

        'price' => $this->parser->parsePrice(
            $crawler->filter('.product_main .price_color')->text()
        ),

        'stock' => $this->parser->parseStock(
            $crawler->filter('.product_main .availability')->text()
        ),

        'rating' => $this->parser->parseRating(
            $crawler->filter('.product_main .star-rating')->attr('class')
        ),

        'category' => $crawler
            ->filter('.breadcrumb li:nth-child(3) a')->text(),

        'url' => $url,
         ];
    }


    public function scrape(): int
    {
        $processed = 0;

        $urls = $this->getBookUrls();


        foreach ($urls as $url) {

            $data = $this->getBookDetails($url);

            $this->repository->save($data);

            $processed++;

        }

        return $processed;
    }

}
