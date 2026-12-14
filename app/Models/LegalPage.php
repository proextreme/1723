<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Database\Factories\LegalPageFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * One of the fixed legal text pages (Privacy Policy, Cookie Policy, Terms &
 * Conditions). The rows are created by the migration; only the body is edited.
 */
class LegalPage extends Model
{
    /** @use HasFactory<LegalPageFactory> */
    use Auditable, HasFactory;

    protected $fillable = ['slug', 'title', 'body_html'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
