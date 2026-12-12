<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Parsers\BookParser;

class BookParserTest extends TestCase
{
    /**
     * A basic unit test example.
     */
     private BookParser $parser;

   protected function setUp(): void
    {
        parent::setUp();

        $this->parser = new BookParser();
    }
     public function test_parse_price(): void
    {
        $result = $this->parser->parsePrice('£51.77');

        $this->assertEquals(51.77, $result);
    }

    public function test_parse_price_with_whitespace(): void
    {
        $result = $this->parser->parsePrice('  £29.99  ');

        $this->assertEquals(29.99, $result);
    }

    public function test_parse_stock(): void
    {
        $result = $this->parser->parseStock(
            'In stock (22 available)'
        );

        $this->assertSame(22, $result);
    }

    public function test_parse_out_of_stock(): void
    {
        $result = $this->parser->parseStock(
            'Out of stock'
        );

        $this->assertSame(0, $result);
    }

    public function test_parse_rating(): void
    {
        $this->assertSame(
            1,
            $this->parser->parseRating('star-rating One')
        );

        $this->assertSame(
            2,
            $this->parser->parseRating('star-rating Two')
        );

        $this->assertSame(
            3,
            $this->parser->parseRating('star-rating Three')
        );

        $this->assertSame(
            4,
            $this->parser->parseRating('star-rating Four')
        );

        $this->assertSame(
            5,
            $this->parser->parseRating('star-rating Five')
        );
    }


}
