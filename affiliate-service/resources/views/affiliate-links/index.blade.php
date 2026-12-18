<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Affiliate Link Management - Bintang Agency</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .link-body {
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
        .link-navbar {
            position: sticky;
            top: 0;
            z-index: 40;
            background: rgba(252, 249, 240, 0.88);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--ba-border, #E6DCC8);
        }

        .link-navbar-inner {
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

        .link-brand {
            display: inline-flex;
            align-items: center;
            gap: 0.7rem;
            text-decoration: none;
            color: var(--ba-chocolate, #2D120D);
            font-size: 1.02rem;
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        .link-brand-mark {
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

        .link-nav-links {
            display: flex;
            align-items: center;
            gap: 0.25rem;
            padding: 0.28rem;
            border-radius: 999px;
            background: var(--ba-white, #FFFFFF);
            border: 1px solid var(--ba-border, #E6DCC8);
        }

        .link-nav-link {
            padding: 0.4rem 0.88rem;
            border-radius: 999px;
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--ba-muted, #6F5A54);
            text-decoration: none;
            white-space: nowrap;
            transition: background-color 0.16s ease, color 0.16s ease;
        }

        .link-nav-link:hover {
            background: var(--ba-light-blue-soft, #EAF4F6);
            color: var(--ba-chocolate, #2D120D);
        }

        .link-nav-link.is-active {
            background: var(--ba-chocolate, #2D120D);
            color: var(--ba-cream, #FFF8CA);
            font-weight: 700;
        }

        .link-logout {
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

        .link-logout:hover {
            background: #F8E2E2;
            border-color: var(--ba-burgundy, #6B0B0C);
            transform: translateY(-1px);
        }

        /* ===== LAYOUT & HERO ===== */
        .link-container {
            width: min(100% - 40px, 1220px);
            margin: 2rem auto 3.5rem;
        }

        .link-hero {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 1.25rem;
            flex-wrap: wrap;
            margin-bottom: 1.35rem;
        }

        .link-eyebrow {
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

        .link-title {
            margin: 0;
            font-size: clamp(1.6rem, 2.7vw, 2.15rem);
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -0.035em;
            color: var(--ba-chocolate, #2D120D);
        }

        .link-subtitle {
            margin: 0.35rem 0 0;
            color: var(--ba-muted, #6F5A54);
            font-size: 0.92rem;
        }

        /* ===== STATUS NOTICE ===== */
        .link-notice {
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

        .link-notice::before {
            content: '';
            width: 7px;
            height: 7px;
            border-radius: 999px;
            background: currentColor;
            opacity: 0.75;
            flex-shrink: 0;
        }

        /* ===== PANELS ===== */
        .link-panel {
            background: var(--ba-white, #FFFFFF);
            border: 1px solid var(--ba-border, #E6DCC8);
            border-radius: 22px;
            padding: 1.45rem;
            margin-bottom: 1.35rem;
            box-shadow: 0 12px 30px -22px rgba(45, 18, 13, 0.14);
        }

        .link-panel-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 1.2rem;
        }

        .link-panel-title-wrap {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            flex-wrap: wrap;
        }

        .link-panel-head h2 {
            margin: 0;
            font-size: 1.08rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--ba-chocolate, #2D120D);
        }

        .link-panel-desc {
            margin: 0.22rem 0 0;
            font-size: 0.84rem;
            color: var(--ba-muted, #6F5A54);
        }

        .link-pill-note {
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
                color 0.18s ease, transform 0.16s ease, box-shadow 0.18s ease;
        }

        .button:active:not(:disabled) {
            transform: translateY(0);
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

        .link-btn-copy-inline {
            padding: 0.34rem 0.7rem;
            border-radius: 8px;
            border: 1px solid #9EC8AE;
            background: var(--ba-white, #FFFFFF);
            color: #1B5A38;
            font: inherit;
            font-size: 0.76rem;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
            transition: background-color 0.16s ease;
        }

        .link-btn-copy-inline:hover {
            background: #EAF7EE;
        }

        /* ===== FORMS ===== */
        .link-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1rem;
        }

        .link-field {
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
        }

        .link-field > label {
            font-size: 0.78rem;
            font-weight: 700;
            color: var(--ba-chocolate, #2D120D);
        }

        .link-body input[type="search"],
        .link-body select {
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

        .link-body select:disabled {
            background: #F4EFE4;
            color: #9A8882;
            cursor: not-allowed;
        }

        .link-body input::placeholder {
            color: #9F8E87;
        }

        .link-body input:focus,
        .link-body select:focus {
            background: var(--ba-white, #FFFFFF);
            border-color: var(--ba-burgundy, #6B0B0C);
            box-shadow: 0 0 0 3px rgba(205, 227, 232, 0.75);
        }

        .link-form-actions {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            flex-wrap: wrap;
            margin-top: 1.2rem;
            padding-top: 1.1rem;
            border-top: 1px solid #EFE7D8;
        }

        #affiliate-link-form-status {
            margin-top: 0.95rem;
            padding: 0.75rem 0.95rem;
            border-radius: 12px;
            border: 1px solid #C8DFE4;
            background: var(--ba-light-blue-soft, #EAF4F6);
            color: var(--ba-light-blue-ink, #1F4E59);
            font-size: 0.83rem;
            font-weight: 600;
            line-height: 1.5;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            flex-wrap: wrap;
            overflow-wrap: anywhere;
        }

        #affiliate-link-form-status:empty {
            display: none;
        }

        /* ===== FILTER TOOLBAR ===== */
        .link-toolbar {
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

        .link-toolbar-search {
            position: relative;
            flex: 1 1 240px;
            min-width: 200px;
        }

        .link-toolbar-search svg {
            position: absolute;
            left: 0.8rem;
            top: 50%;
            transform: translateY(-50%);
            color: #9A8882;
            pointer-events: none;
        }

        .link-body .link-toolbar-search input[type="search"] {
            min-height: 38px;
            padding: 0.45rem 0.85rem 0.45rem 2.3rem;
            background: var(--ba-white, #FFFFFF);
            font-size: 0.84rem;
        }

        .link-toolbar-filters {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .link-body .link-toolbar-filters select {
            width: auto;
            min-width: 140px;
            min-height: 38px;
            padding: 0.4rem 0.78rem;
            background: var(--ba-white, #FFFFFF);
            font-size: 0.82rem;
            font-weight: 600;
        }

        .link-btn-reset {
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

        .link-btn-reset:hover {
            background: var(--ba-light-blue-soft, #EAF4F6);
            color: var(--ba-chocolate, #2D120D);
            border-color: #B4D0D7;
        }

        /* ===== TABLE ===== */
        .link-table-wrapper {
            width: 100%;
            overflow-x: auto;
            border-radius: 14px;
            border: 1px solid #EDE5D6;
            background: var(--ba-white, #FFFFFF);
            scrollbar-width: thin;
            scrollbar-color: #D8CBB4 transparent;
        }

        .link-table {
            width: 100%;
            min-width: 860px;
            border-collapse: collapse;
            text-align: left;
            font-size: 0.84rem;
        }

        .link-table thead th {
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

        .link-table tbody td {
            padding: 0.85rem 0.95rem;
            border-bottom: 1px solid #F1EAE0;
            color: #46322D;
            vertical-align: middle;
        }

        .link-table tbody tr:last-child td {
            border-bottom: none;
        }

        .link-table tbody tr:hover td {
            background: rgba(205, 227, 232, 0.22);
        }

        .link-table td a {
            color: var(--ba-burgundy, #6B0B0C);
            font-weight: 600;
            text-decoration: none;
            word-break: break-all;
        }

        .link-table td a:hover {
            text-decoration: underline;
        }

        .link-table td .button {
            padding: 0.38rem 0.78rem;
            border-radius: 9px;
            font-size: 0.76rem;
            box-shadow: none;
            background: #EAF4F6;
            border-color: #CDE3E8;
            color: #1F4E59;
        }

        .link-table td .button:hover {
            background: #CDE3E8;
            border-color: #A4CBD4;
            transform: none;
        }

        .link-badge-muted {
            background: #EFECE6;
            color: #5C4F4A;
            border-color: #DCD4C8;
        }

        /* ===== PAGINATION FOOTER ===== */
        .link-table-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            flex-wrap: wrap;
            margin-top: 0.9rem;
        }

        .link-table-status {
            color: var(--ba-muted, #6F5A54);
            font-size: 0.8rem;
            font-weight: 500;
        }

        .link-pagination {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            flex-wrap: wrap;
        }

        .link-page-btn {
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
            transition: background-color 0.16s ease, border-color 0.16s ease;
        }

        .link-page-btn:hover:not(:disabled) {
            background: var(--ba-light-blue-soft, #EAF4F6);
            border-color: #9CC1CA;
        }

        .link-page-btn.is-active {
            background: var(--ba-chocolate, #2D120D);
            color: var(--ba-cream, #FFF8CA);
            border-color: var(--ba-chocolate, #2D120D);
        }

        .link-page-btn:disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }

        [hidden] {
            display: none !important;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 780px) {
            .link-nav-links {
                order: 3;
                width: 100%;
                overflow-x: auto;
                justify-content: flex-start;
            }
        }

        @media (max-width: 650px) {
            .link-navbar-inner,
            .link-container {
                width: calc(100% - 28px);
            }

            .link-panel {
                padding: 1.15rem;
                border-radius: 18px;
            }

            .link-form-grid {
                grid-template-columns: 1fr;
            }

            .link-hero,
            .link-panel-head {
                align-items: flex-start;
                flex-direction: column;
            }

            .link-toolbar-filters {
                width: 100%;
            }

            .link-body .link-toolbar-filters select {
                flex: 1 1 120px;
            }

            .link-form-actions .button {
                width: 100%;
            }
        }
    </style>
</head>

<body class="link-body">

<div id="affiliate-link-management-page">

    <header class="link-navbar">
        <div class="link-navbar-inner">
            <a href="/dashboard" class="link-brand">
                <span class="link-brand-mark" aria-hidden="true">B</span>
                <span>Bintang Agency</span>
            </a>

            <nav class="link-nav-links" aria-label="Navigasi utama">
                <a href="/dashboard" class="link-nav-link">Dashboard</a>
                <a href="/campaigns" class="link-nav-link">Campaign</a>
                <a href="/creators" class="link-nav-link">Creator</a>
                <a href="/affiliate-links" class="link-nav-link is-active" aria-current="page">Affiliate Link</a>
                <a href="/payouts" class="link-nav-link">Pencairan</a>
                <a href="/brands" class="creator-nav-link">Brand &amp; Produk</a>
            </nav>

            <button
                type="button"
                class="link-logout"
                id="affiliate-link-logout"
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

    <main class="link-container">

        <section class="link-hero">
            <div>
                <span class="link-eyebrow">Admin Workspace</span>
                <h1 class="link-title">Affiliate Link Management</h1>
                <p class="link-subtitle">
                    Buat, cari, dan bagikan tautan affiliate kepada Creator berdasarkan Campaign yang diikuti.
                </p>
            </div>

            <a href="/dashboard" class="button secondary">
                &larr; Kembali ke Dashboard
            </a>
        </section>

        <div
            id="affiliate-link-page-status"
            class="link-notice"
            role="status"
            aria-live="polite"
        >
            Menghubungkan sistem...
        </div>

        <div id="affiliate-link-content">

            <!-- FORM BUAT AFFILIATE LINK -->
            <section class="link-panel">
                <div class="link-panel-head">
                    <div>
                        <h2>Buat Affiliate Link</h2>
                        <p class="link-panel-desc">Pilih Campaign dan Creator aktif untuk membuat kode serta tautan unik secara otomatis.</p>
                    </div>
                    <span class="link-pill-note">Generator Link</span>
                </div>

                <form id="affiliate-link-form">
                    <div class="link-form-grid">

                        <div class="link-field">
                            <label for="affiliate-campaign">Campaign</label>
                            <select
                                id="affiliate-campaign"
                                name="campaign_id"
                                required
                            >
                                <option value="">Memuat Campaign...</option>
                            </select>
                        </div>

                        <div class="link-field">
                            <label for="affiliate-creator">Creator</label>
                            <select
                                id="affiliate-creator"
                                name="creator_id"
                                required
                                disabled
                            >
                                <option value="">Pilih Campaign terlebih dahulu</option>
                            </select>
                        </div>

                    </div>

                    <div class="link-form-actions">
                        <button
                            type="submit"
                            id="affiliate-submit"
                            class="button primary"
                        >
                            Buat Affiliate Link
                        </button>
                    </div>
                </form>

                <div
                    id="affiliate-link-form-status"
                    role="status"
                    aria-live="polite"
                ></div>
            </section>

            <!-- DAFTAR AFFILIATE LINK -->
            <section class="link-panel">
                <div class="link-panel-head">
                    <div>
                        <div class="link-panel-title-wrap">
                            <h2>Daftar Affiliate Link</h2>
                            <span class="link-pill-note" id="link-total-badge">Semua Data</span>
                        </div>
                        <p class="link-panel-desc">Semua tautan affiliate yang telah dibuat untuk Creator Bintang Agency.</p>
                    </div>
                </div>

                <!-- TOOLBAR SEARCH & FILTER -->
                <div class="link-toolbar">
                    <div class="link-toolbar-search">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"/>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                        </svg>
                        <input
                            type="search"
                            id="link-search"
                            placeholder="Cari Creator ID, Campaign ID, kode, atau URL..."
                            aria-label="Cari affiliate link"
                        >
                    </div>

                    <div class="link-toolbar-filters">
                        <select id="link-filter-campaign" aria-label="Filter Campaign">
                            <option value="">Semua Campaign</option>
                        </select>

                        <select id="link-filter-creator" aria-label="Filter Creator">
                            <option value="">Semua Creator</option>
                        </select>

                        <select id="link-filter-status" aria-label="Filter Status Link">
                            <option value="">Semua Status</option>
                        </select>

                        <select id="link-page-size" aria-label="Jumlah baris per halaman">
                            <option value="10" selected>10 / halaman</option>
                            <option value="25">25 / halaman</option>
                            <option value="50">50 / halaman</option>
                            <option value="all">Tampilkan Semua</option>
                        </select>

                        <button type="button" id="link-filter-reset" class="link-btn-reset">
                            Reset
                        </button>
                    </div>
                </div>

                <div class="link-table-wrapper">
                    <table class="link-table">
                        <thead>
                            <tr>
                                <th>Creator ID</th>
                                <th>Campaign ID</th>
                                <th>Affiliate Code</th>
                                <th>Affiliate URL</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="affiliate-link-table-body">
                            <tr>
                                <td colspan="6">Memuat data affiliate link...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="link-table-footer">
                    <div id="affiliate-link-table-status" class="link-table-status">
                        Memuat data affiliate link...
                    </div>
                    <div id="link-pagination" class="link-pagination" aria-label="Navigasi halaman affiliate link"></div>
                </div>
            </section>

        </div>

    </main>

</div>

</body>
</html>