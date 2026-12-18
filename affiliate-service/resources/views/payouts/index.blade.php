<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pencairan Dana - Bintang Agency</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .payout-body {
            margin: 0;
            min-height: 100vh;
            background-color: var(--ba-background, #FCF9F0);
            background-image:
                radial-gradient(640px 420px at 6% 0%, rgba(205, 227, 232, 0.45), transparent 65%),
                radial-gradient(620px 380px at 96% 4%, rgba(255, 248, 202, 0.55), transparent 62%);
            background-attachment: fixed;
            color: var(--ba-chocolate, #2D120D);
            font-family: var(--font-sans, 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif);
            line-height: 1.5;
        }

        /* ===== STICKY CLEAN NAVBAR ===== */
        .payout-navbar {
            position: sticky;
            top: 0;
            z-index: 40;
            background: rgba(252, 249, 240, 0.88);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--ba-border, #E6DCC8);
        }

        .payout-navbar-inner {
            width: min(100% - 40px, 1220px);
            margin-inline: auto;
            min-height: 70px;
            padding-block: 0.55rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .payout-brand {
            display: inline-flex;
            align-items: center;
            gap: 0.7rem;
            text-decoration: none;
            color: var(--ba-chocolate, #2D120D);
            font-size: 1.02rem;
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        .payout-brand-mark {
            width: 36px;
            height: 36px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: var(--ba-burgundy, #6B0B0C);
            color: var(--ba-cream, #FFF8CA);
            font-size: 1.05rem;
            font-weight: 800;
            flex-shrink: 0;
        }

        .payout-nav-links {
            display: flex;
            align-items: center;
            gap: 0.25rem;
            padding: 0.28rem;
            border-radius: 999px;
            background: var(--ba-white, #FFFFFF);
            border: 1px solid var(--ba-border, #E6DCC8);
        }

        .payout-nav-link {
            padding: 0.4rem 0.88rem;
            border-radius: 999px;
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--ba-muted, #6F5A54);
            text-decoration: none;
            white-space: nowrap;
            transition: background-color 0.16s ease, color 0.16s ease;
        }

        .payout-nav-link:hover {
            background: var(--ba-light-blue-soft, #EAF4F6);
            color: var(--ba-chocolate, #2D120D);
        }

        .payout-nav-link.is-active {
            background: var(--ba-chocolate, #2D120D);
            color: var(--ba-cream, #FFF8CA);
            font-weight: 700;
        }

        .payout-logout {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.54rem 0.98rem;
            border-radius: 12px;
            border: 1px solid #E4C9C9;
            background: var(--ba-white, #FFFFFF);
            color: var(--ba-burgundy, #6B0B0C);
            font: inherit;
            font-size: 0.84rem;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.18s ease, border-color 0.18s ease, transform 0.16s ease;
        }

        .payout-logout:hover {
            background: #F8E2E2;
            border-color: var(--ba-burgundy, #6B0B0C);
            transform: translateY(-1px);
        }

        /* ===== LAYOUT & HERO ===== */
        .payout-container {
            width: min(100% - 40px, 1220px);
            margin: 2rem auto 3.5rem;
        }

        .payout-hero {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 1.25rem;
            flex-wrap: wrap;
            margin-bottom: 1.35rem;
        }

        .payout-eyebrow {
            display: inline-flex;
            align-items: center;
            margin-bottom: 0.65rem;
            padding: 0.28rem 0.75rem;
            border-radius: 999px;
            background: var(--ba-cream, #FFF8CA);
            color: var(--ba-chocolate, #2D120D);
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.03em;
            text-transform: uppercase;
        }

        .payout-title {
            margin: 0;
            font-size: clamp(1.6rem, 2.7vw, 2.15rem);
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -0.035em;
            color: var(--ba-chocolate, #2D120D);
        }

        .payout-subtitle {
            margin: 0.35rem 0 0;
            color: var(--ba-muted, #6F5A54);
            font-size: 0.92rem;
        }

        /* ===== STATUS NOTICE ===== */
        .payout-notice {
            display: flex;
            align-items: center;
            gap: 0.55rem;
            padding: 0.78rem 1rem;
            border-radius: 14px;
            margin-bottom: 1.25rem;
            background: var(--ba-light-blue-soft, #EAF4F6);
            border: 1px solid #C8DFE4;
            color: var(--ba-light-blue-ink, #1F4E59);
            font-size: 0.84rem;
            font-weight: 600;
            line-height: 1.45;
        }

        .payout-notice::before {
            content: '';
            width: 7px;
            height: 7px;
            border-radius: 999px;
            background: currentColor;
            opacity: 0.75;
            flex-shrink: 0;
        }

        /* ===== STAT MINI CARDS ===== */
        .payout-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 0.9rem;
            margin-bottom: 1.35rem;
        }

        .payout-stat-card {
            background: var(--ba-white, #FFFFFF);
            border: 1px solid var(--ba-border, #E6DCC8);
            border-radius: 18px;
            padding: 1.05rem 1.2rem;
            box-shadow: 0 10px 24px -20px rgba(45, 18, 13, 0.14);
        }

        .payout-stat-label {
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--ba-muted, #6F5A54);
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        .payout-stat-value {
            margin-top: 0.3rem;
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--ba-chocolate, #2D120D);
            letter-spacing: -0.02em;
        }

        /* ===== PANELS ===== */
        .payout-panel {
            background: var(--ba-white, #FFFFFF);
            border: 1px solid var(--ba-border, #E6DCC8);
            border-radius: 22px;
            padding: 1.45rem;
            margin-bottom: 1.35rem;
            box-shadow: 0 12px 30px -22px rgba(45, 18, 13, 0.14);
        }

        .payout-panel-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 1.2rem;
        }

        .payout-panel-title-wrap {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            flex-wrap: wrap;
        }

        .payout-panel-head h2 {
            margin: 0;
            font-size: 1.08rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--ba-chocolate, #2D120D);
        }

        .payout-panel-desc {
            margin: 0.22rem 0 0;
            font-size: 0.84rem;
            color: var(--ba-muted, #6F5A54);
        }

        .payout-pill-note {
            display: inline-flex;
            align-items: center;
            padding: 0.26rem 0.72rem;
            border-radius: 999px;
            background: var(--ba-cream-soft, #FFFCE2);
            border: 1px solid #EFE4B3;
            color: var(--ba-chocolate, #2D120D);
            font-size: 0.73rem;
            font-weight: 700;
            white-space: nowrap;
        }

        /* ===== BUTTONS ===== */
        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.42rem;
            padding: 0.64rem 1.15rem;
            border-radius: 12px;
            border: 1px solid transparent;
            font: inherit;
            font-size: 0.85rem;
            font-weight: 700;
            line-height: 1.2;
            cursor: pointer;
            text-decoration: none;
            white-space: nowrap;
            transition: background-color 0.18s ease, border-color 0.18s ease,
                color 0.18s ease, transform 0.16s ease;
        }

        .button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .primary {
            background: var(--ba-burgundy, #6B0B0C);
            color: var(--ba-cream, #FFF8CA);
            box-shadow: 0 8px 18px -12px rgba(107, 11, 12, 0.65);
        }

        .primary:hover:not(:disabled) {
            background: var(--ba-burgundy-hover, #861415);
            transform: translateY(-1px);
        }

        .secondary {
            background: var(--ba-white, #FFFFFF);
            color: var(--ba-chocolate, #2D120D);
            border-color: #DED3BE;
        }

        .secondary:hover:not(:disabled) {
            background: var(--ba-light-blue-soft, #EAF4F6);
            border-color: #A9CCD4;
            transform: translateY(-1px);
        }

        /* ===== FORMS ===== */
        .payout-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1rem;
        }

        .payout-field {
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
        }

        .payout-field.full {
            grid-column: 1 / -1;
        }

        .payout-field > label {
            font-size: 0.78rem;
            font-weight: 700;
            color: var(--ba-chocolate, #2D120D);
        }

        .payout-field-hint {
            font-size: 0.74rem;
            color: var(--ba-muted, #6F5A54);
        }

        .payout-body input[type="number"],
        .payout-body input[type="search"],
        .payout-body select,
        .payout-body textarea {
            width: 100%;
            min-height: 42px;
            padding: 0.6rem 0.88rem;
            border-radius: 12px;
            border: 1px solid #DED3BE;
            background: #FDFBF6;
            color: var(--ba-chocolate, #2D120D);
            font: inherit;
            font-size: 0.88rem;
            outline: none;
            transition: border-color 0.16s ease, box-shadow 0.16s ease, background-color 0.16s ease;
        }

        .payout-body textarea {
            min-height: 82px;
            resize: vertical;
        }

        .payout-body input:focus,
        .payout-body select:focus,
        .payout-body textarea:focus {
            background: var(--ba-white, #FFFFFF);
            border-color: var(--ba-burgundy, #6B0B0C);
            box-shadow: 0 0 0 3px rgba(205, 227, 232, 0.75);
        }

        .payout-form-actions {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            flex-wrap: wrap;
            margin-top: 1.2rem;
            padding-top: 1.1rem;
            border-top: 1px solid #EFE7D8;
        }

        #payout-form-status {
            margin: 0.9rem 0 0;
            padding: 0.68rem 0.92rem;
            border-radius: 12px;
            background: #F4F7F8;
            color: #466066;
            font-size: 0.82rem;
            font-weight: 600;
        }

        #payout-form-status:empty {
            display: none;
        }

        /* ===== FILTER TOOLBAR ===== */
        .payout-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.65rem;
            flex-wrap: wrap;
            padding: 0.75rem;
            margin-bottom: 0.9rem;
            border-radius: 14px;
            background: #FBF8F1;
            border: 1px solid #ECE3D1;
        }

        .payout-toolbar-search {
            position: relative;
            flex: 1 1 240px;
            min-width: 200px;
        }

        .payout-toolbar-search svg {
            position: absolute;
            left: 0.8rem;
            top: 50%;
            transform: translateY(-50%);
            color: #9A8882;
            pointer-events: none;
        }

        .payout-body .payout-toolbar-search input[type="search"] {
            min-height: 38px;
            padding: 0.45rem 0.85rem 0.45rem 2.3rem;
            background: var(--ba-white, #FFFFFF);
            font-size: 0.84rem;
        }

        .payout-toolbar-filters {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .payout-body .payout-toolbar-filters select {
            width: auto;
            min-width: 140px;
            min-height: 38px;
            padding: 0.4rem 0.78rem;
            background: var(--ba-white, #FFFFFF);
            font-size: 0.82rem;
            font-weight: 600;
        }

        .payout-btn-reset {
            min-height: 38px;
            padding: 0.4rem 0.85rem;
            border-radius: 10px;
            border: 1px solid #DED3BE;
            background: var(--ba-white, #FFFFFF);
            color: var(--ba-muted, #6F5A54);
            font: inherit;
            font-size: 0.8rem;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.16s ease, color 0.16s ease, border-color 0.16s ease;
        }

        .payout-btn-reset:hover {
            background: var(--ba-light-blue-soft, #EAF4F6);
            color: var(--ba-chocolate, #2D120D);
            border-color: #B4D0D7;
        }

        /* ===== TABLE ===== */
        .payout-table-wrapper {
            width: 100%;
            overflow-x: auto;
            border-radius: 14px;
            border: 1px solid #EDE5D6;
            background: var(--ba-white, #FFFFFF);
        }

        .payout-table {
            width: 100%;
            min-width: 860px;
            border-collapse: collapse;
            text-align: left;
            font-size: 0.84rem;
        }

        .payout-table thead th {
            padding: 0.8rem 0.95rem;
            background: #F6F1E6;
            color: var(--ba-chocolate, #2D120D);
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            white-space: nowrap;
            border-bottom: 1px solid #E6DCC8;
        }

        .payout-table tbody td {
            padding: 0.85rem 0.95rem;
            border-bottom: 1px solid #F1EAE0;
            color: #46322D;
            vertical-align: middle;
        }

        .payout-table tbody tr:last-child td {
            border-bottom: none;
        }

        .payout-table tbody tr:hover td {
            background: rgba(205, 227, 232, 0.22);
        }

        .payout-table td .button {
            padding: 0.36rem 0.72rem;
            border-radius: 9px;
            font-size: 0.75rem;
            box-shadow: none;
        }

        .payout-table td .button + .button {
            margin-left: 0.3rem;
        }

        /* ===== PAGINATION ===== */
        .payout-table-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            flex-wrap: wrap;
            margin-top: 0.9rem;
        }

        .payout-table-status {
            color: var(--ba-muted, #6F5A54);
            font-size: 0.8rem;
            font-weight: 500;
        }

        .payout-pagination {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            flex-wrap: wrap;
        }

        .payout-page-btn {
            min-width: 34px;
            height: 34px;
            padding-inline: 0.65rem;
            border-radius: 10px;
            border: 1px solid #E2D7C3;
            background: var(--ba-white, #FFFFFF);
            color: var(--ba-chocolate, #2D120D);
            font: inherit;
            font-size: 0.78rem;
            font-weight: 700;
            cursor: pointer;
        }

        .payout-page-btn.is-active {
            background: var(--ba-chocolate, #2D120D);
            color: var(--ba-cream, #FFF8CA);
            border-color: var(--ba-chocolate, #2D120D);
        }

        .payout-page-btn:disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }

        [hidden] {
            display: none !important;
        }

        .payout-body select:disabled {
            background: #F4EFE4;
            color: #9A8882;
            cursor: not-allowed;
        }

        @media (max-width: 780px) {
            .payout-nav-links {
                order: 3;
                width: 100%;
                overflow-x: auto;
                justify-content: flex-start;
            }

            .payout-stats {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 650px) {
            .payout-navbar-inner,
            .payout-container {
                width: calc(100% - 28px);
            }

            .payout-panel {
                padding: 1.15rem;
                border-radius: 18px;
            }

            .payout-form-grid {
                grid-template-columns: 1fr;
            }

            .payout-hero,
            .payout-panel-head {
                align-items: flex-start;
                flex-direction: column;
            }

            .payout-toolbar-filters {
                width: 100%;
            }

            .payout-body .payout-toolbar-filters select {
                flex: 1 1 120px;
            }
        }
    </style>
</head>

<body class="payout-body">

<div id="payout-management-page">

    <header class="payout-navbar">
        <div class="payout-navbar-inner">
            <a href="/dashboard" class="payout-brand">
                <span class="payout-brand-mark" aria-hidden="true">B</span>
                <span>Bintang Agency</span>
            </a>

            <nav class="payout-nav-links" aria-label="Navigasi utama">
                <a href="/dashboard" class="payout-nav-link">Dashboard</a>
                <a href="/campaigns" class="payout-nav-link">Campaign</a>
                <a href="/creators" class="payout-nav-link">Creator</a>
                <a href="/affiliate-links" class="payout-nav-link">Affiliate Link</a>
                <a href="/payouts" class="payout-nav-link is-active" aria-current="page">Pencairan</a>
                <a href="/brands" class="creator-nav-link">Brand &amp; Produk</a>
            </nav>

            <button
                type="button"
                class="payout-logout"
                id="payout-logout"
            >
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <polyline points="16 17 21 12 16 7"/>
                    <line x1="21" y1="12" x2="9" y2="12"/>
                </svg>
                Logout
            </button>
        </div>
    </header>

    <main class="payout-container">

        <section class="payout-hero">
            <div>
                <span class="payout-eyebrow">Admin Workspace</span>
                <h1 class="payout-title">Pencairan Dana</h1>
                <p class="payout-subtitle">
                    Catat dan kelola pencairan dana affiliate Creator dengan batas minimal Rp 10.000 dan maksimal Rp 10.000.000 per transaksi.
                </p>
            </div>

            <a href="/dashboard" class="button secondary">
                &larr; Kembali ke Dashboard
            </a>
        </section>

        <div
            id="payout-page-status"
            class="payout-notice"
            role="status"
            aria-live="polite"
        >
            Memuat Pencairan Dana...
        </div>

        <div id="payout-content">

            <!-- RINGKASAN SINGKAT -->
            <section class="payout-stats">
                <div class="payout-stat-card">
                    <div class="payout-stat-label">Total Dicairkan (Paid)</div>
                    <div class="payout-stat-value" id="payout-stat-paid">Rp 0</div>
                </div>
                <div class="payout-stat-card">
                    <div class="payout-stat-label">Menunggu (Pending)</div>
                    <div class="payout-stat-value" id="payout-stat-pending">0</div>
                </div>
                <div class="payout-stat-card">
                    <div class="payout-stat-label">Batas Maksimal / Transaksi</div>
                    <div class="payout-stat-value">Rp 10.000.000</div>
                </div>
            </section>

            <!-- FORM PENCAIRAN -->
            <section class="payout-panel" id="payout-form-panel">
                <div class="payout-panel-head">
                    <div>
                        <h2 id="payout-form-title">Catat Pencairan Baru</h2>
                        <p class="payout-panel-desc" id="payout-form-desc">Isi detail pencairan untuk Creator yang terdaftar di Bintang Agency.</p>
                    </div>
                    <span class="payout-pill-note">Min Rp 10rb &middot; Max Rp 10jt</span>
                </div>

                <form id="payout-form">
                    <div class="payout-form-grid">

                        <div class="payout-field">
                            <label for="payout-creator">Creator</label>
                            <select id="payout-creator" required>
                                <option value="">Memuat Creator...</option>
                            </select>
                        </div>

                        <div class="payout-field">
                            <label for="payout-amount">Nominal Pencairan (IDR)</label>
                            <input
                                id="payout-amount"
                                type="number"
                                min="10000"
                                max="10000000"
                                step="1"
                                placeholder="Contoh: 250000"
                                required
                            >
                            <span class="payout-field-hint">Minimal Rp 10.000 dan maksimal Rp 10.000.000 per transaksi.</span>
                        </div>

                        <div class="payout-field">
                            <label for="payout-method">Metode Pembayaran</label>
                            <select id="payout-method" required>
                                <option value="Transfer Bank">Transfer Bank</option>
                                <option value="SeaBank">SeaBank</option>
                                <option value="E-Wallet">E-Wallet</option>
                            </select>
                        </div>

                        <div class="payout-field">
                            <label for="payout-status">Status Awal</label>
                            <select id="payout-status" required>
                                <option value="pending">Pending</option>
                                <option value="paid">Paid</option>
                                <option value="rejected">Rejected</option>
                            </select>
                        </div>

                        <div class="payout-field full">
                            <label for="payout-notes">Catatan / Referensi (Opsional)</label>
                            <textarea
                                id="payout-notes"
                                maxlength="500"
                                placeholder="Contoh: Nomor referensi transfer atau periode campaign..."
                            ></textarea>
                        </div>

                    </div>

                    <div class="payout-form-actions">
                        <button type="submit" id="payout-submit" class="button primary">
                            Simpan Pencairan
                        </button>
                        <button type="button" id="payout-cancel" class="button secondary" hidden>
                            Batal Edit
                        </button>
                    </div>

                    <p id="payout-form-status" role="status"></p>
                </form>
            </section>

            <!-- DAFTAR PENCAIRAN -->
            <section class="payout-panel">
                <div class="payout-panel-head">
                    <div>
                        <div class="payout-panel-title-wrap">
                            <h2>Riwayat Pencairan Dana</h2>
                            <span class="payout-pill-note" id="payout-total-badge">Semua Data</span>
                        </div>
                        <p class="payout-panel-desc">Kelola status pencairan (Pending, Paid, Rejected) secara langsung.</p>
                    </div>
                </div>

                <!-- TOOLBAR SEARCH & FILTER -->
                <div class="payout-toolbar">
                    <div class="payout-toolbar-search">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"/>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                        </svg>
                        <input
                            type="search"
                            id="payout-search"
                            placeholder="Cari ID pencairan, Creator, metode, atau catatan..."
                            aria-label="Cari pencairan"
                        >
                    </div>

                    <div class="payout-toolbar-filters">
                        <select id="payout-filter-creator" aria-label="Filter Creator">
                            <option value="">Semua Creator</option>
                        </select>

                        <select id="payout-filter-status" aria-label="Filter Status">
                            <option value="">Semua Status</option>
                            <option value="pending">Pending</option>
                            <option value="paid">Paid</option>
                            <option value="rejected">Rejected</option>
                        </select>

                        <select id="payout-page-size" aria-label="Jumlah baris per halaman">
                            <option value="10" selected>10 / halaman</option>
                            <option value="25">25 / halaman</option>
                            <option value="50">50 / halaman</option>
                            <option value="all">Tampilkan Semua</option>
                        </select>

                        <button type="button" id="payout-filter-reset" class="payout-btn-reset">
                            Reset
                        </button>
                    </div>
                </div>

                <div class="payout-table-wrapper">
                    <table class="payout-table">
                        <thead>
                            <tr>
                                <th>Payout ID</th>
                                <th>Creator</th>
                                <th>Nominal</th>
                                <th>Metode</th>
                                <th>Catatan</th>
                                <th>Status</th>
                                <th>Waktu Bayar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="payout-table-body">
                            <tr>
                                <td colspan="8">Memuat data pencairan...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="payout-table-footer">
                    <div id="payout-table-status" class="payout-table-status">
                        Memuat data pencairan...
                    </div>
                    <div id="payout-pagination" class="payout-pagination" aria-label="Navigasi halaman pencairan"></div>
                </div>
            </section>

        </div>

    </main>

</div>

</body>
</html>