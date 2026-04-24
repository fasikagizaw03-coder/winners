<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CompanyController extends Controller
{
    public function index(): View
    {
        $companies = Company::query()->orderBy('name')->paginate(20);

        return view('super.companies.index', compact('companies'));
    }

    public function create(): View
    {
        return view('super.companies.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $company = Company::query()->create([
            'name' => $data['name'],
            'slug' => $this->uniqueSlug($data['name']),
            'is_active' => true,
        ]);

        return redirect()
            ->route('super.companies.show', $company)
            ->with('status', __('Company created.'));
    }

    public function show(Company $company): View
    {
        $company->load(['users' => fn ($q) => $q->orderBy('name')]);

        return view('super.companies.show', compact('company'));
    }

    public function edit(Company $company): View
    {
        return view('super.companies.edit', compact('company'));
    }

    public function update(Request $request, Company $company): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $company->name = $data['name'];
        if (array_key_exists('is_active', $data)) {
            $company->is_active = (bool) $data['is_active'];
        }
        if ($company->isDirty('name')) {
            $company->slug = $this->uniqueSlug($data['name'], $company->id);
        }
        $company->save();

        return back()->with('status', __('Company updated.'));
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'company';
        $slug = $base;
        $i = 1;
        while (Company::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base.'-'.(++$i);
        }

        return $slug;
    }
}
