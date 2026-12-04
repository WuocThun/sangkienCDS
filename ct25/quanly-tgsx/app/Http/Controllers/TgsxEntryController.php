<?php

namespace App\Http\Controllers;

use App\Models\TgsxEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class TgsxEntryController extends Controller
{
    // Danh sách số liệu
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = TgsxEntry::with(['unit', 'user']);

        // C25 và Admin xem được toàn bộ đơn vị
        if (!in_array($user->role, ['admin', 'c25'], true)) {
            $query->where('unit_id', $user->unit_id);
        }

        if ($request->filled('month')) {
            $query->whereMonth('entry_date', $request->month);
        }

        if ($request->filled('year')) {
            $query->whereYear('entry_date', $request->year);
        }

        $entries = $query
            ->orderByDesc('entry_date')
            ->paginate(20)
            ->withQueryString();

        return view('tgsx.index', compact('entries'));
    }

    // Lưu số liệu
    public function store(Request $request)
    {
        $user = Auth::user();

        abort_unless(
            in_array($user->role, ['unit', 'c25', 'admin'], true),
            403
        );

        $data = $request->validate([
            'entry_date' => ['required', 'date'],
            'content' => ['required', 'string', 'max:255'],
            'unit_name' => ['nullable', 'string', 'max:50'],
            'unit_price' => ['required', 'numeric', 'min:0'],
            'quantity' => ['required', 'numeric', 'min:0'],
            'processing_quantity' => ['nullable', 'numeric', 'min:0'],
            'processing_amount' => ['nullable', 'numeric', 'min:0'],
            'other_quantity' => ['nullable', 'numeric', 'min:0'],
            'other_amount' => ['nullable', 'numeric', 'min:0'],
            'note' => ['nullable', 'string'],
        ]);

        abort_if(!$user->unit_id, 403, 'Tài khoản chưa được phân công đơn vị.');

        // Tạm tính thành tiền theo đơn giá x số lượng.
        $quantity = (float) $data['quantity'];
        $unitPrice = (float) $data['unit_price'];

        $data['amount'] = round($quantity * $unitPrice, 2);

        $data['processing_quantity'] ??= 0;
        $data['processing_amount'] ??= 0;
        $data['other_quantity'] ??= 0;
        $data['other_amount'] ??= 0;

        $data['unit_id'] = $user->unit_id;
        $data['user_id'] = $user->id;

        TgsxEntry::create($data);

        return redirect()
            ->route('tgsx.index')
            ->with('success', 'Đã lưu số liệu TGSX thành công!');
    }
}