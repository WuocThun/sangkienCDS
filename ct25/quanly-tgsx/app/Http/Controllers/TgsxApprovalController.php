<?php

namespace App\Http\Controllers;

use App\Services\GoogleSheetsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Throwable;

class TgsxApprovalController extends Controller
{
    /**
     * Hiển thị danh sách phiếu chờ duyệt.
     */
    public function index(GoogleSheetsService $googleSheets): View
    {
        $rows = $googleSheets->readFresh("'cho_duyet'!A2:U1000");

        $pending = [];
        $approved = [];
        $rejected = [];

        foreach ($rows as $index => $row) {
            $row = array_pad($row, 21, '');

            $item = [
                'row_number' => $index + 2,
                'date' => $row[0],
                'content' => $row[1],
                'unit' => $row[2],
                'price' => $row[3],
                'qty_chi' => $row[4],
                'amount_chi' => $row[5],
                'qty_nhap' => $row[6],
                'amount_nhap' => $row[7],
                'qty_khac' => $row[8],
                'amount_khac' => $row[9],
                'profit' => $row[10],
                'carry_qty' => $row[11],
                'carry_amount' => $row[12],
                'uuid' => $row[13],
                'sender' => $row[14],
                'submitted_at' => $row[15],
                'status' => $row[16],
                'approver' => $row[17],
                'approved_at' => $row[18],
                'note' => $row[19],
                'target_sheet' => $row[20],
            ];

            if (empty($item['uuid'])) {
                continue;
            }

            switch ($item['status']) {
                case 'cho_duyet':
                    $pending[] = $item;
                    break;

                case 'da_duyet':
                    $approved[] = $item;
                    break;

                case 'tu_choi':
                    $rejected[] = $item;
                    break;
            }
        }

        return view('tgsx.approvals.index', [
            'pending' => $pending,
            'approved' => $approved,
            'rejected' => $rejected,
        ]);
    }

    /**
     * Phê duyệt và chuyển dữ liệu vào sổ chính thức.
     */
    public function approve(
        Request $request,
        int $rowNumber,
        GoogleSheetsService $googleSheets
    ): RedirectResponse {
        try {
            $googleSheets->readFresh("'cho_duyet'!A1:U1");

            $queueRows = $googleSheets->readFresh(
                "'cho_duyet'!A{$rowNumber}:U{$rowNumber}"
            );

            if (empty($queueRows[0])) {
                return back()->withErrors([
                    'approval' => 'Không tìm thấy phiếu cần phê duyệt.',
                ]);
            }

            $row = array_pad($queueRows[0], 21, '');

            $uuid = trim((string) $row[13]);
            $status = trim((string) $row[16]);
            $targetSheet = trim((string) $row[20]);

            if (!Str::isUuid($uuid)) {
                return back()->withErrors([
                    'approval' => 'Phiếu không có mã UUID hợp lệ.',
                ]);
            }

            if ($status !== 'cho_duyet') {
                return back()->withErrors([
                    'approval' => 'Phiếu này đã được xử lý trước đó.',
                ]);
            }

            if (!in_array($targetSheet, ['c25', 'b1', 'b2'], true)) {
                return back()->withErrors([
                    'approval' => 'Sổ đích của phiếu không hợp lệ.',
                ]);
            }

            Cache::lock('tgsx:approval:' . $uuid, 30)->block(
                10,
                function () use (
                    $googleSheets,
                    $rowNumber,
                    $row,
                    $uuid,
                    $targetSheet,
                    $request
                ) {
                    // Đọc lại trạng thái mới nhất để tránh duyệt trùng.
                    $latest = $googleSheets->readFresh(
                        "'cho_duyet'!A{$rowNumber}:U{$rowNumber}"
                    );

                    if (empty($latest[0])) {
                        throw new \RuntimeException(
                            'Không tìm thấy phiếu trong danh sách chờ duyệt.'
                        );
                    }

                    $latest = array_pad($latest[0], 21, '');

                    if (
                        trim((string) $latest[13]) !== $uuid ||
                        trim((string) $latest[16]) !== 'cho_duyet'
                    ) {
                        throw new \RuntimeException(
                            'Phiếu đã được xử lý hoặc dữ liệu đã thay đổi.'
                        );
                    }

                    // Kiểm tra UUID đã tồn tại trong sổ chính thức chưa.
                    $officialUuids = $googleSheets->readFresh(
                        "'{$targetSheet}'!N4:N1000"
                    );

                    $alreadyExists = false;

                    foreach ($officialUuids as $officialRow) {
                        if (
                            isset($officialRow[0]) &&
                            trim((string) $officialRow[0]) === $uuid
                        ) {
                            $alreadyExists = true;
                            break;
                        }
                    }

                    // Nếu chưa có thì ghi A:M và UUID vào cột N.
                    if (!$alreadyExists) {
                        $officialData = array_slice($latest, 0, 13);
                        $officialData[] = $uuid;

                        $googleSheets->append(
                            "'{$targetSheet}'!A:N",
                            $officialData
                        );
                    }

                    // Cập nhật trạng thái phiếu trong hàng chờ.
                    $googleSheets->write(
                        "'cho_duyet'!Q{$rowNumber}:T{$rowNumber}",
                        [[
                            'da_duyet',
                            $request->user()->name
                                ?? $request->user()->email,
                            now()->format('Y-m-d H:i:s'),
                            $alreadyExists
                                ? 'UUID đã tồn tại trong sổ chính thức; không ghi trùng.'
                                : 'Đã phê duyệt và ghi vào sổ chính thức.',
                        ]]
                    );
                }
            );

            return back()->with(
                'success',
                'Đã phê duyệt phiếu và cập nhật sổ TGSX.'
            );

        } catch (Throwable $e) {
            Log::error('TGSX approval error', [
                'row' => $rowNumber,
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors([
                'approval' => 'Không thể phê duyệt phiếu. Vui lòng tải lại trang và kiểm tra trạng thái trước khi thử lại.',
            ]);
        }
    }

    /**
     * Từ chối phiếu và lưu lý do.
     */
    public function reject(
        Request $request,
        int $rowNumber,
        GoogleSheetsService $googleSheets
    ): RedirectResponse {
        $validated = $request->validate([
            'note' => ['required', 'string', 'max:500'],
        ], [
            'note.required' => 'Vui lòng nhập lý do từ chối.',
            'note.max' => 'Lý do từ chối không được vượt quá 500 ký tự.',
        ]);

        try {
            $rows = $googleSheets->readFresh(
                "'cho_duyet'!A{$rowNumber}:U{$rowNumber}"
            );

            if (empty($rows[0])) {
                return back()->withErrors([
                    'approval' => 'Không tìm thấy phiếu cần từ chối.',
                ]);
            }

            $row = array_pad($rows[0], 21, '');

            if (
                empty($row[13]) ||
                trim((string) $row[16]) !== 'cho_duyet'
            ) {
                return back()->withErrors([
                    'approval' => 'Phiếu đã được xử lý hoặc không hợp lệ.',
                ]);
            }

            $googleSheets->write(
                "'cho_duyet'!Q{$rowNumber}:T{$rowNumber}",
                [[
                    'tu_choi',
                    $request->user()->name ?? $request->user()->email,
                    now()->format('Y-m-d H:i:s'),
                    $validated['note'],
                ]]
            );

            return back()->with(
                'success',
                'Đã từ chối phiếu và lưu lý do.'
            );

        } catch (Throwable $e) {
            Log::error('TGSX rejection error', [
                'row' => $rowNumber,
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors([
                'approval' => 'Không thể xử lý phiếu. Vui lòng thử lại.',
            ]);
        }
    }
}