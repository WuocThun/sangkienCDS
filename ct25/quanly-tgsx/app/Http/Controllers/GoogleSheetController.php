<?php

namespace App\Http\Controllers;

use App\Services\GoogleSheetsService;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;

class GoogleSheetController extends Controller
{
    public function index(GoogleSheetsService $googleSheets): View
    {
        $sheets = [
            'c25' => 'Đại đội 25',
            'b1'  => 'Trung đội 1',
            'b2'  => 'Trung đội 2',
        ];

        $data = [];

        foreach ($sheets as $sheetName => $displayName) {
            $rows = $googleSheets->read("'{$sheetName}'!A1:M500");

            $data[$sheetName] = [
                'name' => $displayName,
                'rows' => $this->calculateRows($rows),
            ];
        }

        return view('google-sheets.index', compact('data'));
    }

    /**
     * Tự động tính cột K = H + J - F.
     *
     * A: Ngày tháng
     * B: Nội dung
     * C: ĐVT
     * D: Đơn giá
     * E: Chi số lượng
     * F: Chi thành tiền
     * G: Thu nhập trạm số lượng
     * H: Thu nhập trạm thành tiền
     * I: Thu sử dụng khác số lượng
     * J: Thu sử dụng khác thành tiền
     * K: Thu - chi (lãi)
     * L: Chuyển kỳ sau số lượng
     * M: Chuyển kỳ sau thành tiền
     */
    private function calculateRows(array $rows): array
    {
        foreach ($rows as &$row) {
            if (!is_array($row)) {
                continue;
            }

            // Bảo đảm mỗi dòng có đủ 13 cột A-M.
            $row = array_pad($row, 13, '');

            $chi  = $this->toNumber($row[5]); // F
            $nhap = $this->toNumber($row[7]); // H
            $khac = $this->toNumber($row[9]); // J

            // Bỏ qua dòng chưa có dữ liệu thành tiền.
            if ($chi === null && $nhap === null && $khac === null) {
                continue;
            }

            // K = H + J - F.
            $row[10] = ($nhap ?? 0) + ($khac ?? 0) - ($chi ?? 0);
        }

        unset($row);

        return $rows;
    }

    private function toNumber(mixed $value): ?float
    {
        if ($value === null || trim((string) $value) === '') {
            return null;
        }

        if (is_numeric($value)) {
            return (float) $value;
        }

        // Hỗ trợ số tiền dạng 32.000 hoặc 32,000.
        $value = preg_replace('/[^\d,\.\-]/u', '', (string) $value);

        if ($value === '' || $value === '-') {
            return null;
        }

        $value = str_replace([',', '.'], '', $value);

        return is_numeric($value) ? (float) $value : null;
    }

    public function test(GoogleSheetsService $googleSheets): JsonResponse
    {
        try {
            $data = $googleSheets->read("'c25'!A1:M5");

            return response()->json([
                'success' => true,
                'message' => 'Kết nối Google Sheets thành công!',
                'data' => $this->calculateRows($data),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Không thể kết nối Google Sheets.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }


public function store(
    \Illuminate\Http\Request $request,
    GoogleSheetsService $googleSheets
) {
    $validated = $request->validate([
        'sheet'     => 'required|in:c25,b1,b2',
        'date'      => 'required|date',
        'content'   => 'required|string|max:255',
        'unit'      => 'required|in:Kg,Con,Lọ,Bịch,Cái,Ống,Gói,Cuộn',
        'price'     => 'required|numeric|min:0',

        'qty_chi'  => 'nullable|numeric|min:0',
        'qty_nhap' => 'nullable|numeric|min:0',
        'qty_khac' => 'nullable|numeric|min:0',

        'carry_qty'    => 'nullable|numeric|min:0',
        'carry_amount' => 'nullable|numeric|min:0',
    ]);

    // Đơn giá nhập theo nghìn đồng.
    // Ví dụ: 1 = 1.000 đồng; 25 = 25.000 đồng.
    $donGia = (float) $validated['price'] * 1000;

    $soLuongChi = $validated['qty_chi'] ?? null;
    $soLuongNhap = $validated['qty_nhap'] ?? null;
    $soLuongKhac = $validated['qty_khac'] ?? null;

    // Tính thành tiền. Để trống nếu chưa nhập số lượng.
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

    $row = [
        \Illuminate\Support\Carbon::parse($validated['date'])->format('j/n'),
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

    try {
        $sheet = $validated['sheet'];

        $googleSheets->append("'{$sheet}'!A:M", $row);

        return redirect()
            ->to(url('/quan-ly-tgsx') . '?sheet=' . $sheet)
            ->with('success', 'Đã lưu phiếu hạch toán thành công.');
    } catch (\Throwable $e) {
        report($e);

        return back()
            ->withInput()
            ->withErrors([
                'google_sheets' =>
                    'Không thể lưu dữ liệu lên Google Sheets. Vui lòng kiểm tra kết nối.',
            ]);
    }
}

}
