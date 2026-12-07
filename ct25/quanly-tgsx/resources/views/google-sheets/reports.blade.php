
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Báo cáo thống kê TGSX - Tiểu đoàn 906</title>

    <style>
        :root {
            --army: #344b35;
            --dark: #263b2b;
            --gold: #b49a54;
            --bg: #f3f5f1;
            --border: #dfe6de;
            --muted: #778278;
            --green: #287447;
            --red: #b34b42;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--bg);
            color: #263329;
            font-family: "Segoe UI", Arial, sans-serif;
            font-size: 14px;
        }

        .app-layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 255px;
            min-width: 255px;
            background: var(--dark);
            color: white;
            padding: 22px 14px;
            display: flex;
            flex-direction: column;
        }

        .sidebar-brand {
            padding: 8px 12px 25px;
            border-bottom: 1px solid #526653;
            margin-bottom: 25px;
        }

        .sidebar-brand h2 {
            margin: 0 0 7px;
            font-size: 18px;
        }

        .sidebar-brand p {
            margin: 0;
            color: #b9c8b8;
            font-size: 11px;
        }

        .menu-title {
            padding: 0 12px;
            margin-bottom: 12px;
            color: #aab9a8;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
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
            color: #dce5d9;
            text-decoration: none;
            border-radius: 7px;
            font-size: 13px;
        }

        .menu a:hover {
            background: rgba(255,255,255,.09);
        }

        .menu a.active {
            background: #405b42;
            border-left: 3px solid #c6ad68;
            color: white;
            font-weight: 700;
        }

        .menu-icon {
            width: 22px;
            text-align: center;
            font-size: 17px;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding: 16px 12px 5px;
            border-top: 1px solid #526653;
            color: #b9c8b8;
            font-size: 11px;
        }

        .workspace {
            flex: 1;
            min-width: 0;
        }

        .page {
            max-width: 1800px;
            margin: 24px auto;
            padding: 0 22px;
        }

        .header {
            background: var(--dark);
            color: white;
            padding: 23px 27px;
            border-radius: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .header h1 {
            margin: 0 0 7px;
            font-size: 20px;
        }

        .header p {
            margin: 0;
            color: #d4dfd1;
            font-size: 12px;
        }

        .header-label {
            border: 1px solid #708071;
            padding: 9px 12px;
            border-radius: 6px;
            color: #e9e4cf;
            font-size: 11px;
        }

        .content {
            margin-top: 18px;
        }

        .dashboard-heading {
            margin-bottom: 18px;
        }

        .eyebrow {
            color: var(--gold);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.4px;
        }

        .dashboard-heading h2 {
            color: var(--dark);
            font-size: 18px;
            margin: 7px 0;
        }

        .dashboard-heading p {
            color: var(--muted);
            margin: 0;
            font-size: 12px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 20px;
        }

        .card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 9px;
            padding: 18px;
            border-left: 4px solid var(--army);
        }

        .card.red { border-left-color: var(--red); }
        .card.gold { border-left-color: var(--gold); }
        .card.green { border-left-color: var(--green); }

        .card-label {
            color: var(--muted);
            font-size: 11px;
            font-weight: 700;
            min-height: 30px;
        }

        .card-value {
            margin-top: 8px;
            color: var(--dark);
            font-size: 21px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .card.red .card-value { color: var(--red); }
        .card.green .card-value { color: var(--green); }

        .card-unit {
            margin-top: 5px;
            color: var(--muted);
            font-size: 10px;
        }

        .panel {
            margin-bottom: 18px;
            padding: 19px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 9px;
        }

        .panel h3 {
            margin: 0 0 6px;
            color: var(--dark);
            font-size: 13px;
        }

        .panel p {
            margin: 0 0 15px;
            color: var(--muted);
            font-size: 11px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 800px;
            border-collapse: collapse;
            font-size: 12px;
        }

        th, td {
            padding: 12px 10px;
            border: 1px solid var(--border);
            text-align: right;
            white-space: nowrap;
        }

        th {
            background: #e9efe7;
            color: var(--dark);
            font-size: 10px;
        }

        td:first-child, th:first-child {
            text-align: left;
        }

        tbody tr:nth-child(even) {
            background: #f8faf7;
        }

        .positive {
            color: var(--green);
            font-weight: 700;
        }

        .negative {
            color: var(--red);
            font-weight: 700;
        }

        .quarters {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
        }

        .quarter {
            padding: 16px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: #f8faf7;
        }

        .quarter strong {
            color: var(--dark);
            font-size: 12px;
        }

        .quarter-value {
            margin-top: 12px;
            color: var(--green);
            font-size: 19px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .quarter small {
            color: var(--muted);
            font-size: 10px;
        }

        @media(max-width: 1100px) {
            .cards { grid-template-columns: repeat(2, 1fr); }
            .quarters { grid-template-columns: repeat(2, 1fr); }
        }

        @media(max-width: 700px) {
            .sidebar {
                width: 68px;
                min-width: 68px;
                padding: 15px 7px;
            }

            .sidebar-brand h2 {
                font-size: 10px;
                text-align: center;
            }

            .sidebar-brand p,
            .menu-title,
            .menu-text,
            .sidebar-bottom {
                display: none;
            }

            .menu a {
                justify-content: center;
                padding: 12px 4px;
            }

            .page {
                margin: 12px auto;
                padding: 0 10px;
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
            }

            .cards { grid-template-columns: 1fr 1fr; }
            .quarters { grid-template-columns: 1fr 1fr; }
        }
    </style>
</head>

<body>
<div class="app-layout">

    <aside class="sidebar">
        <div class="sidebar-brand">
            <h2>TIỂU ĐOÀN 906</h2>
            <p>HỆ THỐNG QUẢN LÝ TGSX</p>
        </div>

        <div class="menu-title">DANH MỤC CHỨC NĂNG</div>

        <nav class="menu">
            <a href="{{ url('/quan-ly-tgsx') }}">
                <span class="menu-icon">▦</span>
                <span class="menu-text">Tổng quan TGSX</span>
            </a>

            <a href="{{ url('/quan-ly-tgsx') }}#du-lieu">
                <span class="menu-icon">▤</span>
                <span class="menu-text">Sổ theo dõi hạch toán</span>
            </a>

            <a href="{{ route('tgsx.reports') }}" class="active">
                <span class="menu-icon">▥</span>
                <span class="menu-text">Báo cáo thống kê</span>
            </a>

            <a href="{{ url('/quan-ly-tgsx') }}#don-vi">
                <span class="menu-icon">♧</span>
                <span class="menu-text">Quản lý đơn vị</span>
            </a>
        </nav>

        <div class="sidebar-bottom">
            PHẦN MỀM CHUYỂN ĐỔI SỐ<br>
            TIỂU ĐOÀN 906
        </div>
    </aside>

    <div class="workspace">
        <div class="page">

            <header class="header">
                <div>
                    <h1>BÁO CÁO THỐNG KÊ TGSX</h1>
                    <p>TIỂU ĐOÀN 906 · HỆ THỐNG QUẢN LÝ SẢN XUẤT</p>
                </div>
                <div class="header-label">BÁO CÁO ĐIỀU HÀNH</div>
            </header>

            <main class="content">

                <div class="dashboard-heading">
                    <span class="eyebrow">BẢNG ĐIỀU HÀNH</span>
                    <h2>TỔNG HỢP TÌNH HÌNH TĂNG GIA SẢN XUẤT</h2>
                    <p>Số liệu tổng hợp cấp Tiểu đoàn theo trang C25</p>
                </div>

                <div class="cards">
                    <div class="card red">
                        <div class="card-label">TỔNG CHI</div>
                        <div class="card-value">
                            {{ number_format($dashboard['chi'], 0, ',', '.') }}
                        </div>
                        <div class="card-unit">Đồng</div>
                    </div>

                    <div class="card">
                        <div class="card-label">THU NHẬP TRẠM CHẾ BIẾN, BẾP ĂN</div>
                        <div class="card-value">
                            {{ number_format($dashboard['nhap'], 0, ',', '.') }}
                        </div>
                        <div class="card-unit">Đồng</div>
                    </div>

                    <div class="card gold">
                        <div class="card-label">THU SỬ DỤNG KHÁC</div>
                        <div class="card-value">
                            {{ number_format($dashboard['khac'], 0, ',', '.') }}
                        </div>
                        <div class="card-unit">Đồng</div>
                    </div>

                    <div class="card green">
                        <div class="card-label">THU - CHI (LÃI)</div>
                        <div class="card-value">
                            {{ number_format($dashboard['lai'], 0, ',', '.') }}
                        </div>
                        <div class="card-unit">Đồng · K = H + J − F</div>
                    </div>
                </div>

                <section class="panel">
                    <h3>SO SÁNH SỐ LIỆU THEO ĐƠN VỊ</h3>
                    <p>Theo dõi riêng từng trang tính C25, B1 và B2</p>

                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>ĐƠN VỊ</th>
                                    <th>SỐ DÒNG</th>
                                    <th>TỔNG CHI</th>
                                    <th>THU NHẬP TRẠM</th>
                                    <th>THU KHÁC</th>
                                    <th>THU - CHI (LÃI)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($unitStats as $key => $unit)
                                    <tr>
                                        <td>{{ $unit['name'] }}</td>
                                        <td>{{ number_format($unit['count']) }}</td>
                                        <td>{{ number_format($unit['chi'], 0, ',', '.') }}</td>
                                        <td>{{ number_format($unit['nhap'], 0, ',', '.') }}</td>
                                        <td>{{ number_format($unit['khac'], 0, ',', '.') }}</td>
                                        <td class="{{ $unit['lai'] < 0 ? 'negative' : 'positive' }}">
                                            {{ number_format($unit['lai'], 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>

                <section class="panel">
                    <h3>THỐNG KÊ TÌNH HÌNH THEO THÁNG</h3>
                    <p>Số liệu phân loại theo tháng từ ngày hạch toán trong C25</p>

                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>THÁNG</th>
                                    <th>SỐ PHIẾU</th>
                                    <th>TỔNG CHI</th>
                                    <th>THU NHẬP TRẠM</th>
                                    <th>THU KHÁC</th>
                                    <th>THU - CHI (LÃI)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($monthlyStats as $month)
                                    <tr>
                                        <td>Tháng {{ $month['month'] }}</td>
                                        <td>{{ number_format($month['count']) }}</td>
                                        <td>{{ number_format($month['chi'], 0, ',', '.') }}</td>
                                        <td>{{ number_format($month['nhap'], 0, ',', '.') }}</td>
                                        <td>{{ number_format($month['khac'], 0, ',', '.') }}</td>
                                        <td class="{{ $month['lai'] < 0 ? 'negative' : 'positive' }}">
                                            {{ number_format($month['lai'], 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>

                <section class="panel">
                    <h3>TỔNG HỢP THEO QUÝ</h3>
                    <p>Kết quả được tổng hợp từ dữ liệu các tháng tương ứng</p>

                    <div class="quarters">
                        @foreach($quarterStats as $quarter)
                            <div class="quarter">
                                <strong>QUÝ {{ $quarter['quarter'] }}</strong>
                                <div class="quarter-value {{ $quarter['lai'] < 0 ? 'negative' : '' }}">
                                    {{ number_format($quarter['lai'], 0, ',', '.') }}
                                </div>
                                <small>Đồng · Thu chi (lãi)</small>
                                <br>
                                <small>{{ number_format($quarter['count']) }} phiếu hạch toán</small>
                            </div>
                        @endforeach
                    </div>
                </section>

            </main>
        </div>
    </div>
</div>
</body>
</html>
