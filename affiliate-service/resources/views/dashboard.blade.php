<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard - Bintang Agency</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>

        :root {
            --navy: #1F2A44;
            --navy-soft: #2B3854;
            --warm-beige: #E8DCC8;
            --soft-gold: #C6A75E;
            --gold-deep: #A9873F;
            --ink: #27334B;
            --muted: #7A8190;
            --line: #E9E3D9;
            --surface: #FFFFFF;
            --page: #F8F6F1;
            --shadow: 0 8px 24px rgba(31, 42, 68, 0.055);
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            background: var(--page);
            color: var(--ink);
            line-height: 1.55;
        }

        button,
        input {
            font: inherit;
        }

        .navbar {
            min-height: 76px;
            background: var(--navy);
            color: var(--surface);
            padding: 16px clamp(20px, 6vw, 88px);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            box-shadow: 0 4px 18px rgba(31, 42, 68, 0.12);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            font-size: 19px;
            font-weight: 700;
            letter-spacing: 0.02em;
        }

        .brand::before {
            content: "✦";
            color: var(--soft-gold);
            font-size: 22px;
            line-height: 1;
        }

        .logout {
            background: var(--soft-gold);
            color: var(--navy);
            border: 1px solid rgba(255, 255, 255, 0.16);
            padding: 10px 19px;
            border-radius: 9px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 700;
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .logout:hover {
            background: #D4B976;
            transform: translateY(-1px);
        }

        .container {
            width: min(100% - 48px, 1240px);
            margin: 38px auto 56px;
            padding: 0;
        }

        .welcome {
            margin-bottom: 23px;
        }

        .welcome h1 {
            margin: 0 0 5px;
            color: var(--navy);
            font-size: clamp(26px, 3vw, 33px);
            line-height: 1.2;
            font-weight: 750;
            letter-spacing: -0.035em;
        }

        .welcome p {
            margin: 0;
            color: var(--muted);
            font-size: 14px;
        }

        .identity {
            background: var(--surface);
            padding: 18px 22px;
            border-radius: 13px;
            margin-bottom: 28px;
            border: 1px solid var(--line);
            border-left: 4px solid var(--soft-gold);
            box-shadow: var(--shadow);
            color: var(--ink);
            font-size: 13px;
            line-height: 1.8;
        }

        .identity strong {
            color: var(--navy);
        }

        #admin-panel > h2,
        #creator-panel > h2 {
            margin: 0 0 18px;
            color: var(--navy);
            font-size: 21px;
            line-height: 1.3;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 17px;
            margin-top: 24px;
        }

        .menu-card {
            position: relative;
            display: block;
            overflow: hidden;
            background: var(--surface);
            padding: 23px 22px;
            border-radius: 14px;
            border: 1px solid var(--line);
            min-height: 145px;
            text-decoration: none;
            color: inherit;
            box-shadow: var(--shadow);
            transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .menu-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            bottom: 0;
            width: 4px;
            background: var(--soft-gold);
            transform: scaleY(0);
            transform-origin: center;
            transition: transform 0.2s ease;
        }

        .menu-card:hover {
            transform: translateY(-3px);
            border-color: #D9C79F;
            box-shadow: 0 12px 26px rgba(31, 42, 68, 0.09);
        }

        .menu-card:hover::before {
            transform: scaleY(1);
        }

        .menu-card h3 {
            margin: 0 0 8px;
            color: var(--navy);
            font-size: 16px;
            font-weight: 700;
        }

        .menu-card p {
            margin: 0;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.65;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
            margin: 20px 0 27px;
        }

        .stat-card {
            position: relative;
            overflow: hidden;
            background: var(--surface);
            padding: 21px 22px;
            border-radius: 14px;
            border: 1px solid var(--line);
            min-height: 112px;
            box-shadow: var(--shadow);
        }

        .stat-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, var(--soft-gold), var(--warm-beige));
        }

        .stat-label {
            color: var(--muted);
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.025em;
            margin-bottom: 10px;
        }

        .stat-value {
            font-size: 24px;
            line-height: 1.25;
            font-weight: 750;
            color: var(--navy);
            overflow-wrap: anywhere;
            letter-spacing: -0.025em;
        }

        .table-section {
            background: var(--surface);
            padding: 23px 24px;
            border-radius: 15px;
            border: 1px solid var(--line);
            margin-bottom: 22px;
            box-shadow: var(--shadow);
        }

        .table-section h3 {
            margin: 0;
            color: var(--navy);
            font-size: 16px;
            line-height: 1.4;
            font-weight: 700;
        }

        .table-section > p {
            margin: 8px 0 0;
            color: var(--muted);
            font-size: 13px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border-radius: 10px;
            scrollbar-width: thin;
            scrollbar-color: #D8CCB8 transparent;
        }

        .transaction-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-top: 17px;
            min-width: 700px;
        }

        .transaction-table th,
        .transaction-table td {
            padding: 13px 13px;
            border-bottom: 1px solid #EEEAE3;
            text-align: left;
            font-size: 12px;
            line-height: 1.5;
            vertical-align: middle;
        }

        .transaction-table th {
            background: #F2ECE1;
            color: #566078;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .transaction-table th:first-child {
            border-top-left-radius: 8px;
        }

        .transaction-table th:last-child {
            border-top-right-radius: 8px;
        }

        .transaction-table td {
            color: #485268;
            background: var(--surface);
            overflow-wrap: anywhere;
        }

        .transaction-table tbody tr:hover td {
            background: #FCFAF6;
        }

        .transaction-table tbody tr:last-child td {
            border-bottom: none;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-top: 20px;
        }

        .form-field {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-field label {
            color: #566078;
            font-size: 12px;
            font-weight: 700;
        }

        .form-field input {
            width: 100%;
            min-height: 44px;
            padding: 11px 13px;
            background: #FDFCF9;
            color: var(--navy);
            border: 1px solid #E3DDD2;
            border-radius: 9px;
            font: inherit;
            font-size: 13px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }

        .form-field input::placeholder {
            color: #A3A5AA;
        }

        .form-field input:focus {
            outline: none;
            background: #FFFFFF;
            border-color: var(--soft-gold);
            box-shadow: 0 0 0 3px rgba(198, 167, 94, 0.17);
        }

        .form-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 19px;
        }

        .primary-button {
            background: var(--navy);
            color: #FFFFFF;
            border: 1px solid var(--navy);
            padding: 12px 21px;
            border-radius: 9px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 700;
            transition: background 0.2s ease, border-color 0.2s ease, transform 0.2s ease;
        }

        .primary-button:hover:not(:disabled) {
            background: var(--navy-soft);
            border-color: var(--navy-soft);
            transform: translateY(-1px);
        }

        .primary-button:disabled {
            opacity: 0.6;
            cursor: wait;
        }

        .transaction-status {
            margin-top: 14px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.5;
        }

        .status {
            margin-top: 24px;
            padding: 10px 0;
            color: var(--muted);
            font-size: 12px;
        }

        #creator-panel > .stat-card {
            margin-bottom: 22px;
        }

        [hidden] {
            display: none !important;
        }

        @media (max-width: 760px) {
            .container {
                width: min(100% - 34px, 1240px);
                margin-top: 29px;
            }

            .stats-grid {
                grid-template-columns: repeat(auto-fit, minmax(155px, 1fr));
            }

            .table-section {
                padding: 19px;
            }
        }

        @media (max-width: 520px) {
            .navbar {
                min-height: 68px;
                padding: 13px 17px;
            }

            .brand {
                font-size: 16px;
            }

            .logout {
                padding: 9px 14px;
                font-size: 12px;
            }

            .container {
                width: calc(100% - 28px);
                margin-top: 24px;
                margin-bottom: 36px;
            }

            .identity {
                padding: 15px 17px;
                margin-bottom: 23px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 11px;
            }

            .stat-card {
                min-height: 102px;
                padding: 17px 15px;
            }

            .stat-label {
                font-size: 11px;
            }

            .stat-value {
                font-size: 21px;
            }

            .table-section {
                padding: 16px;
                margin-bottom: 17px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-actions,
            .form-actions button {
                width: 100%;
            }

            .form-actions button {
                justify-content: center;
            }

            .menu-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }
        }

    </style>
</head>

<body>

    <header class="navbar">
        <div class="brand">Bintang Agency</div>

        <button id="dashboard-logout" class="logout">
            Logout
        </button>
    </header>

    <main class="container" id="affiliate-dashboard">

        <section class="welcome">
            <h1>Dashboard</h1>
            <p>Affiliate Management System</p>
        </section>

        <section class="identity">
            <div id="dashboard-username">Memuat pengguna...</div>
            <div id="dashboard-role"></div>
        </section>

        <!-- DASHBOARD ADMIN -->

        <section id="admin-panel" hidden>

            <h2>Dashboard Admin</h2>

        <section class="table-section">

        <h3>Catat Transaksi Affiliate</h3>

        <p>
            Masukkan data transaksi affiliate untuk dicatat
            ke dalam sistem.
        </p>

        <form id="admin-transaction-form">

            <div class="form-grid">

                <div class="form-field">
                    <label for="admin-creator-id">
                        Creator ID
                    </label>

                    <input
                        type="text"
                        id="admin-creator-id"
                        name="creator_id"
                        placeholder="Contoh: CRT-001"
                        required
                    >
                </div>

                <div class="form-field">
                    <label for="admin-campaign-id">
                        Campaign ID
                    </label>

                    <input
                        type="text"
                        id="admin-campaign-id"
                        name="campaign_id"
                        placeholder="Contoh: CMP-001"
                        required
                    >
                </div>

                <div class="form-field">
                    <label for="admin-nominal">
                        Nominal Transaksi (Rp)
                    </label>

                    <input
                        type="number"
                        id="admin-nominal"
                        name="nominal_transaksi"
                        min="0"
                        step="1"
                        placeholder="500000"
                        required
                    >
                </div>

                <div class="form-field">
                    <label for="admin-nmv">
                        NMV (Rp)
                    </label>

                    <input
                        type="number"
                        id="admin-nmv"
                        name="nmv"
                        min="0"
                        step="1"
                        placeholder="500000"
                        required
                    >
                </div>

            </div>

            <div class="form-actions">

                <button
                    type="submit"
                    id="admin-submit-transaction"
                    class="primary-button"
                >
                    Simpan Transaksi
                </button>

            </div>

        </form>

        <div
            id="admin-transaction-form-status"
            class="transaction-status"
            role="status"
            aria-live="polite"
        >
        </div>

    </section>

            <div class="stats-grid" id="admin-stats">

                <div class="stat-card">
                    <div class="stat-label">Total Campaign</div>
                    <div class="stat-value" id="stat-total-campaign">-</div>
                </div>

                <div class="stat-card">
                    <div class="stat-label">Total Creator</div>
                    <div class="stat-value" id="stat-total-creator">-</div>
                </div>

                <div class="stat-card">
                    <div class="stat-label">Total Transaksi</div>
                    <div class="stat-value" id="stat-total-transaksi">-</div>
                </div>

                <div class="stat-card">
                    <div class="stat-label">Total Nominal Transaksi</div>
                    <div class="stat-value" id="stat-total-nominal">-</div>
                </div>

                <div class="stat-card">
                    <div class="stat-label">Total NMV</div>
                    <div class="stat-value" id="stat-total-nmv">-</div>
                </div>

            </div>


            <section class="table-section">
                <h3>Transaksi Affiliate Terbaru</h3>

                <div class="table-wrapper">
                    <table class="transaction-table">
                        <thead>
                            <tr>
                                <th>Transaction ID</th>
                                <th>Creator</th>
                                <th>Campaign</th>
                                <th>Nominal</th>
                                <th>NMV</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>

                        <tbody id="transaction-table-body">
                            <tr>
                                <td colspan="6">Memuat transaksi...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div id="transaction-status" class="transaction-status">
                    Memuat data transaksi...
                </div>
            </section>

            <div class="menu-grid">

                <a
    href="/campaigns"
    class="menu-card"
    style="display:block;text-decoration:none;color:inherit;cursor:pointer;"
>
    <h3>Campaign</h3>
    <p>Mengelola campaign dan informasi brand.</p>
</a>

                <a
                    href="/creators"
                    class="menu-card"
                    style="text-decoration:none;color:inherit;"
                >
                    <h3>Creator</h3>
                    <p>Mengelola data dan partisipasi creator.</p>
                </a>

                <a
                    href="/affiliate-links"
                    class="menu-card"
                    style="display:block;text-decoration:none;color:inherit;cursor:pointer;"
                >
                    <h3>Affiliate Link</h3>
                    <p>Membuat dan membagikan link affiliate kepada creator.</p>
                </a>

                <div class="menu-card">
                    <h3>Monitoring Transaksi</h3>
                    <p>Memantau seluruh transaksi affiliate.</p>
                </div>

            </div>

        </section>

        <!-- DASHBOARD CREATOR -->

        <section id="creator-panel" hidden>

            <h2>Dashboard Affiliate Creator</h2>

            <div class="identity">
                <strong>Creator ID:</strong>
                <span id="creator-id">Memuat identitas Creator...</span>
            </div>

            <div class="stats-grid">

                <div class="stat-card">
                    <div class="stat-label">Total Transaksi</div>
                    <div class="stat-value" id="creator-stat-total-transaksi">-</div>
                </div>

                <div class="stat-card">
                    <div class="stat-label">Total Nominal Transaksi</div>
                    <div class="stat-value" id="creator-stat-total-nominal">-</div>
                </div>

                <div class="stat-card">
                    <div class="stat-label">Total NMV</div>
                    <div class="stat-value" id="creator-stat-total-nmv">-</div>                </div>

                <div class="stat-card">
                    <div class="stat-label">Campaign Diikuti</div>
                    <div class="stat-value" id="creator-stat-total-campaign">-</div>
                </div>

            </div>

                <div class="stat-card">
                    <div class="stat-label">Total Klik Affiliate</div>
                    <div class="stat-value" id="creator-stat-total-klik">-</div>
                </div>

            <section class="table-section">

                <h3>Riwayat Transaksi Saya</h3>

                <div class="table-wrapper">
                    <table class="transaction-table">

                        <thead>
                            <tr>
                                <th>Transaction ID</th>
                                <th>Campaign ID</th>
                                <th>Nominal</th>
                                <th>NMV</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>

                        <tbody id="creator-transaction-table-body">
                            <tr>
                                <td colspan="5">Memuat transaksi...</td>
                            </tr>
                        </tbody>

                    </table>
                </div>

                <div id="creator-transaction-status" class="transaction-status">
                    Memuat data transaksi...
                </div>

            </section>

            <section class="table-section">
                <h3>Campaign Saya</h3>

                <div class="table-wrapper">
                    <table class="transaction-table">
                        <thead>
                            <tr>
                                <th>Nama Campaign</th>
                                <th>Campaign ID</th>
                                <th>Status</th>
                                <th>Periode</th>
                            </tr>
                        </thead>
                        <tbody id="creator-campaign-table-body">
                            <tr>
                                <td colspan="4">Memuat campaign...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div id="creator-campaign-status"
                     class="transaction-status">
                    Memuat campaign...
                </div>
            </section>

            <section class="table-section">
                <h3>Affiliate Link Saya</h3>

                <div class="table-wrapper">
                    <table class="transaction-table">
                        <thead>
                            <tr>
                                <th>Campaign</th>
                                <th>Affiliate Code</th>
                                <th>URL Affiliate</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="creator-link-table-body">
                            <tr>
                                <td colspan="5">Memuat affiliate link...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div id="creator-link-status"
                     class="transaction-status">
                    Memuat affiliate link...
                </div>
            </section>

        </section>

        <!-- RIWAYAT KLIK AFFILIATE -->

        <section class="table-section">

            <h3>Riwayat Klik Affiliate Saya</h3>

            <div class="table-wrapper">
                <table class="transaction-table">

                    <thead>
                        <tr>
                            <th>Click ID</th>
                            <th>Affiliate Code</th>
                            <th>Campaign ID</th>
                            <th>Waktu Klik</th>
                        </tr>
                    </thead>

                    <tbody id="creator-click-table-body">
                        <tr>
                            <td colspan="4">Memuat riwayat klik...</td>
                        </tr>
                    </tbody>

                </table>
            </div>

            <div
                id="creator-click-status"
                class="transaction-status"
            >
                Memuat data klik...
            </div>

        </section>

        <div id="dashboard-status" class="status">
            Memverifikasi identitas pengguna...
        </div>

    </main>

</body>
</html>
