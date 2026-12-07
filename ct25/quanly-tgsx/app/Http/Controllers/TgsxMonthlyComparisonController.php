<?php

namespace App\Http\Controllers;

use App\Services\GoogleSheetsService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TgsxMonthlyComparisonController extends Controller
{
    public function index(
        Request $request,
        GoogleSheetsService $googleSheets
    ): View {

        // 1. Danh sách đơn vị
        $sheets = [
            'c25' => 'Đại đội 25',
            'b1'  => 'Trung đội 1',
            'b2'  => 'Trung đội 2',
        ];

        // 2. Lấy đơn vị được chọn
        $unit = $request->query('sheet', 'c25');

        if (!isset($sheets[$unit])) {
            $unit = 'c25';
        }

        // 3. Lấy năm và hai tháng so sánh
        $selectedYear = (int) $request->query('year', date('Y'));

        $month1 = (int) $request->query('month1', 1);
        $month2 = (int) $request->query('month2', 2);

        if ($month1 < 1 || $month1 > 12) {
            $month1 = 1;
        }

        if ($month2 < 1 || $month2 > 12) {
            $month2 = 2;
        }

        // 4. Đọc dữ liệu Google Sheets
        $rows = $googleSheets->read(
            "'{$unit}'!A1:M500"
        );

        // Bỏ qua 3 dòng tiêu đề
        $records = array_slice($rows, 3);

        // 5. Hàm chuyển dữ liệu thành số
        $toNumber = function ($value): float {
            if ($value === null || trim((string) $value) === '') {
                return 0;
            }

            if (is_numeric($value)) {
                return (float) $value;
            }

            $value = str_replace(
                ['.', ','],
                '',
                trim((string) $value)
            );

            return is_numeric($value) ? (float) $value : 0;
        };

        // 6. Khởi tạo thống kê 12 tháng
        $monthlyStats = [];

        for ($m = 1; $m <= 12; $m++) {
            $monthlyStats[$m] = [
                'month' => $m,
                'count' => 0,
                'chi'   => 0,
                'nhap'  => 0,
                'khac'  => 0,
                'lai'   => 0,
            ];
        }

        // 7. Tính toán dữ liệu
        foreach ($records as $row) {

            if (!is_array($row)) {
                continue;
            }

            $date = trim((string) ($row[0] ?? ''));

            // Hỗ trợ ngày dạng dd/mm/yyyy hoặc dd/mm
            if (!preg_match(
                '/^(\d{1,2})[\/-](\d{1,2})(?:[\/-](\d{4}))?$/',
                $date,
                $matches
            )) {
                continue;
            }

            $day = (int) $matches[1];
            $month = (int) $matches[2];

            $year = isset($matches[3])
                ? (int) $matches[3]
                : null;

            if (
                $day < 1 || $day > 31 ||
                $month < 1 || $month > 12
            ) {
                continue;
            }

            // Chỉ lọc năm với ngày có ghi năm
            // Ngày dd/mm chưa có năm được xếp theo tháng
            if ($year !== null && $year !== $selectedYear) {
                continue;
            }

            // F: Chi thành tiền
            $chi = $toNumber($row[5] ?? 0);

            // H: Thu nhập trạm chế biến, bếp ăn
            $nhap = $toNumber($row[7] ?? 0);

            // J: Thu sử dụng khác
            $khac = $toNumber($row[9] ?? 0);

            // K: Thu - chi
            $lai = $nhap + $khac - $chi;

            $monthlyStats[$month]['count']++;
            $monthlyStats[$month]['chi'] += $chi;
            $monthlyStats[$month]['nhap'] += $nhap;
            $monthlyStats[$month]['khac'] += $khac;
            $monthlyStats[$month]['lai'] += $lai;
        }

        // 8. Lấy dữ liệu hai tháng cần so sánh
        $first = $monthlyStats[$month1];
        $second = $monthlyStats[$month2];

        // 9. Tính chênh lệch tháng thứ hai so với tháng thứ nhất
        $comparison = [
            'month1' => $first,
            'month2' => $second,
            'difference' => [
                'chi' => $second['chi'] - $first['chi'],
                'nhap' => $second['nhap'] - $first['nhap'],
                'khac' => $second['khac'] - $first['khac'],
                'lai' => $second['lai'] - $first['lai'],
            ],
        ];

        // 10. Danh sách năm
        $availableYears = range(
            (int) date('Y') - 2,
            (int) date('Y') + 1
        );

        // 11. Trả dữ liệu sang giao diện
        return view('google-sheets.monthly-comparison', compact(
            'sheets',
            'unit',
            'selectedYear',
            'month1',
            'month2',
            'monthlyStats',
            'first',
            'second',
            'comparison',
            'availableYears'
        ));
    }
}
