<?php

namespace App\Http\Controllers;

use App\Models\TgsxWorkflowEntry;
use App\Services\GoogleSheetsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class TgsxWorkflowController extends Controller
{
    private function canApprove(): bool
    {
        return in_array(Auth::user()->role, ['commander', 'admin'], true);
    }

    public function index()
    {
        $query = TgsxWorkflowEntry::with(['creator', 'reviewer'])->latest();

        // Chỉ huy xem được toàn bộ; người lập chỉ xem phiếu của mình.
        if (!$this->canApprove()) {
            $query->where('created_by', Auth::id());
        }

        $entries = $query->paginate(20);

        return view('tgsx-workflow.index', compact('entries'));
    }

    public function create()
    {
        return view('tgsx-workflow.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sheet' => ['required', 'in:c25,b1,b2'],
            'entry_date' => ['required', 'date'],
            'content' => ['required', 'string', 'max:255'],
            'unit' => ['required', 'in:Kg,Con,Lọ,Bịch,Cái,Ống,Gói,Cuộn'],
            'price' => ['required', 'numeric', 'min:0', 'max:999999999'],
            'qty_chi' => ['nullable', 'numeric', 'min:0'],
            'qty_nhap' => ['nullable', 'numeric', 'min:0'],
            'qty_khac' => ['nullable', 'numeric', 'min:0'],
            'carry_qty' => ['nullable', 'numeric', 'min:0'],
            'carry_amount' => ['nullable', 'numeric', 'min:0'],
        ]);

        $price = (float) $validated['price'] * 1000;
        $qtyChi = $validated['qty_chi'] ?? null;
        $qtyNhap = $validated['qty_nhap'] ?? null;
        $qtyKhac = $validated['qty_khac'] ?? null;

        $amountChi = $qtyChi !== null ? $price * (float) $qtyChi : 0;
        $amountNhap = $qtyNhap !== null ? $price * (float) $qtyNhap : 0;
        $amountKhac = $qtyKhac !== null ? $price * (float) $qtyKhac : 0;

        $entry = TgsxWorkflowEntry::create([
            'uuid' => (string) Str::uuid(),
            'sheet' => $validated['sheet'],
            'entry_date' => $validated['entry_date'],
            'content' => $validated['content'],
            'unit' => $validated['unit'],
            'price_thousand' => $validated['price'],
            'qty_chi' => $qtyChi,
            'qty_nhap' => $qtyNhap,
            'qty_khac' => $qtyKhac,
            'carry_qty' => $validated['carry_qty'] ?? null,
            'carry_amount_thousand' => $validated['carry_amount'] ?? null,
            'amount_chi' => $amountChi,
            'amount_nhap' => $amountNhap,
            'amount_khac' => $amountKhac,
            'profit' => $amountNhap + $amountKhac - $amountChi,
            'status' => 'pending',
            'sync_status' => 'not_synced',
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('tgsx.workflow.index')
            ->with('success', "Đã gửi phiếu #{$entry->id} đến chỉ huy xét duyệt. Phiếu chưa được ghi vào sổ Google Sheets.");
    }

    public function approvals()
    {
        abort_unless($this->canApprove(), 403, 'Bạn không có quyền xét duyệt phiếu.');

        $entries = TgsxWorkflowEntry::with('creator')
            ->where('status', 'pending')
            ->oldest()
            ->paginate(20);

        return view('tgsx-workflow.approvals', compact('entries'));
    }

    public function approve(int $id, GoogleSheetsService $googleSheets)
    {
        abort_unless($this->canApprove(), 403, 'Chỉ huy mới có quyền phê duyệt.');

        $entry = DB::transaction(function () use ($id) {
            $locked = TgsxWorkflowEntry::whereKey($id)->lockForUpdate()->firstOrFail();

            if ($locked->status !== 'pending') {
                throw ValidationException::withMessages([
                    'approval' => 'Phiếu này đã được xử lý, không thể duyệt lại.',
                ]);
            }

            $locked->update([
                'status' => 'approved',
                'sync_status' => 'not_synced',
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
                'rejection_reason' => null,
            ]);

            return $locked->fresh();
        });

        // Chỉ ghi Google Sheets sau khi đã được phê duyệt.
        try {
            $googleSheets->append("'{$entry->sheet}'!A:M", [
                $entry->entry_date->format('j/n'),
                $entry->content,
                $entry->unit,
                (float) $entry->price_thousand,
                $entry->qty_chi ?? '',
                (float) $entry->amount_chi,
                $entry->qty_nhap ?? '',
                (float) $entry->amount_nhap,
                $entry->qty_khac ?? '',
                (float) $entry->amount_khac,
                (float) $entry->profit,
                $entry->carry_qty ?? '',
                $entry->carry_amount_thousand !== null
                    ? (float) $entry->carry_amount_thousand * 1000
                    : '',
            ]);

            $entry->update(['sync_status' => 'synced', 'sync_error' => null]);

            return redirect()->route('tgsx.workflow.approvals')
                ->with('success', "Đã phê duyệt phiếu #{$entry->id} và ghi dữ liệu lên Google Sheets.");
        } catch (Throwable $e) {
            report($e);
            $entry->update([
                'sync_status' => 'failed',
                'sync_error' => mb_substr($e->getMessage(), 0, 2000),
            ]);

            return redirect()->route('tgsx.workflow.approvals')
                ->with('warning', "Phiếu #{$entry->id} đã được phê duyệt nhưng đồng bộ Google Sheets thất bại. Hãy kiểm tra sổ trước khi thao tác ghi lại để tránh trùng dữ liệu.");
        }
    }

    public function reject(Request $request, int $id)
    {
        abort_unless($this->canApprove(), 403, 'Chỉ huy mới có quyền từ chối phiếu.');

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'min:3', 'max:1000'],
        ]);

        $entry = DB::transaction(function () use ($id, $validated) {
            $locked = TgsxWorkflowEntry::whereKey($id)->lockForUpdate()->firstOrFail();

            if ($locked->status !== 'pending') {
                throw ValidationException::withMessages([
                    'approval' => 'Phiếu này đã được xử lý.',
                ]);
            }

            $locked->update([
                'status' => 'rejected',
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
                'rejection_reason' => $validated['rejection_reason'],
            ]);

            return $locked;
        });

        return redirect()->route('tgsx.workflow.approvals')
            ->with('success', "Đã từ chối phiếu #{$entry->id}.");
    }
}
