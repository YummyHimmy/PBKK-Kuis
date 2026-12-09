<?php

namespace App\Controllers;

use App\Services\ReportService;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ReportController extends BaseController
{
    private const TYPES = ['events', 'sales', 'payments', 'revenue', 'participants', 'attendance'];

    public function index(): string
    {
        $type = $this->request->getGet('type') ?: 'sales';
        if (!in_array($type, self::TYPES, true)) {
            $type = 'sales';
        }
        $report = (new ReportService())->build($type, $this->organizerScope());
        return view('admin/reports/index', [
            'report' => $report,
            'type'   => $type,
            'types'  => self::TYPES,
        ]);
    }

    public function export(string $type)
    {
        if (!in_array($type, self::TYPES, true)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $format = $this->request->getGet('format') ?: 'excel';
        $report = (new ReportService())->build($type, $this->organizerScope());

        if ($format === 'pdf') {
            return $this->exportPdf($type, $report);
        }
        return $this->exportExcel($type, $report);
    }

    /**
     * Organizers only see reports for their own events; admin sees all (null).
     */
    private function organizerScope(): ?int
    {
        return session()->get('role_name') === 'organizer' ? (int) session()->get('user_id') : null;
    }

    private function exportExcel(string $type, array $report)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Report');

        $col = 'A';
        foreach ($report['headers'] as $header) {
            $sheet->setCellValue($col . '1', $header);
            $col++;
        }
        $rowNum = 2;
        foreach ($report['rows'] as $row) {
            $col = 'A';
            foreach ($row as $cell) {
                $sheet->setCellValue($col . $rowNum, (string) $cell);
                $col++;
            }
            $rowNum++;
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'report-' . $type . '-' . date('Ymd') . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        $writer->save('php://output');
        exit;
    }

    private function exportPdf(string $type, array $report)
    {
        $html = view('admin/reports/pdf', ['report' => $report, 'type' => $type]);
        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        $dompdf->stream('report-' . $type . '-' . date('Ymd') . '.pdf', ['Attachment' => true]);
        exit;
    }
}