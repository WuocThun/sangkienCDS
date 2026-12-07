
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>So sánh tháng - Quản lý TGSX</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f4f1;
            color: #26342b;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 245px;
            background: #183d2b;
            color: white;
            padding: 24px 15px;
            flex-shrink: 0;
        }

        .brand {
            font-size: 19px;
            font-weight: bold;
            padding: 8px 12px 25px;
            border-bottom: 1px solid #496653;
            line-height: 1.5;
        }

        .menu-title {
            color: #b9c9bd;
            font-size: 11px;
            margin: 25px 12px 12px;
            font-weight: bold;
        }

        .menu a {
            display: block;
            padding: 13px 12px;
            color: #e7eee9;
            text-decoration: none;
            border-radius: 6px;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .menu a:hover,
        .menu a.active {
            background: #315d43;
            color: white;
        }

        .main {
            flex: 1;
            min-width: 0;
            padding: 28px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .header h1 {
            margin: 0 0 7px;
            color: #204a32;
            font-size: 25px;
        }

        .subtitle {
            color: #77837a;
            font-size: 13px;
        }

        .filter-card,
        .stat-card,
        .table-card {
            background: white;
            border: 1px solid #e0e7e1;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .filter-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(130px, 1fr));
            gap: 15px;
            align-items: end;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 8px;
            color: #435448;
        }

        select,
        button {
            width: 100%;
            height: 42px;
            border-radius: 6px;
            padding: 0 11px;
            border: 1px solid #d5ded7;
            background: white;
            font-size: 14px;
        }

        button {
            background: #245438;
            color: white;
            border: none;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #183d2b;
        }

        .section-title {
            color: #244c34;
            font-size: 17px;
            margin: 5px 0 16px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(150px, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }

        .stat-card {
            margin: 0;
            border-left: 4px solid #52785c;
        }

        .stat-label {
            font-size: 13px;
            color: #758078;
            margin-bottom: 12px;
        }

        .stat-value {
            font-size: 22px;
            font-weight: bold;
            color: #244c34;
            overflow-wrap: anywhere;
        }

        .stat-note {
            font-size: 12px;
            color: #849087;
            margin-top: 8px;
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }

        th,
        td {
            padding: 13px 12px;
            border-bottom: 1px solid #e8ede9;
            text-align: right;
            font-size: 13px;
        }

        th {
            background: #edf3ee;
            color: #31543b;
            font-weight: bold;
        }

        th:first-child,
        td:first-child {
            text-align: left;
        }

        .positive {
            color: #247343;
            font-weight: bold;
        }

        .negative {
            color: #b33b32;
            font-weight: bold;
        }

        .month-heading {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 15px;
            color: #31543b;
            font-weight: bold;
        }

        .empty {
            padding: 25px;
            text-align: center;
            color: #7b867e;
        }

        @media(max-width: 1000px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .filter-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 650px) {
            .layout {
                display: block;
            }

            .sidebar {
                width: 100%;
            }

            .main {
                padding: 16px;
            }

            .stats-grid,
            .filter-grid {
                grid-template-columns: 1fr;
            }

            .header h1 {
                font-size: 21px;
            }
        }
        
    </style>
</head>

<body>

<div class="layout">

    <aside class="sidebar">
        <div class="brand">
            QUẢN LÝ TGSX
            <div style="font-size:12px;font-weight:normal;color:#c5d4c9">
                Hệ thống quản lý và thống kê
            </div>
        </div>

        <div class="menu-title">DANH MỤC CHỨC NĂNG</div>

        <nav class="menu">
            <a href="{{ url('/quan-ly-tgsx') }}">
                ▦ &nbsp; Tổng quan TGSX
            </a>

            <a href="{{ url('/quan-ly-tgsx') }}#du-lieu">
                ▤ &nbsp; Sổ theo dõi hạch toán
            </a>

            <a href="{{ route('tgsx.monthly-comparison') }}" class="active">
                ▥ &nbsp; So sánh tháng
            </a>
        </nav>
    </aside>

    <main class="main">

        <div class="header">
            <div>
                <h1>SO SÁNH VÀ THỐNG KÊ TGSX</h1>
                <div class="subtitle">
                    Theo dõi tình hình thu, chi và kết quả hoạt động tăng gia sản xuất
                </div>
            </div>
        </div>

        {{-- BỘ LỌC --}}
        <div class="filter-card">
            <h3 class="section-title">Bộ lọc dữ liệu</h3>

            <form method="GET" action="{{ route('tgsx.monthly-comparison') }}">
                <div class="filter-grid">

                    <div>
                        <label>Đơn vị</label>
                        <select name="sheet">
                            @foreach($sheets as $key => $name)
                                <option value="{{ $key }}"
                                    {{ $unit === $key ? 'selected' : '' }}>
                                    {{ $name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label>Năm thống kê</label>
                        <select name="year">
                            @foreach($availableYears as $year)
                                <option value="{{ $year }}"
                                    {{ $selectedYear === $year ? 'selected' : '' }}>
                                    {{ $year }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label>Tháng thứ nhất</label>
                        <select name="month1">
                            @foreach(range(1, 12) as $month)
                                <option value="{{ $month }}"
                                    {{ $month1 === $month ? 'selected' : '' }}>
                                    Tháng {{ $month }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label>Tháng thứ hai</label>
                        <select name="month2">
                            @foreach(range(1, 12) as $month)
                                <option value="{{ $month }}"
                                    {{ $month2 === $month ? 'selected' : '' }}>
                                    Tháng {{ $month }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <button type="submit">LỌC VÀ SO SÁNH</button>
                    </div>

                </div>
            </form>
        </div>

        {{-- SO SÁNH HAI THÁNG --}}
        <h3 class="section-title">
            Kết quả so sánh tháng {{ $month1 }} và tháng {{ $month2 }}
        </h3>

        <div class="stats-grid">

            <div class="stat-card">
                <div class="stat-label">TỔNG CHI</div>
                <div class="stat-value">
                    {{ number_format($first['chi']) }} đ
                </div>
                <div class="stat-note">
                    Tháng {{ $month1 }}
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-label">TỔNG THU BẾP ĂN, CHẾ BIẾN</div>
                <div class="stat-value">
                    {{ number_format($first['nhap']) }} đ
                </div>
                <div class="stat-note">
                    Tháng {{ $month1 }}
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-label">TỔNG THU SỬ DỤNG KHÁC</div>
                <div class="stat-value">
                    {{ number_format($first['khac']) }} đ
                </div>
                <div class="stat-note">
                    Tháng {{ $month1 }}
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-label">KẾT QUẢ THU - CHI</div>
                <div class="stat-value {{ $first['lai'] >= 0 ? 'positive' : 'negative' }}">
                    {{ number_format($first['lai']) }} đ
                </div>
                <div class="stat-note">
                    Tháng {{ $month1 }}
                </div>
            </div>

        </div>

        {{-- BẢNG SO SÁNH --}}
        <div class="table-card">
            <div class="month-heading">
                <span>ĐỐI CHIẾU KẾT QUẢ HAI THÁNG</span>
                <span>{{ $sheets[$unit] }} - Năm {{ $selectedYear }}</span>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Chỉ tiêu</th>
                            <th>Tháng {{ $month1 }}</th>
                            <th>Tháng {{ $month2 }}</th>
                            <th>Chênh lệch</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>Số nội dung ghi nhận</td>
                            <td>{{ number_format($first['count']) }}</td>
                            <td>{{ number_format($second['count']) }}</td>
                            <td>{{ number_format($second['count'] - $first['count']) }}</td>
                        </tr>

                        <tr>
                            <td>Tổng chi</td>
                            <td>{{ number_format($first['chi']) }} đ</td>
                            <td>{{ number_format($second['chi']) }} đ</td>
                            <td>{{ number_format($comparison['difference']['chi']) }} đ</td>
                        </tr>

                        <tr>
                            <td>Thu nhập trạm chế biến, bếp ăn</td>
                            <td>{{ number_format($first['nhap']) }} đ</td>
                            <td>{{ number_format($second['nhap']) }} đ</td>
                            <td>{{ number_format($comparison['difference']['nhap']) }} đ</td>
                        </tr>

                        <tr>
                            <td>Thu sử dụng khác</td>
                            <td>{{ number_format($first['khac']) }} đ</td>
                            <td>{{ number_format($second['khac']) }} đ</td>
                            <td>{{ number_format($comparison['difference']['khac']) }} đ</td>
                        </tr>

                        <tr>
                            <td><strong>Kết quả thu - chi (lãi)</strong></td>
                            <td class="{{ $first['lai'] >= 0 ? 'positive' : 'negative' }}">
                                {{ number_format($first['lai']) }} đ
                            </td>
                            <td class="{{ $second['lai'] >= 0 ? 'positive' : 'negative' }}">
                                {{ number_format($second['lai']) }} đ
                            </td>
                            <td class="{{ $comparison['difference']['lai'] >= 0 ? 'positive' : 'negative' }}">
                                {{ number_format($comparison['difference']['lai']) }} đ
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- THỐNG KÊ 12 THÁNG --}}
        <div class="table-card">
            <h3 class="section-title">Tổng hợp tình hình TGSX trong 12 tháng</h3>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Tháng</th>
                            <th>Số nội dung</th>
                            <th>Tổng chi</th>
                            <th>Thu bếp ăn, chế biến</th>
                            <th>Thu khác</th>
                            <th>Thu - chi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($monthlyStats as $item)
                            <tr>
                                <td><strong>Tháng {{ $item['month'] }}</strong></td>
                                <td>{{ number_format($item['count']) }}</td>
                                <td>{{ number_format($item['chi']) }} đ</td>
                                <td>{{ number_format($item['nhap']) }} đ</td>
                                <td>{{ number_format($item['khac']) }} đ</td>
                                <td class="{{ $item['lai'] >= 0 ? 'positive' : 'negative' }}">
                                    {{ number_format($item['lai']) }} đ
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div style="font-size:12px;color:#879189;text-align:center;padding:15px">
            HỆ THỐNG QUẢN LÝ, THEO DÕI HẠCH TOÁN TĂNG GIA SẢN XUẤT
        </div>

    </main>
</div>

</body>
</html>
