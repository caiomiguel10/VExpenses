<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Bus;
use App\Jobs\BookScrapeJob;
use App\Models\ScrapeExecution;
use Tests\TestCase;



class ScrapeControllerTest extends TestCase
{

    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['cache.default' => 'array']);

        Bus::fake([BookScrapeJob::class]);
    }

    public function test_start_scraping(): void
    {
        Bus::fake([BookScrapeJob::class]);

        $response = $this->postJson('/api/scrape');

        $response->assertAccepted()
            ->assertJsonPath('status', 'pending')
            ->assertJsonStructure([
                'id',
                'status',
            ]);

        $executionId = $response->json('id');

        $this->assertDatabaseHas('scrape_executions', [
            'id' => $executionId,
            'status' => 'pending',
        ]);

        Bus::assertDispatched(
            BookScrapeJob::class,
            function (BookScrapeJob $job) use ($executionId) {
                return $job->executionId === $executionId;
            }
        );
    }

    public function test_find_scrape_execution(): void
    {
        $execution = ScrapeExecution::create([
            'status' => 'pending',
        ]);

        $this->getJson("/api/scrape/{$execution->id}")
            ->assertOk()
            ->assertJsonPath('id', $execution->id)
            ->assertJsonPath('status', 'pending');
    }

    public function test_scrape_execution_not_found(): void
    {
        $this->getJson('/api/scrape/999999')
            ->assertNotFound();
    }

    public function test_prevent_concurrent_scraping(): void
    {
        $this->postJson('/api/scrape')
            ->assertAccepted();

        $this->postJson('/api/scrape')
            ->assertConflict();

        $this->assertDatabaseCount(
            'scrape_executions',
            1
        );

        Bus::assertDispatchedTimes(
            BookScrapeJob::class,
            1
        );
    }
}
