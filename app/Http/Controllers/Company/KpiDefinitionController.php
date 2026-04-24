<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\KpiDefinition;
use App\Models\KpiSection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Illuminate\View\View;

class KpiDefinitionController extends Controller
{
    public function index(Request $request): View
    {
        $companyId = (int) $request->user()->company_id;
        $allowedSorts = ['section', 'name', 'code', 'unit', 'sort_order', 'is_active'];
        $sort = $request->query('sort', 'section');
        if (! in_array($sort, $allowedSorts, true)) {
            $sort = 'section';
        }
        $direction = strtolower((string) $request->query('direction', 'asc')) === 'desc' ? 'desc' : 'asc';

        $query = KpiDefinition::query()
            ->with('kpiSection')
            ->where('kpi_definitions.company_id', $companyId)
            ->leftJoin('kpi_sections as ks', 'ks.id', '=', 'kpi_definitions.kpi_section_id')
            ->select('kpi_definitions.*');

        match ($sort) {
            'section' => $query
                ->orderBy('ks.sort_order', $direction)
                ->orderBy('ks.name', $direction)
                ->orderBy('kpi_definitions.name'),
            'name' => $query
                ->orderBy('kpi_definitions.name', $direction)
                ->orderBy('kpi_definitions.code'),
            'code' => $query
                ->orderBy('kpi_definitions.code', $direction),
            'unit' => $query
                ->orderBy('kpi_definitions.unit', $direction)
                ->orderBy('kpi_definitions.name'),
            'sort_order' => $query
                ->orderBy('kpi_definitions.sort_order', $direction)
                ->orderBy('kpi_definitions.name'),
            'is_active' => $query
                ->orderBy('kpi_definitions.is_active', $direction)
                ->orderBy('kpi_definitions.name'),
            default => $query
                ->orderBy('ks.sort_order')
                ->orderBy('ks.name')
                ->orderBy('kpi_definitions.sort_order')
                ->orderBy('kpi_definitions.name'),
        };

        $kpis = $query->paginate(60)->withQueryString();

        $viewData = compact('kpis', 'sort', 'direction');

        if ($request->ajax()) {
            return view('company.kpi-definitions._panel', $viewData);
        }

        return view('company.kpi-definitions.index', $viewData);
    }

    public function create(Request $request): View
    {
        $sections = $this->sectionsForCompany($request);

        return view('company.kpi-definitions.create', compact('sections'));
    }

    public function store(Request $request): RedirectResponse
    {
        $companyId = (int) $request->user()->company_id;
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'kpi_section_id' => [
                'nullable',
                'integer',
                Rule::exists('kpi_sections', 'id')->where('company_id', $companyId),
            ],
            'code' => ['nullable', 'string', 'max:64', 'alpha_dash'],
            'unit' => ['nullable', 'string', 'max:50'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);

        $code = $data['code'] ? Str::lower($data['code']) : Str::slug($data['name']);

        KpiDefinition::query()->create([
            'company_id' => $companyId,
            'name' => $data['name'],
            'kpi_section_id' => $data['kpi_section_id'] ?? null,
            'code' => $code,
            'unit' => $data['unit'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => true,
        ]);

        return redirect()
            ->route('company.kpi-definitions.index')
            ->with('status', __('KPI added.'));
    }

    public function edit(KpiDefinition $kpiDefinition, Request $request): View
    {
        $this->authorizeKpi($kpiDefinition, $request);
        $sections = $this->sectionsForCompany($request);

        return view('company.kpi-definitions.edit', [
            'kpi' => $kpiDefinition,
            'sections' => $sections,
        ]);
    }

    public function update(KpiDefinition $kpiDefinition, Request $request): RedirectResponse
    {
        $this->authorizeKpi($kpiDefinition, $request);
        $companyId = (int) $request->user()->company_id;
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'kpi_section_id' => [
                'nullable',
                'integer',
                Rule::exists('kpi_sections', 'id')->where('company_id', $companyId),
            ],
            'code' => ['required', 'string', 'max:64', 'alpha_dash'],
            'unit' => ['nullable', 'string', 'max:50'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['boolean'],
        ]);

        $kpiDefinition->fill([
            'name' => $data['name'],
            'kpi_section_id' => $data['kpi_section_id'] ?? null,
            'code' => Str::lower($data['code']),
            'unit' => $data['unit'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => (bool) ($data['is_active'] ?? true),
        ]);
        $kpiDefinition->save();

        return redirect()
            ->route('company.kpi-definitions.index')
            ->with('status', __('KPI updated.'));
    }

    public function destroy(KpiDefinition $kpiDefinition, Request $request): RedirectResponse
    {
        $this->authorizeKpi($kpiDefinition, $request);
        $kpiDefinition->delete();

        return redirect()
            ->route('company.kpi-definitions.index')
            ->with('status', __('KPI removed.'));
    }

    private function authorizeKpi(KpiDefinition $kpi, Request $request): void
    {
        if ((int) $kpi->company_id !== (int) $request->user()->company_id) {
            abort(404);
        }
    }

    /**
     * @return \Illuminate\Database\Eloquent\Collection<int, KpiSection>
     */
    private function sectionsForCompany(Request $request)
    {
        return KpiSection::query()
            ->where('company_id', (int) $request->user()->company_id)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }
}
