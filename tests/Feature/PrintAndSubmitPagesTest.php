<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\PrintEdition;
use App\Models\User;
use Database\Seeders\PrintEditionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PrintAndSubmitPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_print_page_shows_current_issue_and_selected_issues(): void
    {
        PrintEdition::factory()->current()->create([
            'issue_number' => 200,
            'release_date' => '2026-03-01',
            'magcloud_url' => 'https://www.magcloud.com/browse/issue/3287137',
        ]);
        PrintEdition::factory()->create([
            'issue_number' => 152,
            'release_date' => '2025-05-01',
            'magcloud_url' => 'https://www.magcloud.com/browse/issue/3205205',
            'sort_order' => 1,
        ]);

        $this->get('/print')
            ->assertOk()
            ->assertSeeInOrder(['Print Editions', 'Current Issue', 'No.200 2026', 'Buy Print', 'View Print', 'Printed and fulfilled via MagCloud', 'Selected Issues', 'No.152 2025', 'View Issue'], false)
            ->assertSee('https://www.magcloud.com/browse/issue/3287137', false)
            ->assertSee('https://www.magcloud.com/browse/issue/3205205', false);
    }

    public function test_current_issue_is_not_repeated_in_selected_issues(): void
    {
        PrintEdition::factory()->current()->create(['issue_number' => 200, 'release_date' => '2026-03-01']);

        $this->get('/print')
            ->assertOk()
            ->assertSee('Current Issue')
            ->assertDontSee('Selected Issues');
    }

    public function test_print_page_renders_without_any_editions(): void
    {
        $this->get('/print')
            ->assertOk()
            ->assertSee('Print Editions')
            ->assertDontSee('Current Issue')
            ->assertDontSee('Selected Issues');
    }

    public function test_seeder_loads_the_figma_issues_only_when_none_exist(): void
    {
        Storage::fake('public');
        User::factory()->create();

        (new PrintEditionSeeder)->run();

        $this->assertSame(5, PrintEdition::query()->count());
        $this->assertSame(200, PrintEdition::query()->current()->sole()->issue_number);
        $this->assertSame(5, Media::query()->count());

        (new PrintEditionSeeder)->run();

        $this->assertSame(5, PrintEdition::query()->count());
    }

    public function test_seeder_leaves_existing_editions_alone(): void
    {
        User::factory()->create();
        PrintEdition::factory()->create(['issue_number' => 7]);

        (new PrintEditionSeeder)->run();

        $this->assertSame(1, PrintEdition::query()->count());
    }

    public function test_submit_page_has_both_routes(): void
    {
        $this->get('/submit')
            ->assertOk()
            ->assertSeeInOrder([
                'Submit',
                'Your Work',
                'Be Seen',
                'Submit creative work for editorial review or choose a commercial publishing route with 17:23 MAG',
                'Editorial Submission',
                'Submit Your Work',
                'Advertorial Placement',
                'View Placement Options',
                'Final placement and format are determined by the editorial team',
            ], false);
    }
}
