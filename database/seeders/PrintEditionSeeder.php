<?php

namespace Database\Seeders;

use App\Actions\SetCurrentPrintEdition;
use App\Models\Media;
use App\Models\PrintEdition;
use App\Models\PrintEditionTranslation;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Loads the issues shown in the Figma "Print Editions" page (covers from
 * `database/seeders/print`). Runs only while no edition exists, so editions
 * managed in the Admin Panel are never touched.
 */
class PrintEditionSeeder extends Seeder
{
    /**
     * @var list<array{issue: int, year: int, magcloud: string, current?: bool}>
     */
    private const ISSUES = [
        ['issue' => 152, 'year' => 2025, 'magcloud' => 'https://www.magcloud.com/browse/issue/3205205'],
        ['issue' => 159, 'year' => 2025, 'magcloud' => 'https://www.magcloud.com/browse/issue/3220173'],
        ['issue' => 185, 'year' => 2026, 'magcloud' => 'https://www.magcloud.com/browse/issue/3265672'],
        ['issue' => 195, 'year' => 2026, 'magcloud' => 'https://www.magcloud.com/browse/issue/3278248'],
        ['issue' => 200, 'year' => 2026, 'magcloud' => 'https://www.magcloud.com/browse/issue/3287137', 'current' => true],
    ];

    public function run(): void
    {
        $owner = User::query()->orderBy('id')->first();

        if (PrintEdition::withTrashed()->exists() || $owner === null) {
            return;
        }

        $disk = Storage::disk('public');

        foreach (self::ISSUES as $index => $issue) {
            $file = __DIR__.'/print/issue-'.$issue['issue'].'.jpg';
            $path = 'print-editions/issue-'.$issue['issue'].'.jpg';
            $disk->put($path, (string) file_get_contents($file));
            [$width, $height] = getimagesize($file);

            $media = Media::query()->create([
                'disk' => 'public',
                'path' => $path,
                'original_name' => 'issue-'.$issue['issue'].'.jpg',
                'mime_type' => 'image/jpeg',
                'size' => filesize($file),
                'width' => $width,
                'height' => $height,
                'alt_text' => '17:23 Magazine No.'.$issue['issue'].' '.$issue['year'].' cover',
                'created_by' => $owner->id,
            ]);

            $edition = PrintEdition::query()->create([
                'issue_number' => $issue['issue'],
                'release_date' => $issue['year'].'-01-01',
                'magcloud_url' => $issue['magcloud'],
                'cover_media_id' => $media->id,
                'is_current' => false,
                'sort_order' => $index,
            ]);

            PrintEditionTranslation::query()->create([
                'print_edition_id' => $edition->id,
                'locale' => config('app.fallback_locale'),
                'title' => '17:23 Magazine No.'.$issue['issue'],
                'slug' => 'issue-'.$issue['issue'],
            ]);

            if ($issue['current'] ?? false) {
                app(SetCurrentPrintEdition::class)->handle($edition);
            }
        }
    }
}
