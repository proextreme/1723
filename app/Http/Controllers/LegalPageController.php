<?php

namespace App\Http\Controllers;

use App\Models\LegalPage;
use Illuminate\Contracts\View\View;

class LegalPageController extends Controller
{
    public function __invoke(string $slug): View
    {
        return view('legal', [
            'page' => LegalPage::query()->where('slug', $slug)->firstOrFail(),
        ]);
    }
}
