
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - FUTURISE</title>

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
            color: #1e293b;
        }

        .navbar {
            width: 100%;
            padding: 22px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
        }

        .brand {
            font-size: 25px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .brand span {
            color: #60a5fa;
        }

        .logout-btn {
            background: transparent;
            color: white;
            border: 1px solid rgba(255,255,255,0.6);
            padding: 10px 22px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            transition: 0.3s;
        }

        .logout-btn:hover {
            background: white;
            color: #1e4b83;
        }

        .container {
            max-width: 1050px;
            margin: 55px auto;
            padding: 0 20px;
        }

        .welcome-card {
            background: white;
            padding: 45px;
            border-radius: 18px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }

        .subtitle {
            color: #2563eb;
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 2px;
            margin-bottom: 12px;
        }

        h1 {
            font-size: 32px;
            color: #142b4d;
            margin-bottom: 12px;
        }

        .description {
            color: #64748b;
            line-height: 1.7;
            margin-bottom: 30px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
            margin-top: 25px;
        }

        .info-box {
            background: #f1f5f9;
            padding: 22px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
        }

        .info-box small {
            display: block;
            color: #64748b;
            margin-bottom: 9px;
        }

        .info-box strong {
            color: #1e3a5f;
            font-size: 16px;
            overflow-wrap: anywhere;
        }

        .status {
            display: inline-block;
            padding: 7px 13px;
            border-radius: 20px;
            background: #dcfce7;
            color: #15803d;
            font-size: 13px;
            font-weight: bold;
        }

        .footer {
            text-align: center;
            color: rgba(255,255,255,0.7);
            font-size: 13px;
            margin: 30px 0;
        }

        @media (max-width: 600px) {
            .welcome-card {
                padding: 28px 22px;
            }

            h1 {
                font-size: 25px;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .navbar {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <div class="brand">FUTURI<span>SE</span></div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">
                Keluar
            </button>
        </form>
    </nav>

    <main class="container">
        <section class="welcome-card">

            <div class="subtitle">FUTURE INNOVATION AND CREATIVITY</div>

            <h1>Selamat Datang, {{ auth()->user()->name }}!</h1>

            <p class="description">
                Selamat datang di Dashboard FUTURISE.
                Kamu berhasil masuk ke dalam sistem.
                Silakan gunakan akunmu untuk mengakses layanan yang tersedia.
            </p>

            <div class="info-grid">

                <div class="info-box">
                    <small>Nama Pengguna</small>
                    <strong>{{ auth()->user()->name }}</strong>
                </div>

                <div class="info-box">
                    <small>Email</small>
                    <strong>{{ auth()->user()->email }}</strong>
                </div>

                <div class="info-box">
                    <small>Jenis Akun</small>
                    <strong>
                        {{ strtoupper(auth()->user()->account_type) }}
                    </strong>
                </div>

                <div class="info-box">
                    <small>Status Akun</small>
                    <span class="status">
                        {{ strtoupper(auth()->user()->account_status) }}
                    </span>
                </div>

                @if(auth()->user()->account_type === 'pic')
                    <div class="info-box">
                        <small>Kategori PIC</small>
                        <strong>
                            {{ auth()->user()->pic_category ?? '-' }}
                        </strong>
                    </div>
                @endif

            </div>

        </section>
    </main>

    <footer class="footer">
        © {{ date('Y') }} FUTURISE. All Rights Reserved.
    </footer>

</body>
</html>
