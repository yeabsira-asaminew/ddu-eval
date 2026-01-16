<?php
// app/Exports/FeedbackExport.php

namespace App\Exports;

use App\Models\Feedback;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Chart\Chart;
use PhpOffice\PhpSpreadsheet\Chart\DataSeries;
use PhpOffice\PhpSpreadsheet\Chart\DataSeriesValues;
use PhpOffice\PhpSpreadsheet\Chart\Legend;
use PhpOffice\PhpSpreadsheet\Chart\PlotArea;
use PhpOffice\PhpSpreadsheet\Chart\Title;

class FeedbackExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithEvents, WithTitle
{
    protected $employeeCode;
    protected $reportType;
    protected $startDate;
    protected $endDate;
    protected $reportPeriod;
    protected $feedbacks;

    public function __construct($employeeCode, $reportType, $startDate = null, $endDate = null)
    {
        $this->employeeCode = $employeeCode;
        $this->reportType = $reportType;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->feedbacks = $this->getFilteredFeedbacks();
        $this->reportPeriod = $this->getReportPeriod();
    }

    public function collection()
    {
        return $this->feedbacks;
    }

    public function headings(): array
    {
        return [
            ['Employee Feedback Report'],
            [],
            ['Employee Code:', $this->employeeCode],
            ['Report Period:', $this->reportPeriod],
            ['Generated Date:', now()->format('Y-m-d H:i:s')],
            ['Total Feedbacks:', $this->feedbacks->count()],
            [],
            ['Number', 'ID', 'Reviewer', 'Phone', 'Feedback/Comment', 'Rate', 'Date']
        ];
    }

    public function map($feedback): array
    {
        return [
            $this->getRowNumber(),
            $feedback->id,
            $feedback->reviewer,
            $feedback->phone,
            $feedback->feedback,
            $feedback->rate,
            $feedback->created_at->format('Y-m-d H:i:s')
        ];
    }

    public function title(): string
    {
        return 'Feedback Report';
    }

    public function styles(Worksheet $sheet)
    {
        // Set column widths
        $sheet->getColumnDimension('A')->setWidth(8);
        $sheet->getColumnDimension('B')->setWidth(10);
        $sheet->getColumnDimension('C')->setWidth(20);
        $sheet->getColumnDimension('D')->setWidth(15);
        $sheet->getColumnDimension('E')->setWidth(40);
        $sheet->getColumnDimension('F')->setWidth(8);
        $sheet->getColumnDimension('G')->setWidth(18);

        // Merge title row
        $sheet->mergeCells('A1:G1');
        $sheet->mergeCells('A3:B3');
        $sheet->mergeCells('A4:B4');
        $sheet->mergeCells('A5:B5');
        $sheet->mergeCells('A6:B6');

        // Title style
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Header row style (row 8)
        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '2F75B5']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
        ];

        $sheet->getStyle('A8:G8')->applyFromArray($headerStyle);

        // Wrap text for feedback column
        $sheet->getStyle('E9:E' . (8 + $this->feedbacks->count()))
              ->getAlignment()
              ->setWrapText(true);

        return [
            1 => ['font' => ['bold' => true, 'size' => 16]],
            3 => ['font' => ['bold' => true]],
            4 => ['font' => ['bold' => true]],
            5 => ['font' => ['bold' => true]],
            6 => ['font' => ['bold' => true]],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $this->addStatistics($event);
                $this->addPieChart($event);
            },
        ];
    }

    private function getFilteredFeedbacks()
    {
        $query = Feedback::where('employee_code', $this->employeeCode);

        switch ($this->reportType) {
            case 'daily':
                if ($this->startDate) $query->whereDate('created_at', $this->startDate);
                break;

            case 'monthly':
                if ($this->startDate) {
                    $query->whereYear('created_at', date('Y', strtotime($this->startDate)))
                          ->whereMonth('created_at', date('m', strtotime($this->startDate)));
                }
                break;

            case 'yearly':
                if ($this->startDate) $query->whereYear('created_at', $this->startDate);
                break;

            case 'range':
                if ($this->startDate && $this->endDate) {
                    $query->whereBetween('created_at', [$this->startDate . ' 00:00:00', $this->endDate . ' 23:59:59']);
                }
                break;

            case 'all':
                // No date filter for all time
                break;
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    private function getReportPeriod()
    {
        switch ($this->reportType) {
            case 'daily':
                return "Daily Report for " . $this->startDate;
            case 'monthly':
                return "Monthly Report for " . ($this->startDate ? date('F Y', strtotime($this->startDate)) : '');
            case 'yearly':
                return "Yearly Report for " . $this->startDate;
            case 'range':
                return "Report from " . $this->startDate . " to " . $this->endDate;
            case 'all':
                return "All Time Report";
            default:
                return "Report";
        }
    }

    private function getRowNumber()
    {
        static $rowNumber = 1;
        return $rowNumber++;
    }

    private function addStatistics(AfterSheet $event)
    {
        $sheet = $event->sheet->getDelegate();
        $feedbacks = $this->feedbacks;
        $rates = $feedbacks->pluck('rate')->toArray();

        if (empty($rates)) return;

        $statsRow = $feedbacks->count() + 10;

        // Statistics header
        $sheet->setCellValue('A' . $statsRow, 'STATISTICS');
        $sheet->mergeCells('A' . $statsRow . ':G' . $statsRow);
        $sheet->getStyle('A' . $statsRow)->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A' . $statsRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Statistics data
        $statsData = [
            'Minimum Rate:' => min($rates),
            'Maximum Rate:' => max($rates),
            'Average Rate:' => round(array_sum($rates) / count($rates), 2),
            'Total Feedbacks:' => count($rates),
        ];

        $currentRow = $statsRow + 1;
        foreach ($statsData as $label => $value) {
            $sheet->setCellValue('A' . $currentRow, $label);
            $sheet->setCellValue('B' . $currentRow, $value);
            $currentRow++;
        }

        // Style statistics
        $statsStyle = [
            'font' => ['bold' => true],
            'borders' => ['bottom' => ['borderStyle' => Border::BORDER_THIN]]
        ];

        $sheet->getStyle('A' . $statsRow . ':B' . ($currentRow - 1))->applyFromArray($statsStyle);
    }

    private function addPieChart(AfterSheet $event)
    {
        $sheet = $event->sheet->getDelegate();
        $feedbacks = $this->feedbacks;

        if ($feedbacks->isEmpty()) return;

        $rates = $feedbacks->pluck('rate');

        // Categorize rates
        $poor = $rates->filter(fn($rate) => $rate <= 2)->count();
        $average = $rates->filter(fn($rate) => $rate > 2 && $rate < 4)->count();
        $good = $rates->filter(fn($rate) => $rate >= 4)->count();

        $chartDataRow = $feedbacks->count() + 17;

        // Set chart data
        $sheet->setCellValue('A' . $chartDataRow, 'Rating Category');
        $sheet->setCellValue('B' . $chartDataRow, 'Count');

        $sheet->setCellValue('A' . ($chartDataRow + 1), 'Poor (≤2)');
        $sheet->setCellValue('B' . ($chartDataRow + 1), $poor);

        $sheet->setCellValue('A' . ($chartDataRow + 2), 'Average (2-4)');
        $sheet->setCellValue('B' . ($chartDataRow + 2), $average);

        $sheet->setCellValue('A' . ($chartDataRow + 3), 'Good (≥4)');
        $sheet->setCellValue('B' . ($chartDataRow + 3), $good);

        // Create pie chart
        $dataSeriesLabels = [
            new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, 'Worksheet!$A$' . ($chartDataRow + 1) . ':$A$' . ($chartDataRow + 3), null, 3),
        ];

        $dataSeriesValues = [
            new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, 'Worksheet!$B$' . ($chartDataRow + 1) . ':$B$' . ($chartDataRow + 3), null, 3),
        ];

        $series = new DataSeries(
            DataSeries::TYPE_PIECHART,
            null,
            range(0, count($dataSeriesValues) - 1),
            $dataSeriesLabels,
            [],
            $dataSeriesValues
        );

        $plotArea = new PlotArea(null, [$series]);
        $legend = new Legend();
        $chart = new Chart(
            'Feedback Ratings Distribution',
            new Title('Feedback Ratings Distribution'),
            $legend,
            $plotArea,
            true,
            0,
            null,
            null
        );

        $chart->setTopLeftPosition('D' . ($chartDataRow - 5));
        $chart->setBottomRightPosition('L' . ($chartDataRow + 5));

        $sheet->addChart($chart);
    }
}
