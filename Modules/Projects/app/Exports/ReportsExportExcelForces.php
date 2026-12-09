<?php

namespace Modules\Projects\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;

use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class ReportsExportExcelForces implements
    FromArray,
    WithStyles,
    WithColumnWidths,
    WithStrictNullComparison
{
    protected array $records;
    protected $project;

    protected array $titleRows = [];
    protected array $headerRows = [];
    protected array $forceRanges = [];
    protected array $mergeRanges = [];
    protected array $summaryRows = [];
    protected array $separatorRows = [];

    public function __construct(array $records, $project = null)
    {
        $this->records = $records;
        $this->project = $project;
    }

    public function array(): array
    {
        $rows = [];

        $this->titleRows = [];
        $this->headerRows = [];
        $this->forceRanges = [];
        $this->mergeRanges = [];
        $this->summaryRows = [];
        $this->separatorRows = [];

        foreach ($this->records as $item) {

            $summary = $item['summary'] ?? [];

            $forces = $item['forces'] ?? [];

            $hasDifferentialForces =
                $item['has_differential_forces'] ?? false;

            // =================================================
            // НАСЛОВ
            // =================================================

            $title = 'ТАБЕЛА НА СИЛИ ЗА СТОЛБ БР.: '
                . ($summary['br_stolb'] ?? '');

            if ($hasDifferentialForces) {
                $title .= ' (+Диференцијални сили)';
            }

            $this->titleRows[] = count($rows) + 1;

            $rows[] = [$title];

            // =================================================
            // ЗАГЛАВИЕ
            // =================================================

            $this->headerRows[] = count($rows) + 1;

            $rows[] = [
                'Сила [daN]',
                '',
                'Vx',
                'Vy',
                'Vz',
                'Zx',
                'Zy',
                'Zz',
                'Sx',
                'Sy',
            ];

            // =================================================
            // СИЛИ
            // =================================================

            $firstForceRow = count($rows) + 1;

            $previousGroupId = null;
            $groupStartRow = null;

            foreach ($forces as $force) {

                $data = $force['data'] ?? [];

                $currentRow = count($rows) + 1;

                $groupLabel = $force['group'] ?? '';

                // Групирање според group_id за диференцијални
                // и според називот за стандардни сили.

                $groupId = $hasDifferentialForces
                    ? ($force['group_id'] ?? $groupLabel)
                    : $groupLabel;

                if ($groupId !== $previousGroupId) {

                    if (
                        $groupStartRow !== null &&
                        $currentRow - 1 > $groupStartRow
                    ) {
                        $this->mergeRanges[] =
                            "A{$groupStartRow}:A" .
                            ($currentRow - 1);
                    }

                    $groupStartRow = $currentRow;
                    $previousGroupId = $groupId;

                } else {

                    $groupLabel = '';
                }

                $rows[] = [
                    $groupLabel,
                    $force['code'] ?? '',

                    $this->formatValue($data['vx'] ?? null),
                    $this->formatValue($data['vy'] ?? null),
                    $this->formatValue($data['vz'] ?? null),

                    $this->formatValue($data['zx'] ?? null),
                    $this->formatValue($data['zy'] ?? null),
                    $this->formatValue($data['zz'] ?? null),

                    $this->formatValue($data['sx'] ?? null),
                    $this->formatValue($data['sy'] ?? null),
                ];
            }

            $lastForceRow = count($rows);

            // Спојување на последната група.

            if (
                $groupStartRow !== null &&
                $lastForceRow > $groupStartRow
            ) {
                $this->mergeRanges[] =
                    "A{$groupStartRow}:A{$lastForceRow}";
            }

            if ($lastForceRow >= $firstForceRow) {

                $this->forceRanges[] = [
                    'first' => $firstForceRow,
                    'last' => $lastForceRow,
                ];
            }

            // =================================================
            // НАПРЕГАЊА
            // =================================================

            if ($hasDifferentialForces) {

                $this->summaryRows[] = count($rows) + 1;

                $rows[] = [
                    'Напрегање на спроводник: ' .
                    $this->formatTensionPair(
                        $summary['nap_pro_a'] ?? null,
                        $summary['nap_pro_b'] ?? null
                    ),

                    null,
                    null,
                    null,

                    'Напрегање на з. ј.: ' .
                    $this->formatTensionPair(
                        $summary['nap_zaj_a'] ?? null,
                        $summary['nap_zaj_b'] ?? null
                    ),

                    null,
                    null,
                    null,
                    null,
                    null,
                ];

                $row = count($rows);

                $this->mergeRanges[] = "A{$row}:D{$row}";
                $this->mergeRanges[] = "E{$row}:J{$row}";
            }

            // =================================================
            // ПОДАТОЦИ ЗА СТОЛБОТ
            // =================================================

            $this->summaryRows[] = count($rows) + 1;

            $rows[] = [
                'Тип на столб: ' .
                ($summary['tower_type'] ?? ''),

                null,
                null,

                'Изолациона верига: ' .
                ($summary['insulator'] ?? ''),

                null,
                null,
                null,

                'Агол: ' .
                $this->formatParameter(
                    $summary['agol_t'] ?? null,
                    3,
                    ' [°]'
                ),

                null,
                null,
            ];

            $row = count($rows);

            $this->mergeRanges[] = "A{$row}:C{$row}";
            $this->mergeRanges[] = "D{$row}:G{$row}";
            $this->mergeRanges[] = "H{$row}:J{$row}";

            // =================================================
            // РАСПОНИ
            // =================================================

            $this->summaryRows[] = count($rows) + 1;

            $rows[] = [
                'Грав. распон на спроводник: ' .
                $this->formatParameter(
                    $summary['grr_vpro'] ?? null,
                    2,
                    ' [m]'
                ),

                null,
                null,

                'Грав. распон на з. ј.: ' .
                $this->formatParameter(
                    $summary['grr_vzaj'] ?? null,
                    2,
                    ' [m]'
                ),

                null,
                null,
                null,

                'Среден распон: ' .
                $this->formatParameter(
                    $summary['sre_ras'] ?? null,
                    2,
                    ' [m]'
                ),

                null,
                null,
            ];

            $row = count($rows);

            $this->mergeRanges[] = "A{$row}:C{$row}";
            $this->mergeRanges[] = "D{$row}:G{$row}";
            $this->mergeRanges[] = "H{$row}:J{$row}";

            // =================================================
            // КЛИМАТСКИ УСЛОВИ
            // =================================================

            if ($hasDifferentialForces) {

                $this->summaryRows[] = count($rows) + 1;

                $rows[] = [
                    'Климатски услови - К.н.д.т.: ' .
                    $this->formatParameter(
                        $summary['kndt'] ?? null,
                        1
                    ),

                    null,
                    null,

                    'К.и.д.т.: ' .
                    $this->formatParameter(
                        $summary['kidt'] ?? null,
                        1
                    ),

                    null,
                    null,
                    null,

                    'Притисок на ветер: ' .
                    $this->formatParameter(
                        $summary['priv'] ?? null,
                        1,
                        ' [daN/m²]'
                    ),

                    null,
                    null,
                ];

                $row = count($rows);

                $this->mergeRanges[] = "A{$row}:C{$row}";
                $this->mergeRanges[] = "D{$row}:G{$row}";
                $this->mergeRanges[] = "H{$row}:J{$row}";
            }

            // =================================================
            // ПРАЗНИ РЕДОВИ
            // =================================================

            $this->separatorRows[] = count($rows) + 1;
            $rows[] = [' '];

            $this->separatorRows[] = count($rows) + 1;
            $rows[] = [' '];
        }

        return $rows;
    }

    // =========================================================
    // ФОРМАТИРАЊЕ НА СИЛИТЕ
    // =========================================================

    private function formatValue($value): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }

        return (float)$value;
    }

    // =========================================================
    // ФОРМАТИРАЊЕ НА ПАРАМЕТРИТЕ
    // =========================================================

    private function formatParameter(
        $value,
        int $decimals = 2,
        string $unit = ''
    ): string
    {
        if ($value === null || $value === '') {
            return '';
        }

        return number_format(
                (float)$value,
                $decimals,
                '.',
                ''
            ) . $unit;
    }

    // =========================================================
    // ФОРМАТИРАЊЕ НА НАПРЕГАЊАТА
    // =========================================================

    private function formatTensionPair(
        $valueA,
        $valueB
    ): string
    {
        if ($valueA === null || $valueB === null) {
            return '';
        }

        return number_format((float)$valueA, 2, '.', '')
            . ' / '
            . number_format((float)$valueB, 2, '.', '')
            . ' [daN/mm²]';
    }

    // =========================================================
    // ШИРИНА НА КОЛОНИТЕ
    // =========================================================

    public function columnWidths(): array
    {
        return [
            'A' => 22,
            'B' => 10,
            'C' => 15,
            'D' => 15,
            'E' => 15,
            'F' => 15,
            'G' => 15,
            'H' => 15,
            'I' => 15,
            'J' => 15,
        ];
    }

    // =========================================================
    // EXCEL STYLES
    // =========================================================

    public function styles(Worksheet $sheet): array
    {
        $lastRow = $sheet->getHighestRow();

        $sheet->setShowGridlines(false);

        $sheet->getStyle("A1:J{$lastRow}")
            ->getFont()
            ->setName('Calibri')
            ->setSize(11);

        $sheet->getStyle("A1:J{$lastRow}")
            ->getAlignment()
            ->setVertical(Alignment::VERTICAL_CENTER);

        // =====================================================
        // НАСЛОВИ
        // =====================================================

        foreach ($this->titleRows as $row) {

            $range = "A{$row}:J{$row}";

            $sheet->mergeCells($range);

            $sheet->getStyle($range)->applyFromArray([

                'font' => [
                    'bold' => true,
                    'size' => 13,
                    'color' => ['rgb' => 'FFFFFF'],
                ],

                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '3D75ED'],
                ],

                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_LEFT,
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'indent' => 1,
                ],
            ]);

            $sheet->getRowDimension($row)->setRowHeight(30);
        }

        // =====================================================
        // ЗАГЛАВИЈА
        // =====================================================

        foreach ($this->headerRows as $row) {

            $sheet->mergeCells("A{$row}:B{$row}");

            $sheet->getStyle("A{$row}:J{$row}")
                ->applyFromArray([

                    'font' => [
                        'bold' => true,
                        'color' => ['rgb' => 'FFFFFF'],
                    ],

                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => '4D96AD'],
                    ],

                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],

                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => 'FFFFFF'],
                        ],
                    ],
                ]);

            $sheet->getRowDimension($row)->setRowHeight(25);
        }

        // =====================================================
        // ТАБЕЛИ СО СИЛИ
        // =====================================================

        foreach ($this->forceRanges as $range) {

            $first = $range['first'];
            $last = $range['last'];

            $sheet->getStyle("A{$first}:J{$last}")
                ->applyFromArray([

                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],

                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => 'D5D9DE'],
                        ],
                    ],
                ]);

            // Сите сили со две децимали.

            $sheet->getStyle("C{$first}:J{$last}")
                ->getNumberFormat()
                ->setFormatCode('0.00');

            // Ознаки A, B, C, D1, D2, PP, NP...

            $sheet->getStyle("B{$first}:B{$last}")
                ->getFont()
                ->setBold(true);

            // Наизменични бои на редовите.

            for ($row = $first; $row <= $last; $row++) {

                $color = ($row - $first) % 2 === 0
                    ? 'F1F3F5'
                    : 'FFFFFF';

                $sheet->getStyle("A{$row}:J{$row}")
                    ->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()
                    ->setRGB($color);

                $sheet->getRowDimension($row)
                    ->setRowHeight(22);
            }
        }

        // =====================================================
        // СПОЈУВАЊЕ НА ЌЕЛИИ
        // =====================================================

        foreach ($this->mergeRanges as $range) {

            $sheet->mergeCells($range);

            // Вертикално споени групи на сили.

            if (preg_match('/^A\d+:A\d+$/', $range)) {

                $sheet->getStyle($range)
                    ->applyFromArray([

                        'font' => [
                            'bold' => true,
                        ],

                        'fill' => [
                            'fillType' => Fill::FILL_SOLID,
                            'startColor' => ['rgb' => 'E7EBEF'],
                        ],

                        'alignment' => [
                            'horizontal' => Alignment::HORIZONTAL_CENTER,
                            'vertical' => Alignment::VERTICAL_CENTER,
                            'wrapText' => true,
                        ],

                        'borders' => [
                            'outline' => [
                                'borderStyle' => Border::BORDER_THIN,
                                'color' => ['rgb' => 'D5D9DE'],
                            ],
                        ],
                    ]);
            }
        }

        // =====================================================
        // ПОДАТОЦИ ПОД ТАБЕЛАТА
        // =====================================================

        foreach ($this->summaryRows as $row) {

            $sheet->getStyle("A{$row}:J{$row}")
                ->applyFromArray([

                    'font' => [
                        'size' => 10,
                    ],

                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'F7F9FB'],
                    ],

                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_LEFT,
                        'vertical' => Alignment::VERTICAL_CENTER,
                        'wrapText' => true,
                        'indent' => 1,
                    ],

                    'borders' => [
                        'bottom' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => 'D5D9DE'],
                        ],
                    ],
                ]);

            $sheet->getRowDimension($row)
                ->setRowHeight(30);
        }

        // =====================================================
        // ПРОСТОР ПОМЕЃУ ТАБЕЛИТЕ
        // =====================================================

        foreach ($this->separatorRows as $row) {

            $sheet->getRowDimension($row)
                ->setRowHeight(12);
        }

        return [];
    }
}
