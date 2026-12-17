<?php

namespace App\Http\Controllers;

use App\Services\GoogleSheetsService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\View\View;

class GoogleSheetController extends Controller
{
    /**
     * Danh sách sổ hạch toán chính thức.
     */
    private array $sheets = [
        'c25' => 'Đại đội 25',
        'b1'  => 'Trung đội 1',
        'b2'  => 'Trung đội 2',
    ];

    /**
     * Trang tổng quan TGSX.
     * Chỉ đọc dữ liệu đã có trong sổ chính thức.
     */
    public function index(GoogleSheetsService $googleSheets): View
    {
        $data = [];
        $unitStats = [];

        foreach ($this->sheets as $sheetName => $displayName) {
            // Đọc dữ liệu chính thức A-M.
            // Nếu GoogleSheetsService đã được nâng cấp cache,
            // kết quả đọc sẽ được tái sử dụng trong thời gian cache.
            $rows = $googleSheets->read("'{$sheetName}'!A1:M500");

            $data[$sheetName] = [
                'name' => $displayName,
                'rows' => $rows,
            ];

            $records = $this->getRecords($rows);

            $totalChi = $this->sumColumn($records, 5);
            $totalNhap = $this->sumColumn($records, 7);
            $totalKhac = $this->sumColumn($records, 9);

            $unitStats[$sheetName] = [
                'name' => $displayName,
                'count' => count($records),
                'chi' => $totalChi,
                'nhap' => $totalNhap,
                'khac' => $totalKhac,
                'lai' => $totalNhap + $totalKhac - $totalChi,
            ];
        }

        /*
         * C25 là nguồn tổng hợp cấp Tiểu đoàn.
         * Không cộng C25 + B1 + B2 vì có thể trùng dữ liệu.
         */
        $dashboard = $unitStats['c25'] ?? [
            'chi' => 0,
            'nhap' => 0,
            'khac' => 0,
            'lai' => 0,
            'count' => 0,
        ];

        // Thống kê theo tháng từ sổ C25.
        $monthlyStats = [];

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

        $c25Rows = $this->getRecords(
            $data['c25']['rows'] ?? []
        );

        foreach ($c25Rows as $row) {
            $date = trim((string) ($row[0] ?? ''));

            // Hỗ trợ ngày dạng 5/12 hoặc 05-12.
            if (!preg_match('/^\d{1,2}[\/-](\d{1,2})/', $date, $matches)) {
                continue;
            }

            $month = (int) $matches[1];

            if ($month < 1 || $month > 12) {
                continue;
            }

            $chi = $this->toNumber($row[5] ?? 0);
            $nhap = $this->toNumber($row[7] ?? 0);
            $khac = $this->toNumber($row[9] ?? 0);

            $chi = $chi ?? 0;
            $nhap = $nhap ?? 0;
            $khac = $khac ?? 0;

            $monthlyStats[$month]['chi'] += $chi;
            $monthlyStats[$month]['nhap'] += $nhap;
            $monthlyStats[$month]['khac'] += $khac;
            $monthlyStats[$month]['lai'] += $nhap + $khac - $chi;
            $monthlyStats[$month]['count']++;
        }

        // Tổng hợp theo quý.
        $quarterStats = [];

        foreach ([1, 2, 3, 4] as $quarter) {
            $quarterStats[$quarter] = [
                'quarter' => $quarter,
                'chi' => 0,
                'nhap' => 0,
                'khac' => 0,
                'lai' => 0,
                'count' => 0,
            ];

            $months = range(
                ($quarter - 1) * 3 + 1,
                $quarter * 3
            );

            foreach ($months as $month) {
                foreach (['chi', 'nhap', 'khac', 'lai', 'count'] as $field) {
                    $quarterStats[$quarter][$field] +=
                        $monthlyStats[$month][$field];
                }
            }
        }

        return view('google-sheets.index', compact(
            'data',
            'dashboard',
            'unitStats',
            'monthlyStats',
            'quarterStats'
        ));
    }

    /**
     * Lọc các dòng dữ liệu thực tế, bỏ 3 dòng tiêu đề.
     */
    private function getRecords(array $rows): array
    {
        return array_values(array_filter(
            array_slice($rows, 3),
            function ($row) {
                return is_array($row)
                    && (
                        trim((string) ($row[0] ?? '')) !== ''
                        || trim((string) ($row[1] ?? '')) !== ''
                    );
            }
        ));
    }

    /**
     * Cộng một cột dữ liệu.
     */
    private function sumColumn(array $rows, int $index): float
    {
        $total = 0;

        foreach ($rows as $row) {
            $total += $this->toNumber($row[$index] ?? 0) ?? 0;
        }

        return $total;
    }

    /**
     * Chuyển dữ liệu tiền về dạng số.
     */
    private function toNumber(mixed $value): ?float
    {
        if ($value === null || trim((string) $value) === '') {
            return null;
        }

        if (is_numeric($value)) {
            return (float) $value;
        }

        // Hỗ trợ dạng 32.000 hoặc 32,000.
        $value = preg_replace('/[^\d,.\-]/u', '', (string) $value);

        if ($value === '' || $value === '-') {
            return null;
        }

        $value = str_replace([',', '.'], '', $value);

        return is_numeric($value) ? (float) $value : null;
    }

    /**
     * Kiểm tra kết nối Google Sheets.
     */
    public function test(GoogleSheetsService $googleSheets): JsonResponse
    {
        try {
            $data = $googleSheets->readFresh("'c25'!A1:M5");

            return response()->json([
                'success' => true,
                'message' => 'Kết nối Google Sheets thành công!',
                'data' => $data,
            ]);
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Không thể kết nối Google Sheets.',
            ], 500);
        }
    }

    /**
     * Gửi phiếu hạch toán vào trang tính chờ duyệt.
     * Không ghi trực tiếp vào c25, b1 hoặc b2.
     */
    public function store(
        Request $request,
        GoogleSheetsService $googleSheets
    ) {
        $validated = $request->validate([
            'sheet' => 'required|in:c25,b1,b2',
            'date' => 'required|date',
            'content' => 'required|string|max:255',
            'unit' => 'required|in:Kg,Con,Lọ,Bịch,Cái,Ống,Gói,Cuộn',
            'price' => 'required|numeric|min:0',

            'qty_chi' => 'nullable|numeric|min:0',
            'qty_nhap' => 'nullable|numeric|min:0',
            'qty_khac' => 'nullable|numeric|min:0',

            'carry_qty' => 'nullable|numeric|min:0',
            'carry_amount' => 'nullable|numeric|min:0',
        ]);

        // Đơn giá nhập theo nghìn đồng.
        // Ví dụ 25 = 25.000 đồng.
        $donGia = (float) $validated['price'] * 1000;

        $soLuongChi = $validated['qty_chi'] ?? null;
        $soLuongNhap = $validated['qty_nhap'] ?? null;
        $soLuongKhac = $validated['qty_khac'] ?? null;

        $thanhTienChi = $soLuongChi !== null
            ? $donGia * (float) $soLuongChi
            : '';

        $thanhTienNhap = $soLuongNhap !== null
            ? $donGia * (float) $soLuongNhap
            : '';

        $thanhTienKhac = $soLuongKhac !== null
            ? $donGia * (float) $soLuongKhac
            : '';

        // K = H + J - F.
        $lai = (
            ($thanhTienNhap === '' ? 0 : $thanhTienNhap)
            + ($thanhTienKhac === '' ? 0 : $thanhTienKhac)
            - ($thanhTienChi === '' ? 0 : $thanhTienChi)
        );

        // A-M: dữ liệu hạch toán.
        $accountingRow = [
Carbon::parse($validated['date'])->format('Y-m-d'),
            $validated['content'],
            $validated['unit'],
            $donGia,
            $soLuongChi ?? '',
            $thanhTienChi,
            $soLuongNhap ?? '',
            $thanhTienNhap,
            $soLuongKhac ?? '',
            $thanhTienKhac,
            $lai,
            $validated['carry_qty'] ?? '',
            isset($validated['carry_amount'])
                ? (float) $validated['carry_amount'] * 1000
                : '',
        ];

        // N-T: thông tin quản lý phiếu.
        $uuid = (string) Str::uuid();
        $user = $request->user();

        $metadata = [
            $uuid,                                  // N: UUID
            $user->name ?? $user->email,            // O: Người gửi
            now()->format('Y-m-d H:i:s'),           // P: Thời gian gửi
            'cho_duyet',                            // Q: Trạng thái
            '',                                     // R: Người duyệt
            '',                                     // S: Thời gian duyệt
            '',                                     // T: Ghi chú
                $validated['sheet'],

        ];

        try {
            // Ghi duy nhất vào trang tính chờ duyệt.
            $googleSheets->append(
                "'cho_duyet'!A:U",
                array_merge($accountingRow, $metadata)
            );

            return redirect()
                ->to(url('/quan-ly-tgsx') . '?sheet=' . $validated['sheet'])
                ->with(
                    'success',
                    'Phiếu đã được gửi đến danh sách chờ duyệt. Mã phiếu: ' . $uuid
                );

        } catch (\Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->withErrors([
                    'google_sheets' =>
                        'Không thể gửi phiếu lên Google Sheets. Vui lòng thử lại hoặc liên hệ quản trị viên.',
                ]);
        }
    }
}
