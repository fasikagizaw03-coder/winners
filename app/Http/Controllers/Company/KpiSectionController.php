<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\KpiSection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KpiSectionController extends Controller
{
    public function index(Request $request): View
    {
        $companyId = (int) $request->user()->company_id;
        $sections = KpiSection::query()
            ->where('company_id', $companyId)
            ->withCount('kpiDefinitions')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('company.kpi-sections.index', compact('sections'));
    }

    public function create(): View
    {
        return view('company.kpi-sections.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $companyId = (int) $request->user()->company_id;
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:150',
                Rule::unique('kpi_sections', 'name')->where('company_id', $companyId),
            ],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);

        KpiSection::query()->create([
            'company_id' => $companyId,
            'name' => $data['name'],
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        return redirect()
            ->route('company.kpi-sections.index')
            ->with('status', __('Section added.'));
    }

    public function edit(KpiSection $kpiSection, Request $request): View
    {
        $this->authorizeSection($kpiSection, $request);

        return view('company.kpi-sections.edit', ['section' => $kpiSection]);
    }

    public function update(KpiSection $kpiSection, Request $request): RedirectResponse
    {
        $this->authorizeSection($kpiSection, $request);
        $companyId = (int) $request->user()->company_id;

        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:150',
                Rule::unique('kpi_sections', 'name')
                    ->where('company_id', $companyId)
                    ->ignore($kpiSection->id),
            ],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);

        $kpiSection->fill([
            'name' => $data['name'],
            'sort_order' => $data['sort_order'] ?? 0,
        ]);
        $kpiSection->save();

        return redirect()
            ->route('company.kpi-sections.index')
            ->with('status', __('Section updated.'));
    }

    public function destroy(KpiSection $kpiSection, Request $request): RedirectResponse
    {
        $this->authorizeSection($kpiSection, $request);
        $kpiSection->delete();

        return redirect()
            ->route('company.kpi-sections.index')
            ->with('status', __('Section removed. KPIs in this group are now uncategorized.'));
    }

    private function authorizeSection(KpiSection $section, Request $request): void
    {
        if ((int) $section->company_id !== (int) $request->user()->company_id) {
            abort(404);
        }
    }
}
