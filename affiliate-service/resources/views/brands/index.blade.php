<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Brand &amp; Produk - Bintang Agency</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .bp-body {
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
        .bp-navbar {
            position: sticky;
            top: 0;
            z-index: 40;
            background: rgba(252, 249, 240, 0.88);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--ba-border, #E6DCC8);
        }

        .bp-navbar-inner {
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

        .bp-brand {
            display: inline-flex;
            align-items: center;
            gap: 0.7rem;
            text-decoration: none;
            color: var(--ba-chocolate, #2D120D);
            font-size: 1.02rem;
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        .bp-brand-mark {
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

        .bp-nav-links {
            display: flex;
            align-items: center;
            gap: 0.22rem;
            padding: 0.28rem;
            border-radius: 999px;
            background: var(--ba-white, #FFFFFF);
            border: 1px solid var(--ba-border, #E6DCC8);
        }

        .bp-nav-link {
            padding: 0.4rem 0.82rem;
            border-radius: 999px;
            font-size: 0.81rem;
            font-weight: 600;
            color: var(--ba-muted, #6F5A54);
            text-decoration: none;
            white-space: nowrap;
            transition: background-color 0.16s ease, color 0.16s ease;
        }

        .bp-nav-link:hover {
            background: var(--ba-light-blue-soft, #EAF4F6);
            color: var(--ba-chocolate, #2D120D);
        }

        .bp-nav-link.is-active {
            background: var(--ba-chocolate, #2D120D);
            color: var(--ba-cream, #FFF8CA);
            font-weight: 700;
        }

        .bp-logout {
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

        .bp-logout:hover {
            background: #F8E2E2;
            border-color: var(--ba-burgundy, #6B0B0C);
            transform: translateY(-1px);
        }

        /* ===== LAYOUT & HERO ===== */
        .bp-container {
            width: min(100% - 40px, 1220px);
            margin: 2rem auto 3.5rem;
        }

        .bp-hero {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 1.25rem;
            flex-wrap: wrap;
            margin-bottom: 1.35rem;
        }

        .bp-eyebrow {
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

        .bp-title {
            margin: 0;
            font-size: clamp(1.6rem, 2.7vw, 2.15rem);
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -0.035em;
            color: var(--ba-chocolate, #2D120D);
        }

        .bp-subtitle {
            margin: 0.35rem 0 0;
            color: var(--ba-muted, #6F5A54);
            font-size: 0.92rem;
        }

        .bp-hero-actions {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        /* ===== STATUS NOTICE ===== */
        .bp-notice {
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

        .bp-notice::before {
            content: '';
            width: 7px;
            height: 7px;
            border-radius: 999px;
            background: currentColor;
            opacity: 0.75;
            flex-shrink: 0;
        }

        /* ===== STAT MINI CARDS ===== */
        .bp-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 0.9rem;
            margin-bottom: 1.35rem;
        }

        .bp-stat-card {
            background: var(--ba-white, #FFFFFF);
            border: 1px solid var(--ba-border, #E6DCC8);
            border-radius: 18px;
            padding: 1.05rem 1.2rem;
            box-shadow: 0 10px 24px -20px rgba(45, 18, 13, 0.14);
        }

        .bp-stat-label {
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--ba-muted, #6F5A54);
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        .bp-stat-value {
            margin-top: 0.3rem;
            font-size: 1.3rem;
            font-weight: 800;
            color: var(--ba-chocolate, #2D120D);
            letter-spacing: -0.02em;
        }

        /* ===== PANELS ===== */
        .bp-panel {
            background: var(--ba-white, #FFFFFF);
            border: 1px solid var(--ba-border, #E6DCC8);
            border-radius: 22px;
            padding: 1.45rem;
            margin-bottom: 1.45rem;
            box-shadow: 0 12px 30px -22px rgba(45, 18, 13, 0.14);
            scroll-margin-top: 90px;
        }

        .bp-panel-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 1.15rem;
        }

        .bp-panel-title-wrap {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            flex-wrap: wrap;
        }

        .bp-panel-head h2 {
            margin: 0;
            font-size: 1.08rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--ba-chocolate, #2D120D);
        }

        .bp-panel-desc {
            margin: 0.22rem 0 0;
            font-size: 0.84rem;
            color: var(--ba-muted, #6F5A54);
        }

        .bp-pill-note {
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

        /* ===== INLINE SUB-FORM ===== */
        .bp-form-card {
            margin-bottom: 1.2rem;
            padding: 1.2rem;
            border-radius: 16px;
            background: #FBF8F1;
            border: 1px solid #E6DCC8;
        }

        .bp-form-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }

        .bp-form-head h3 {
            margin: 0;
            font-size: 0.98rem;
            font-weight: 800;
            color: var(--ba-chocolate, #2D120D);
        }

        .bp-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.95rem;
        }

        .bp-field {
            display: flex;
            flex-direction: column;
            gap: 0.38rem;
        }

        .bp-field.full {
            grid-column: 1 / -1;
        }

        .bp-field > label {
            font-size: 0.78rem;
            font-weight: 700;
            color: var(--ba-chocolate, #2D120D);
        }

        .bp-field-hint {
            font-size: 0.73rem;
            color: var(--ba-muted, #6F5A54);
        }

        .bp-body input[type="text"],
        .bp-body input[type="number"],
        .bp-body input[type="search"],
        .bp-body select,
        .bp-body textarea {
            width: 100%;
            min-height: 41px;
            padding: 0.56rem 0.86rem;
            border-radius: 12px;
            border: 1px solid #DED3BE;
            background: var(--ba-white, #FFFFFF);
            color: var(--ba-chocolate, #2D120D);
            font: inherit;
            font-size: 0.86rem;
            outline: none;
            transition: border-color 0.16s ease, box-shadow 0.16s ease;
        }

        .bp-body textarea {
            min-height: 76px;
            resize: vertical;
        }

        .bp-body input:focus,
        .bp-body select:focus,
        .bp-body textarea:focus {
            border-color: var(--ba-burgundy, #6B0B0C);
            box-shadow: 0 0 0 3px rgba(205, 227, 232, 0.75);
        }

        .bp-form-actions {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            flex-wrap: wrap;
            margin-top: 1.05rem;
            padding-top: 0.95rem;
            border-top: 1px solid #E9DFCC;
        }

        .bp-form-status {
            margin: 0.8rem 0 0;
            padding: 0.65rem 0.88rem;
            border-radius: 11px;
            background: #EAF4F6;
            color: #1F4E59;
            font-size: 0.82rem;
            font-weight: 600;
        }

        .bp-form-status:empty {
            display: none;
        }

        /* ===== BUTTONS ===== */
        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.42rem;
            padding: 0.62rem 1.08rem;
            border-radius: 12px;
            border: 1px solid transparent;
            font: inherit;
            font-size: 0.84rem;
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

        /* ===== TOOLBAR ===== */
        .bp-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.65rem;
            flex-wrap: wrap;
            padding: 0.72rem;
            margin-bottom: 0.9rem;
            border-radius: 14px;
            background: #FBF8F1;
            border: 1px solid #ECE3D1;
        }

        .bp-toolbar-search {
            position: relative;
            flex: 1 1 230px;
            min-width: 190px;
        }

        .bp-toolbar-search svg {
            position: absolute;
            left: 0.8rem;
            top: 50%;
            transform: translateY(-50%);
            color: #9A8882;
            pointer-events: none;
        }

        .bp-body .bp-toolbar-search input[type="search"] {
            min-height: 38px;
            padding: 0.45rem 0.85rem 0.45rem 2.3rem;
            font-size: 0.84rem;
        }

        .bp-toolbar-filters {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .bp-body .bp-toolbar-filters select {
            width: auto;
            min-width: 138px;
            min-height: 38px;
            padding: 0.4rem 0.78rem;
            font-size: 0.82rem;
            font-weight: 600;
        }

        .bp-btn-reset {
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

        .bp-btn-reset:hover {
            background: var(--ba-light-blue-soft, #EAF4F6);
            color: var(--ba-chocolate, #2D120D);
            border-color: #B4D0D7;
        }

        /* ===== TABLE ===== */
        .bp-table-wrapper {
            width: 100%;
            overflow-x: auto;
            border-radius: 14px;
            border: 1px solid #EDE5D6;
            background: var(--ba-white, #FFFFFF);
        }

        .bp-table {
            width: 100%;
            min-width: 760px;
            border-collapse: collapse;
            text-align: left;
            font-size: 0.84rem;
        }

        .bp-table thead th {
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

        .bp-table tbody td {
            padding: 0.82rem 0.95rem;
            border-bottom: 1px solid #F1EAE0;
            color: #46322D;
            vertical-align: middle;
        }

        .bp-table tbody tr:last-child td {
            border-bottom: none;
        }

        .bp-table tbody tr:hover td {
            background: rgba(205, 227, 232, 0.22);
        }

        .bp-table td .button {
            padding: 0.36rem 0.72rem;
            border-radius: 9px;
            font-size: 0.75rem;
            box-shadow: none;
        }

        .bp-row-actions {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
        }

        .bp-cell-sub {
            display: block;
            margin-top: 0.14rem;
            font-size: 0.74rem;
            color: var(--ba-muted, #6F5A54);
            font-weight: 400;
        }

        .bp-count-pill {
            display: inline-flex;
            align-items: center;
            padding: 0.24rem 0.65rem;
            border-radius: 999px;
            background: #EAF4F6;
            border: 1px solid #C8DFE4;
            color: #1F4E59;
            font-size: 0.75rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .bp-badge-muted {
            background: #EFECE6;
            color: #5C4F4A;
            border-color: #DCD4C8;
        }

        /* ===== PAGINATION ===== */
        .bp-table-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            flex-wrap: wrap;
            margin-top: 0.9rem;
        }

        .bp-table-status {
            color: var(--ba-muted, #6F5A54);
            font-size: 0.8rem;
            font-weight: 500;
        }

        .bp-pagination {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            flex-wrap: wrap;
        }

        .bp-page-btn {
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

        .bp-page-btn.is-active {
            background: var(--ba-chocolate, #2D120D);
            color: var(--ba-cream, #FFF8CA);
            border-color: var(--ba-chocolate, #2D120D);
        }

        .bp-page-btn:disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }

        [hidden] {
            display: none !important;
        }

        @media (max-width: 900px) {
            .bp-nav-links {
                order: 3;
                width: 100%;
                overflow-x: auto;
                justify-content: flex-start;
            }
        }

        @media (max-width: 680px) {
            .bp-navbar-inner,
            .bp-container {
                width: calc(100% - 28px);
            }

            .bp-stats {
                grid-template-columns: 1fr;
            }

            .bp-panel {
                padding: 1.15rem;
                border-radius: 18px;
            }

            .bp-form-grid {
                grid-template-columns: 1fr;
            }

            .bp-hero,
            .bp-panel-head {
                align-items: flex-start;
                flex-direction: column;
            }

            .bp-toolbar-filters {
                width: 100%;
            }

            .bp-body .bp-toolbar-filters select {
                flex: 1 1 120px;
            }
        }
    </style>
</head>

<body class="bp-body">

<div id="brand-product-page">

    <header class="bp-navbar">
        <div class="bp-navbar-inner">
            <a href="/dashboard" class="bp-brand">
                <span class="bp-brand-mark" aria-hidden="true">B</span>
                <span>Bintang Agency</span>
            </a>

            <nav class="bp-nav-links" aria-label="Navigasi utama">
                <a href="/dashboard" class="bp-nav-link">Dashboard</a>
                <a href="/brands" class="bp-nav-link is-active" aria-current="page">Brand &amp; Produk</a>
                <a href="/campaigns" class="bp-nav-link">Campaign</a>
                <a href="/creators" class="bp-nav-link">Creator</a>
                <a href="/affiliate-links" class="bp-nav-link">Affiliate Link</a>
                <a href="/payouts" class="bp-nav-link">Pencairan</a>
            </nav>

            <button
                type="button"
                class="bp-logout"
                id="bp-logout"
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

    <main class="bp-container">

        <section class="bp-hero">
            <div>
                <span class="bp-eyebrow">Admin Workspace</span>
                <h1 class="bp-title">Brand &amp; Produk</h1>
                <p class="bp-subtitle">
                    Kelola katalog Brand dan daftar produknya (1 Brand dapat memiliki banyak Produk) sebelum dipakai di Campaign.
                </p>
            </div>

            <div class="bp-hero-actions">
                <a href="#bp-products-section" class="button secondary">Ke Daftar Produk &darr;</a>
                <a href="/campaigns" class="button secondary">Buka Campaign &rarr;</a>
            </div>
        </section>

        <div
            id="bp-page-status"
            class="bp-notice"
            role="status"
            aria-live="polite"
        >
            Memuat data Brand &amp; Produk...
        </div>

        <div id="bp-content">

            <!-- RINGKASAN SINGKAT -->
            <section class="bp-stats">
                <div class="bp-stat-card">
                    <div class="bp-stat-label">Brand Aktif / Total</div>
                    <div class="bp-stat-value" id="bp-stat-brands">0 / 0</div>
                </div>
                <div class="bp-stat-card">
                    <div class="bp-stat-label">Total Produk</div>
                    <div class="bp-stat-value" id="bp-stat-products">0</div>
                </div>
                <div class="bp-stat-card">
                    <div class="bp-stat-label">Produk Aktif</div>
                    <div class="bp-stat-value" id="bp-stat-active-products">0</div>
                </div>
            </section>

            <!-- SECTION 1: BRAND -->
            <section class="bp-panel" id="bp-brands-section">
                <div class="bp-panel-head">
                    <div>
                        <div class="bp-panel-title-wrap">
                            <h2>Daftar Brand</h2>
                            <span class="bp-pill-note" id="brand-total-badge">Semua Data</span>
                        </div>
                        <p class="bp-panel-desc">Tambahkan atau perbarui brand mitra. Klik &ldquo;Lihat Produk&rdquo; untuk langsung memfilter produk milik brand tersebut.</p>
                    </div>

                    <button type="button" id="brand-add" class="button primary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="12" y1="5" x2="12" y2="19"/>
                            <line x1="5" y1="12" x2="19" y2="12"/>
                        </svg>
                        Tambah Brand
                    </button>
                </div>

                <!-- FORM BRAND -->
                <div id="brand-form-panel" class="bp-form-card" hidden>
                    <div class="bp-form-head">
                        <h3 id="brand-form-title">Tambah Brand</h3>
                        <span class="bp-pill-note">Form Brand</span>
                    </div>

                    <form id="brand-form">
                        <div class="bp-form-grid">
                            <div class="bp-field">
                                <label for="brand-name">Nama Brand</label>
                                <input
                                    id="brand-name"
                                    type="text"
                                    maxlength="150"
                                    placeholder="Contoh: KIME Skincare"
                                    required
                                >
                            </div>

                            <div class="bp-field">
                                <label for="brand-active">Status Brand</label>
                                <select id="brand-active" required>
                                    <option value="1">Aktif</option>
                                    <option value="0">Nonaktif</option>
                                </select>
                            </div>

                            <div class="bp-field full">
                                <label for="brand-description">Deskripsi (Opsional)</label>
                                <textarea
                                    id="brand-description"
                                    placeholder="Keterangan singkat kategori atau profil brand..."
                                ></textarea>
                            </div>
                        </div>

                        <div class="bp-form-actions">
                            <button type="submit" id="brand-submit" class="button primary">
                                Simpan Brand
                            </button>
                            <button type="button" id="brand-cancel" class="button secondary">
                                Batal
                            </button>
                        </div>

                        <p id="brand-form-status" class="bp-form-status" role="status"></p>
                    </form>
                </div>

                <!-- TOOLBAR BRAND -->
                <div class="bp-toolbar">
                    <div class="bp-toolbar-search">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"/>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                        </svg>
                        <input
                            type="search"
                            id="brand-search"
                            placeholder="Cari nama brand atau deskripsi..."
                            aria-label="Cari brand"
                        >
                    </div>

                    <div class="bp-toolbar-filters">
                        <select id="brand-filter-status" aria-label="Filter Status Brand">
                            <option value="">Semua Status</option>
                            <option value="active">Aktif</option>
                            <option value="inactive">Nonaktif</option>
                        </select>

                        <select id="brand-page-size" aria-label="Jumlah baris brand per halaman">
                            <option value="10" selected>10 / halaman</option>
                            <option value="25">25 / halaman</option>
                            <option value="50">50 / halaman</option>
                            <option value="all">Tampilkan Semua</option>
                        </select>

                        <button type="button" id="brand-filter-reset" class="bp-btn-reset">
                            Reset
                        </button>
                    </div>
                </div>

                <div class="bp-table-wrapper">
                    <table class="bp-table">
                        <thead>
                            <tr>
                                <th>Brand</th>
                                <th>Deskripsi</th>
                                <th>Jumlah Produk</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="brand-table-body">
                            <tr>
                                <td colspan="5">Memuat data brand...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="bp-table-footer">
                    <div id="brand-table-status" class="bp-table-status">Memuat data brand...</div>
                    <div id="brand-pagination" class="bp-pagination" aria-label="Navigasi halaman brand"></div>
                </div>
            </section>

            <!-- SECTION 2: PRODUK -->
            <section class="bp-panel" id="bp-products-section">
                <div class="bp-panel-head">
                    <div>
                        <div class="bp-panel-title-wrap">
                            <h2>Daftar Produk</h2>
                            <span class="bp-pill-note" id="product-total-badge">Semua Data</span>
                        </div>
                        <p class="bp-panel-desc">Setiap produk terhubung ke satu Brand dan dapat dipilih dalam satu atau lebih Campaign.</p>
                    </div>

                    <button type="button" id="product-add" class="button primary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="12" y1="5" x2="12" y2="19"/>
                            <line x1="5" y1="12" x2="19" y2="12"/>
                        </svg>
                        Tambah Produk
                    </button>
                </div>

                <!-- FORM PRODUK -->
                <div id="product-form-panel" class="bp-form-card" hidden>
                    <div class="bp-form-head">
                        <h3 id="product-form-title">Tambah Produk</h3>
                        <span class="bp-pill-note">Form Produk</span>
                    </div>

                    <form id="product-form">
                        <div class="bp-form-grid">
                            <div class="bp-field">
                                <label for="product-brand">Brand</label>
                                <select id="product-brand" required>
                                    <option value="">Pilih Brand</option>
                                </select>
                                <span class="bp-field-hint">Hanya Brand berstatus Aktif yang dapat dipilih untuk produk baru.</span>
                            </div>

                            <div class="bp-field">
                                <label for="product-name">Nama Produk</label>
                                <input
                                    id="product-name"
                                    type="text"
                                    maxlength="200"
                                    placeholder="Contoh: Brightening Facial Wash"
                                    required
                                >
                            </div>

                            <div class="bp-field">
                                <label for="product-sku">SKU (Opsional)</label>
                                <input
                                    id="product-sku"
                                    type="text"
                                    maxlength="100"
                                    placeholder="Contoh: KM-FW-01"
                                >
                                <span class="bp-field-hint">Unik dalam satu Brand.</span>
                            </div>

                            <div class="bp-field">
                                <label for="product-price">Harga (IDR)</label>
                                <input
                                    id="product-price"
                                    type="number"
                                    min="0"
                                    step="1"
                                    placeholder="Contoh: 75000"
                                    required
                                >
                            </div>

                            <div class="bp-field">
                                <label for="product-active">Status Produk</label>
                                <select id="product-active" required>
                                    <option value="1">Aktif</option>
                                    <option value="0">Nonaktif</option>
                                </select>
                            </div>

                            <div class="bp-field full">
                                <label for="product-description">Deskripsi (Opsional)</label>
                                <textarea
                                    id="product-description"
                                    placeholder="Detail ukuran, varian, atau keunggulan produk..."
                                ></textarea>
                            </div>
                        </div>

                        <div class="bp-form-actions">
                            <button type="submit" id="product-submit" class="button primary">
                                Simpan Produk
                            </button>
                            <button type="button" id="product-cancel" class="button secondary">
                                Batal
                            </button>
                        </div>

                        <p id="product-form-status" class="bp-form-status" role="status"></p>
                    </form>
                </div>

                <!-- TOOLBAR PRODUK -->
                <div class="bp-toolbar">
                    <div class="bp-toolbar-search">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"/>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                        </svg>
                        <input
                            type="search"
                            id="product-search"
                            placeholder="Cari nama produk, SKU, brand, atau deskripsi..."
                            aria-label="Cari produk"
                        >
                    </div>

                    <div class="bp-toolbar-filters">
                        <select id="product-filter-brand" aria-label="Filter Brand Produk">
                            <option value="">Semua Brand</option>
                        </select>

                        <select id="product-filter-status" aria-label="Filter Status Produk">
                            <option value="">Semua Status</option>
                            <option value="active">Aktif</option>
                            <option value="inactive">Nonaktif</option>
                        </select>

                        <select id="product-page-size" aria-label="Jumlah baris produk per halaman">
                            <option value="10" selected>10 / halaman</option>
                            <option value="25">25 / halaman</option>
                            <option value="50">50 / halaman</option>
                            <option value="all">Tampilkan Semua</option>
                        </select>

                        <button type="button" id="product-filter-reset" class="bp-btn-reset">
                            Reset
                        </button>
                    </div>
                </div>

                <div class="bp-table-wrapper">
                    <table class="bp-table">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Brand</th>
                                <th>SKU</th>
                                <th>Harga</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="product-table-body">
                            <tr>
                                <td colspan="6">Memuat data produk...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="bp-table-footer">
                    <div id="product-table-status" class="bp-table-status">Memuat data produk...</div>
                    <div id="product-pagination" class="bp-pagination" aria-label="Navigasi halaman produk"></div>
                </div>
            </section>

        </div>

    </main>

</div>

</body>
</html>