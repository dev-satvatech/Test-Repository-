<?php

namespace App\Http\Controllers;

use App\Models\ContactInquiry;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    /**
     * Render the single-page agency website.
     */
    public function __invoke(): View
    {
        return view('home', [
            'agency' => config('agency'),
            'projectTypes' => ContactInquiry::PROJECT_TYPES,
            'budgetRanges' => ContactInquiry::BUDGET_RANGES,
        ]);
    }
}
