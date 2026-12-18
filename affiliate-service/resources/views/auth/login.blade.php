<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Bintang Agency</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .login-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            background-color: var(--ba-background, #FCF9F0);
            background-image:
                radial-gradient(640px 420px at 10% 8%, rgba(205, 227, 232, 0.55), transparent 65%),
                radial-gradient(580px 380px at 92% 94%, rgba(255, 248, 202, 0.65), transparent 65%);
        }

        .login-shell {
            width: 100%;
            max-width: 880px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.75rem;
            padding: 0.75rem;
            background: var(--ba-white, #FFFFFF);
            border: 1px solid var(--ba-border, #E6DCC8);
            border-radius: 28px;
            box-shadow: 0 24px 60px -28px rgba(45, 18, 13, 0.18);
            animation: loginEnter 0.4s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        /* ===== LEFT PANEL: CLEAN BURGUNDY BRAND ===== */
        .login-showcase {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 460px;
            padding: 2.25rem;
            border-radius: 20px;
            background: var(--ba-burgundy, #6B0B0C);
            color: var(--ba-cream, #FFF8CA);
            overflow: hidden;
        }

        /* Satu aksen cahaya halus saja supaya tidak ramai */
        .login-showcase::after {
            content: '';
            position: absolute;
            width: 280px;
            height: 280px;
            right: -90px;
            bottom: -90px;
            border-radius: 999px;
            background: radial-gradient(circle, rgba(205, 227, 232, 0.22) 0%, transparent 68%);
            pointer-events: none;
        }

        .showcase-brand,
        .showcase-content,
        .showcase-tags {
            position: relative;
            z-index: 1;
        }

        .showcase-brand {
            display: inline-flex;
            align-items: center;
            gap: 0.7rem;
        }

        .brand-mark {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: var(--ba-cream, #FFF8CA);
            color: var(--ba-burgundy, #6B0B0C);
            font-size: 1.1rem;
            font-weight: 800;
            flex-shrink: 0;
        }

        .brand-name {
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: -0.015em;
            color: var(--ba-cream, #FFF8CA);
        }

        .showcase-content {
            margin-block: auto;
            padding-block: 2.5rem 1.5rem;
        }

        .showcase-title {
            margin: 0;
            font-size: clamp(1.7rem, 2.7vw, 2.15rem);
            font-weight: 800;
            line-height: 1.16;
            letter-spacing: -0.03em;
            color: var(--ba-cream, #FFF8CA);
        }

        .showcase-title span {
            color: var(--ba-light-blue, #CDE3E8);
        }

        .showcase-desc {
            margin: 1rem 0 0;
            max-width: 30ch;
            font-size: 0.9rem;
            line-height: 1.65;
            color: rgba(255, 248, 202, 0.78);
        }

        .showcase-tags {
            display: flex;
            align-items: center;
            gap: 1.1rem;
            flex-wrap: wrap;
            font-size: 0.78rem;
            font-weight: 600;
            color: rgba(255, 248, 202, 0.85);
        }

        .showcase-tag {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
        }

        .tag-dot {
            width: 7px;
            height: 7px;
            border-radius: 999px;
            flex-shrink: 0;
        }

        .tag-dot--cream {
            background: var(--ba-cream, #FFF8CA);
        }

        .tag-dot--blue {
            background: var(--ba-light-blue, #CDE3E8);
        }

        .tag-dot--soft {
            background: rgba(255, 255, 255, 0.65);
        }

        /* ===== RIGHT PANEL: AIRY LOGIN FORM ===== */
        .login-panel {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 2.5rem 2.25rem 2rem;
        }

        .login-form-wrap {
            margin-block: auto;
            padding-block: 1rem;
        }

        .login-eyebrow {
            display: inline-block;
            margin-bottom: 0.9rem;
            padding: 0.3rem 0.72rem;
            border-radius: 999px;
            background: var(--ba-light-blue-soft, #EAF4F6);
            color: var(--ba-light-blue-ink, #1F4E59);
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.03em;
            text-transform: uppercase;
        }

        .login-heading {
            margin: 0;
            font-size: 1.7rem;
            font-weight: 800;
            letter-spacing: -0.03em;
            line-height: 1.2;
            color: var(--ba-chocolate, #2D120D);
        }

        .subtitle {
            margin: 0.55rem 0 2rem;
            color: var(--ba-muted, #6F5A54);
            font-size: 0.92rem;
            line-height: 1.55;
        }

        .login-button {
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.9rem 1.25rem;
            border: none;
            border-radius: 14px;
            background: var(--ba-burgundy, #6B0B0C);
            color: var(--ba-cream, #FFF8CA);
            font-size: 0.94rem;
            font-weight: 700;
            letter-spacing: -0.01em;
            cursor: pointer;
            box-shadow: 0 10px 22px -12px rgba(107, 11, 12, 0.55);
            transition: background-color 0.18s ease, transform 0.18s cubic-bezier(0.22, 1, 0.36, 1),
                box-shadow 0.18s ease;
        }

        .login-button:hover:not(:disabled) {
            background: var(--ba-burgundy-hover, #861415);
            transform: translateY(-1.5px);
            box-shadow: 0 14px 26px -12px rgba(107, 11, 12, 0.6);
        }

        .login-button:active:not(:disabled) {
            transform: translateY(0);
        }

        .login-button:disabled {
            opacity: 0.6;
            cursor: wait;
            transform: none;
        }

        .user-info-card {
            margin-top: 1rem;
            padding: 1rem 1.1rem;
            border-radius: 16px;
            background: var(--ba-cream-soft, #FFFCE2);
            border: 1px solid #EFE4B8;
        }

        .user-info-card p {
            margin: 0;
        }

        #username {
            font-size: 0.94rem;
            font-weight: 700;
            color: var(--ba-chocolate, #2D120D);
        }

        #user-role {
            margin-top: 0.2rem !important;
            font-size: 0.82rem;
            color: var(--ba-muted, #6F5A54);
        }

        .logout-button {
            margin-top: 0.9rem;
            background: var(--ba-white, #FFFFFF);
            color: var(--ba-burgundy, #6B0B0C);
            border: 1px solid var(--ba-danger-border, #E4B7B7);
            box-shadow: none;
        }

        .logout-button:hover:not(:disabled) {
            background: var(--ba-danger-bg, #F8E2E2);
            box-shadow: none;
        }

        .status {
            margin-top: 1rem;
            padding: 0.72rem 0.9rem;
            border-radius: 12px;
            background: #F4F7F8;
            color: #466066;
            font-size: 0.82rem;
            font-weight: 500;
            line-height: 1.45;
            display: flex;
            align-items: center;
            gap: 0.55rem;
        }

        .status::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 999px;
            background: var(--ba-burgundy, #6B0B0C);
            flex-shrink: 0;
            animation: statusPulse 1.8s ease-in-out infinite;
        }

        .footer {
            margin: 1.75rem 0 0;
            padding-top: 1rem;
            border-top: 1px solid var(--ba-border, #EDE6D6);
            color: #9A8882;
            font-size: 0.76rem;
            font-weight: 500;
            line-height: 1.5;
        }

        .footer strong {
            color: var(--ba-muted, #6F5A54);
            font-weight: 600;
        }

        [hidden] {
            display: none !important;
        }

        @keyframes loginEnter {
            from {
                opacity: 0;
                transform: translateY(12px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes statusPulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.35; }
        }

        @media (max-width: 780px) {
            .login-shell {
                grid-template-columns: 1fr;
                max-width: 440px;
                padding: 0.6rem;
                border-radius: 24px;
            }

            .login-showcase {
                min-height: auto;
                padding: 1.65rem;
                border-radius: 18px;
            }

            .showcase-content {
                padding-block: 1.5rem 1.25rem;
            }

            .showcase-desc {
                font-size: 0.86rem;
            }

            .login-panel {
                padding: 1.5rem 1.25rem 1.25rem;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .login-shell,
            .status::before {
                animation: none;
            }
        }
    </style>
</head>

<body class="login-page">

    <main class="login-shell" id="affiliate-login">

        <!-- Left Brand Panel -->
        <section class="login-showcase" aria-hidden="true">
            <div class="showcase-brand">
                <span class="brand-mark">B</span>
                <span class="brand-name">Bintang Agency</span>
            </div>

            <div class="showcase-content">
                <h2 class="showcase-title">
                    Kelola campaign &amp; creator dalam <span>satu workspace.</span>
                </h2>
                <p class="showcase-desc">
                    Pantau link, klik, dan transaksi affiliate dengan lebih rapi dari satu tempat.
                </p>
            </div>

            <div class="showcase-tags">
                <span class="showcase-tag">
                    <span class="tag-dot tag-dot--cream"></span>
                    SSO Keycloak
                </span>
                <span class="showcase-tag">
                    <span class="tag-dot tag-dot--blue"></span>
                    Smart Links
                </span>
                <span class="showcase-tag">
                    <span class="tag-dot tag-dot--soft"></span>
                    Live Monitoring
                </span>
            </div>
        </section>

        <!-- Right Login Form -->
        <section class="login-panel">
            <div class="login-form-wrap">
                <span class="login-eyebrow">Portal Affiliate</span>
                <h1 class="login-heading">Selamat datang kembali</h1>
                <p class="subtitle">
                    Masuk menggunakan akun Bintang Agency untuk melanjutkan.
                </p>

                <button id="login-button" type="button" class="login-button" hidden>
                    Masuk ke Akun
                </button>

                <div id="user-info" class="user-info-card" hidden>
                    <p id="username"></p>
                    <p id="user-role"></p>

                    <button id="logout-button"
                            type="button"
                            class="login-button logout-button">
                        Logout
                    </button>
                </div>

                <div id="login-status" class="status" role="status" aria-live="polite">
                    Menghubungkan ke sistem autentikasi...
                </div>
            </div>

            <p class="footer">
                © 2026 Bintang Agency · Realm <strong>bintang-agency</strong>
            </p>
        </section>

    </main>

</body>
</html>