<?php

namespace App\Exports;

use App\Models\Feedback;
use App\Models\Employee;
use App\Models\Department;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Border;

class FeedbackReportExport implements FromCollection, WithHeadings, WithMapping, WithTitle, WithEvents, WithStyles
{
    protected $period;
    protected $startDate;
    protected $departments;
    protected $dateRange;
    protected $endDate;
    protected $departmentNames;

    public function __construct($period, $startDate = null, $departments = null)
    {
        $this->period = $period;
        $this->startDate = $startDate;
        $this->departments = $departments;
        $this->setDepartmentNames();
        $this->setDateRange();
    }

    private function setDepartmentNames()
    {
        if (!$this->departments || count($this->departments) === 0) {
            $this->departmentNames = 'All Departments';
            return;
        }

        $departments = Department::whereIn('id', $this->departments)->pluck('name');
        $this->departmentNames = $departments->count() > 0 ? $departments->implode(', ') : 'All Departments';
    }

    private function setDateRange()
    {
        if (!$this->startDate) {
            $firstFeedback = Feedback::orderBy('created_at', 'asc')->first();
            if ($firstFeedback) {
                $this->startDate = Carbon::parse($firstFeedback->created_at);
                $this->endDate = Carbon::now();
                $this->dateRange = $this->startDate->format('M d, Y') . ' - ' . $this->endDate->format('M d, Y');
            } else {
                $this->dateRange = 'No data available';
            }
            return;
        }

        switch ($this->period) {
            case 'week':
                $this->endDate = $this->startDate->copy()->addWeek();
                $this->dateRange = $this->startDate->format('M d, Y') . ' - ' . $this->endDate->format('M d, Y');
                break;
            
            case 'month':
                $this->endDate = $this->startDate->copy()->addMonth();
                $this->dateRange = $this->startDate->format('M d, Y') . ' - ' . $this->endDate->format('M d, Y');
                break;
            
            case 'year':
                $this->endDate = $this->startDate->copy()->addYear();
                $this->dateRange = $this->startDate->format('M d, Y') . ' - ' . $this->endDate->format('M d, Y');
                break;
        }
    }

    public function collection()
    {
        // Get employee codes based on selected departments
        $employeeQuery = Employee::query();
        
        if ($this->departments && count($this->departments) > 0) {
            $employeeQuery->whereIn('department_id', $this->departments);
        }
        
        $employeeCodes = $employeeQuery->pluck('employee_code');

        // If no employees found in selected departments, return empty collection
        if ($employeeCodes->count() === 0) {
            return collect([]);
        }

        $query = Feedback::with(['employee', 'employee.department'])
            ->selectRaw('employee_code, AVG(rate) as average_rate, COUNT(*) as feedback_count')
            ->whereIn('employee_code', $employeeCodes)
            ->groupBy('employee_code');

        if ($this->startDate && $this->period !== 'total') {
            $query->whereBetween('created_at', [
                $this->startDate,
                $this->endDate
            ]);
        }

        return $query->get();
    }

    public function headings(): array
    {
        $title = 'Feedback Performance Report - ' . strtoupper($this->period);
        if ($this->period === 'total') {
            $title = 'Feedback Performance Report - ALL TIME DATA';
        }

        $headings = [
            [$title],
            ['Date Range: ' . $this->dateRange],
            ['Departments: ' . $this->departmentNames],
            ['Generated on: ' . Carbon::now()->format('M d, Y h:i A')],
            [],
        ];

        // Check if we have data
        $data = $this->collection();
        
        if ($data->count() === 0) {
            $headings[] = ['No data available for the selected criteria.'];
            $headings[] = ['Please check:'];
            $headings[] = ['- Selected departments have employees'];
            $headings[] = ['- Feedback exists for the selected period'];
            $headings[] = ['- Employees in selected departments have received feedback'];
        } else {
            $headings[] = [
                'ID',
                'Employee Code',
                'Employee Full Name',
                'Department',
                'Average Rating',
                'Total Feedbacks'
            ];
        }

        return $headings;
    }

    public function map($row): array
    {
        static $id = 1;
        
        $employeeName = $row->employee ? 
            $row->employee->first_name . ' ' . 
            ($row->employee->middle_name ? $row->employee->middle_name . ' ' : '') . 
            $row->employee->last_name : 'N/A';

        $departmentName = $row->employee && $row->employee->department ? 
            $row->employee->department->name : 'N/A';

        return [
            $id++,
            $row->employee_code,
            $employeeName,
            $departmentName,
            round($row->average_rate, 2),
            $row->feedback_count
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
                $data = $this->collection();
                
                if ($data->count() === 0) {
                    // Style for no data message
                    $event->sheet->mergeCells('A1:F1');
                    $event->sheet->mergeCells('A2:F2');
                    $event->sheet->mergeCells('A3:F3');
                    $event->sheet->mergeCells('A4:F4');
                    $event->sheet->mergeCells('A6:F6');
                    $event->sheet->mergeCells('A7:F7');
                    $event->sheet->mergeCells('A8:F8');
                    $event->sheet->mergeCells('A9:F9');
                    
                    $event->sheet->getStyle('A6')->applyFromArray([
                        'font' => [
                            'bold' => true,
                            'size' => 14,
                            'color' => ['rgb' => 'E74C3C'],
                        ],
                        'alignment' => [
                            'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                        ],
                    ]);

                    // Center align all messages
                    for ($i = 1; $i <= 9; $i++) {
                        $event->sheet->getStyle('A' . $i)->getAlignment()->setHorizontal('center');
                    }

                    return;
                }

                // Merge cells for title and info rows
                $event->sheet->mergeCells('A1:F1');
                $event->sheet->mergeCells('A2:F2');
                $event->sheet->mergeCells('A3:F3');
                $event->sheet->mergeCells('A4:F4');
                
                // Style the title
                $event->sheet->getStyle('A1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 18,
                        'color' => ['rgb' => '2C3E50'],
                    ],
                    'alignment' => [
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'ECF0F1'],
                    ],
                ]);

                // Style the info rows
                $event->sheet->getStyle('A2')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 12,
                        'color' => ['rgb' => '34495E'],
                    ],
                    'alignment' => [
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    ],
                ]);

                $event->sheet->getStyle('A3')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 12,
                        'color' => ['rgb' => '34495E'],
                    ],
                    'alignment' => [
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    ],
                ]);

                $event->sheet->getStyle('A4')->applyFromArray([
                    'font' => [
                        'italic' => true,
                        'size' => 10,
                        'color' => ['rgb' => '7F8C8D'],
                    ],
                    'alignment' => [
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    ],
                ]);

                // Style the headers
                $event->sheet->getStyle('A6:F6')->applyFromArray([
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
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    ],
                ]);

                // Apply conditional formatting and styling to data rows
                $highestRow = $event->sheet->getHighestRow();
                
                for ($row = 7; $row <= $highestRow; $row++) {
                    $averageRateCell = 'E' . $row;
                    $averageRate = $event->sheet->getCell($averageRateCell)->getValue();
                    
                    if (is_numeric($averageRate)) {
                        if ($averageRate <= 2) {
                            // Red background for low ratings (<= 2)
                            $event->sheet->getStyle("A{$row}:F{$row}")->applyFromArray([
                                'fill' => [
                                    'fillType' => Fill::FILL_SOLID,
                                    'startColor' => ['rgb' => 'FFE6E6'],
                                ],
                                'font' => [
                                    'color' => ['rgb' => 'C0392B'],
                                ],
                            ]);
                        } elseif ($averageRate >= 4) {
                            // Green background for high ratings (>= 4)
                            $event->sheet->getStyle("A{$row}:F{$row}")->applyFromArray([
                                'fill' => [
                                    'fillType' => Fill::FILL_SOLID,
                                    'startColor' => ['rgb' => 'E6FFE6'],
                                ],
                                'font' => [
                                    'color' => ['rgb' => '27AE60'],
                                ],
                            ]);
                        }
                    }

                    // Add borders to all data cells
                    $event->sheet->getStyle("A{$row}:F{$row}")->applyFromArray([
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => Border::BORDER_THIN,
                                'color' => ['rgb' => 'BDC3C7'],
                            ],
                        ],
                    ]);

                    // Center align ID and numeric columns
                    $event->sheet->getStyle("A{$row}")->getAlignment()->setHorizontal('center');
                    $event->sheet->getStyle("E{$row}")->getAlignment()->setHorizontal('center');
                    $event->sheet->getStyle("F{$row}")->getAlignment()->setHorizontal('center');
                }

                // Auto-size columns with some padding
                foreach (range('A', 'F') as $column) {
                    $event->sheet->getColumnDimension($column)->setAutoSize(true);
                }

                // Set specific widths for better appearance
                $event->sheet->getColumnDimension('A')->setWidth(8);  // ID
                $event->sheet->getColumnDimension('B')->setWidth(15); // Employee Code
                $event->sheet->getColumnDimension('C')->setWidth(25); // Full Name
                $event->sheet->getColumnDimension('D')->setWidth(20); // Department
                $event->sheet->getColumnDimension('E')->setWidth(15); // Average Rating
                $event->sheet->getColumnDimension('F')->setWidth(15); // Total Feedbacks

                // Add some padding to cells
                $event->sheet->getStyle('A6:F' . $highestRow)->getAlignment()->setVertical('center');

                // Freeze the header row so it stays visible when scrolling
                $event->sheet->freezePane('A7');
            },
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Default style for all cells
            6 => [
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