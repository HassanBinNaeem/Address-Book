<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Font;

class ProductsExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize
{
    protected $products;

    public function __construct($products)
    {
        $this->products = $products;
    }

    public function collection()
    {
        return $this->products->map(function ($product, $index) {
            return [
                'Rank' => $index + 1,
                'Product Name' => $product->product_name,
                'Quantity Sold' => $product->total_quantity,
                'Total Revenue' => $product->total_revenue,
                'Average Price' => $product->total_quantity > 0 ? 
                                   round($product->total_revenue / $product->total_quantity, 2) : 0
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Rank',
            'Product Name',
            'Quantity Sold',
            'Total Revenue',
            'Average Price'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Bold headings with background color
        $sheet->getStyle('A1:E1')->applyFromArray([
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
        $sheet->getStyle('A2:E11')->applyFromArray([
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'E6F2FF'],
            ],
        ]);

        // Format currency for revenue and average price
        $sheet->getStyle('D2:E' . ($this->products->count() + 1))->getNumberFormat()
              ->setFormatCode('#,##0.00');

        // Format quantity with thousands separator
        $sheet->getStyle('C2:C' . ($this->products->count() + 1))->getNumberFormat()
              ->setFormatCode('#,##0');

        // Add borders to all cells
        $sheet->getStyle('A1:E' . ($this->products->count() + 1))->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ]);

        // Freeze the header row
        $sheet->freezePane('A2');
    }
}