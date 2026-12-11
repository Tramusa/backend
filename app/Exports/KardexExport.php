<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class KardexExport implements
    FromArray,
    WithHeadings,
    WithStyles,
    WithColumnWidths,
    WithEvents
{
    protected $groups;
    protected $warehouse;
    protected $mergeRanges = [];
    protected $lastRow = 1;

    public function __construct(array $groups, string $warehouse)
    {
        $this->groups = $groups;
        $this->warehouse = $warehouse;
    }

    public function headings(): array
    {
        return [
            'Almacén',
            'Categoría',
            'Código',
            'Producto',
            'Unidad',
            'Existencia actual',
            'Entrada cantidad',
            'Entrada fecha',
            'Salida cantidad',
            'Salida fecha',
            'Tipo movimiento',
            'Folio',
            'Observaciones / Destino',
        ];
    }

    public function array(): array
    {
        $rows = [];
        $currentRow = 2;

        foreach ($this->groups as $groupIndex => $product) {

            $movements = $product['movements'] ?? [];

            if (empty($movements)) {
                $movements = [null];
            }

            $startRow = $currentRow;

            foreach ($movements as $movement) {

                $type = $movement['type'] ?? null;

                $entryQuantity = $type === 'entrada'
                    ? ($movement['quantity'] ?? 0)
                    : null;

                $exitQuantity = $type === 'salida'
                    ? ($movement['quantity'] ?? 0)
                    : null;

                $entryDate = $type === 'entrada'
                    ? ($movement['date'] ?? null)
                    : null;

                $exitDate = $type === 'salida'
                    ? ($movement['date'] ?? null)
                    : null;

                $rows[] = [
                    $this->warehouse,
                    $product['category'] ?? '',
                    $product['code'] ?? '',
                    $product['name'] ?? '',
                    $product['unit'] ?? '',
                    $product['existence'] ?? 0,
                    $entryQuantity,
                    $entryDate,
                    $exitQuantity,
                    $exitDate,
                    $type ? ucfirst($type) : '',
                    isset($movement['folio'])
                        ? '#' . $movement['folio']
                        : '',
                    $movement['observation'] ?? '',
                ];

                $currentRow++;
            }

            $endRow = $currentRow - 1;

            if ($endRow > $startRow) {
                $this->mergeRanges[] = [
                    'start' => $startRow,
                    'end' => $endRow,
                    'color' => $groupIndex % 2 === 0
                        ? 'FFFFFF'
                        : 'F1F5F9',
                ];
            } else {
                $this->mergeRanges[] = [
                    'start' => $startRow,
                    'end' => $endRow,
                    'color' => $groupIndex % 2 === 0
                        ? 'FFFFFF'
                        : 'F1F5F9',
                ];
            }
        }

        $this->lastRow = $currentRow - 1;

        return $rows;
    }

    public function columnWidths(): array
    {
        return [
            'A' => 24,
            'B' => 22,
            'C' => 14,
            'D' => 35,
            'E' => 14,
            'F' => 17,
            'G' => 18,
            'H' => 16,
            'I' => 18,
            'J' => 16,
            'K' => 18,
            'L' => 12,
            'M' => 55,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                    'size' => 11,
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '1F2937'],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'wrapText' => true,
                ],
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();

                $sheet->freezePane('A2');
                $sheet->setAutoFilter(
                    'A1:M' . max(1, $this->lastRow)
                );

                $sheet->getRowDimension(1)->setRowHeight(32);

                // Bordes y alineación general
                if ($this->lastRow >= 2) {

                    $sheet->getStyle(
                        'A2:M' . $this->lastRow
                    )->applyFromArray([
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => Border::BORDER_THIN,
                                'color' => ['rgb' => 'D1D5DB'],
                            ],
                        ],
                        'alignment' => [
                            'vertical' => Alignment::VERTICAL_CENTER,
                            'wrapText' => true,
                        ],
                    ]);
                }

                // Agrupación visual por producto
                foreach ($this->mergeRanges as $range) {

                    $start = $range['start'];
                    $end = $range['end'];

                    $sheet->getStyle(
                        "A{$start}:M{$end}"
                    )->applyFromArray([
                        'fill' => [
                            'fillType' => Fill::FILL_SOLID,
                            'startColor' => [
                                'rgb' => $range['color'],
                            ],
                        ],
                    ]);

                    // Combinar los datos del producto
                    foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $column) {

                        if ($end > $start) {
                            $sheet->mergeCells(
                                "{$column}{$start}:{$column}{$end}"
                            );
                        }

                        $sheet->getStyle(
                            "{$column}{$start}:{$column}{$end}"
                        )->applyFromArray([
                            'alignment' => [
                                'horizontal' => Alignment::HORIZONTAL_CENTER,
                                'vertical' => Alignment::VERTICAL_CENTER,
                                'wrapText' => true,
                            ],
                        ]);
                    }

                    // Existencia resaltada
                    $sheet->getStyle("F{$start}:F{$end}")
                        ->getFont()
                        ->setBold(true);
                }

                // Resaltar columnas de entradas y salidas
                if ($this->lastRow >= 2) {

                    $sheet->getStyle(
                        'G2:H' . $this->lastRow
                    )->getFont()->getColor()->setRGB('15803D');

                    $sheet->getStyle(
                        'I2:J' . $this->lastRow
                    )->getFont()->getColor()->setRGB('B91C1C');
                }
            },
        ];
    }
}
