
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menunggu Persetujuan - FUTURISE</title>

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

        .pending-card {
            width: 100%;
            max-width: 460px;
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

        .icon-wrapper {
            width: 78px;
            height: 78px;
            margin: 0 auto 22px;
            border-radius: 50%;
            background: #fff7ed;
            color: #ea580c;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        h2 {
            color: #17365d;
            font-size: 23px;
            margin-bottom: 13px;
        }

        .description {
            color: #64748b;
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 22px;
        }

        .info-box {
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            padding: 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: left;
        }

        .info-box small {
            display: block;
            color: #64748b;
            font-size: 11px;
            margin-bottom: 7px;
        }

        .info-box strong {
            color: #1e3a5f;
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        .status {
            display: inline-block;
            background: #ffedd5;
            color: #c2410c;
            padding: 8px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 22px;
        }

        .notice {
            color: #64748b;
            font-size: 12px;
            line-height: 1.7;
            margin-bottom: 23px;
        }

        .logout-btn {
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

        .logout-btn:hover {
            background: #1d4ed8;
        }

        .footer {
            color: #94a3b8;
            font-size: 11px;
            margin-top: 25px;
        }

        @media (max-width: 480px) {
            .pending-card {
                padding: 30px 23px;
            }
        }
    </style>
</head>

<body>

    <main class="pending-card">

        <div class="brand">FUTURISE</div>
        <div class="tagline">Future Innovation and Creativity</div>

        <div class="icon-wrapper">
            <svg width="42" height="42" viewBox="0 0 24 24"
                fill="none" stroke="currentColor"
                stroke-width="1.7" stroke-linecap="round"
                stroke-linejoin="round">
                <circle cx="12" cy="12" r="9"/>
                <path d="M12 7v5l3 2"/>
            </svg>
        </div>

        <h2>Registrasi Berhasil!</h2>

        <p class="description">
            Email kamu sudah berhasil diverifikasi.
            Terima kasih telah mendaftar sebagai PIC
            di FUTURISE.
        </p>

        <div class="info-box">
            <small>Nama Pengguna</small>
            <strong>{{ auth()->user()->name }}</strong>
        </div>

        <div class="info-box">
            <small>Alamat Email</small>
            <strong>{{ auth()->user()->email }}</strong>
        </div>

        <div class="info-box">
            <small>Kategori PIC</small>
            <strong>{{ auth()->user()->pic_category ?? '-' }}</strong>
        </div>

        <div class="status">
            MENUNGGU PERSETUJUAN ADMIN
        </div>

        <p class="notice">
            Akun PIC kamu sedang menunggu persetujuan
            administrator FUTURISE. Kamu dapat masuk ke
            Dashboard setelah akun disetujui.
        </p>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">
                Keluar
            </button>
        </form>

        <div class="footer">
            © {{ date('Y') }} FUTURISE. All Rights Reserved.
        </div>

    </main>

</body>
</html>
