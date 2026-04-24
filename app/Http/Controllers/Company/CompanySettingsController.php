<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CompanySettingsController extends Controller
{
    public function __invoke(Request $request): View
    {
        $company = $request->user()->company;
        if (! $company) {
            abort(403);
        }

        return view('company.settings.index', [
            'company' => $company,
        ]);
    }
}
