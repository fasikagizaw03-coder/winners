<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\KpiDefinition;
use App\Models\KpiSection;

/**
 * Event KPI list (optional daily counts) — groups match the company spreadsheet.
 */
class WinnersKpiCatalog
{
    /**
     * @return list<array{section: string, name: string, code: string, sort_order: int, unit: ?string}>
     */
    public static function rows(): array
    {
        $o = 0;
        $next = function () use (&$o) {
            $o += 10;

            return $o;
        };

        return [
            // 1. Prospecting event
            ['section' => 'Prospecting event', 'name' => 'New prospects', 'code' => 'pros_new_prospects', 'sort_order' => $next(), 'unit' => 'count'],
            ['section' => 'Prospecting event', 'name' => 'Team PD event', 'code' => 'pros_team_pd_event', 'sort_order' => $next(), 'unit' => 'count'],
            ['section' => 'Prospecting event', 'name' => 'Other activities', 'code' => 'pros_other_activities', 'sort_order' => $next(), 'unit' => 'count'],

            // 2. Invitation (category had no sub-rows — single total)
            ['section' => 'Invitation', 'name' => 'Invitations (general)', 'code' => 'inv_general', 'sort_order' => $next(), 'unit' => 'count'],

            // 3. Presentation
            ['section' => 'Presentation', 'name' => 'One on one', 'code' => 'pres_one_on_one', 'sort_order' => $next(), 'unit' => 'count'],
            ['section' => 'Presentation', 'name' => 'ABC', 'code' => 'pres_abc', 'sort_order' => $next(), 'unit' => 'count'],
            ['section' => 'Presentation', 'name' => 'HP', 'code' => 'pres_hp', 'sort_order' => $next(), 'unit' => 'count'],
            ['section' => 'Presentation', 'name' => 'Mass presentation', 'code' => 'pres_mass_presentation', 'sort_order' => $next(), 'unit' => 'count'],

            // 4. Follow up
            ['section' => 'Follow up', 'name' => 'One on One', 'code' => 'fu_one_on_one', 'sort_order' => $next(), 'unit' => 'count'],
            ['section' => 'Follow up', 'name' => 'ABC', 'code' => 'fu_abc', 'sort_order' => $next(), 'unit' => 'count'],
            ['section' => 'Follow up', 'name' => 'Impartation', 'code' => 'fu_impartation', 'sort_order' => $next(), 'unit' => 'count'],
            ['section' => 'Follow up', 'name' => 'Recognition', 'code' => 'fu_recognition', 'sort_order' => $next(), 'unit' => 'count'],
            ['section' => 'Follow up', 'name' => 'NBO', 'code' => 'fu_nbo', 'sort_order' => $next(), 'unit' => 'count'],
            ['section' => 'Follow up', 'name' => 'Team time', 'code' => 'fu_team_time', 'sort_order' => $next(), 'unit' => 'count'],

            // Other (unlabeled block on sheet)
            ['section' => 'Other', 'name' => 'New registration', 'code' => 'misc_new_registration', 'sort_order' => $next(), 'unit' => 'count'],
            ['section' => 'Other', 'name' => 'Package completed', 'code' => 'misc_package_completed', 'sort_order' => $next(), 'unit' => 'count'],

            // 5. Retention Events
            ['section' => 'Retention Events', 'name' => 'Welcoming script', 'code' => 'ret_welcoming_script', 'sort_order' => $next(), 'unit' => 'count'],
            ['section' => 'Retention Events', 'name' => 'Getting started', 'code' => 'ret_getting_started', 'sort_order' => $next(), 'unit' => 'count'],
            ['section' => 'Retention Events', 'name' => 'System training', 'code' => 'ret_system_training', 'sort_order' => $next(), 'unit' => 'count'],
            ['section' => 'Retention Events', 'name' => 'Basic trainings', 'code' => 'ret_basic_trainings', 'sort_order' => $next(), 'unit' => 'count'],
            ['section' => 'Retention Events', 'name' => 'NBO', 'code' => 'ret_nbo', 'sort_order' => $next(), 'unit' => 'count'],
            ['section' => 'Retention Events', 'name' => 'PT & testimony', 'code' => 'ret_pt_testimony', 'sort_order' => $next(), 'unit' => 'count'],
            ['section' => 'Retention Events', 'name' => 'Rank based training', 'code' => 'ret_rank_based_training', 'sort_order' => $next(), 'unit' => 'count'],
            ['section' => 'Retention Events', 'name' => 'Advanced training', 'code' => 'ret_advanced_training', 'sort_order' => $next(), 'unit' => 'count'],
            ['section' => 'Retention Events', 'name' => 'Team time', 'code' => 'ret_team_time', 'sort_order' => $next(), 'unit' => 'count'],
            ['section' => 'Retention Events', 'name' => 'Call for key Leader', 'code' => 'ret_call_key_leader', 'sort_order' => $next(), 'unit' => 'count'],
            ['section' => 'Retention Events', 'name' => 'MBM & MAM', 'code' => 'ret_mbm_mam', 'sort_order' => $next(), 'unit' => 'count'],
            ['section' => 'Retention Events', 'name' => 'Personal development', 'code' => 'ret_personal_development', 'sort_order' => $next(), 'unit' => 'count'],
            ['section' => 'Retention Events', 'name' => 'Grand BT', 'code' => 'ret_grand_bt', 'sort_order' => $next(), 'unit' => 'count'],
            ['section' => 'Retention Events', 'name' => 'Grand NBO', 'code' => 'ret_grand_nbo', 'sort_order' => $next(), 'unit' => 'count'],
            ['section' => 'Retention Events', 'name' => 'FTT', 'code' => 'ret_ftt', 'sort_order' => $next(), 'unit' => 'count'],
            ['section' => 'Retention Events', 'name' => 'PST', 'code' => 'ret_pst', 'sort_order' => $next(), 'unit' => 'count'],
            ['section' => 'Retention Events', 'name' => 'Enabling', 'code' => 'ret_enabling', 'sort_order' => $next(), 'unit' => 'count'],
            ['section' => 'Retention Events', 'name' => 'NDT', 'code' => 'ret_ndt', 'sort_order' => $next(), 'unit' => 'count'],
            ['section' => 'Retention Events', 'name' => 'TOT', 'code' => 'ret_tot', 'sort_order' => $next(), 'unit' => 'count'],
            ['section' => 'Retention Events', 'name' => 'Get together', 'code' => 'ret_get_together', 'sort_order' => $next(), 'unit' => 'count'],
        ];
    }

    public static function seedForWinnersCompany(): void
    {
        $company = Company::query()->where('slug', 'winners')->first();
        if (! $company) {
            return;
        }

        $sectionIds = [];
        $order = 0;
        foreach (self::rows() as $row) {
            $name = $row['section'];
            if (! isset($sectionIds[$name])) {
                $sectionIds[$name] = KpiSection::query()->firstOrCreate(
                    ['company_id' => $company->id, 'name' => $name],
                    ['sort_order' => ($order += 10)]
                )->id;
            }
        }

        foreach (self::rows() as $row) {
            KpiDefinition::query()->updateOrCreate(
                [
                    'company_id' => $company->id,
                    'code' => $row['code'],
                ],
                [
                    'name' => $row['name'],
                    'kpi_section_id' => $sectionIds[$row['section']],
                    'unit' => $row['unit'] ?? null,
                    'sort_order' => $row['sort_order'],
                    'is_active' => true,
                ]
            );
        }
    }
}
