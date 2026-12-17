
<x-guest-layout>

    <style>

        .login-heading {
            margin-bottom: 28px;
        }

        .login-line {
            width: 42px;
            height: 4px;
            border-radius: 4px;
            background: #b49a54;
            margin-bottom: 20px;
        }

        .login-heading h1 {
            margin: 0;
            font-size: 30px;
            font-weight: 800;
            color: #263b2b;
        }

        .login-heading p {
            color: #778278;
            font-size: 14px;
            margin-top: 10px;
            line-height: 1.6;
        }

        .login-field {
            margin-bottom: 20px;
        }

        .login-field label {
            display: block;
            margin-bottom: 9px;
            color: #344b35;
            font-size: 14px;
            font-weight: 600;
        }

        .login-input {
            width: 100%;
            height: 48px;
            padding: 12px 15px;
            border: 1px solid #dfe6de;
            border-radius: 7px;
            background: #f8faf7;
            font-size: 14px;
            color: #263329;
            outline: none;
            transition: .2s;
        }

        .login-input:focus {
            border-color: #344b35;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(52,75,53,.1);
        }

        .login-password {
            position: relative;
        }

        .login-password .login-input {
            padding-right: 65px;
        }

        .login-password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: #778278;
            cursor: pointer;
            font-size: 12px;
        }

        .login-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin: 24px 0;
            font-size: 13px;
        }

        .login-remember {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #778278;
            cursor: pointer;
        }

        .login-remember input {
            accent-color: #344b35;
        }

        .login-forgot {
            color: #344b35;
            text-decoration: none;
            font-weight: 600;
        }

        .login-forgot:hover {
            text-decoration: underline;
        }

        .login-submit {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 7px;
            background: #344b35;
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: .5px;
            cursor: pointer;
            transition: .2s;
        }

        .login-submit:hover {
            background: #263b2b;
            box-shadow: 0 5px 15px rgba(38,59,43,.15);
        }

        .login-error {
            color: #b34b42;
            font-size: 12px;
            margin-top: 7px;
        }

        .login-status {
            padding: 12px;
            border-radius: 6px;
            background: #edf2eb;
            color: #287447;
            margin-bottom: 18px;
            font-size: 13px;
        }

    </style>

    {{-- TIEU DE --}}

    <div class="login-heading">

        <div class="login-line"></div>

        <h1>ĐĂNG NHẬP</h1>

        <p>
            Chào mừng bạn đến với hệ thống quản lý
            tăng gia sản xuất.
        </p>

    </div>


    {{-- THONG BAO --}}

    @if(session('status'))

        <div class="login-status">
            {{ session('status') }}
        </div>

    @endif


    {{-- FORM DANG NHAP --}}

    <form method="POST" action="{{ route('login') }}">

        @csrf

        {{-- EMAIL --}}

        <div class="login-field">

            <label for="email">
                Tài khoản / Email
            </label>

            <input
                type="email"
                id="email"
                name="email"
                class="login-input"
                value="{{ old('email') }}"
                placeholder="Nhập địa chỉ email"
                autocomplete="username"
                required
                autofocus
            >

            @error('email')

                <div class="login-error">
                    {{ $message }}
                </div>

            @enderror

        </div>


        {{-- MAT KHAU --}}

        <div class="login-field">

            <label for="password">
                Mật khẩu
            </label>

            <div class="login-password">

                <input
                    type="password"
                    id="password"
                    name="password"
                    class="login-input"
                    placeholder="Nhập mật khẩu"
                    autocomplete="current-password"
                    required
                >

                <button
                    type="button"
                    id="togglePassword"
                    class="login-password-toggle"
                    aria-controls="password"
                    aria-pressed="false"
                >
                    Hiện
                </button>

            </div>

            @error('password')

                <div class="login-error">
                    {{ $message }}
                </div>

            @enderror

        </div>


        {{-- TUY CHON DANG NHAP --}}

        <div class="login-options">

            <label class="login-remember">

                <input
                    type="checkbox"
                    name="remember"
                    value="1"
                    @checked(old('remember'))
                >

                <span>Ghi nhớ đăng nhập</span>

            </label>

            @if(Route::has('password.request'))

                <a href="{{ route('password.request') }}"
                   class="login-forgot">

                    Quên mật khẩu?

                </a>

            @endif

        </div>


        {{-- NUT DANG NHAP --}}

        <button type="submit" class="login-submit">

            ĐĂNG NHẬP HỆ THỐNG

        </button>

    </form>


    <script>

        document.addEventListener('DOMContentLoaded', function () {

            const password = document.getElementById('password');

            const toggle = document.getElementById('togglePassword');

            toggle.addEventListener('click', function () {

                const show = password.type === 'password';

                password.type = show ? 'text' : 'password';

                toggle.textContent = show ? 'Ẩn' : 'Hiện';

                toggle.setAttribute('aria-pressed', String(show));

            });

        });

    </script>

</x-guest-layout>
