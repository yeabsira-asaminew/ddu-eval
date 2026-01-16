<?php

namespace App\Exports;

use App\Models\Employee;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Color;
use Carbon\Carbon;

class EmployeeFeedbackExport implements FromCollection, WithHeadings, WithMapping, WithTitle, WithEvents, WithStyles
{
    protected $employee;
    protected $feedbacks;
    protected $periodText;
    protected $averageRating;
    protected $minRating;
    protected $maxRating;
    protected $totalFeedbacks;
    protected $rateCounts;

    public function __construct(Employee $employee, Collection $feedbacks, string $periodText)
    {
        $this->employee = $employee;
        $this->feedbacks = $feedbacks;
        $this->periodText = $periodText;
        $this->averageRating = $feedbacks->avg('rate') ?? 0;
        $this->minRating = $feedbacks->min('rate') ?? 0;
        $this->maxRating = $feedbacks->max('rate') ?? 0;
        $this->totalFeedbacks = $feedbacks->count();
        
        // Calculate rate counts for pie chart
        $this->rateCounts = [
            'low' => $feedbacks->where('rate', '<=', 2)->count(),
            'medium' => $feedbacks->whereBetween('rate', [3, 3.99])->count(),
            'high' => $feedbacks->where('rate', '>=', 4)->count()
        ];
    }

    public function collection()
    {
        return $this->feedbacks;
    }

    public function headings(): array
    {
        $employeeName = $this->employee->first_name . ' ' . 
                       ($this->employee->middle_name ? $this->employee->middle_name . ' ' : '') . 
                       $this->employee->last_name;

        return [
            ['Employee Feedback Report'],
            ['Employee: ' . $employeeName],
            ['Employee Code: ' . $this->employee->employee_code],
            ['Department: ' . ($this->employee->department->name ?? 'N/A')],
            ['Report Period: ' . $this->periodText],
            ['Generated on: ' . Carbon::now()->format('M d, Y h:i A')],
            [],
            ['Rating Statistics'],
            ['Total Feedbacks: ' . $this->totalFeedbacks],
            ['Average Rating: ' . round($this->averageRating, 2) . ' / 5.0'],
            ['Minimum Rating: ' . $this->minRating . ' / 5.0'],
            ['Maximum Rating: ' . $this->maxRating . ' / 5.0'],
            [],
            ['Rate Distribution (Pie Chart Data)'],
            ['Low Ratings (≤ 2): ' . $this->rateCounts['low']],
            ['Medium Ratings (3-3.99): ' . $this->rateCounts['medium']],
            ['High Ratings (≥ 4): ' . $this->rateCounts['high']],
            [],
            [
                'No.',
                'Feedback ID',
                'Reviewer',
                'Phone',
                'Feedback/Comment',
                'Rate',
                'Date'
            ]
        ];
    }

    public function map($feedback): array
    {
        static $counter = 1;
        
        return [
            $counter++,
            $feedback->id,
            $feedback->reviewer,
            $feedback->phone ?? 'N/A',
            $feedback->feedback,
            $feedback->rate,
            $feedback->created_at->format('M d, Y h:i A')
        ];
    }

    public function title(): string
    {
        return 'Feedback Report';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                // Merge header cells
                $this->mergeHeaderCells($event);
                
                // Style the main title and headers
                $this->styleHeaders($event);
                
                // Style data rows with conditional formatting
                $this->styleDataRows($event);
                
                // Auto-size columns and set specific widths
                $this->adjustColumnWidths($event);
                
                // Add pie chart description
                $this->addPieChartDescription($event);
                
                // Freeze the header row
                $event->sheet->freezePane('A19');
            },
        ];
    }

    private function mergeHeaderCells(AfterSheet $event)
    {
        // Merge main header cells
        for ($i = 1; $i <= 6; $i++) {
            $event->sheet->mergeCells('A' . $i . ':G' . $i);
        }
        
        // Merge statistics headers
        $event->sheet->mergeCells('A8:G8');
        for ($i = 9; $i <= 12; $i++) {
            $event->sheet->mergeCells('A' . $i . ':G' . $i);
        }
        
        // Merge pie chart headers
        $event->sheet->mergeCells('A14:G14');
        for ($i = 15; $i <= 17; $i++) {
            $event->sheet->mergeCells('A' . $i . ':G' . $i);
        }
    }

    private function styleHeaders(AfterSheet $event)
    {
        // Style main title
        $event->sheet->getStyle('A1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 16,
                'color' => ['rgb' => '2C3E50'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'ECF0F1'],
            ],
        ]);

        // Style info rows
        for ($i = 2; $i <= 6; $i++) {
            $event->sheet->getStyle('A' . $i)->applyFromArray([
                'font' => [
                    'size' => 11,
                    'color' => ['rgb' => '34495E'],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
            ]);
        }

        // Style statistics section
        $event->sheet->getStyle('A8')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 12,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '3498DB'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
            ],
        ]);

        // Style pie chart section
        $event->sheet->getStyle('A14')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 12,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '9B59B6'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
            ],
        ]);

        // Style pie chart data rows with colors
        $pieChartStyles = [
            15 => ['rgb' => 'E74C3C'], // Red for low ratings
            16 => ['rgb' => '3498DB'], // Blue for medium ratings
            17 => ['rgb' => '27AE60'], // Green for high ratings
        ];

        foreach ($pieChartStyles as $row => $color) {
            $event->sheet->getStyle('A' . $row)->applyFromArray([
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => $color],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
            ]);
        }

        // Style column headers
        $event->sheet->getStyle('A18:G18')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '2C3E50'],
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '34495E'],
                ],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
            ],
        ]);
    }

    private function styleDataRows(AfterSheet $event)
    {
        $highestRow = $event->sheet->getHighestRow();
        
        for ($row = 19; $row <= $highestRow; $row++) {
            $ratingCell = 'F' . $row;
            $rating = $event->sheet->getCell($ratingCell)->getValue();
            
            if (is_numeric($rating)) {
                if ($rating <= 2) {
                    // Red background for low ratings (<= 2)
                    $event->sheet->getStyle("A{$row}:G{$row}")->applyFromArray([
                        'fill' => [
                            'fillType' => Fill::FILL_SOLID,
                            'startColor' => ['rgb' => 'FFE6E6'],
                        ],
                        'font' => [
                            'color' => ['rgb' => 'C0392B'],
                        ],
                    ]);
                } elseif ($rating >= 4) {
                    // Green background for high ratings (>= 4)
                    $event->sheet->getStyle("A{$row}:G{$row}")->applyFromArray([
                        'fill' => [
                            'fillType' => Fill::FILL_SOLID,
                            'startColor' => ['rgb' => 'E6FFE6'],
                        ],
                        'font' => [
                            'color' => ['rgb' => '27AE60'],
                        ],
                    ]);
                } else {
                    // Blue background for medium ratings (2-4)
                    $event->sheet->getStyle("A{$row}:G{$row}")->applyFromArray([
                        'fill' => [
                            'fillType' => Fill::FILL_SOLID,
                            'startColor' => ['rgb' => 'E6F3FF'],
                        ],
                        'font' => [
                            'color' => ['rgb' => '2980B9'],
                        ],
                    ]);
                }
            }

            // Add borders to all data cells
            $event->sheet->getStyle("A{$row}:G{$row}")->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => 'BDC3C7'],
                    ],
                ],
            ]);
        }

        // Add padding and vertical alignment
        $event->sheet->getStyle('A18:G' . $highestRow)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
    }

    private function adjustColumnWidths(AfterSheet $event)
    {
        $event->sheet->getColumnDimension('A')->setWidth(8);   // No.
        $event->sheet->getColumnDimension('B')->setWidth(12);  // Feedback ID
        $event->sheet->getColumnDimension('C')->setWidth(20);  // Reviewer
        $event->sheet->getColumnDimension('D')->setWidth(15);  // Phone
        $event->sheet->getColumnDimension('E')->setWidth(40);  // Feedback/Comment
        $event->sheet->getColumnDimension('F')->setWidth(10);  // Rate
        $event->sheet->getColumnDimension('G')->setWidth(20);  // Date
    }

    private function addPieChartDescription(AfterSheet $event)
    {
        $highestRow = $event->sheet->getHighestRow();
        $chartStartRow = $highestRow + 2;
        
        // Add note about pie chart
        $event->sheet->setCellValue('A' . $chartStartRow, 'Note:');
        $event->sheet->mergeCells('A' . $chartStartRow . ':G' . $chartStartRow);
        $event->sheet->getStyle('A' . $chartStartRow)->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'E74C3C']]
        ]);
        
        $event->sheet->setCellValue('A' . ($chartStartRow + 1), 'The pie chart should be created manually based on the rate distribution above:');
        $event->sheet->mergeCells('A' . ($chartStartRow + 1) . ':G' . ($chartStartRow + 1));
        
        $event->sheet->setCellValue('A' . ($chartStartRow + 2), '- Red portion: Ratings ≤ 2 (Low)');
        $event->sheet->mergeCells('A' . ($chartStartRow + 2) . ':G' . ($chartStartRow + 2));
        $event->sheet->getStyle('A' . ($chartStartRow + 2))->applyFromArray([
            'font' => ['color' => ['rgb' => 'E74C3C']]
        ]);
        
        $event->sheet->setCellValue('A' . ($chartStartRow + 3), '- Blue portion: Ratings 3-3.99 (Medium)');
        $event->sheet->mergeCells('A' . ($chartStartRow + 3) . ':G' . ($chartStartRow + 3));
        $event->sheet->getStyle('A' . ($chartStartRow + 3))->applyFromArray([
            'font' => ['color' => ['rgb' => '3498DB']]
        ]);
        
        $event->sheet->setCellValue('A' . ($chartStartRow + 4), '- Green portion: Ratings ≥ 4 (High)');
        $event->sheet->mergeCells('A' . ($chartStartRow + 4) . ':G' . ($chartStartRow + 4));
        $event->sheet->getStyle('A' . ($chartStartRow + 4))->applyFromArray([
            'font' => ['color' => ['rgb' => '27AE60']]
        ]);
    }

    public function styles(Worksheet $sheet)
    {
        return [
            18 => [
                'font' => ['bold' => true],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '2C3E50'],
                ],
                'font' => [
                    'color' => ['rgb' => 'FFFFFF'],
                ],
            ],
        ];
    }
}