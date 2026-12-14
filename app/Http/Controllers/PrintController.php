<?php

namespace App\Http\Controllers;

use App\Models\PrintEdition;
use Illuminate\Contracts\View\View;

class PrintController extends Controller
{
    public function __invoke(): View
    {
        $current = PrintEdition::query()->current()->with('coverMedia')->first();

        $issues = PrintEdition::query()
            ->when($current, fn ($query) => $query->whereKeyNot($current->getKey()))
            ->with('coverMedia')
            ->orderBy('sort_order')
            ->orderBy('issue_number')
            ->get();

        return view('print', ['current' => $current, 'issues' => $issues]);
    }
}
