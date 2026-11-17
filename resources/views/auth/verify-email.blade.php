
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Email - FUTURISE</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #101d35, #1e4b83);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px;
        }

        .verification-card {
            width: 100%;
            max-width: 430px;
            background: white;
            padding: 40px;
            border-radius: 18px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.18);
            text-align: center;
        }

        .brand {
            color: #17365d;
            font-size: 23px;
            font-weight: bold;
            letter-spacing: 2px;
            margin-bottom: 7px;
        }

        .tagline {
            color: #64748b;
            font-size: 11px;
            margin-bottom: 30px;
        }

        .email-icon {
            width: 75px;
            height: 75px;
            margin: 0 auto 22px;
            border-radius: 50%;
            background: #eff6ff;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #2563eb;
        }

        h2 {
            color: #17365d;
            font-size: 22px;
            margin-bottom: 12px;
        }

        .description {
            color: #64748b;
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .email-address {
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            padding: 12px;
            border-radius: 8px;
            color: #1e3a5f;
            font-size: 13px;
            font-weight: bold;
            overflow-wrap: anywhere;
            margin-bottom: 22px;
        }

        .alert-success {
            background: #dcfce7;
            color: #15803d;
            padding: 12px;
            border-radius: 8px;
            font-size: 12px;
            margin-bottom: 18px;
            line-height: 1.5;
        }

        .primary-btn {
            display: block;
            width: 100%;
            padding: 13px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .primary-btn:hover {
            background: #1d4ed8;
        }

        .logout-btn {
            margin-top: 12px;
            width: 100%;
            padding: 12px;
            background: white;
            color: #2563eb;
            border: 1px solid #d7dfeb;
            border-radius: 7px;
            font-size: 13px;
            cursor: pointer;
            transition: 0.3s;
        }

        .logout-btn:hover {
            background: #eff6ff;
        }

        .help-text {
            color: #94a3b8;
            font-size: 11px;
            line-height: 1.6;
            margin-top: 23px;
        }

        @media (max-width: 480px) {
            .verification-card {
                padding: 30px 23px;
            }
        }
    </style>
</head>

<body>

    <div class="verification-card">

        <div class="brand">FUTURISE</div>
        <div class="tagline">Future Innovation and Creativity</div>

        <div class="email-icon">
            <svg width="38" height="38" viewBox="0 0 24 24"
                fill="none" stroke="currentColor"
                stroke-width="1.7" stroke-linecap="round"
                stroke-linejoin="round">
                <rect x="3" y="5" width="18" height="14" rx="2"/>
                <path d="m3 7 9 6 9-6"/>
            </svg>
        </div>

        <h2>Verifikasi Email</h2>

        <p class="description">
            Terima kasih sudah mendaftar di FUTURISE!
            Sebelum melanjutkan, silakan verifikasi alamat email
            kamu melalui tautan yang telah kami kirimkan.
        </p>

        <div class="email-address">
            {{ auth()->user()->email }}
        </div>

        @if (session('status') === 'verification-link-sent')
            <div class="alert-success">
                Email verifikasi baru berhasil dikirim.
                Silakan periksa kotak masuk email kamu.
            </div>
        @endif

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <button type="submit" class="primary-btn">
                Kirim Ulang Email Verifikasi
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="logout-btn">
                Keluar
            </button>
        </form>

        <p class="help-text">
            Tidak menerima email? Periksa folder Spam
            atau klik tombol kirim ulang di atas.
        </p>

    </div>

</body>
</html>
