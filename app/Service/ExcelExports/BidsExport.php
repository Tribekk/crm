<?php

namespace App\Service\ExcelExports;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Class BidsExport
 *
 * @package App\Exports
 */
class BidsExport implements FromView, WithColumnFormatting, WithColumnWidths, WithStyles, ShouldAutoSize
{
    use Exportable;
    
    /** @var array|\Illuminate\Support\Collection */
    private array|Collection $data;
    
    /**
     * MyRequestsExport constructor.
     *
     * @param array|Collection $data
     */
    public function __construct(array|Collection $data)
    {
        $this->data = $data;
    }
    
    
    /**
     * @return \Illuminate\Contracts\View\View
     */
    public function view(): View
    {
        return view('exports.bid-list', ['bids' => $this->data]);
    }
    
    /**
     * Формат данных в колонках
     *
     * @return array
     */
    public function columnFormats(): array
    {
        return [
            'B' => NumberFormat::FORMAT_DATE_DDMMYYYY,
            'C' => NumberFormat::FORMAT_DATE_DDMMYYYY,
            'K' => NumberFormat::FORMAT_DATE_DDMMYYYY,
            'H' => '#,##0.00_-"₽"',
            'N' => '#,##0.00_-"₽"',
            'O' => '#,##0.00_-"₽"',
        ];
    }
    
    /**
     * Получить ширину колонок
     *
     * @return int[]
     */
    public function columnWidths(): array
    {
        return [
            'A' => 20,
            'B' => 20,
            'C' => 20,
            'D' => 40,
            'E' => 80,
            'I' => 20,
            'T' => 80,
        ];
    }
    
    /**
     * Стили для таблицы
     *
     * @param \PhpOffice\PhpSpreadsheet\Worksheet\Worksheet $sheet
     *
     * @return array[][]
     */
    public function styles(Worksheet $sheet): array
    {
        $sheet->getStyle('Q')->getAlignment()->setWrapText(true)->setHorizontal(Alignment::HORIZONTAL_LEFT);
        $sheet->getStyle('L')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('N')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('N')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('H')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('I')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('O')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        return [
            1 => ['font' => ['bold' => true, 'size' => 16]],
        ];
    }
}
