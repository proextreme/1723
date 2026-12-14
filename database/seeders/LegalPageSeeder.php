<?php

namespace Database\Seeders;

use App\Models\LegalPage;
use App\Support\Content\LegalPageMarkup;
use Illuminate\Database\Seeder;

/**
 * Fills the legal pages with the approved copy from `database/seeders/legal`.
 * Pages that already have a body are left alone, so edits made in the Admin
 * Panel are never overwritten.
 */
class LegalPageSeeder extends Seeder
{
    /**
     * @var array<string, string>
     */
    private const PAGES = [
        'privacy-policy' => 'Privacy Policy',
        'cookie-policy' => 'Cookie Policy',
        'terms' => 'Terms & Conditions',
    ];

    public function run(): void
    {
        $markup = new LegalPageMarkup;

        foreach (self::PAGES as $slug => $title) {
            $page = LegalPage::query()->firstOrCreate(['slug' => $slug], ['title' => $title]);

            if (filled($page->body_html)) {
                continue;
            }

            $page->update(['body_html' => $markup->toHtml((string) file_get_contents(__DIR__.'/legal/'.$slug.'.txt'))]);
        }
    }
}
