<?php
namespace App\Exports;

use App\Models\Faculty;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class FacultiesExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize, WithTitle
{
    private $rowNumber = 0;

    public function collection()
    {
        return Faculty::orderBy('faculty_code', 'asc')->get();
    }

    public function title(): string
    {
        return 'Data Fakultas';
    }

    public function headings(): array
    {
        return [
            'NO',
            'KODE FAKULTAS',
            'NAMA FAKULTAS',
            'DESKRIPSI',
        ];
    }

    public function map($faculty): array
    {
        $this->rowNumber++;
        return [
            $this->rowNumber,
            $faculty->faculty_code,
            $faculty->faculty_name,
            $faculty->faculty_description ?? '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $highestRow    = $sheet->getHighestRow();
        $highestColumn = $sheet->getHighestColumn();
        $fullRange     = 'A1:' . $highestColumn . $highestRow;

        $sheet->getStyle('A1:D1')->applyFromArray([
            'font'      => [
                'bold'  => true,
                'color' => ['argb' => 'FFFFFF'],
                'size'  => 11,
            ],
            'fill'      => [
                'fillType'   => Fill::FILL_SOLID,
                'startColor' => ['argb' => '884bdf
', ],
            ],
            'alignment' => [
                'vertical'   => Alignment::VERTICAL_CENTER,
                'horizontal' => Alignment::HORIZONTAL_CENTER,
            ],
        ]);

        $sheet->getRowDimension(1)->setRowHeight(30);
        $sheet->getStyle($fullRange)->applyFromArray([
            'borders'   => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color'       => ['argb' => 'D1D5DB'],
                ],
            ],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        $sheet->getStyle('A2:B' . $highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        return [];
    }
}