<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Creator Management - Bintang Agency</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .creator-body {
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
        .creator-header {
            position: sticky;
            top: 0;
            z-index: 40;
            background: rgba(252, 249, 240, 0.88);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--ba-border, #E6DCC8);
        }

        .creator-header-inner {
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

        .creator-brand {
            display: inline-flex;
            align-items: center;
            gap: 0.7rem;
            text-decoration: none;
            color: var(--ba-chocolate, #2D120D);
            font-size: 1.02rem;
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        .creator-brand-mark {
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

        .creator-nav-links {
            display: flex;
            align-items: center;
            gap: 0.25rem;
            padding: 0.28rem;
            border-radius: 999px;
            background: var(--ba-white, #FFFFFF);
            border: 1px solid var(--ba-border, #E6DCC8);
        }

        .creator-nav-link {
            padding: 0.4rem 0.88rem;
            border-radius: 999px;
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--ba-muted, #6F5A54);
            text-decoration: none;
            white-space: nowrap;
            transition: background-color 0.16s ease, color 0.16s ease;
        }

        .creator-nav-link:hover {
            background: var(--ba-light-blue-soft, #EAF4F6);
            color: var(--ba-chocolate, #2D120D);
        }

        .creator-nav-link.is-active {
            background: var(--ba-chocolate, #2D120D);
            color: var(--ba-cream, #FFF8CA);
            font-weight: 700;
        }

        .creator-logout {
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

        .creator-logout:hover {
            background: #F8E2E2;
            border-color: var(--ba-burgundy, #6B0B0C);
            transform: translateY(-1px);
        }

        /* ===== LAYOUT & HERO ===== */
        .creator-container {
            width: min(100% - 40px, 1220px);
            margin: 2rem auto 3.5rem;
        }

        .creator-hero {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 1.25rem;
            flex-wrap: wrap;
            margin-bottom: 1.35rem;
        }

        .creator-eyebrow {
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

        .creator-title {
            margin: 0;
            font-size: clamp(1.6rem, 2.7vw, 2.15rem);
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -0.035em;
            color: var(--ba-chocolate, #2D120D);
        }

        .creator-subtitle {
            margin: 0.35rem 0 0;
            color: var(--ba-muted, #6F5A54);
            font-size: 0.92rem;
        }

        /* ===== STATUS NOTICE ===== */
        .creator-notice {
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

        .creator-notice::before {
            content: '';
            width: 7px;
            height: 7px;
            border-radius: 999px;
            background: currentColor;
            opacity: 0.75;
            flex-shrink: 0;
        }

        /* ===== PANELS ===== */
        .creator-panel {
            background: var(--ba-white, #FFFFFF);
            border: 1px solid var(--ba-border, #E6DCC8);
            border-radius: 22px;
            padding: 1.45rem;
            margin-bottom: 1.35rem;
            box-shadow: 0 12px 30px -22px rgba(45, 18, 13, 0.14);
        }

        .creator-panel-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 1.2rem;
        }

        .creator-panel-title-wrap {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            flex-wrap: wrap;
        }

        .creator-panel-head h2,
        #creator-form-title {
            margin: 0;
            font-size: 1.08rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--ba-chocolate, #2D120D);
        }

        .creator-panel-desc {
            margin: 0.22rem 0 0;
            font-size: 0.84rem;
            color: var(--ba-muted, #6F5A54);
        }

        .creator-pill-note {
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
        .creator-button {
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

        .creator-button:active:not(:disabled) {
            transform: translateY(0);
        }

        .creator-button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .creator-primary {
            background: var(--ba-burgundy, #6B0B0C);
            color: var(--ba-cream, #FFF8CA);
            box-shadow: 0 8px 18px -12px rgba(107, 11, 12, 0.65);
        }

        .creator-primary:hover:not(:disabled) {
            background: var(--ba-burgundy-hover, #861415);
            transform: translateY(-1px);
        }

        .creator-secondary {
            background: var(--ba-white, #FFFFFF);
            color: var(--ba-chocolate, #2D120D);
            border-color: #DED3BE;
        }

        .creator-secondary:hover:not(:disabled) {
            background: var(--ba-light-blue-soft, #EAF4F6);
            border-color: #A9CCD4;
            transform: translateY(-1px);
        }

        .creator-danger {
            background: #F8E2E2;
            color: var(--ba-burgundy, #6B0B0C);
            border-color: #E4B7B7;
        }

        .creator-danger:hover:not(:disabled) {
            background: var(--ba-burgundy, #6B0B0C);
            color: var(--ba-white, #FFFFFF);
            border-color: var(--ba-burgundy, #6B0B0C);
        }

        /* ===== FORMS ===== */
        .creator-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1rem;
        }

        .creator-field {
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
        }

        .creator-field.full {
            grid-column: 1 / -1;
        }

        .creator-field > label {
            font-size: 0.78rem;
            font-weight: 700;
            color: var(--ba-chocolate, #2D120D);
        }

        .creator-body input[type="text"],
        .creator-body input[type="email"],
        .creator-body input[type="search"],
        .creator-body select {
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

        .creator-body input::placeholder {
            color: #9F8E87;
        }

        .creator-body input:focus,
        .creator-body select:focus {
            background: var(--ba-white, #FFFFFF);
            border-color: var(--ba-burgundy, #6B0B0C);
            box-shadow: 0 0 0 3px rgba(205, 227, 232, 0.75);
        }

        .creator-field-hint {
            font-size: 0.74rem;
            color: var(--ba-muted, #6F5A54);
        }

        .creator-actions {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            flex-wrap: wrap;
            margin-top: 1.25rem;
            padding-top: 1.1rem;
            border-top: 1px solid #EFE7D8;
        }

        #creator-form-status {
            margin: 0.9rem 0 0;
            padding: 0.65rem 0.9rem;
            border-radius: 12px;
            background: #F4F7F8;
            color: #466066;
            font-size: 0.82rem;
            font-weight: 600;
        }

        #creator-form-status:empty {
            display: none;
        }

        /* ===== FILTER TOOLBAR ===== */
        .creator-toolbar {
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

        .creator-toolbar-search {
            position: relative;
            flex: 1 1 240px;
            min-width: 200px;
        }

        .creator-toolbar-search svg {
            position: absolute;
            left: 0.8rem;
            top: 50%;
            transform: translateY(-50%);
            color: #9A8882;
            pointer-events: none;
        }

        .creator-body .creator-toolbar-search input[type="search"] {
            min-height: 38px;
            padding: 0.45rem 0.85rem 0.45rem 2.3rem;
            background: var(--ba-white, #FFFFFF);
            font-size: 0.84rem;
        }

        .creator-toolbar-filters {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .creator-body .creator-toolbar-filters select {
            width: auto;
            min-width: 142px;
            min-height: 38px;
            padding: 0.4rem 0.78rem;
            background: var(--ba-white, #FFFFFF);
            font-size: 0.82rem;
            font-weight: 600;
        }

        .creator-btn-reset {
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

        .creator-btn-reset:hover {
            background: var(--ba-light-blue-soft, #EAF4F6);
            color: var(--ba-chocolate, #2D120D);
            border-color: #B4D0D7;
        }

        /* ===== TABLE ===== */
        .creator-table-wrapper {
            width: 100%;
            overflow-x: auto;
            border-radius: 14px;
            border: 1px solid #EDE5D6;
            background: var(--ba-white, #FFFFFF);
            scrollbar-width: thin;
            scrollbar-color: #D8CBB4 transparent;
        }

        .creator-table {
            width: 100%;
            min-width: 820px;
            border-collapse: collapse;
            text-align: left;
            font-size: 0.84rem;
        }

        .creator-table thead th {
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

        .creator-table tbody td {
            padding: 0.85rem 0.95rem;
            border-bottom: 1px solid #F1EAE0;
            color: #46322D;
            vertical-align: middle;
        }

        .creator-table tbody tr:last-child td {
            border-bottom: none;
        }

        .creator-table tbody tr:hover td {
            background: rgba(205, 227, 232, 0.22);
        }

        .creator-table td .creator-button {
            padding: 0.38rem 0.76rem;
            border-radius: 9px;
            font-size: 0.76rem;
            box-shadow: none;
        }

        /* Badge neutral khusus status inactive agar beda dengan suspended */
        .creator-badge-muted {
            background: #EFECE6;
            color: #5C4F4A;
            border-color: #DCD4C8;
        }

        /* ===== PAGINATION FOOTER ===== */
        .creator-table-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            flex-wrap: wrap;
            margin-top: 0.9rem;
        }

        .creator-table-status {
            color: var(--ba-muted, #6F5A54);
            font-size: 0.8rem;
            font-weight: 500;
        }

        .creator-pagination {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            flex-wrap: wrap;
        }

        .creator-page-btn {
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

        .creator-page-btn:hover:not(:disabled) {
            background: var(--ba-light-blue-soft, #EAF4F6);
            border-color: #9CC1CA;
        }

        .creator-page-btn.is-active {
            background: var(--ba-chocolate, #2D120D);
            color: var(--ba-cream, #FFF8CA);
            border-color: var(--ba-chocolate, #2D120D);
        }

        .creator-page-btn:disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }

        [hidden] {
            display: none !important;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 780px) {
            .creator-nav-links {
                order: 3;
                width: 100%;
                overflow-x: auto;
                justify-content: flex-start;
            }
        }

        @media (max-width: 650px) {
            .creator-header-inner,
            .creator-container {
                width: calc(100% - 28px);
            }

            .creator-panel {
                padding: 1.15rem;
                border-radius: 18px;
            }

            .creator-grid {
                grid-template-columns: 1fr;
            }

            .creator-hero,
            .creator-panel-head {
                align-items: flex-start;
                flex-direction: column;
            }

            .creator-toolbar-filters {
                width: 100%;
            }

            .creator-body .creator-toolbar-filters select {
                flex: 1 1 120px;
            }

            .creator-actions .creator-button {
                flex: 1 1 auto;
            }
        }
    </style>
</head>

<body class="creator-body">

<header class="creator-header">
    <div class="creator-header-inner">
        <a href="/dashboard" class="creator-brand">
            <span class="creator-brand-mark" aria-hidden="true">B</span>
            <span>Bintang Agency</span>
        </a>

        <nav class="creator-nav-links" aria-label="Navigasi utama">
            <a href="/dashboard" class="creator-nav-link">Dashboard</a>
            <a href="/campaigns" class="creator-nav-link">Campaign</a>
            <a href="/creators" class="creator-nav-link is-active" aria-current="page">Creator</a>
            <a href="/affiliate-links" class="creator-nav-link">Affiliate Link</a>
            <a href="/payouts" class="creator-nav-link">Pencairan</a>
            <a href="/brands" class="creator-nav-link">Brand &amp; Produk</a>
        </nav>

        <button
            type="button"
            class="creator-logout"
            id="creator-logout"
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

<main id="creator-management-page" class="creator-container">

    <section class="creator-hero">
        <div>
            <span class="creator-eyebrow">Admin Workspace</span>
            <h1 class="creator-title">Creator Management</h1>
            <p class="creator-subtitle">
                Kelola profil, status, dan tautan identitas Keycloak affiliate creator Bintang Agency.
            </p>
        </div>

        <a href="/dashboard" class="creator-button creator-secondary">
            &larr; Kembali ke Dashboard
        </a>
    </section>

    <div
        id="creator-page-status"
        class="creator-notice"
        role="status"
        aria-live="polite"
    >
        Memuat Creator Management...
    </div>

    <!-- FORM CREATOR -->
    <section
        id="creator-form-panel"
        class="creator-panel"
        hidden
    >
        <div class="creator-panel-head">
            <div>
                <h2 id="creator-form-title">Tambah Creator</h2>
                <p class="creator-panel-desc">Daftarkan atau perbarui data creator dan hubungkan ke akun Keycloak.</p>
            </div>
            <span class="creator-pill-note">Form Creator</span>
        </div>

        <form id="creator-form">
            <div class="creator-grid">

                <div class="creator-field" id="creator-id-field">
                    <label for="creator-id-input">Creator ID</label>
                    <input
                        id="creator-id-input"
                        type="text"
                        placeholder="Contoh: CRT-001"
                        maxlength="100"
                        required
                    >
                </div>

                <div class="creator-field" id="creator-keycloak-field">
                    <label for="creator-keycloak-input">Keycloak User ID</label>
                    <input
                        id="creator-keycloak-input"
                        type="text"
                        placeholder="UUID dari Keycloak"
                        pattern="[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}"
                        required
                    >
                    <span class="creator-field-hint">Format UUID 36 karakter dari realm bintang-agency.</span>
                </div>

                <div class="creator-field">
                    <label for="creator-name">Nama Creator</label>
                    <input
                        id="creator-name"
                        type="text"
                        placeholder="Nama lengkap creator"
                        maxlength="150"
                        required
                    >
                </div>

                <div class="creator-field">
                    <label for="creator-email">Email</label>
                    <input
                        id="creator-email"
                        type="email"
                        placeholder="creator@example.com"
                        maxlength="150"
                        required
                    >
                </div>

                <div class="creator-field">
                    <label for="creator-phone">Nomor Telepon</label>
                    <input
                        id="creator-phone"
                        type="text"
                        maxlength="30"
                        placeholder="08xxxxxxxxxx"
                    >
                </div>

                <div class="creator-field">
                    <label for="creator-status">Status Creator</label>
                    <select id="creator-status" required>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="suspended">Suspended</option>
                    </select>
                </div>

            </div>

            <div class="creator-actions">
                <button
                    type="submit"
                    id="creator-submit"
                    class="creator-button creator-primary"
                >
                    Simpan Creator
                </button>

                <button
                    type="button"
                    id="creator-cancel"
                    class="creator-button creator-secondary"
                >
                    Batal
                </button>
            </div>

            <p id="creator-form-status" role="status"></p>
        </form>
    </section>

    <!-- DAFTAR CREATOR -->
    <section class="creator-panel">
        <div class="creator-panel-head">
            <div>
                <div class="creator-panel-title-wrap">
                    <h2>Daftar Creator</h2>
                    <span class="creator-pill-note" id="creator-total-badge">Semua Data</span>
                </div>
                <p class="creator-panel-desc">Semua affiliate creator yang terdaftar dalam sistem.</p>
            </div>

            <button
                type="button"
                id="creator-add"
                class="creator-button creator-primary"
            >
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="12" y1="5" x2="12" y2="19"/>
                    <line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                Tambah Creator
            </button>
        </div>

        <!-- TOOLBAR SEARCH & FILTER -->
        <div class="creator-toolbar">
            <div class="creator-toolbar-search">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="8"/>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <input
                    type="search"
                    id="creator-search"
                    placeholder="Cari Creator ID, nama, email, atau telepon..."
                    aria-label="Cari creator"
                >
            </div>

            <div class="creator-toolbar-filters">
                <select id="creator-filter-status" aria-label="Filter Status Creator">
                    <option value="">Semua Status</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                    <option value="suspended">Suspended</option>
                </select>

                <select id="creator-filter-keycloak" aria-label="Filter Koneksi Keycloak">
                    <option value="">Semua Akun</option>
                    <option value="linked">Terhubung</option>
                    <option value="unlinked">Belum terhubung</option>
                </select>

                <select id="creator-page-size" aria-label="Jumlah baris per halaman">
                    <option value="10" selected>10 / halaman</option>
                    <option value="25">25 / halaman</option>
                    <option value="50">50 / halaman</option>
                    <option value="all">Tampilkan Semua</option>
                </select>

                <button type="button" id="creator-filter-reset" class="creator-btn-reset">
                    Reset
                </button>
            </div>
        </div>

        <div class="creator-table-wrapper">
            <table class="creator-table">
                <thead>
                    <tr>
                        <th>Creator ID</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Status</th>
                        <th>Keycloak</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="creator-table-body">
                    <tr>
                        <td colspan="7">Memuat data Creator...</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="creator-table-footer">
            <div id="creator-table-status" class="creator-table-status">
                Memuat data Creator...
            </div>
            <div id="creator-pagination" class="creator-pagination" aria-label="Navigasi halaman creator"></div>
        </div>
    </section>

</main>

</body>
</html>