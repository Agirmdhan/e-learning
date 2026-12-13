<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RemindU - Deadline Nggak Lewat Lagi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --maroon: #76202F;
            --navy: #0B1020;
            --bg-light: #FDF8F8;
            --maroon-light: #FFF1F1;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-light);
            color: var(--navy);
            overflow-x: hidden;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 8%;
            border-bottom: 1px solid rgba(11, 16, 32, 0.05);
            background: white;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            font-size: 24px;
            text-decoration: none;
        }

        .logo .remind { color: var(--navy); }
        .logo .u { color: var(--maroon); }

        nav {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .btn {
            padding: 12px 28px;
            border-radius: 50px;
            font-weight: 500;
            text-decoration: none;
            transition: 0.3s;
            cursor: pointer;
            border: none;
            font-size: 16px;
        }

        .btn-maroon {
            background-color: var(--maroon);
            color: white;
        }

        .btn-maroon:hover {
            opacity: 0.9;
        }

        .btn-outline {
            color: var(--navy);
            font-weight: 500;
        }

        .hero {
            display: flex;
            padding: 80px 8%;
            min-height: 80vh;
            align-items: center;
            gap: 40px;
        }

        .hero-left {
            flex: 1.2;
        }

        .hero-right {
            flex: 1;
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .label-pill {
            display: inline-block;
            background-color: var(--maroon-light);
            color: var(--maroon);
            padding: 8px 16px;
            border-radius: 50px;
            font-weight: 500;
            font-size: 14px;
            margin-bottom: 24px;
        }

        h1 {
            font-size: 72px;
        /* Phone Mockup */
        .phone-container {
            position: relative;
            transform: rotate(-5deg);
            z-index: 2;
        }

        .phone {
            width: 300px;
            height: 600px;
            background: #1a1a1a;
            border-radius: 40px;
            padding: 12px;
            box-shadow: 0 50px 100px -20px rgba(0,0,0,0.3);
            border: 4px solid #333;
        }

        .phone-screen {
            width: 100%;
            height: 100%;
            background: white;
            border-radius: 30px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            font-family: 'Inter', sans-serif;
        }

        .phone-header {
            background: #f5f5f5;
            padding: 15px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }

        .phone-header .bot-name {
            font-weight: 600;
            font-size: 14px;
        }

        .phone-header .bot-status {
            font-size: 10px;
            color: #888;
        }

        .chat-area {
            flex: 1;
            padding: 15px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            background: #e7ebf0;
        }

        .bubble {
            max-width: 85%;
            padding: 10px 12px;
            border-radius: 15px;
            font-size: 13px;
            position: relative;
            box-shadow: 0 1px 2px rgba(0,0,0,0.1);
        }

        .bubble-bot {
            background: white;
            align-self: flex-start;
            border-bottom-left-radius: 5px;
        }

        .bubble-time {
            font-size: 9px;
            color: #999;
            text-align: right;
            margin-top: 4px;
        }

        .timeline {
            position: absolute;
            left: -80px;
            top: 50%;
            transform: translateY(-50%);
            display: flex;
            flex-direction: column;
            gap: 60px;
            align-items: center;
            z-index: 1;
        }

        .timeline-item {
            font-size: 14px;
            font-weight: 600;
            color: rgba(11, 16, 32, 0.3);
            position: relative;
        }

        .timeline-item.active {
            color: var(--maroon);
        }

        .timeline-line {
            position: absolute;
            width: 2px;
            height: 240px;
            background: rgba(11, 16, 32, 0.05);
            top: 10px;
            z-index: -1;
        }

        .floating-icon {
            position: absolute;
<body>
    <header>
        <a href="/" class="logo">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#76202F" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
            <span class="remind">Remind</span><span class="u">U</span>
        </a>
        <nav>
            @guest
                <a href="{{ route('register') }}" class="btn btn-outline">Daftar</a>
                <a href="{{ route('login') }}" class="btn btn-maroon">Masuk</a>
            @else
                <a href="{{ route('home') }}" class="btn btn-maroon">Buka Dashboard</a>
            @endguest
        </nav>
    </header>

    <section class="hero">
        <div class="hero-left">
            <div class="label-pill">Pengingat Deadline Otomatis</div>
            <h1><span>Deadline</span> nggak lewat lagi.</h1>
            <p class="hero-text">
                RemindU otomatis mengirimkan pengingat deadline tugas langsung ke Telegram kamu, tepat waktu dan tanpa ribet.
            </p>
            
            @guest
                <a href="{{ route('login') }}" class="btn btn-maroon" style="padding: 16px 40px; font-size: 18px;">Masuk Sekarang →</a>
            @else
                <a href="{{ route('home') }}" class="btn btn-maroon" style="padding: 16px 40px; font-size: 18px;">Buka Dashboard →</a>
            @endguest

            <div class="hero-footer-text">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 2L11 13"></path><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
                Terhubung langsung dengan Telegram Bot
            </div>
        </div>

        <div class="hero-right">
            <div class="timeline">
                <div class="timeline-line"></div>
                <div class="timeline-item">1 Hari</div>
                <div class="timeline-item">12 Jam</div>
                <div class="timeline-item">1 Jam</div>
                <div class="timeline-item active">10 Menit</div>
            </div>

            <div class="phone-container">
                <div class="phone">
                    <div class="phone-screen">
                        <div class="phone-header">
                            <div class="bot-name">RemindU Bot</div>
                            <div class="bot-status">bot</div>
                        </div>
                        <div class="chat-area">
                            <div class="bubble bubble-bot">
                                🔔 <b>H-1 Hari</b><br>
                                Tugas "Web Design" segera berakhir.
                                <div class="bubble-time">09:00</div>
                            </div>
                            <div class="bubble bubble-bot">
                                ⏰ <b>H-12 Jam</b><br>
                                Jangan lupa kumpulkan tugas ya!
                                <div class="bubble-time">21:00</div>
                            </div>
                            <div class="bubble bubble-bot">
                                ⚠️ <b>H-1 Jam</b><br>
                                Deadline hampir habis!
                                <div class="bubble-time">08:00</div>
                            </div>
                            <div class="bubble bubble-bot" style="border-left: 4px solid var(--maroon);">
                                🚨 <b>Tinggal 10 Menit</b><br>
                                Kumpulkan SEKARANG!
                                <div class="bubble-time">08:50</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Floating Icons -->
                <div class="floating-icon" style="top: 10%; right: -20px;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--maroon)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
                </div>
                <div class="floating-icon" style="bottom: 20%; left: -40px; animation-delay: 1s;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#0088cc" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                </div>
                <div class="floating-icon" style="top: 50%; right: -40px; animation-delay: 2s;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#ff9800" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                </div>
            </div>
        </div>
    </section>
</body>
</html>

            background: white;
            padding: 15px;
            border-radius: 15px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
            z-index: 3;
            animation: float 4s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        @media (max-width: 1024px) {
            h1 { font-size: 56px; }
            .hero { flex-direction: column; text-align: center; padding-top: 40px; }
            .hero-text { margin-left: auto; margin-right: auto; }
            .timeline { display: none; }
            .hero-footer-text { justify-content: center; }
        }

        @media (max-width: 600px) {
            h1 { font-size: 40px; }
            header { padding: 15px 5%; }
            nav .btn-outline { display: none; }
        }
    </style>
</head>

            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 24px;
        }

        h1 span {
            color: var(--maroon);
        }

        .hero-text {
            font-size: 18px;
            line-height: 1.6;
            color: rgba(11, 16, 32, 0.7);
            margin-bottom: 40px;
            max-width: 500px;
        }

        .hero-footer-text {
            margin-top: 20px;
            font-size: 14px;
            color: rgba(11, 16, 32, 0.5);
            display: flex;
            align-items: center;
            gap: 8px;
        }

