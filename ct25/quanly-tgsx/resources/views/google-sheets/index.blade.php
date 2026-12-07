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

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý TGSX - Tiểu đoàn 906</title>

    <style>
        :root {
            --army: #344b35;
            --army-dark: #263b2b;
            --army-light: #edf2eb;
            --gold: #b49a54;
            --text: #263329;
            --muted: #778278;
            --border: #dfe6de;
            --surface: #ffffff;
            --background: #f3f5f1;
            --success: #287447;
            --danger: #b34b42;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--background);
            color: var(--text);
            font-family: "Segoe UI", Arial, sans-serif;
            font-size: 14px;
        }

        .page {
            max-width: 1800px;
            margin: 24px auto;
            padding: 0 20px;
        }

        .header {
            background: var(--army-dark);
            color: white;
            padding: 24px 28px;
            border-radius: 12px 12px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .header h1 {
            margin: 0 0 7px;
            font-size: 21px;
            font-weight: 700;
            letter-spacing: .4px;
        }

        .header p {
            margin: 0;
            color: #d4dfd1;
            font-size: 13px;
        }

        .header-label {
            border: 1px solid rgba(255,255,255,.25);
            border-radius: 7px;
            padding: 9px 13px;
            color: #e9e4cf;
            font-size: 12px;
            white-space: nowrap;
        }

        .main {
            background: var(--surface);
            border: 1px solid var(--border);
            border-top: 0;
            border-radius: 0 0 12px 12px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(32,48,32,.05);
        }

        .tabs {
            display: flex;
            gap: 8px;
            padding: 14px 22px 0;
            border-bottom: 1px solid var(--border);
            overflow-x: auto;
        }

        .tab {
            display: inline-block;
            padding: 12px 17px;
            text-decoration: none;
            color: #637064;
            font-weight: 600;
            white-space: nowrap;
            border-bottom: 3px solid transparent;
        }

        .tab:hover {
            color: var(--army);
            background: #f7f9f6;
        }

/* BỐ CỤC SIDEBAR VÀ NỘI DUNG */
body {
    background: #f3f5f1;
}

.app-layout {
    display: flex;
    min-height: 100vh;
    align-items: stretch;
}

.sidebar {
    width: 255px;
    min-width: 255px;
    min-height: 100vh;
    background: #263b2b;
    color: #fff;
    display: flex;
    flex-direction: column;
    padding: 22px 14px;
}

.sidebar-brand {
    padding: 8px 12px 25px;
    border-bottom: 1px solid rgba(255,255,255,.13);
    margin-bottom: 25px;
}

.sidebar-brand h2 {
    font-size: 18px;
    margin: 0 0 7px;
    color: #fff;
    letter-spacing: .5px;
}

.sidebar-brand p {
    font-size: 11px;
    color: #b9c8b8;
    margin: 0;
}

.menu-title {
    padding: 0 12px;
    margin-bottom: 12px;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1px;
    color: #aab9a8;
}

.menu {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.menu a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px;
    border-radius: 7px;
    color: #dce5d9;
    text-decoration: none;
    font-size: 13px;
    transition: .2s;
}

.menu a:hover {
    background: rgba(255,255,255,.09);
    color: #fff;
}

.menu a.active {
    background: #405b42;
    color: #fff;
    border-left: 3px solid #c6ad68;
    font-weight: 600;
}

.menu-icon {
    width: 22px;
    text-align: center;
    font-size: 17px;
}

.menu-text {
    flex: 1;
}

.sidebar-bottom {
    margin-top: auto;
    padding: 16px 12px 5px;
    border-top: 1px solid rgba(255,255,255,.13);
    color: #b9c8b8;
    font-size: 11px;
}

.workspace {
    flex: 1;
    min-width: 0;
}

.page {
    max-width: none;
    margin: 20px;
    padding: 0;
}

@media (max-width: 850px) {
    .sidebar {
        width: 70px;
        min-width: 70px;
        padding: 18px 8px;
    }

    .sidebar-brand h2 {
        font-size: 11px;
        text-align: center;
    }

    .sidebar-brand p,
    .menu-title,
    .menu-text,
    .sidebar-bottom {
        display: none;
    }

    .sidebar-brand {
        padding: 8px 0 20px;
    }

    .menu a {
        justify-content: center;
        padding: 13px 5px;
    }

    .menu-icon {
        font-size: 19px;
    }

    .page {
        margin: 10px;
    }
}

        .tab.active {
            color: var(--army-dark);
            border-bottom-color: var(--gold);
        }

        .content {
            padding: 22px;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .section-heading h2 {
            margin: 0;
            font-size: 17px;
            color: var(--army-dark);
        }

        .section-heading p {
            margin: 5px 0 0;
            font-size: 12px;
            color: var(--muted);
        }

        .search-box {
            width: 280px;
            max-width: 100%;
            padding: 11px 14px;
            border: 1px solid var(--border);
            border-radius: 7px;
            outline: none;
            font-size: 13px;
            background: #fbfcfa;
        }

        .search-box:focus {
            border-color: var(--army);
            box-shadow: 0 0 0 3px rgba(52,75,53,.08);
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 22px;
        }

        .summary-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 9px;
            padding: 16px;
            position: relative;
            overflow: hidden;
        }

        .summary-card::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: var(--army);
        }

        .summary-card.gold::before {
            background: var(--gold);
        }

        .summary-card.red::before {
            background: var(--danger);
        }

        .summary-label {
            font-size: 12px;
            color: var(--muted);
            margin-bottom: 9px;
        }

        .summary-value {
            font-size: 20px;
            font-weight: 700;
            color: var(--army-dark);
            font-variant-numeric: tabular-nums;
            overflow-wrap: anywhere;
        }

        .summary-unit {
            font-size: 11px;
            color: var(--muted);
            margin-top: 5px;
        }

        .table-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 8px 0 12px;
            gap: 10px;
        }

        .table-title h3 {
            margin: 0;
            color: var(--army-dark);
            font-size: 15px;
        }

        .record-count {
            color: var(--muted);
            font-size: 12px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border: 1px solid var(--border);
            border-radius: 8px;
        }

        table {
            width: 100%;
            min-width: 1450px;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 12px;
        }

        thead th {
            text-align: center;
            vertical-align: middle;
            border-right: 1px solid #dfe6de;
            border-bottom: 1px solid #dfe6de;
            padding: 11px 8px;
            line-height: 1.5;
        }

        thead tr:first-child th {
            background: var(--army);
            color: white;
            font-weight: 700;
            font-size: 12px;
        }

        thead tr:nth-child(2) th {
            background: #e9efe7;
            color: var(--army-dark);
            font-weight: 600;
        }

        thead tr:nth-child(3) th {
            background: #f3f6f1;
            color: #536354;
            font-weight: 600;
        }

        tbody td {
            padding: 12px 10px;
            border-right: 1px solid #e8ede7;
            border-bottom: 1px solid #e8ede7;
            color: #344138;
            vertical-align: middle;
            background: white;
        }

        tbody tr:nth-child(even) td {
            background: #f8faf7;
        }

        tbody tr:hover td {
            background: #edf3eb;
        }

        tbody td:nth-child(1),
        tbody td:nth-child(3) {
            text-align: center;
            white-space: nowrap;
        }

        tbody td:nth-child(4),
        tbody td:nth-child(6),
        tbody td:nth-child(8),
        tbody td:nth-child(10),
        tbody td:nth-child(11),
        tbody td:nth-child(13) {
            text-align: right;
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }

.entry-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
    margin-top: 12px;
}

.entry-grid label {
    display: flex;
    flex-direction: column;
    gap: 7px;
    color: #536354;
    font-size: 12px;
    font-weight: 600;
}

.entry-grid input {
    width: 100%;
    min-width: 0;
    padding: 10px;
    border: 1px solid #dfe6de;
    border-radius: 6px;
    outline: none;
    font-size: 13px;
}

.entry-grid input:focus {
    border-color: #344b35;
}

.entry-heading {
    margin: 20px 0 8px;
    color: #344b35;
    font-size: 13px;
}

@media(max-width: 800px) {
    .entry-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media(max-width: 450px) {
    .entry-grid {
        grid-template-columns: 1fr;
    }
}

        tbody td:nth-child(11) {
            color: var(--success);
            font-weight: 700;
        }

        tfoot td {
            padding: 13px 10px;
            background: var(--army-light);
            color: var(--army-dark);
            font-weight: 700;
            border-right: 1px solid var(--border);
            border-top: 2px solid #bdcbbb;
            text-align: right;
            white-space: nowrap;
        }

        tfoot td:first-child {
            text-align: left;
        }

        .empty {
            text-align: center !important;
            padding: 35px !important;
            color: var(--muted);
        }

        .footer {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding: 15px 22px;
            background: #fafbf9;
            border-top: 1px solid var(--border);
            color: var(--muted);
            font-size: 11px;
        }

        .status {
            color: var(--success);
            font-weight: 600;
        }

        @media (max-width: 900px) {
            .summary {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        @media (max-width: 520px) {
            .page {
                margin: 10px auto;
                padding: 0 8px;
            }

            .content {
                padding: 13px;
            }

            .summary {
                grid-template-columns: 1fr 1fr;
                gap: 8px;
            }

            .summary-card {
                padding: 12px;
            }

            .summary-value {
                font-size: 16px;
            }

            .search-box {
                width: 100%;
            }
        }

.entry-grid select,
.entry-grid input {
    min-height: 42px;
}

.field-hint {
    color: #778278;
    font-size: 11px;
    font-weight: 400;
}

.money-output {
    background: #f0f4ed !important;
    color: #344b35 !important;
    font-weight: 700;
    text-align: right;
}

.live-profit {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 15px;
    margin-top: 18px;
    padding: 18px 20px;
    border: 1px solid #d7e4d4;
    border-left: 4px solid #344b35;
    border-radius: 8px;
    background: #edf3eb;
}

.profit-label {
    color: #536354;
    font-size: 12px;
    font-weight: 700;
}

.profit-value {
    margin-top: 6px;
    color: #287447;
    font-size: 25px;
    font-weight: 800;
    font-variant-numeric: tabular-nums;
}

.profit-formula {
    color: #344b35;
    font-size: 13px;
    font-weight: 700;
    text-align: right;
}

.profit-formula span {
    color: #778278;
    font-size: 11px;
    font-weight: 400;
}

    </style>
</head>


<body>

<div class="app-layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

   
<div class="sidebar-brand">
    <div class="brand-emblem">906</div>
    <h2>TIỂU ĐOÀN 906</h2>
    <p>HỆ THỐNG QUẢN LÝ TGSX</p>
</div>

<div class="menu-title">DANH MỤC CHỨC NĂNG</div>

<nav class="menu">
    <a href="{{ route('tgsx.monthly-comparison') }}">
    <span class="menu-icon">⇄</span>
    <span class="menu-text">So sánh giữa các tháng</span>
</a>
    <a href="{{ url('/quan-ly-tgsx') }}"
       class="{{ request()->is('quan-ly-tgsx') ? 'active' : '' }}">
        <span class="menu-icon">▦</span>
        <span class="menu-text">Tổng quan TGSX</span>
    </a>

    <a href="{{ url('/quan-ly-tgsx') }}?sheet={{ $activeSheet }}#du-lieu">
        <span class="menu-icon">▤</span>
        <span class="menu-text">Sổ theo dõi hạch toán</span>
    </a>

    <a href="{{ route('tgsx.reports') }}">
        <span class="menu-icon">▥</span>
        <span class="menu-text">Báo cáo thống kê</span>
    </a>

    <a href="">
        <span class="menu-icon">♧</span>
        <span class="menu-text">Quản lý đơn vị</span>
    </a>

    <a href="#ket-noi">
        <span class="menu-icon">⌘</span>
        <span class="menu-text">Kết nối dữ liệu</span>
    </a>
</nav>


     

        <div class="sidebar-bottom">
            PHẦN MỀM CHUYỂN ĐỔI SỐ<br>
            TIỂU ĐOÀN 906
        </div>

    </aside>

    <!-- KHU VỰC NỘI DUNG -->
    <div class="workspace">

        <div class="page">


    <header class="header">
        <div>
            <h1>QUẢN LÝ, THEO DÕI HẠCH TOÁN TGSX</h1>
            <p>TIỂU ĐOÀN 906 · HỆ THỐNG QUẢN LÝ SẢN XUẤT</p>
        </div>

        <div class="header-label">
            HỆ THỐNG QUẢN LÝ NỘI BỘ
        </div>
    </header>

    <main class="main">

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

    </main>
</div>

<script>
    document.getElementById('searchTable').addEventListener('input', function () {
        const keyword = this.value.toLowerCase().trim();

        document.querySelectorAll('#tgsxTable tbody tr').forEach(row => {
            row.style.display = row.innerText.toLowerCase().includes(keyword)
                ? ''
                : 'none';
        });
    });

document.addEventListener('DOMContentLoaded', function () {

    const price = document.getElementById('price');

    const qtyChi = document.querySelector('[name="qty_chi"]');
    const qtyNhap = document.querySelector('[name="qty_nhap"]');
    const qtyKhac = document.querySelector('[name="qty_khac"]');

    const amountChi = document.getElementById('amount_chi_display');
    const amountNhap = document.getElementById('amount_nhap_display');
    const amountKhac = document.getElementById('amount_khac_display');
    const profitDisplay = document.getElementById('profit_display');

    const formatMoney = value =>
        Math.round(value).toLocaleString('vi-VN') + ' đồng';

    function getNumber(element) {
        return parseFloat(element?.value) || 0;
    }

    function calculate() {
        // Đơn giá nhập theo nghìn đồng.
        const donGia = getNumber(price) * 1000;

        const chi = donGia * getNumber(qtyChi);
        const nhap = donGia * getNumber(qtyNhap);
        const khac = donGia * getNumber(qtyKhac);

        // K = H + J - F.
        const lai = nhap + khac - chi;

        amountChi.value = Math.round(chi).toLocaleString('vi-VN');
        amountNhap.value = Math.round(nhap).toLocaleString('vi-VN');
        amountKhac.value = Math.round(khac).toLocaleString('vi-VN');

        profitDisplay.textContent = formatMoney(lai);

        // Lãi dương: xanh; lãi âm: đỏ.
        profitDisplay.style.color = lai >= 0 ? '#287447' : '#b34b42';
    }

    [price, qtyChi, qtyNhap, qtyKhac].forEach(element => {
        if (element) {
            element.addEventListener('input', calculate);
        }
    });

    calculate();
});
</script>
</body>
</html>

</script>

</body>
</html>