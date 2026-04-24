<?php

namespace App\Exports;

use App\Models\Company;
use App\Models\User;
use App\Services\UserKpiEventReportService;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class UserKpiEventWorkbookExport
{
    /** Last data column: Activity, Weekly plan, 7 day columns, Total (one value per day — personal / count only) */
    private const LAST_COL = 'J';

    public function __construct(
        protected User $user,
        protected Company $company,
        protected string $from,
        protected string $to,
        protected ?string $onlyWeekStart = null
    ) {}

    public function spreadsheet(): Spreadsheet
    {
        /** @var UserKpiEventReportService $service */
        $service = app(UserKpiEventReportService::class);
        if ($this->onlyWeekStart !== null) {
            $block = $service->weekBlockForWeek(
                $this->user,
                (int) $this->company->id,
                Carbon::parse($this->onlyWeekStart),
                $this->from,
                $this->to
            );
            $blocks = $block !== null ? [$block] : [];
        } else {
            $blocks = $service->weekBlocks($this->user, (int) $this->company->id, $this->from, $this->to);
        }

        $spreadsheet = new Spreadsheet;
        $spreadsheet->getDefaultStyle()->getFont()->setName('Calibri')->setSize(11);
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle(self::sheetTitle());

        $row = 1;
        $first = true;
        $firstBlockDataRow = null;
        foreach ($blocks as $block) {
            if (! $first) {
                $row += 2;
            }
            [$row, $dataStart] = $this->writeBlock($sheet, $row, $block, $first);
            if ($firstBlockDataRow === null) {
                $firstBlockDataRow = $dataStart;
            }
            $first = false;
        }

        if ($blocks === []) {
            $this->writeNoWeekBlock($sheet, $row);
        }

        if ($firstBlockDataRow !== null && count($blocks) === 1) {
            $sheet->freezePane('B'.$firstBlockDataRow);
        }
        $sheet->getPageSetup()->setOrientation(PageSetup::ORIENTATION_LANDSCAPE);

        $sheet->getColumnDimension('A')->setWidth(28);
        $sheet->getColumnDimension('B')->setWidth(12);
        for ($i = 3; $i <= 10; $i++) {
            $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($i))->setWidth(10);
        }

        return $spreadsheet;
    }

    public static function sheetTitle(): string
    {
        return 'Events KPI';
    }

    /**
     * @param  array<string, mixed>  $block
     * @return array{0: int, 1: int} [ nextRow, firstDataRow ]
     */
    private function writeBlock(Worksheet $sheet, int $row, array $block, bool $isFirstBlock): array
    {
        if ($isFirstBlock) {
            $sheet->getRowDimension(1)->setRowHeight(12);
            $row = 2;
        }

        $tall = 36;
        $normal = 20;
        $lastCol = self::LAST_COL;

        // Company
        $sheet->mergeCells('A'.$row.':'.$lastCol.$row);
        $sheet->setCellValue('A'.$row, $this->company->name);
        $sheet->getRowDimension($row)->setRowHeight($tall);
        $sheet->getStyle('A'.$row)->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $row++;

        // Title
        $sheet->mergeCells('A'.$row.':'.$lastCol.$row);
        $sheet->setCellValue('A'.$row, __('Events follow-up format'));
        $sheet->getRowDimension($row)->setRowHeight($tall);
        $sheet->getStyle('A'.$row)->getFont()->setBold(true)->setSize(13);
        $sheet->getStyle('A'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $row++;

        // Date range (this week)
        $sheet->mergeCells('A'.$row.':'.$lastCol.$row);
        $sheet->setCellValue('A'.$row, __('From :from to :to', [
            'from' => $block['weekStart']->format('M j, Y'),
            'to' => $block['weekEnd']->format('M j, Y'),
        ]));
        $sheet->getRowDimension($row)->setRowHeight($tall);
        $sheet->getStyle('A'.$row)->getFont()->setSize(11);
        $sheet->getStyle('A'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $row++;

        // Commission placeholders
        $sheet->mergeCells('A'.$row.':E'.$row);
        $sheet->setCellValue('A'.$row, __('Weekly Commission Goal').' _______________________________');
        $sheet->mergeCells('F'.$row.':'.$lastCol.$row);
        $sheet->setCellValue('F'.$row, __('Actual Commission').' _______________________________');
        $sheet->getRowDimension($row)->setRowHeight(24);
        $sheet->getStyle('A'.$row.':'.$lastCol.$row)->getFont()->setSize(10);
        $row++;

        $sheet->getRowDimension($row)->setRowHeight(8);
        $row++;

        $headerRow = $row;

        $sheet->setCellValue('A'.$headerRow, __('Activity'));
        $sheet->setCellValue('B'.$headerRow, __('Weekly plan'));

        $dayLabels = $block['dayLabels'];
        $colIndex = 3;
        foreach ($dayLabels as $label) {
            $c = Coordinate::stringFromColumnIndex($colIndex);
            $sheet->setCellValue($c.$headerRow, $label);
            $colIndex++;
        }
        $sheet->setCellValue('J'.$headerRow, __('Total'));

        $sheet->getStyle('A'.$headerRow.':J'.$headerRow)->getFont()->setBold(true)->setSize(10);
        $sheet->getStyle('A'.$headerRow.':J'.$headerRow)->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
        $sheet->getRowDimension($headerRow)->setRowHeight(28);

        $headerStyle = [
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'FF333333']],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'FFE8EEF5'],
            ],
        ];
        $sheet->getStyle('A'.$headerRow.':J'.$headerRow)->applyFromArray($headerStyle);

        $row = $headerRow + 1;
        $dataStart = $row;

        foreach ($block['groups'] as $group) {
            $sectionHeading = rtrim($group['sectionLabel'], " \t;").':';
            $sheet->mergeCells('A'.$row.':J'.$row);
            $sheet->setCellValue('A'.$row, $sectionHeading);
            $sheet->getStyle('A'.$row.':J'.$row)->getFont()->setBold(true)->setSize(11);
            $sheet->getStyle('A'.$row.':J'.$row)->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_LEFT)
                ->setVertical(Alignment::VERTICAL_CENTER)
                ->setIndent(1);
            $sheet->getStyle('A'.$row.':J'.$row)->getFill()
                ->setFillType(Fill::FILL_SOLID)
                ->getStartColor()
                ->setRGB('F0F4F8');
            $sheet->getRowDimension($row)->setRowHeight(22);
            $row++;

            foreach ($group['rows'] as $line) {
                /** @var \App\Models\KpiDefinition $kpi */
                $kpi = $line['kpi'];
                $sheet->setCellValue('A'.$row, '  - '.$kpi->name);
                $sheet->getStyle('A'.$row)->getAlignment()
                    ->setVertical(Alignment::VERTICAL_CENTER)
                    ->setWrapText(true)
                    ->setHorizontal(Alignment::HORIZONTAL_LEFT)
                    ->setIndent(1);
                $plan = $line['weekPlan'] ?? null;
                $sheet->setCellValue('B'.$row, $plan !== null ? $plan : '');

                $colIndex = 3;
                foreach ($line['dayValues'] as $val) {
                    $c = Coordinate::stringFromColumnIndex($colIndex);
                    if ($val === null) {
                        $sheet->setCellValue($c.$row, '');
                    } else {
                        $sheet->setCellValue($c.$row, $val);
                    }
                    $colIndex++;
                }
                $sheet->setCellValue('J'.$row, $line['total']);

                $sheet->getRowDimension($row)->setRowHeight($normal);
                $row++;
            }
        }

        if ($row > $dataStart) {
            $gridStyle = [
                'borders' => [
                    'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'FFCCCCCC']],
                ],
            ];
            $lastDataRow = $row - 1;
            $sheet->getStyle('A'.$dataStart.':J'.$lastDataRow)->applyFromArray($gridStyle);
            $sheet->getStyle('B'.$dataStart.':J'.$lastDataRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        // User line under block
        $sheet->setCellValue('A'.$row, __('Member').': '.$this->user->name.' · '.$this->user->email);
        $sheet->mergeCells('A'.$row.':J'.$row);
        $sheet->getStyle('A'.$row)->getFont()->setSize(10)->setItalic(true);
        $sheet->getRowDimension($row)->setRowHeight(20);
        $row++;

        return [$row, $dataStart];
    }

    private function writeNoWeekBlock(Worksheet $sheet, int $row): int
    {
        if ($row === 1) {
            $row = 2;
        }
        $sheet->mergeCells('A'.$row.':J'.$row);
        $sheet->setCellValue('A'.$row, $this->company->name);
        $sheet->getStyle('A'.$row)->getFont()->setBold(true)->setSize(16);
        $row++;
        $sheet->mergeCells('A'.$row.':J'.$row);
        $sheet->setCellValue('A'.$row, __('No calendar weeks in the selected range.'));

        return $row + 1;
    }
}
