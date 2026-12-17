
<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Đăng nhập - Hệ thống quản lý TGSX 906</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>

        :root {
            --army: #344b35;
            --army-dark: #263b2b;
            --army-light: #edf2eb;
            --gold: #b49a54;
            --text: #263329;
            --muted: #778278;
            --border: #dfe6de;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            background: var(--army-light);
            color: var(--text);
        }

        .guest-layout {
            display: grid;
            grid-template-columns: 45% 55%;
            min-height: 100vh;
        }

        /* KHU VUC THUONG HIEU */

        .guest-brand {
            position: relative;
            overflow: hidden;
            background: linear-gradient(
                145deg,
                #405b42,
                #263b2b 55%,
                #1d3022
            );
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            text-align: center;
            padding: 45px;
        }

        .guest-brand::before {
            content: "";
            position: absolute;
            width: 500px;
            height: 500px;
            border: 1px solid rgba(255,255,255,.07);
            border-radius: 50%;
            top: -250px;
            left: -150px;
            pointer-events: none;
        }

        .guest-emblem {
            width: 115px;
            height: 115px;
            border: 3px solid var(--gold);
            border-radius: 50%;
            background: rgba(255,255,255,.05);
            color: #e8d5a2;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
            font-weight: 800;
            margin-bottom: 28px;
            box-shadow: 0 0 0 7px rgba(180,154,84,.12);
        }

        .guest-brigade {
            color: #d9c48a;
            letter-spacing: 4px;
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .guest-brand h1 {
            font-size: 36px;
            font-weight: 800;
            letter-spacing: 1px;
            margin: 0;
        }

        .guest-line {
            width: 90px;
            height: 3px;
            background: var(--gold);
            margin: 25px auto;
        }

        .guest-brand h2 {
            font-size: 23px;
            line-height: 1.6;
            font-weight: 600;
            margin: 0;
        }

        .guest-slogan {
            font-size: 12px;
            letter-spacing: 2px;
            color: #b9c8b8;
            margin-top: 25px;
        }

        .guest-brand-footer {
            position: absolute;
            bottom: 25px;
            left: 0;
            right: 0;
            color: #b9c8b8;
            font-size: 12px;
            letter-spacing: 1px;
        }

        /* KHU VUC FORM */

        .guest-workspace {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px;
        }

        .guest-card {
            width: 100%;
            max-width: 470px;
            padding: 38px;
            border-radius: 16px;
            background: #ffffff;
            border: 1px solid var(--border);
            box-shadow: 0 15px 50px rgba(38,59,43,.08);
        }

        .guest-footer {
            text-align: center;
            font-size: 11px;
            color: var(--muted);
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid var(--border);
        }

        /* RESPONSIVE */

        @media (max-width: 850px) {

            .guest-layout {
                grid-template-columns: 1fr;
            }

            .guest-brand {
                padding: 35px 20px;
            }

            .guest-emblem {
                width: 70px;
                height: 70px;
                font-size: 25px;
                margin-bottom: 15px;
            }

            .guest-brand h1 {
                font-size: 25px;
            }

            .guest-brand h2 {
                font-size: 16px;
            }

            .guest-line {
                margin: 15px auto;
            }

            .guest-brand-footer,
            .guest-slogan {
                display: none;
            }

            .guest-workspace {
                padding: 25px 15px;
            }

            .guest-card {
                padding: 25px;
            }
        }

    </style>

    @stack('styles')

</head>

<body>

    <div class="guest-layout">

        <section class="guest-brand">

            <div class="guest-emblem">
                906
            </div>

            <div class="guest-brigade">
                TIỂU ĐOÀN 906
            </div>

            <h1>ĐẠI ĐỘI 25</h1>

            <div class="guest-line"></div>

            <h2>
                HỆ THỐNG QUẢN LÝ<br>
                TĂNG GIA SẢN XUẤT
            </h2>

            <div class="guest-slogan">
                CHÍNH XÁC · KHOA HỌC · HIỆU QUẢ
            </div>

            <div class="guest-brand-footer">
                PHẦN MỀM CHUYỂN ĐỔI SỐ
            </div>

        </section>

        <main class="guest-workspace">

            <div class="guest-card">

                @isset($slot)
                    {{ $slot }}
                @else
                    @yield('content')
                @endisset

                <div class="guest-footer">

                    Hệ thống quản lý nội bộ · Phiên bản 1.0

                    <div style="margin-top:6px">
                        © {{ date('Y') }} Tiểu đoàn 906
                    </div>

                </div>

            </div>

        </main>

    </div>

    @stack('scripts')

</body>

</html>
