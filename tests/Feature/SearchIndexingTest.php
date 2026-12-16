<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchIndexingTest extends TestCase
{
    use RefreshDatabase;

    public function test_pages_are_closed_from_indexing_by_default(): void
    {
        $response = $this->get('/submit');

        $response->assertOk();
        $response->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive');
        $response->assertSee('<meta name="robots" content="noindex, nofollow, noarchive">', false);
        $this->get('/robots.txt')->assertSee('Disallow: /', false);
    }

    public function test_indexing_can_be_opened_explicitly(): void
    {
        config(['seo.allow_indexing' => true]);

        $response = $this->get('/submit');

        $response->assertHeaderMissing('X-Robots-Tag');
        $response->assertDontSee('name="robots"', false);
    }
}
