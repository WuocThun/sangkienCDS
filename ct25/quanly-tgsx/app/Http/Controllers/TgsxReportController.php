<?php

namespace App\Http\Controllers;

use App\Services\GoogleSheetsService;
use Illuminate\View\View;

class TgsxReportController extends Controller
{
    public function index(GoogleSheetsService $googleSheets): View
    {
        $sheets = [
            'c25' => 'Đại đội 25',
            'b1'  => 'Trung đội 1',
            'b2'  => 'Trung đội 2',
        ];

        $unitStats = [];
        $monthlyStats = [];

        $sumColumn = function (array $rows, int $index): float {
            return array_sum(array_map(function ($row) use ($index) {
                $value = $row[$index] ?? 0;

                if (is_string($value)) {
                    $value = str_replace([',', '.'], '', trim($value));
                }

                return is_numeric($value) ? (float) $value : 0;
            }, $rows));
        };

        foreach ($sheets as $sheetName => $displayName) {
            $rows = $googleSheets->read("'{$sheetName}'!A1:M500");
            $records = array_slice($rows, 3);

            $records = array_values(array_filter($records, function ($row) {
                return is_array($row) &&
                    (
                        trim((string) ($row[0] ?? '')) !== '' ||
                        trim((string) ($row[1] ?? '')) !== ''
                    );
            }));

            $chi = $sumColumn($records, 5);
            $nhap = $sumColumn($records, 7);
            $khac = $sumColumn($records, 9);

            $unitStats[$sheetName] = [
                'name' => $displayName,
                'count' => count($records),
                'chi' => $chi,
                'nhap' => $nhap,
                'khac' => $khac,
                'lai' => $nhap + $khac - $chi,
            ];
        }

        // C25 là nguồn tổng hợp cấp Tiểu đoàn.
        // Chỉ sử dụng cách này nếu C25 đã chứa dữ liệu B1 và B2.
        $dashboard = $unitStats['c25'];

        foreach (range(1, 12) as $month) {
            $monthlyStats[$month] = [
                'month' => $month,
                'chi' => 0,
                'nhap' => 0,
                'khac' => 0,
                'lai' => 0,
                'count' => 0,
            ];
        }

        $c25Rows = $googleSheets->read("'c25'!A1:M500");
        $c25Records = array_slice($c25Rows, 3);

        foreach ($c25Records as $row) {
            if (!is_array($row)) {
                continue;
            }

            $date = trim((string) ($row[0] ?? ''));

            if (!preg_match('/^\d{1,2}[\/-](\d{1,2})/', $date, $matches)) {
                continue;
            }

            $month = (int) $matches[1];

            if ($month < 1 || $month > 12) {
                continue;
            }

            $chi = $sumColumn([$row], 5);
            $nhap = $sumColumn([$row], 7);
            $khac = $sumColumn([$row], 9);

            $monthlyStats[$month]['chi'] += $chi;
            $monthlyStats[$month]['nhap'] += $nhap;
            $monthlyStats[$month]['khac'] += $khac;
            $monthlyStats[$month]['lai'] += $nhap + $khac - $chi;
            $monthlyStats[$month]['count']++;
        }

        $quarterStats = [];

        foreach (range(1, 4) as $quarter) {
            $quarterStats[$quarter] = [
                'quarter' => $quarter,
                'chi' => 0,
                'nhap' => 0,
                'khac' => 0,
                'lai' => 0,
                'count' => 0,
            ];

            foreach (range(($quarter - 1) * 3 + 1, $quarter * 3) as $month) {
                foreach (['chi', 'nhap', 'khac', 'lai', 'count'] as $field) {
                    $quarterStats[$quarter][$field] +=
                        $monthlyStats[$month][$field];
                }
            }
        }

        return view('google-sheets.reports', compact(
            'dashboard',
            'unitStats',
            'monthlyStats',
            'quarterStats'
        ));
    }
}
