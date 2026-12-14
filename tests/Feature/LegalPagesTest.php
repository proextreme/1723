<?php

namespace Tests\Feature;

use App\Filament\Resources\LegalPages\Pages\EditLegalPage;
use App\Models\LegalPage;
use App\Models\User;
use Database\Seeders\LegalPageSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class LegalPagesTest extends TestCase
{
    use LazilyRefreshDatabase;

    /**
     * @return array<string, array{0: string, 1: string}>
     */
    public static function legalPages(): array
    {
        return [
            'privacy' => ['/privacy-policy', 'Privacy Policy'],
            'cookies' => ['/cookie-policy', 'Cookie Policy'],
            'terms' => ['/terms', 'Terms &amp; Conditions'],
        ];
    }

    #[DataProvider('legalPages')]
    public function test_each_legal_page_renders_its_heading_and_body(string $url, string $heading): void
    {
        $slug = ltrim($url, '/');
        LegalPage::query()->where('slug', $slug)->update(['body_html' => '<h2>1. Scope</h2><p>Body copy.</p>']);

        $this->get($url)
            ->assertOk()
            ->assertSee($heading, false)
            ->assertSee('Body copy.', false);
    }

    public function test_the_pages_ship_with_their_copy_and_seeding_never_overwrites_edits(): void
    {
        $this->assertStringContainsString('1. About These Terms', LegalPage::query()->where('slug', 'terms')->value('body_html'));
        $this->assertStringContainsString('4.1. Session Cookies', LegalPage::query()->where('slug', 'cookie-policy')->value('body_html'));
        $this->assertStringContainsString('Privacy Overview', LegalPage::query()->where('slug', 'privacy-policy')->value('body_html'));

        LegalPage::query()->where('slug', 'terms')->update(['body_html' => '<p>Edited in admin</p>']);
        $this->seed(LegalPageSeeder::class);

        $this->assertSame('<p>Edited in admin</p>', LegalPage::query()->where('slug', 'terms')->value('body_html'));
    }

    public function test_body_html_is_sanitized(): void
    {
        LegalPage::query()->where('slug', 'terms')->update(['body_html' => '<p>Safe</p><script>alert(1)</script>']);

        $this->get('/terms')->assertOk()->assertSee('Safe')->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_a_content_administrator_can_edit_a_page_body(): void
    {
        $this->actingAs(User::factory()->contentAdministrator()->create());
        $page = LegalPage::query()->where('slug', 'cookie-policy')->firstOrFail();

        Livewire::test(EditLegalPage::class, ['record' => $page->getRouteKey()])
            ->fillForm(['body_html' => '<p>New cookie text</p>'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertStringContainsString('New cookie text', $page->refresh()->body_html);
    }

    public function test_the_pages_admin_section_is_listed(): void
    {
        $this->actingAs(User::factory()->contentAdministrator()->create())
            ->get('/admin/legal-pages')
            ->assertOk()
            ->assertSee('Terms &amp; Conditions', false);
    }
}
