<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Monitoring - Bintang Agency</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .mon-login-body,
        .mon-login-body *,
        .mon-login-body *::before,
        .mon-login-body *::after {
            box-sizing: border-box;
        }

        .mon-login-body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background-color: var(--ba-background, #FCF9F0);
            background-image:
                radial-gradient(640px 420px at 8% 4%, rgba(205, 227, 232, 0.55), transparent 64%),
                radial-gradient(620px 380px at 94% 96%, rgba(255, 248, 202, 0.65), transparent 60%);
            background-attachment: fixed;
            color: var(--ba-chocolate, #2D120D);
            font-family: var(--font-sans, 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif);
            line-height: 1.5;
        }

        .mon-login-card {
            width: 100%;
            max-width: 440px;
            padding: 2.6rem 2.25rem 2.1rem;
            background: var(--ba-white, #FFFFFF);
            border: 1px solid var(--ba-border, #E6DCC8);
            border-radius: 26px;
            box-shadow: 0 22px 50px -30px rgba(45, 18, 13, 0.22);
            text-align: center;
        }

        .mon-brand-icon {
            width: 60px;
            height: 60px;
            margin: 0 auto 1.15rem;
            display: grid;
            place-items: center;
            border-radius: 18px;
            background: var(--ba-burgundy, #6B0B0C);
            color: var(--ba-cream, #FFF8CA);
            font-size: 1.75rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            box-shadow: 0 12px 24px -14px rgba(107, 11, 12, 0.72);
        }

        .mon-eyebrow {
            display: inline-flex;
            align-items: center;
            margin-bottom: 0.7rem;
            padding: 0.26rem 0.78rem;
            border-radius: 999px;
            background: var(--ba-cream, #FFF8CA);
            color: var(--ba-chocolate, #2D120D);
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .mon-title {
            margin: 0;
            color: var(--ba-chocolate, #2D120D);
            font-size: 1.65rem;
            font-weight: 800;
            letter-spacing: -0.03em;
            line-height: 1.18;
        }

        .mon-subtitle {
            margin: 0.55rem 0 1.85rem;
            color: var(--ba-muted, #6F5A54);
            font-size: 0.9rem;
            line-height: 1.6;
        }

        .mon-login-button {
            width: 100%;
            min-height: 48px;
            padding: 0.82rem 1.25rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            border: 1px solid transparent;
            border-radius: 14px;
            background: var(--ba-burgundy, #6B0B0C);
            color: var(--ba-cream, #FFF8CA);
            font: inherit;
            font-size: 0.92rem;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 10px 22px -14px rgba(107, 11, 12, 0.7);
            transition: background-color 0.18s ease, border-color 0.18s ease,
                transform 0.16s ease, box-shadow 0.18s ease;
        }

        .mon-login-button:hover:not(:disabled) {
            background: var(--ba-burgundy-hover, #861415);
            transform: translateY(-1px);
        }

        .mon-login-button:active:not(:disabled) {
            transform: translateY(0);
        }

        .mon-login-button:disabled {
            opacity: 0.65;
            cursor: wait;
        }

        .mon-user-card {
            margin-bottom: 0.25rem;
            padding: 1.1rem;
            border-radius: 18px;
            background: #FBF8F1;
            border: 1px solid #ECE3D1;
            text-align: left;
        }

        .mon-user-row {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            margin-bottom: 1rem;
        }

        .mon-user-avatar {
            width: 44px;
            height: 44px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            background: var(--ba-chocolate, #2D120D);
            color: var(--ba-cream, #FFF8CA);
            font-size: 1.05rem;
            font-weight: 800;
            flex-shrink: 0;
            text-transform: uppercase;
        }

        .mon-user-meta {
            min-width: 0;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 0.32rem;
        }

        .mon-username {
            margin: 0;
            font-size: 0.94rem;
            font-weight: 700;
            color: var(--ba-chocolate, #2D120D);
            overflow-wrap: anywhere;
        }

        .mon-logout-button {
            background: #F8E2E2;
            color: var(--ba-burgundy, #6B0B0C);
            border-color: #E4B7B7;
            box-shadow: none;
            min-height: 42px;
        }

        .mon-logout-button:hover:not(:disabled) {
            background: var(--ba-burgundy, #6B0B0C);
            color: var(--ba-white, #FFFFFF);
            border-color: var(--ba-burgundy, #6B0B0C);
        }

        .mon-status {
            margin-top: 1.25rem;
            padding: 0.78rem 0.95rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            border-radius: 12px;
            background: var(--ba-light-blue-soft, #EAF4F6);
            border: 1px solid #C8DFE4;
            color: var(--ba-light-blue-ink, #1F4E59);
            font-size: 0.82rem;
            font-weight: 600;
            line-height: 1.45;
            text-align: left;
        }

        .mon-status::before {
            content: '';
            width: 7px;
            height: 7px;
            border-radius: 999px;
            background: currentColor;
            opacity: 0.8;
            flex-shrink: 0;
        }

        .mon-footer {
            margin-top: 1.65rem;
            padding-top: 1.1rem;
            border-top: 1px solid #F0E8D9;
            color: #9A8882;
            font-size: 0.76rem;
        }

        [hidden] {
            display: none !important;
        }

        @media (max-width: 480px) {
            .mon-login-body {
                padding: 16px;
            }

            .mon-login-card {
                padding: 2rem 1.45rem 1.65rem;
                border-radius: 22px;
            }
        }
    </style>
</head>

<body class="mon-login-body">

    <main class="mon-login-card" id="affiliate-login">

        <div class="mon-brand-icon" aria-hidden="true">B</div>

        <span class="mon-eyebrow">Monitoring Service</span>

        <h1 class="mon-title">Bintang Agency</h1>

        <p class="mon-subtitle">
            Affiliate Management System
            <br>
            Silakan masuk untuk mengakses layanan monitoring.
        </p>

        <button id="login-button" type="button" class="mon-login-button" hidden>
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                <polyline points="10 17 15 12 10 7"/>
                <line x1="15" y1="12" x2="3" y2="12"/>
            </svg>
            Masuk ke Akun
        </button>

        <div id="user-info" class="mon-user-card" hidden>
            <div class="mon-user-row">
                <div id="user-avatar" class="mon-user-avatar" aria-hidden="true">B</div>
                <div class="mon-user-meta">
                    <p id="username" class="mon-username"></p>
                    <span id="user-role" class="ba-badge ba-badge-draft"></span>
                </div>
            </div>

            <button
                id="logout-button"
                type="button"
                class="mon-login-button mon-logout-button"
            >
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <polyline points="16 17 21 12 16 7"/>
                    <line x1="21" y1="12" x2="9" y2="12"/>
                </svg>
                Logout
            </button>
        </div>

        <div id="login-status" class="mon-status" role="status" aria-live="polite">
            Menghubungkan ke sistem autentikasi...
        </div>

        <div class="mon-footer">
            © 2026 Bintang Agency. All rights reserved.
        </div>

    </main>

</body>
</html>