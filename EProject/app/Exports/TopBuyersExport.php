<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Font;

class TopBuyersExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize
{
    protected $buyers;

    public function __construct($buyers)
    {
        $this->buyers = $buyers;
    }

    public function collection()
    {
        return $this->buyers->map(function ($buyer, $index) {
            return [
                'Rank' => $index + 1,
                'Buyer Name' => $buyer->name,
                'Email' => $buyer->email,
                'Total Orders' => $buyer->orders_count,
                'Total Spent' => $buyer->total_spent,
                'Average Order Value' => $buyer->avg_order_value,
                'Customer Since' => optional($buyer->created_at)->format('Y-m-d') ?? 'N/A'
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Rank',
            'Buyer Name',
            'Email',
            'Total Orders',
            'Total Spent',
            'Average Order Value',
            'Customer Since'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Bold headings with background color
        $sheet->getStyle('A1:G1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4F81BD'],
            ],
        ]);

        // Highlight top 10 rows (excluding header)
        $sheet->getStyle('A2:G11')->applyFromArray([
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'E6F2FF'],
            ],
        ]);

        // Format currency for total spent and average order value
        $sheet->getStyle('E2:F' . ($this->buyers->count() + 1))->getNumberFormat()
              ->setFormatCode('#,##0.00');

        // Format numbers for orders count
        $sheet->getStyle('D2:D' . ($this->buyers->count() + 1))->getNumberFormat()
              ->setFormatCode('#,##0');

        // Add borders to all cells
        $sheet->getStyle('A1:G' . ($this->buyers->count() + 1))->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ]);

        // Freeze the header row
        $sheet->freezePane('A2');

        // Set column widths for better readability
        $sheet->getColumnDimension('B')->setWidth(25);
        $sheet->getColumnDimension('C')->setWidth(30);
    }
}