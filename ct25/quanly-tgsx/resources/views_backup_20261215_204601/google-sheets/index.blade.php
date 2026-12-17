@extends('layouts.tgsx')
@section('title', 'Quản lý hạch toán TGSX')
@push('styles')
@include('google-sheets.partials.styles')
@endpush
@section('content')
@php
    $activeSheet = request('sheet', array_key_first($data));
    $current = $data[$activeSheet] ?? reset($data);

    // Ba dòng đầu tiên của Google Sheets là tiêu đề nhiều tầng.
    $records = array_slice($current['rows'] ?? [], 3);

    // Chỉ giữ những dòng có dữ liệu thực tế.
    $records = array_values(array_filter($records, function ($row) {
        return is_array($row) &&
            (
                trim((string)($row[0] ?? '')) !== '' ||
                trim((string)($row[1] ?? '')) !== ''
            );
    }));

    $formatNumber = function ($value) {
        if ($value === null || trim((string)$value) === '') {
            return '—';
        }

        if (is_numeric($value)) {
            return number_format((float)$value, 0, ',', '.');
        }

        return $value;
    };

    $sumColumn = function ($rows, $index) {
        return array_sum(array_map(function ($row) use ($index) {
            $value = $row[$index] ?? 0;
            return is_numeric($value) ? (float)$value : 0;
        }, $rows));
    };

    $totalChi = $sumColumn($records, 5);
    $totalNhap = $sumColumn($records, 7);
    $totalKhac = $sumColumn($records, 9);
    $totalLai = $totalNhap + $totalKhac - $totalChi;
@endphp
    <header class="header">
        <div>
            <h1>QUẢN LÝ, THEO DÕI HẠCH TOÁN TGSX</h1>
            <p>TIỂU ĐOÀN 906 · HỆ THỐNG QUẢN LÝ SẢN XUẤT</p>
        </div>

        <div class="header-label">
            HỆ THỐNG QUẢN LÝ NỘI BỘ
        </div>
    </header>

    <div class="main">

        <nav class="tabs">
            @foreach($data as $key => $sheet)
                <a
                    href="{{ url()->current() }}?sheet={{ $key }}"
                    class="tab {{ $activeSheet === $key ? 'active' : '' }}"
                >
                    {{ strtoupper($key) }} · {{ $sheet['name'] }}
                </a>
            @endforeach
        </nav>

        <section class="content">

            <div class="section-heading">
                <div>
                    <h2>{{ $current['name'] ?? 'Đơn vị' }}</h2>
                    <p>Sổ theo dõi và hạch toán tình hình tăng gia sản xuất</p>
                </div>

                <input
                    type="text"
                    id="searchTable"
                    class="search-box"
                    placeholder="Tìm ngày, nội dung, đơn vị tính..."
                >
            </div>

@if(session('success'))
    <div style="padding:12px 16px;margin-bottom:15px;background:#edf7ef;color:#287447;border:1px solid #c8e4ce;border-radius:7px">
        ✓ {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div style="padding:12px 16px;margin-bottom:15px;background:#fff1ef;color:#a33b32;border:1px solid #efcbc7;border-radius:7px">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<details style="margin-bottom:22px;border:1px solid #dfe6de;border-radius:9px;background:#fff">
    <summary style="padding:16px;color:#344b35;font-weight:700;cursor:pointer">
        + THÊM PHIẾU HẠCH TOÁN MỚI
    </summary>

    <form method="POST" action="{{ route('tgsx.store') }}"
          style="padding:18px;border-top:1px solid #dfe6de">
        @csrf

        <input type="hidden" name="sheet" value="{{ $activeSheet }}">

        <div class="entry-grid">
            <label>Ngày hạch toán
                <input type="date" name="date" value="{{ old('date', date('Y-m-d')) }}" required>
            </label>

            <label>Nội dung
                <input type="text" name="content" value="{{ old('content') }}" placeholder="Ví dụ: Rau cải" required>
            </label>

     
<label>Đơn vị tính
    <select name="unit" id="unit" required>
        <option value="">-- Chọn đơn vị tính --</option>
        @foreach(['Kg', 'Con', 'Lọ', 'Bịch', 'Cái', 'Ống', 'Gói', 'Cuộn'] as $unit)
            <option value="{{ $unit }}"
                {{ old('unit') === $unit ? 'selected' : '' }}>
                {{ $unit }}
            </option>
        @endforeach
    </select>
</label>


<label>Đơn giá (nghìn đồng)
    <input
        type="number"
        name="price"
        id="price"
        min="0"
        step="any"
        value="{{ old('price') }}"
        placeholder="Ví dụ: 1 = 1.000đ"
        required
    >
    <small class="field-hint">Nhập 1 tương đương 1.000 đồng</small>
</label>


        <h4 class="entry-heading">CHI</h4>
        <div class="entry-grid">
            <label>Số lượng chi (E)
                <input type="number" name="qty_chi" min="0" step="any" value="{{ old('qty_chi') }}">
            </label>
           
<label>Thành tiền chi (F)
    <input type="text" id="amount_chi_display"
        class="money-output" value="0" readonly>
</label>

        </div>

        <h4 class="entry-heading">THU – NHẬP TRẠM CHẾ BIẾN, BẾP ĂN</h4>
        <div class="entry-grid">
            <label>Số lượng (G)
                <input type="number" name="qty_nhap" min="0" step="any" value="{{ old('qty_nhap') }}">
            </label>
      
<label>Thành tiền (H)
    <input type="text" id="amount_nhap_display"
        class="money-output" value="0" readonly>
</label>

        </div>

        <h4 class="entry-heading">THU – SỬ DỤNG KHÁC</h4>
        <div class="entry-grid">
            <label>Số lượng (I)
                <input type="number" name="qty_khac" min="0" step="any" value="{{ old('qty_khac') }}">
            </label>
            
<label>Thành tiền (J)
    <input type="text" id="amount_khac_display"
        class="money-output" value="0" readonly>
</label>

        </div>

        <h4 class="entry-heading">CHUYỂN KỲ SAU</h4>
        <div class="entry-grid">
            <label>Số lượng (L)
                <input type="number" name="carry_qty" min="0" step="any" value="{{ old('carry_qty') }}">
            </label>
    <label>Thành tiền (M - nghìn đồng)
    <input type="number" name="carry_amount"
        min="0" step="any" value="{{ old('carry_amount') }}">
</label>
        </div>

   
<div class="live-profit">
    <div>
        <div class="profit-label">THU - CHI (LÃI)</div>
        <div class="profit-value" id="profit_display">0 đồng</div>
    </div>
    <div class="profit-formula">
        K = H + J − F
        <br>
        <span>Lãi được cập nhật tự động khi nhập số liệu</span>
    </div>
</div>

        <button type="submit"
            style="margin-top:17px;padding:12px 22px;border:0;border-radius:6px;background:#344b35;color:white;font-weight:600;cursor:pointer">
            LƯU PHIẾU HẠCH TOÁN
        </button>
    </form>
</details>

            <div class="summary">

                <div class="summary-card red">
                    <div class="summary-label">TỔNG CHI</div>
                    <div class="summary-value">
                        {{ number_format($totalChi, 0, ',', '.') }}
                    </div>
                    <div class="summary-unit">Đồng</div>
                </div>

                <div class="summary-card">
                    <div class="summary-label">THU NHẬP TRẠM CHẾ BIẾN, BẾP ĂN</div>
                    <div class="summary-value">
                        {{ number_format($totalNhap, 0, ',', '.') }}
                    </div>
                    <div class="summary-unit">Đồng</div>
                </div>

                <div class="summary-card gold">
                    <div class="summary-label">THU SỬ DỤNG KHÁC</div>
                    <div class="summary-value">
                        {{ number_format($totalKhac, 0, ',', '.') }}
                    </div>
                    <div class="summary-unit">Đồng</div>
                </div>

                <div class="summary-card">
                    <div class="summary-label">TỔNG THU - CHI (LÃI)</div>
                    <div class="summary-value">
                        {{ number_format($totalLai, 0, ',', '.') }}
                    </div>
                    <div class="summary-unit">Đồng · K = H + J − F</div>
                </div>

            </div>

            <div class="table-title">
                <h3>SỔ HẠCH TOÁN CHI TIẾT</h3>
                <span class="record-count">
                    {{ count($records) }} dòng dữ liệu
                </span>
            </div>

            <div class="table-wrapper">
                <table id="tgsxTable">

                    <thead>
                        <tr>
                            <th rowspan="3">NGÀY / THÁNG</th>
                            <th rowspan="3">NỘI DUNG</th>
                            <th rowspan="3">ĐVT</th>
                            <th rowspan="3">ĐƠN GIÁ</th>

                            <th colspan="2">CHI</th>
                            <th colspan="4">THU</th>

                            <th rowspan="3">THU - CHI<br>(LÃI)</th>
                            <th colspan="2">CHUYỂN KỲ SAU</th>
                        </tr>

                        <tr>
                            <th colspan="2">CHI</th>
                            <th colspan="2">NHẬP TRẠM CHẾ BIẾN, BẾP ĂN</th>
                            <th colspan="2">SỬ DỤNG KHÁC</th>
                            <th rowspan="2">SỐ LƯỢNG</th>
                            <th rowspan="2">THÀNH TIỀN</th>
                        </tr>

                        <tr>
                            <th>SỐ LƯỢNG</th>
                            <th>THÀNH TIỀN</th>
                            <th>SỐ LƯỢNG</th>
                            <th>THÀNH TIỀN</th>
                            <th>SỐ LƯỢNG</th>
                            <th>THÀNH TIỀN</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($records as $row)
                            @php
                                $row = array_pad($row, 13, '');
                            @endphp

                            <tr>
                                @foreach(range(0, 12) as $index)
                                    <td>
                                        @if(in_array($index, [3, 5, 7, 9, 10, 12]))
                                            {{ $formatNumber($row[$index]) }}
                                        @else
                                            {{ trim((string)$row[$index]) !== ''
                                                ? $row[$index]
                                                : '—' }}
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @empty
                            <tr>
                                <td colspan="13" class="empty">
                                    Chưa có dữ liệu hạch toán tại đơn vị này.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                    @if(count($records) > 0)
                        <tfoot>
                            <tr>
                                <td colspan="5">TỔNG CỘNG</td>
                                <td>{{ number_format($totalChi, 0, ',', '.') }}</td>
                                <td>—</td>
                                <td>{{ number_format($totalNhap, 0, ',', '.') }}</td>
                                <td>—</td>
                                <td>{{ number_format($totalKhac, 0, ',', '.') }}</td>
                                <td>{{ number_format($totalLai, 0, ',', '.') }}</td>
                                <td colspan="2">—</td>
                            </tr>
                        </tfoot>
                    @endif

                </table>
            </div>

        </section>

        <footer class="footer">
            <span>
                Nguồn dữ liệu: Google Sheets / {{ $activeSheet }}
            </span>

            <span class="status">
                ● Đã tải dữ liệu
            </span>
        </footer>

    </div>

@endsection
@push('scripts')
@include('google-sheets.partials.scripts')

@endpush
