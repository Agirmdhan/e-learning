<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hubungkan Telegram - RemindU</title>
    <style>
        body {
            font-family: system-ui, -apple-system, sans-serif;
            background: #f8fafc;
            margin: 0;
            padding: 2rem;
            line-height: 1.6;
        }
        .max-w-md {
            max-width: 480px;
            margin: 0 auto;
            background: #ffffff;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        h1 {
            margin-top: 0;
            font-size: 1.5rem;
            color: #111827;
        }
        p {
            color: #4b5563;
            margin-bottom: 1.5rem;
        }
        .alert {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 1rem;
            border-radius: 6px;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
            color: #92400e;
        }
        .btn {
            display: inline-block;
            background: #0088cc;
            color: #ffffff;
            padding: 0.875rem 1.5rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            border: none;
            cursor: pointer;
            font-size: 1rem;
            width: 100%;
            text-align: center;
        }
        .btn:hover {
            background: #0069a6;
        }
        .token-box {
            background: #f1f5f9;
            padding: 1rem;
            border-radius: 6px;
            font-family: ui-monospace, monospace;
            font-size: 0.875rem;
            word-break: break-all;
            margin-bottom: 1rem;
            border: 1px solid #e2e8f0;
        }
    </style>
</head>
<body>
    <div class="max-w-md">
        <h1>Hubungkan Akun Telegram</h1>
        <p>Klik tombol di bawah untuk menghubungkan akun Telegram Anda ke RemindU. Setelah terhubung, Anda akan menerima notifikasi tugas dan mata kuliah.</p>

        <div class="alert">
            <strong>Berlaku 10 menit.</strong> Token ini akan kadaluarsa setelah 10 menit. Jika lewat dari waktu tersebut, silakan minta token baru.
        </div>

        <div class="token-box">
            {{ $token }}
        </div>

        <a href="https://t.me/{{ $botUsername }}?start={{ $token }}" class="btn" target="_blank" rel="noopener noreferrer">
            📱 Hubungkan Telegram
        </a>

        <p style="margin-top: 1.5rem; font-size: 0.875rem; color: #6b7280;">
            Bot username: {{ '@'.$botUsername }}
        </p>
    </div>
</body>
</html>
