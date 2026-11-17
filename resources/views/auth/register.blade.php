<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Daftar - FUTURiSE</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px 20px;
            background: linear-gradient(135deg, #101d35, #1e4b83);
        }

        .register-container {
            width: 100%;
            max-width: 500px;
            background: white;
            padding: 40px;
            border-radius: 18px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
        }

        /* BRAND */

        .brand {
            text-align: center;
            margin-bottom: 30px;
        }

        .brand h1 {
            color: #17365f;
            font-size: 30px;
            letter-spacing: 2px;
        }

        .brand p {
            color: #718096;
            font-size: 13px;
            margin-top: 8px;
        }

        /* HEADING */

        .heading {
            color: #1a2e4c;
            font-size: 23px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #718096;
            font-size: 14px;
            line-height: 1.5;
            margin-bottom: 25px;
        }

        /* FORM */

        .form-group {
            margin-bottom: 19px;
        }

        label {
            display: block;
            color: #334155;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input,
        select {
            width: 100%;
            padding: 13px;
            border: 1px solid #d7dfeb;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
            background: white;
            color: #334155;
            transition: 0.2s;
        }

        input:focus,
        select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        input::placeholder {
            color: #a0aec0;
        }

        /* PASSWORD */

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 48px;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 30px;
            height: 30px;
            padding: 0;
            border: none;
            background: transparent;
            color: #64748b;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .toggle-password:hover {
            background: transparent;
            color: #2563eb;
        }

        .toggle-password svg {
            width: 20px;
            height: 20px;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        /* INFO */

        .hint {
            color: #718096;
            font-size: 12px;
            line-height: 1.5;
            margin-top: 7px;
        }

        .account-info {
            display: none;
            padding: 13px;
            border-radius: 8px;
            background: #eff6ff;
            color: #1e40af;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 19px;
        }

        #pic-category-group {
            display: none;
        }

        /* ERROR */

        .error-box {
            color: #dc2626;
            background: #fef2f2;
            padding: 13px;
            border-radius: 8px;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .error-box ul {
            padding-left: 20px;
            margin-top: 7px;
        }

        /* BUTTON */

        .submit-button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 8px;
            background: #2563eb;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .submit-button:hover {
            background: #1d4ed8;
        }

        /* LOGIN LINK */

        .login-link {
            text-align: center;
            margin-top: 25px;
            color: #64748b;
            font-size: 14px;
        }

        .login-link a {
            color: #2563eb;
            font-weight: bold;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        /* RESPONSIVE */

        @media (max-width: 480px) {
            .register-container {
                padding: 30px 24px;
            }

            .brand h1 {
                font-size: 27px;
            }
        }
    </style>
</head>

<body>

    <div class="register-container">

        <!-- BRAND -->

        <div class="brand">
            <h1>FUTURISE</h1>
            <p>Future Innovation and Creativity</p>
        </div>

        <!-- HEADING -->

        <h2 class="heading">Buat Akun Baru!</h2>

        <p class="subtitle">
            Daftarkan akunmu untuk bergabung dengan FUTURiSE.
        </p>

        <!-- VALIDATION ERROR -->

        @if ($errors->any())
            <div class="error-box">
                <strong>Registrasi gagal:</strong>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- REGISTER FORM -->

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- NAMA -->

            <div class="form-group">
                <label for="name">Nama Lengkap</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama lengkap"
                    required
                    autocomplete="name"
                >
            </div>

            <!-- EMAIL -->

            <div class="form-group">
                <label for="email">Alamat Email</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email kamu"
                    required
                    autocomplete="email"
                >
            </div>

            <!-- PHONE -->

            <div class="form-group">
                <label for="phone">Nomor HP</label>

                <input
                    type="tel"
                    id="phone"
                    name="phone"
                    value="{{ old('phone') }}"
                    placeholder="Contoh: 081234567890"
                    autocomplete="tel"
                >
            </div>

            <!-- ACCOUNT TYPE -->

            <div class="form-group">
                <label for="account_type">Jenis Akun</label>

                <select
                    id="account_type"
                    name="account_type"
                    required
                >
                    <option value="">Pilih jenis akun</option>

                    <option
                        value="pic"
                        @selected(old('account_type') === 'pic')
                    >
                        PIC
                    </option>

                    <option
                        value="public"
                        @selected(old('account_type') === 'public')
                    >
                        Public
                    </option>
                </select>
            </div>

            <!-- PIC INFORMATION -->

            <div class="account-info" id="pic-info">
                <strong>Informasi Akun PIC</strong><br>

                Akun PIC memerlukan verifikasi email dan
                persetujuan Admin sebelum dapat digunakan.
            </div>

            <!-- PIC CATEGORY -->

            <div
                class="form-group"
                id="pic-category-group"
            >
                <label for="pic_category">Kategori PIC</label>

                <select
                    id="pic_category"
                    name="pic_category"
                >
                    <option value="">Pilih kategori PIC</option>

                    <option
                        value="kampus-sekolah"
                        @selected(old('pic_category') === 'kampus-sekolah')
                    >
                        Kampus / Sekolah
                    </option>

                    <option
                        value="industri-sponsor"
                        @selected(old('pic_category') === 'industri-sponsor')
                    >
                        Industri / Sponsor
                    </option>

                    <option
                        value="publikasi"
                        @selected(old('pic_category') === 'publikasi')
                    >
                        Publikasi
                    </option>

                    <option
                        value="registrasi-layanan"
                        @selected(old('pic_category') === 'registrasi-layanan')
                    >
                        Registrasi / Layanan
                    </option>
                </select>
            </div>

            <!-- PASSWORD -->

            <div class="form-group">
                <label for="password">Kata Sandi</label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Buat kata sandi"
                        required
                        autocomplete="new-password"
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword('password', this)"
                        aria-label="Tampilkan kata sandi"
                        aria-pressed="false"
                    >
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>

                <p class="hint">
                    Buat kata sandi sesuai ketentuan keamanan akun.
                </p>
            </div>

            <!-- PASSWORD CONFIRMATION -->

            <div class="form-group">
                <label for="password_confirmation">
                    Konfirmasi Kata Sandi
                </label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Masukkan ulang kata sandi"
                        required
                        autocomplete="new-password"
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword('password_confirmation', this)"
                        aria-label="Tampilkan kata sandi"
                        aria-pressed="false"
                    >
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- SUBMIT -->

            <button type="submit" class="submit-button">
                Daftar Sekarang
            </button>

        </form>

        <!-- LOGIN LINK -->

        <div class="login-link">
            Sudah punya akun?

            <a href="{{ route('login') }}">
                Masuk Sekarang
            </a>
        </div>

    </div>

    <!-- JAVASCRIPT -->

    <script>
        // Menampilkan dan menyembunyikan password

        function togglePassword(inputId, button) {
            const input = document.getElementById(inputId);

            const isHidden = input.type === 'password';

            input.type = isHidden ? 'text' : 'password';

            button.setAttribute(
                'aria-pressed',
                isHidden ? 'true' : 'false'
            );

            button.setAttribute(
                'aria-label',
                isHidden
                    ? 'Sembunyikan kata sandi'
                    : 'Tampilkan kata sandi'
            );

            button.innerHTML = isHidden
                ? `
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M3 3l18 18"/>
                        <path d="M10.6 10.6a2 2 0 002.8 2.8"/>
                        <path d="M9.9 5.2A10.8 10.8 0 0112 5c6.4 0 10 7 10 7a14.7 14.7 0 01-3.1 3.9"/>
                        <path d="M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7c1.2 0 2.3-.2 3.3-.6"/>
                    </svg>
                `
                : `
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                `;
        }

        // Menampilkan kategori PIC sesuai jenis akun

        const accountType = document.getElementById('account_type');
        const categoryGroup = document.getElementById('pic-category-group');
        const categorySelect = document.getElementById('pic_category');
        const picInfo = document.getElementById('pic-info');

        function updatePicFields() {
            const isPic = accountType.value === 'pic';

            categoryGroup.style.display = isPic ? 'block' : 'none';
            picInfo.style.display = isPic ? 'block' : 'none';

            categorySelect.required = isPic;

            if (!isPic) {
                categorySelect.value = '';
            }
        }

        accountType.addEventListener('change', updatePicFields);

        // Menyesuaikan tampilan saat halaman pertama dibuka

        updatePicFields();
    </script>

</body>
</html>
