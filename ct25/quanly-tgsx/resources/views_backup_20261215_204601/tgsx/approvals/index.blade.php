@extends('layouts.tgsx')
@section('title', 'Duyệt đề nghị')

@section('content')
<style>
    .approval-page {
        font-family: "Segoe UI", Arial, sans-serif;
        color: #26352d;
    }

    .approval-page .page-header {
        background: linear-gradient(120deg, #153e2c, #24583d);
        color: #fff;
        border-radius: 12px;
        padding: 24px 28px;
        margin-bottom: 22px;
        border-left: 5px solid #c5a34a;
    }

    .approval-page .page-header h1 {
        font-size: 23px;
        font-weight: 700;
        margin: 0;
        letter-spacing: .3px;
    }

    .approval-page .page-header p {
        color: #dce8df;
        font-size: 13px;
        margin-top: 7px;
    }

    .approval-page .section-title {
        color: #214b34;
        font-size: 16px;
        font-weight: 700;
    }

    .approval-page .stat-card {
        background: #fff;
        border: 1px solid #e1e8e2;
        border-radius: 12px;
        padding: 19px;
        box-shadow: 0 2px 7px rgba(25, 55, 35, .04);
    }

    .approval-page .stat-label {
        color: #718078;
        font-size: 12px;
        font-weight: 600;
    }

    .approval-page .stat-number {
        font-size: 27px;
        font-weight: 750;
        margin-top: 8px;
    }

    .approval-page .panel {
        background: #fff;
        border: 1px solid #dfe7e1;
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 22px;
        box-shadow: 0 2px 8px rgba(20, 50, 30, .035);
    }

    .approval-page .panel-heading {
        padding: 17px 20px;
        border-bottom: 1px solid #e5ebe6;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    .approval-page .panel-heading h2 {
        color: #214b34;
        font-size: 15px;
        font-weight: 700;
        margin: 0;
    }

    .approval-page .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .approval-page table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .approval-page thead {
        background: #214b34;
        color: #fff;
    }

    .approval-page th {
        padding: 13px 14px;
        text-align: left;
        white-space: nowrap;
        font-size: 12px;
        font-weight: 650;
    }

    .approval-page td {
        padding: 14px;
        border-bottom: 1px solid #edf0ed;
        font-size: 13px;
        vertical-align: middle;
    }

    .approval-page tbody tr:hover {
        background: #f7faf7;
    }

    .approval-page tbody tr:last-child td {
        border-bottom: none;
    }

    .approval-page .badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 5px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .approval-page .badge-pending {
        background: #fff4d9;
        color: #916b19;
    }

    .approval-page .badge-approved {
        background: #e6f2e9;
        color: #24643c;
    }

    .approval-page .badge-rejected {
        background: #f9e8e8;
        color: #a53e3e;
    }

    .approval-page .btn {
        border: 0;
        border-radius: 6px;
        padding: 8px 13px;
        font-size: 12px;
        font-weight: 650;
        cursor: pointer;
        transition: .15s;
    }

    .approval-page .btn-approve {
        color: #fff;
        background: #24613d;
    }

    .approval-page .btn-approve:hover {
        background: #17472d;
    }

    .approval-page .btn-reject {
        color: #a43d3d;
        background: #f9eaea;
        border: 1px solid #efd5d5;
    }

    .approval-page .btn-reject:hover {
        background: #f2dada;
    }

    .approval-page .history-row {
        padding: 15px 20px;
        border-bottom: 1px solid #edf0ed;
    }

    .approval-page .history-row:last-child {
        border-bottom: 0;
    }

    .approval-page .history-row:hover {
        background: #f8faf8;
    }

    .approval-page .empty-state {
        padding: 35px 20px;
        text-align: center;
        color: #829087;
        font-size: 13px;
    }

    .approval-page .reject-form {
        padding: 15px;
        background: #fffafa;
        border: 1px solid #f0dddd;
        border-radius: 8px;
        margin-top: 12px;
    }

    .approval-page .reject-form textarea {
        width: 100%;
        border: 1px solid #d9e0da;
        border-radius: 6px;
        padding: 10px;
        font-size: 13px;
    }

    .approval-page .reject-form textarea:focus {
        outline: none;
        border-color: #477b58;
        box-shadow: 0 0 0 2px rgba(71,123,88,.1);
    }

    .approval-page .alert {
        border-radius: 8px;
        padding: 13px 16px;
        margin-bottom: 18px;
        font-size: 13px;
    }

    .approval-page .alert-success {
        background: #eaf4ec;
        border: 1px solid #cfe3d3;
        color: #24643c;
    }

    .approval-page .alert-error {
        background: #fbeeee;
        border: 1px solid #efd1d1;
        color: #a43d3d;
    }

    @media(max-width: 768px) {
        .approval-page .page-header {
            padding: 19px;
        }

        .approval-page .page-header h1 {
            font-size: 19px;
        }

        .approval-page .stat-number {
            font-size: 23px;
        }

        .approval-page .panel-heading {
            padding: 14px;
        }
    }
</style>

<div class="approval-page">

    {{-- TIÊU ĐỀ TRANG --}}
    <div class="page-header">
        <h1>PHÊ DUYỆT HẠCH TOÁN TĂNG GIA SẢN XUẤT</h1>
        <p>
            Quản lý, kiểm tra và xác nhận các phiếu hạch toán trước khi
            cập nhật vào sổ theo dõi chính thức.
        </p>
    </div>

    {{-- THÔNG BÁO --}}
    @if(session('success'))
        <div class="alert alert-success">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            @foreach($errors->all() as $error)
                <div>• {{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- THỐNG KÊ --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">

        <div class="stat-card">
            <div class="stat-label">TỔNG PHIẾU CHỜ DUYỆT</div>
            <div class="stat-number text-amber-600">
                {{ count($pending) }}
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-label">TỔNG PHIẾU ĐÃ PHÊ DUYỆT</div>
            <div class="stat-number text-green-700">
                {{ count($approved) }}
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-label">TỔNG PHIẾU ĐÃ TỪ CHỐI</div>
            <div class="stat-number text-red-600">
                {{ count($rejected) }}
            </div>
        </div>

    </div>

    {{-- DANH SÁCH CHỜ DUYỆT --}}
    <div class="panel">

        <div class="panel-heading">
            <div>
                <h2>DANH SÁCH PHIẾU CHỜ PHÊ DUYỆT</h2>
                <p class="text-xs text-gray-500 mt-1">
                    Kiểm tra thông tin trước khi ghi nhận vào sổ chính thức.
                </p>
            </div>

            <span class="badge badge-pending">
                {{ count($pending) }} PHIẾU
            </span>
        </div>

        @if(count($pending))

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>NGÀY</th>
                            <th>NỘI DUNG HẠCH TOÁN</th>
                            <th>ĐƠN VỊ</th>
                            <th>ĐƠN GIÁ</th>
                            <th>SỐ TIỀN CHI</th>
                            <th>THU NHẬP</th>
                            <th>LỢI NHUẬN</th>
                            <th>SỔ ĐÍCH</th>
                            <th>NGƯỜI GỬI</th>
                            <th>TRẠNG THÁI</th>
                            <th>THAO TÁC</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($pending as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td class="whitespace-nowrap">
                                    {{ $item['date'] }}
                                </td>

                                <td class="font-semibold text-gray-800">
                                    {{ $item['content'] }}
                                </td>

                                <td>{{ $item['unit'] }}</td>

                                <td class="whitespace-nowrap">
                                    {{ number_format((float)$item['price']) }}
                                </td>

                                <td class="whitespace-nowrap text-red-600 font-semibold">
                                    {{ number_format((float)$item['amount_chi']) }}
                                </td>

                                <td class="whitespace-nowrap">
                                    {{ number_format(
                                        (float)$item['amount_nhap']
                                        + (float)$item['amount_khac']
                                    ) }}
                                </td>

                                <td class="whitespace-nowrap font-semibold text-green-700">
                                    {{ number_format((float)$item['profit']) }}
                                </td>

                                <td>
                                    <span class="font-bold text-green-800">
                                        {{ strtoupper($item['target_sheet']) }}
                                    </span>
                                </td>

                                <td>{{ $item['sender'] }}</td>

                                <td>
                                    <span class="badge badge-pending">
                                        Chờ duyệt
                                    </span>
                                </td>

                                <td>
                                    <div class="flex flex-wrap gap-2">

                                        <form method="POST"
                                              action="{{ route('tgsx.approvals.approve', $item['row_number']) }}"
                                              onsubmit="return confirm('Bạn xác nhận phê duyệt phiếu này?');">
                                            @csrf

                                            <button class="btn btn-approve" type="submit">
                                                Duyệt
                                            </button>
                                        </form>

                                        <button type="button"
                                                class="btn btn-reject"
                                                onclick="document.getElementById('reject-{{ $item['row_number'] }}').classList.toggle('hidden')">
                                            Từ chối
                                        </button>

                                    </div>

                                    <div id="reject-{{ $item['row_number'] }}"
                                         class="reject-form hidden">

                                        <form method="POST"
                                              action="{{ route('tgsx.approvals.reject', $item['row_number']) }}">
                                            @csrf

                                            <textarea name="note"
                                                      rows="2"
                                                      required
                                                      maxlength="500"
                                                      placeholder="Nhập lý do từ chối..."></textarea>

                                            <div class="flex gap-2 mt-2">
                                                <button class="btn btn-reject" type="submit">
                                                    Xác nhận
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        @else
            <div class="empty-state">
                <div class="text-2xl mb-2">✓</div>
                <div class="font-semibold text-gray-600">
                    Hiện không có phiếu chờ phê duyệt.
                </div>
                <p class="mt-1">
                    Các phiếu hạch toán mới gửi sẽ được hiển thị tại đây.
                </p>
            </div>
        @endif
    </div>

    {{-- LỊCH SỬ --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

        {{-- ĐÃ DUYỆT --}}
        <div class="panel">
            <div class="panel-heading">
                <h2>LỊCH SỬ PHIẾU ĐÃ PHÊ DUYỆT</h2>
                <span class="badge badge-approved">
                    {{ count($approved) }} PHIẾU
                </span>
            </div>

            @forelse($approved as $item)
                <div class="history-row">
                    <div class="flex justify-between gap-3">
                        <div class="font-semibold text-sm text-gray-800">
                            {{ $item['content'] }}
                        </div>
                        <span class="badge badge-approved">Đã duyệt</span>
                    </div>

                    <div class="text-xs text-gray-500 mt-2">
                        Ngày: {{ $item['date'] }}
                        | Sổ: {{ strtoupper($item['target_sheet']) }}
                    </div>

                    <div class="text-xs text-gray-500 mt-1">
                        Người duyệt: {{ $item['approver'] }}
                        | {{ $item['approved_at'] }}
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    Chưa có phiếu được phê duyệt.
                </div>
            @endforelse
        </div>

        {{-- ĐÃ TỪ CHỐI --}}
        <div class="panel">
            <div class="panel-heading">
                <h2>LỊCH SỬ PHIẾU ĐÃ TỪ CHỐI</h2>
                <span class="badge badge-rejected">
                    {{ count($rejected) }} PHIẾU
                </span>
            </div>

            @forelse($rejected as $item)
                <div class="history-row">
                    <div class="flex justify-between gap-3">
                        <div class="font-semibold text-sm text-gray-800">
                            {{ $item['content'] }}
                        </div>
                        <span class="badge badge-rejected">Từ chối</span>
                    </div>

                    <div class="text-xs text-gray-500 mt-2">
                        Ngày: {{ $item['date'] }}
                        | Sổ: {{ strtoupper($item['target_sheet']) }}
                    </div>

                    <div class="text-xs text-gray-500 mt-1">
                        Người xử lý: {{ $item['approver'] }}
                    </div>

                    <div class="mt-2 rounded-md bg-red-50 p-3 text-xs text-red-700">
                        <strong>Lý do:</strong> {{ $item['note'] }}
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    Chưa có phiếu bị từ chối.
                </div>
            @endforelse
        </div>

    </div>

</div>
@endsection
