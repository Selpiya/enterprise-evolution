<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard - Bintang Agency</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .dash-body {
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
        .dash-navbar {
            position: sticky;
            top: 0;
            z-index: 40;
            background: rgba(252, 249, 240, 0.88);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--ba-border, #E6DCC8);
        }

        .dash-navbar-inner {
            width: min(100% - 40px, 1220px);
            margin-inline: auto;
            min-height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .dash-brand {
            display: inline-flex;
            align-items: center;
            gap: 0.7rem;
            text-decoration: none;
            color: var(--ba-chocolate, #2D120D);
            font-size: 1.02rem;
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        .dash-brand-mark {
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

        .dash-brand-tag {
            font-size: 0.72rem;
            font-weight: 700;
            padding: 0.2rem 0.6rem;
            border-radius: 999px;
            background: var(--ba-light-blue-soft, #EAF4F6);
            color: var(--ba-light-blue-ink, #1F4E59);
        }

        .dash-logout {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.56rem 1rem;
            border-radius: 12px;
            border: 1px solid #E4C9C9;
            background: var(--ba-white, #FFFFFF);
            color: var(--ba-burgundy, #6B0B0C);
            font-size: 0.84rem;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.18s ease, border-color 0.18s ease, transform 0.16s ease;
        }

        .dash-logout:hover {
            background: #F8E2E2;
            border-color: var(--ba-burgundy, #6B0B0C);
            transform: translateY(-1px);
        }

        /* ===== LAYOUT CONTAINER ===== */
        .dash-container {
            width: min(100% - 40px, 1220px);
            margin: 2rem auto 3.5rem;
        }

        /* ===== HEADER & IDENTITY ===== */
        .dash-hero {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 1.25rem;
            flex-wrap: wrap;
            margin-bottom: 1.75rem;
        }

        .dash-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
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

        .dash-title {
            margin: 0;
            font-size: clamp(1.65rem, 2.8vw, 2.2rem);
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -0.035em;
            color: var(--ba-chocolate, #2D120D);
        }

        .dash-subtitle {
            margin: 0.35rem 0 0;
            color: var(--ba-muted, #6F5A54);
            font-size: 0.92rem;
        }

        .dash-identity {
            display: inline-flex;
            align-items: center;
            gap: 0.8rem;
            padding: 0.72rem 1.05rem;
            border-radius: 16px;
            background: var(--ba-white, #FFFFFF);
            border: 1px solid var(--ba-border, #E6DCC8);
            box-shadow: 0 8px 24px -16px rgba(45, 18, 13, 0.14);
        }

        .dash-avatar {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: var(--ba-light-blue, #CDE3E8);
            color: var(--ba-chocolate, #2D120D);
            flex-shrink: 0;
        }

        .dash-identity-text {
            font-size: 0.82rem;
            line-height: 1.4;
        }

        #dashboard-username {
            font-weight: 700;
            color: var(--ba-chocolate, #2D120D);
        }

        #dashboard-role {
            font-size: 0.76rem;
            color: var(--ba-muted, #6F5A54);
        }

        /* ===== SECTION HEADINGS ===== */
        .dash-panel-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
            margin: 0 0 1rem;
        }

        .dash-panel-head h2 {
            margin: 0;
            font-size: 1.15rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--ba-chocolate, #2D120D);
        }

        .dash-panel-meta {
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--ba-muted, #6F5A54);
        }

        /* ===== KPI STATS ===== */
        .dash-stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(195px, 1fr));
            gap: 0.9rem;
            margin-bottom: 1.25rem;
        }

        .dash-stat-card {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 1.2rem 1.25rem;
            border-radius: 20px;
            background: var(--ba-white, #FFFFFF);
            border: 1px solid var(--ba-border, #E6DCC8);
            box-shadow: 0 10px 28px -20px rgba(45, 18, 13, 0.16);
            transition: transform 0.2s cubic-bezier(0.22, 1, 0.36, 1),
                box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .dash-stat-card:hover {
            transform: translateY(-2px);
            border-color: #D6C7AA;
            box-shadow: 0 16px 32px -20px rgba(45, 18, 13, 0.2);
        }

        .dash-stat-card--accent-blue {
            background: linear-gradient(180deg, #F3F9FA 0%, #FFFFFF 100%);
            border-color: #CFE2E6;
        }

        .dash-stat-card--accent-cream {
            background: linear-gradient(180deg, #FFFCE6 0%, #FFFFFF 100%);
            border-color: #EFE4B3;
        }

        .dash-stat-card--accent-burgundy {
            background: var(--ba-burgundy, #6B0B0C);
            border-color: var(--ba-burgundy, #6B0B0C);
            color: var(--ba-cream, #FFF8CA);
        }

        .dash-stat-card--accent-burgundy .dash-stat-label {
            color: rgba(255, 248, 202, 0.78);
        }

        .dash-stat-card--accent-burgundy .dash-stat-value {
            color: var(--ba-cream, #FFF8CA);
        }

        .dash-stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
        }

        .dash-stat-label {
            font-size: 0.76rem;
            font-weight: 700;
            letter-spacing: 0.02em;
            color: var(--ba-muted, #6F5A54);
        }

        .dash-stat-dot {
            width: 8px;
            height: 8px;
            border-radius: 999px;
            flex-shrink: 0;
        }

        .dash-stat-value {
            font-size: clamp(1.3rem, 1.9vw, 1.62rem);
            font-weight: 800;
            letter-spacing: -0.03em;
            line-height: 1.2;
            color: var(--ba-chocolate, #2D120D);
            font-variant-numeric: tabular-nums;
            overflow-wrap: anywhere;
        }

        /* ===== BENTO QUICK MENU ===== */
        .dash-menu-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 0.9rem;
            margin-bottom: 1.5rem;
        }

        .dash-menu-card {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 1rem;
            padding: 1.25rem;
            border-radius: 20px;
            background: var(--ba-white, #FFFFFF);
            border: 1px solid var(--ba-border, #E6DCC8);
            text-decoration: none;
            color: inherit;
            box-shadow: 0 10px 26px -20px rgba(45, 18, 13, 0.14);
            transition: transform 0.2s cubic-bezier(0.22, 1, 0.36, 1),
                border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .dash-menu-card:hover {
            transform: translateY(-3px);
            border-color: var(--ba-burgundy, #6B0B0C);
            box-shadow: 0 16px 32px -18px rgba(45, 18, 13, 0.2);
        }

        .dash-menu-icon {
            width: 42px;
            height: 42px;
            border-radius: 13px;
            display: grid;
            place-items: center;
            color: var(--ba-chocolate, #2D120D);
        }

        .dash-menu-icon--cream {
            background: var(--ba-cream, #FFF8CA);
        }

        .dash-menu-icon--blue {
            background: var(--ba-light-blue, #CDE3E8);
        }

        .dash-menu-icon--burgundy {
            background: #F6E1E1;
            color: var(--ba-burgundy, #6B0B0C);
        }

        .dash-menu-icon--choco {
            background: #EFE7DE;
            color: var(--ba-chocolate, #2D120D);
        }

        .dash-menu-card h3 {
            margin: 0 0 0.25rem;
            font-size: 0.98rem;
            font-weight: 800;
            letter-spacing: -0.015em;
            color: var(--ba-chocolate, #2D120D);
        }

        .dash-menu-card p {
            margin: 0;
            font-size: 0.82rem;
            line-height: 1.5;
            color: var(--ba-muted, #6F5A54);
        }

        .dash-menu-cta {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            font-size: 0.78rem;
            font-weight: 700;
            color: var(--ba-burgundy, #6B0B0C);
        }

        /* ===== SURFACE SECTIONS (FORMS & TABLES) ===== */
        .dash-section {
            background: var(--ba-white, #FFFFFF);
            border: 1px solid var(--ba-border, #E6DCC8);
            border-radius: 22px;
            padding: 1.45rem;
            margin-bottom: 1.35rem;
            box-shadow: 0 12px 30px -22px rgba(45, 18, 13, 0.14);
            scroll-margin-top: 90px;
        }

        .dash-section-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 1.15rem;
        }

        .dash-section-head h3 {
            margin: 0;
            font-size: 1.06rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--ba-chocolate, #2D120D);
        }

        .dash-section-desc {
            margin: 0.28rem 0 0;
            font-size: 0.84rem;
            color: var(--ba-muted, #6F5A54);
        }

        .dash-pill-note {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.28rem 0.72rem;
            border-radius: 999px;
            background: var(--ba-light-blue-soft, #EAF4F6);
            color: var(--ba-light-blue-ink, #1F4E59);
            font-size: 0.74rem;
            font-weight: 700;
            white-space: nowrap;
        }

        /* ===== CREATOR ID BADGE ===== */
        .dash-creator-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            margin-bottom: 1.25rem;
            padding: 0.62rem 1rem;
            border-radius: 14px;
            background: var(--ba-cream-soft, #FFFCE2);
            border: 1px solid #EFE4B3;
            font-size: 0.84rem;
            color: var(--ba-chocolate, #2D120D);
        }

        .dash-creator-badge strong {
            font-weight: 700;
            color: var(--ba-muted, #6F5A54);
        }

        #creator-id {
            font-family: var(--font-mono, ui-monospace, monospace);
            font-weight: 700;
            color: var(--ba-burgundy, #6B0B0C);
        }

        /* ===== FORMS ===== */
        .dash-form-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 0.9rem;
        }

        .dash-field {
            display: flex;
            flex-direction: column;
            gap: 0.38rem;
        }

        .dash-field label {
            font-size: 0.78rem;
            font-weight: 700;
            color: var(--ba-chocolate, #2D120D);
        }

        .dash-input,
        .dash-select {
            width: 100%;
            min-height: 42px;
            padding: 0.58rem 0.85rem;
            border-radius: 12px;
            border: 1px solid #DED3BE;
            background: #FDFBF6;
            color: var(--ba-chocolate, #2D120D);
            font: inherit;
            font-size: 0.86rem;
            outline: none;
            transition: border-color 0.16s ease, box-shadow 0.16s ease, background-color 0.16s ease;
        }

        .dash-input::placeholder {
            color: #9F8E87;
        }

        .dash-input:focus,
        .dash-select:focus {
            background: var(--ba-white, #FFFFFF);
            border-color: var(--ba-burgundy, #6B0B0C);
            box-shadow: 0 0 0 3px rgba(205, 227, 232, 0.75);
        }

        .dash-form-actions {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            flex-wrap: wrap;
            margin-top: 1.05rem;
        }

        .dash-btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            padding: 0.68rem 1.3rem;
            border: none;
            border-radius: 12px;
            background: var(--ba-burgundy, #6B0B0C);
            color: var(--ba-cream, #FFF8CA);
            font-size: 0.86rem;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 8px 18px -12px rgba(107, 11, 12, 0.65);
            transition: background-color 0.18s ease, transform 0.16s ease;
        }

        .dash-btn-primary:hover:not(:disabled) {
            background: var(--ba-burgundy-hover, #861415);
            transform: translateY(-1px);
        }

        .dash-btn-primary:disabled {
            opacity: 0.6;
            cursor: wait;
        }

        /* ===== FILTER TOOLBAR ===== */
        .dash-toolbar {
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

        .dash-toolbar-search {
            position: relative;
            flex: 1 1 240px;
            min-width: 200px;
        }

        .dash-toolbar-search svg {
            position: absolute;
            left: 0.8rem;
            top: 50%;
            transform: translateY(-50%);
            color: #9A8882;
            pointer-events: none;
        }

        .dash-toolbar-search .dash-input {
            padding-left: 2.3rem;
            min-height: 38px;
            background: var(--ba-white, #FFFFFF);
        }

        .dash-toolbar-filters {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .dash-toolbar-filters .dash-select {
            width: auto;
            min-width: 142px;
            min-height: 38px;
            padding-block: 0.4rem;
            background: var(--ba-white, #FFFFFF);
            font-size: 0.82rem;
            font-weight: 600;
        }

        .dash-btn-reset {
            min-height: 38px;
            padding: 0.4rem 0.85rem;
            border-radius: 10px;
            border: 1px solid #DED3BE;
            background: var(--ba-white, #FFFFFF);
            color: var(--ba-muted, #6F5A54);
            font-size: 0.8rem;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.16s ease, color 0.16s ease, border-color 0.16s ease;
        }

        .dash-btn-reset:hover {
            background: var(--ba-light-blue-soft, #EAF4F6);
            color: var(--ba-chocolate, #2D120D);
            border-color: #B4D0D7;
        }

        /* ===== TABLES ===== */
        .dash-table-wrap {
            width: 100%;
            overflow-x: auto;
            border-radius: 14px;
            border: 1px solid #EDE5D6;
            background: var(--ba-white, #FFFFFF);
            scrollbar-width: thin;
            scrollbar-color: #D8CBB4 transparent;
        }

        .dash-table {
            width: 100%;
            min-width: 680px;
            border-collapse: collapse;
            text-align: left;
            font-size: 0.84rem;
        }

        .dash-table thead th {
            padding: 0.78rem 0.95rem;
            background: #F6F1E6;
            color: var(--ba-chocolate, #2D120D);
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            white-space: nowrap;
            border-bottom: 1px solid #E6DCC8;
        }

        .dash-table tbody td {
            padding: 0.82rem 0.95rem;
            border-bottom: 1px solid #F1EAE0;
            color: #46322D;
            vertical-align: middle;
            overflow-wrap: anywhere;
            font-variant-numeric: tabular-nums;
        }

        .dash-table tbody tr:last-child td {
            border-bottom: none;
        }

        .dash-table tbody tr:hover td {
            background: rgba(205, 227, 232, 0.22);
        }

        .dash-table tbody a {
            color: var(--ba-burgundy, #6B0B0C);
            font-weight: 600;
            text-decoration: none;
        }

        .dash-table tbody a:hover {
            text-decoration: underline;
        }

        .dash-table tbody button {
            padding: 0.38rem 0.75rem;
            border-radius: 9px;
            border: 1px solid #CDE3E8;
            background: #EAF4F6;
            color: #1F4E59;
            font-size: 0.76rem;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.16s ease;
        }

        .dash-table tbody button:hover {
            background: #CDE3E8;
        }

        /* ===== PAGINATION FOOTER ===== */
        .dash-table-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            flex-wrap: wrap;
            margin-top: 0.9rem;
        }

        .dash-transaction-status {
            color: var(--ba-muted, #6F5A54);
            font-size: 0.8rem;
            font-weight: 500;
            line-height: 1.45;
        }

        #admin-transaction-form-status {
            margin-top: 0.7rem;
        }

        .dash-pagination {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            flex-wrap: wrap;
        }

        .dash-page-btn {
            min-width: 34px;
            height: 34px;
            padding-inline: 0.65rem;
            border-radius: 10px;
            border: 1px solid #E2D7C3;
            background: var(--ba-white, #FFFFFF);
            color: var(--ba-chocolate, #2D120D);
            font-size: 0.78rem;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.16s ease, border-color 0.16s ease;
        }

        .dash-page-btn:hover:not(:disabled) {
            background: var(--ba-light-blue-soft, #EAF4F6);
            border-color: #9CC1CA;
        }

        .dash-page-btn.is-active {
            background: var(--ba-chocolate, #2D120D);
            color: var(--ba-cream, #FFF8CA);
            border-color: var(--ba-chocolate, #2D120D);
        }

        .dash-page-btn:disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }

        /* ===== FOOTER STATUS ===== */
        .dash-status {
            margin-top: 1.5rem;
            padding: 0.7rem 1rem;
            border-radius: 12px;
            background: #F4F7F8;
            color: #4A6368;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .dash-status::before {
            content: '';
            width: 7px;
            height: 7px;
            border-radius: 999px;
            background: var(--ba-burgundy, #6B0B0C);
            flex-shrink: 0;
        }

        [hidden] {
            display: none !important;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 1024px) {
            .dash-menu-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .dash-form-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 640px) {
            .dash-navbar-inner,
            .dash-container {
                width: calc(100% - 28px);
            }

            .dash-brand-tag {
                display: none;
            }

            .dash-identity {
                width: 100%;
            }

            .dash-stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 0.7rem;
            }

            .dash-stat-card {
                padding: 1rem;
            }

            .dash-menu-grid,
            .dash-form-grid {
                grid-template-columns: 1fr;
            }

            .dash-section {
                padding: 1.1rem;
                border-radius: 18px;
            }

            .dash-toolbar-filters {
                width: 100%;
            }

            .dash-toolbar-filters .dash-select {
                flex: 1 1 120px;
            }

            .dash-form-actions button {
                width: 100%;
            }
        }

        /* ===== TOMBOL DETAIL & MODAL TRANSAKSI ADMIN ===== */
        .dash-tx-detail-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.36rem 0.78rem;
            border-radius: 9px;
            border: 1px solid #DED3BE;
            background: var(--ba-white, #FFFFFF);
            color: var(--ba-chocolate, #2D120D);
            font: inherit;
            font-size: 0.75rem;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
            transition: background-color 0.16s ease, border-color 0.16s ease;
        }

        .dash-tx-detail-btn:hover {
            background: var(--ba-light-blue-soft, #EAF4F6);
            border-color: #A9CCD4;
        }

        .dash-modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 60;
            display: grid;
            place-items: center;
            padding: 1.25rem;
            background: rgba(45, 18, 13, 0.48);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
        }

        .dash-modal-card {
            width: min(100%, 560px);
            max-height: 88vh;
            overflow-y: auto;
            border-radius: 22px;
            background: var(--ba-white, #FFFFFF);
            border: 1px solid var(--ba-border, #E6DCC8);
            box-shadow: 0 28px 65px -25px rgba(45, 18, 13, 0.42);
            padding: 1.45rem;
        }

        .dash-modal-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 1rem;
            padding-bottom: 0.9rem;
            border-bottom: 1px solid #EFE7D8;
        }

        .dash-modal-head h2 {
            margin: 0;
            font-size: 1.1rem;
            font-weight: 800;
            color: var(--ba-chocolate, #2D120D);
        }

        .dash-modal-sub {
            margin: 0.22rem 0 0;
            font-size: 0.78rem;
            color: var(--ba-muted, #6F5A54);
        }

        .dash-modal-close {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            border: 1px solid #E2D7C3;
            background: #FBF8F1;
            color: var(--ba-chocolate, #2D120D);
            font-size: 1.15rem;
            font-weight: 700;
            line-height: 1;
            cursor: pointer;
            flex-shrink: 0;
        }

        .dash-modal-close:hover {
            background: #F8E2E2;
            border-color: #E4B7B7;
            color: var(--ba-burgundy, #6B0B0C);
        }

        .dash-modal-status {
            margin: 0.95rem 0 0;
            padding: 0.68rem 0.9rem;
            border-radius: 12px;
            background: #EAF4F6;
            border: 1px solid #C8DFE4;
            color: #1F4E59;
            font-size: 0.82rem;
            font-weight: 600;
        }

        .dash-modal-status:empty {
            display: none;
        }

        .dash-detail-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.85rem;
            margin: 1rem 0 0;
        }

        .dash-detail-item {
            padding: 0.78rem 0.9rem;
            border-radius: 13px;
            background: #FBF8F1;
            border: 1px solid #ECE3D1;
        }

        .dash-detail-item.full {
            grid-column: 1 / -1;
        }

        .dash-detail-item dt {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            color: var(--ba-muted, #6F5A54);
        }

        .dash-detail-item dd {
            margin: 0.28rem 0 0;
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--ba-chocolate, #2D120D);
            word-break: break-word;
        }

        .dash-modal-footer {
            display: flex;
            justify-content: flex-end;
            margin-top: 1.15rem;
            padding-top: 0.9rem;
            border-top: 1px solid #EFE7D8;
        }

        @media (max-width: 520px) {
            .dash-detail-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body class="dash-body">

    <header class="dash-navbar">
        <div class="dash-navbar-inner">
            <a href="/dashboard" class="dash-brand">
                <span class="dash-brand-mark" aria-hidden="true">B</span>
                <span>Bintang Agency</span>
                <span class="dash-brand-tag">Affiliate Workspace</span>
            </a>

            <button id="dashboard-logout" type="button" class="dash-logout">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <polyline points="16 17 21 12 16 7"/>
                    <line x1="21" y1="12" x2="9" y2="12"/>
                </svg>
                Logout
            </button>
        </div>
    </header>

    <main class="dash-container" id="affiliate-dashboard">

        <!-- HERO & IDENTITY -->
        <section class="dash-hero">
            <div>
                <span class="dash-eyebrow">Affiliate Management System</span>
                <h1 class="dash-title">Dashboard</h1>
                <p class="dash-subtitle">Ringkasan performa campaign, creator, dan transaksi secara terpusat.</p>
            </div>

            <div class="dash-identity">
                <div class="dash-avatar" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                </div>
                <div class="dash-identity-text">
                    <div id="dashboard-username">Memuat pengguna...</div>
                    <div id="dashboard-role"></div>
                </div>
            </div>
        </section>

        <!-- ==================== DASHBOARD ADMIN ==================== -->
        <section id="admin-panel" hidden>

            <div class="dash-panel-head">
                <h2>Ringkasan Admin</h2>
                <span class="dash-panel-meta">Statistik dari Monitoring Service</span>
            </div>

            <!-- KPI STATS -->
            <div class="dash-stats-grid" id="admin-stats">
                <div class="dash-stat-card dash-stat-card--accent-blue">
                    <div class="dash-stat-top">
                        <span class="dash-stat-label">Total Campaign</span>
                        <span class="dash-stat-dot" style="background:#5598A8;"></span>
                    </div>
                    <div class="dash-stat-value" id="stat-total-campaign">-</div>
                </div>

                <div class="dash-stat-card dash-stat-card--accent-cream">
                    <div class="dash-stat-top">
                        <span class="dash-stat-label">Total Creator</span>
                        <span class="dash-stat-dot" style="background:#C9A630;"></span>
                    </div>
                    <div class="dash-stat-value" id="stat-total-creator">-</div>
                </div>

                <div class="dash-stat-card">
                    <div class="dash-stat-top">
                        <span class="dash-stat-label">Total Transaksi</span>
                        <span class="dash-stat-dot" style="background:#6B0B0C;"></span>
                    </div>
                    <div class="dash-stat-value" id="stat-total-transaksi">-</div>
                </div>

                <div class="dash-stat-card">
                    <div class="dash-stat-top">
                        <span class="dash-stat-label">Total Nominal</span>
                        <span class="dash-stat-dot" style="background:#2D120D;"></span>
                    </div>
                    <div class="dash-stat-value" id="stat-total-nominal">-</div>
                </div>

                <div class="dash-stat-card dash-stat-card--accent-burgundy">
                    <div class="dash-stat-top">
                        <span class="dash-stat-label">Total NMV</span>
                        <span class="dash-stat-dot" style="background:#FFF8CA;"></span>
                    </div>
                    <div class="dash-stat-value" id="stat-total-nmv">-</div>
                </div>
            </div>

            <!-- MENU CEPAT (termasuk Brand & Produk, Pencairan Dana, dan Monitoring Transaksi) -->
            <div class="dash-menu-grid">
                <a href="/campaigns" class="dash-menu-card">
                    <div class="dash-menu-icon dash-menu-icon--cream" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m3 11 18-5v12L3 14v-3z"/>
                            <path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/>
                        </svg>
                    </div>
                    <div>
                        <h3>Campaign</h3>
                        <p>Kelola campaign dan informasi brand.</p>
                    </div>
                    <span class="dash-menu-cta">Buka halaman &rarr;</span>
                </a>

                <a href="/creators" class="dash-menu-card">
                    <div class="dash-menu-icon dash-menu-icon--blue" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                    </div>
                    <div>
                        <h3>Creator</h3>
                        <p>Kelola data dan partisipasi creator.</p>
                    </div>
                    <span class="dash-menu-cta">Buka halaman &rarr;</span>
                </a>

                <a href="/affiliate-links" class="dash-menu-card">
                    <div class="dash-menu-icon dash-menu-icon--choco" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/>
                            <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>
                        </svg>
                    </div>
                    <div>
                        <h3>Affiliate Link</h3>
                        <p>Buat dan bagikan link affiliate creator.</p>
                    </div>
                    <span class="dash-menu-cta">Buka halaman &rarr;</span>
                </a>

                <a href="/payouts" class="dash-menu-card">
                    <div class="dash-menu-icon" style="background: #EAF4F6; color: #1F4E59;" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="5" width="20" height="14" rx="2"/>
                            <line x1="2" y1="10" x2="22" y2="10"/>
                        </svg>
                    </div>
                    <div>
                        <h3>Pencairan Dana</h3>
                        <p>Catat dan kelola payout affiliate creator.</p>
                    </div>
                    <span class="dash-menu-cta">Buka halaman &rarr;</span>
                </a>

                <a href="/brands" class="dash-menu-card">
                    <div class="dash-menu-icon" style="background: #FFF8CA; color: #2D120D;" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20.59 13.41 13.42 20.58a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82Z"/>
                            <line x1="7" y1="7" x2="7.01" y2="7"/>
                        </svg>
                    </div>
                    <div>
                        <h3>Brand &amp; Produk</h3>
                        <p>Kelola katalog brand dan daftar produknya.</p>
                    </div>
                    <span class="dash-menu-cta">Buka halaman &rarr;</span>
                </a>

                <a href="#section-transaksi-admin" class="dash-menu-card">
                    <div class="dash-menu-icon dash-menu-icon--burgundy" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 3v18h18"/>
                            <path d="m7 14 4-4 4 4 5-6"/>
                        </svg>
                    </div>
                    <div>
                        <h3>Monitoring Transaksi</h3>
                        <p>Cari, filter, dan pantau transaksi affiliate.</p>
                    </div>
                    <span class="dash-menu-cta">Lihat daftar &darr;</span>
                </a>
            </div>

            <!-- FORM CATAT TRANSAKSI -->
            <section class="dash-section">
                <div class="dash-section-head">
                    <div>
                        <h3>Catat Transaksi Affiliate</h3>
                        <p class="dash-section-desc">Masukkan data transaksi affiliate baru untuk dicatat dan dikirim ke Monitoring Service.</p>
                    </div>
                    <span class="dash-pill-note">Input Admin</span>
                </div>

                <form id="admin-transaction-form">
                    <div class="dash-form-grid">
                        <div class="dash-field">
                            <label for="admin-creator-id">Creator ID</label>
                            <input
                                class="dash-input"
                                type="text"
                                id="admin-creator-id"
                                name="creator_id"
                                placeholder="Contoh: CRT-001"
                                required
                            >
                        </div>

                        <div class="dash-field">
                            <label for="admin-campaign-id">Campaign ID</label>
                            <input
                                class="dash-input"
                                type="text"
                                id="admin-campaign-id"
                                name="campaign_id"
                                placeholder="Contoh: CMP-001"
                                required
                            >
                        </div>

                        <div class="dash-field">
                            <label for="admin-nominal">Nominal Transaksi (Rp)</label>
                            <input
                                class="dash-input"
                                type="number"
                                id="admin-nominal"
                                name="nominal_transaksi"
                                min="0"
                                step="1"
                                placeholder="500000"
                                required
                            >
                        </div>

                        <div class="dash-field">
                            <label for="admin-nmv">NMV (Rp)</label>
                            <input
                                class="dash-input"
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

                    <div class="dash-form-actions">
                        <button
                            type="submit"
                            id="admin-submit-transaction"
                            class="dash-btn-primary"
                        >
                            Simpan Transaksi
                        </button>
                    </div>
                </form>

                <div
                    id="admin-transaction-form-status"
                    class="dash-transaction-status"
                    role="status"
                    aria-live="polite"
                ></div>
            </section>

            <!-- MONITORING & DAFTAR TRANSAKSI -->
            <section class="dash-section" id="section-transaksi-admin">
                <div class="dash-section-head">
                    <div>
                        <h3>Monitoring Transaksi Affiliate</h3>
                        <p class="dash-section-desc">Telusuri seluruh transaksi yang masuk berdasarkan ID, Creator, maupun Campaign.</p>
                    </div>
                    <span class="dash-pill-note" id="tx-total-badge">Semua Data</span>
                </div>

                <!-- TOOLBAR SEARCH & FILTER -->
                <div class="dash-toolbar">
                    <div class="dash-toolbar-search">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"/>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                        </svg>
                        <input
                            type="search"
                            id="tx-search"
                            class="dash-input"
                            placeholder="Cari Transaction ID, Creator, atau Campaign..."
                            aria-label="Cari transaksi"
                        >
                    </div>

                    <div class="dash-toolbar-filters">
                        <select id="tx-filter-creator" class="dash-select" aria-label="Filter Creator">
                            <option value="">Semua Creator</option>
                        </select>

                        <select id="tx-filter-campaign" class="dash-select" aria-label="Filter Campaign">
                            <option value="">Semua Campaign</option>
                        </select>

                        <select id="tx-page-size" class="dash-select" aria-label="Jumlah baris per halaman">
                            <option value="10" selected>10 / halaman</option>
                            <option value="25">25 / halaman</option>
                            <option value="50">50 / halaman</option>
                            <option value="all">Tampilkan Semua</option>
                        </select>

                        <button type="button" id="tx-filter-reset" class="dash-btn-reset">
                            Reset
                        </button>
                    </div>
                </div>

                <div class="dash-table-wrap">
                    <table class="dash-table">
                        <thead>
                            <tr>
                                <th>Transaction ID</th>
                                <th>Creator</th>
                                <th>Campaign</th>
                                <th>Nominal</th>
                                <th>NMV</th>
                                <th>Waktu</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="transaction-table-body">
                            <tr>
                                <td colspan="7">Memuat transaksi...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="dash-table-footer">
                    <div id="transaction-status" class="dash-transaction-status">
                        Memuat data transaksi...
                    </div>
                    <div id="tx-pagination" class="dash-pagination" aria-label="Navigasi halaman transaksi"></div>
                </div>
            </section>

        </section>

        <!-- ==================== DASHBOARD CREATOR ==================== -->
        <section id="creator-panel" hidden>

            <div class="dash-panel-head">
                <h2>Dashboard Affiliate Creator</h2>
                <span class="dash-panel-meta">Ringkasan performa akunmu</span>
            </div>

            <div class="dash-creator-badge">
                <strong>Creator ID:</strong>
                <span id="creator-id">Memuat identitas Creator...</span>
            </div>

            <!-- 7 KPI STATS -->
            <div class="dash-stats-grid">
                <div class="dash-stat-card">
                    <div class="dash-stat-top">
                        <span class="dash-stat-label">Total Transaksi</span>
                        <span class="dash-stat-dot" style="background:#6B0B0C;"></span>
                    </div>
                    <div class="dash-stat-value" id="creator-stat-total-transaksi">-</div>
                </div>

                <div class="dash-stat-card">
                    <div class="dash-stat-top">
                        <span class="dash-stat-label">Total Nominal</span>
                        <span class="dash-stat-dot" style="background:#2D120D;"></span>
                    </div>
                    <div class="dash-stat-value" id="creator-stat-total-nominal">-</div>
                </div>

                <div class="dash-stat-card dash-stat-card--accent-burgundy">
                    <div class="dash-stat-top">
                        <span class="dash-stat-label">Total NMV</span>
                        <span class="dash-stat-dot" style="background:#FFF8CA;"></span>
                    </div>
                    <div class="dash-stat-value" id="creator-stat-total-nmv">-</div>
                </div>

                <div class="dash-stat-card dash-stat-card--accent-cream">
                    <div class="dash-stat-top">
                        <span class="dash-stat-label">Campaign Diikuti</span>
                        <span class="dash-stat-dot" style="background:#C9A630;"></span>
                    </div>
                    <div class="dash-stat-value" id="creator-stat-total-campaign">-</div>
                </div>

                <div class="dash-stat-card dash-stat-card--accent-blue">
                    <div class="dash-stat-top">
                        <span class="dash-stat-label">Total Klik Affiliate</span>
                        <span class="dash-stat-dot" style="background:#5598A8;"></span>
                    </div>
                    <div class="dash-stat-value" id="creator-stat-total-klik">-</div>
                </div>

                <div class="dash-stat-card dash-stat-card--accent-burgundy">
                    <div class="dash-stat-top">
                        <span class="dash-stat-label">Total Dicairkan</span>
                        <span class="dash-stat-dot" style="background:#FFF8CA;"></span>
                    </div>
                    <div class="dash-stat-value" id="creator-stat-total-paid">-</div>
                </div>

                <div class="dash-stat-card dash-stat-card--accent-cream">
                    <div class="dash-stat-top">
                        <span class="dash-stat-label">Pencairan Pending</span>
                        <span class="dash-stat-dot" style="background:#C9A630;"></span>
                    </div>
                    <div class="dash-stat-value" id="creator-stat-payout-pending">-</div>
                </div>
            </div>

            <!-- RIWAYAT TRANSAKSI CREATOR (dikembalikan agar dashboard.js tidak error) -->
            <section class="dash-section">
                <div class="dash-section-head">
                    <div>
                        <h3>Riwayat Transaksi Saya</h3>
                        <p class="dash-section-desc">Catatan seluruh transaksi dari campaign yang kamu ikuti.</p>
                    </div>
                </div>

                <div class="dash-table-wrap">
                    <table class="dash-table">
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

                <div class="dash-table-footer">
                    <div id="creator-transaction-status" class="dash-transaction-status">
                        Memuat data transaksi...
                    </div>
                </div>
            </section>

            <section class="dash-section">
                <div class="dash-section-head">
                    <div>
                        <h3>Campaign Saya</h3>
                        <p class="dash-section-desc">Daftar campaign aktif dan histori yang terhubung ke akunmu.</p>
                    </div>
                </div>

                <div class="dash-table-wrap">
                    <table class="dash-table">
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

                <div class="dash-table-footer">
                    <div id="creator-campaign-status" class="dash-transaction-status">
                        Memuat campaign...
                    </div>
                </div>
            </section>

            <section class="dash-section">
                <div class="dash-section-head">
                    <div>
                        <h3>Affiliate Link Saya</h3>
                        <p class="dash-section-desc">Salin link unikmu untuk dibagikan ke audiens.</p>
                    </div>
                </div>

                <div class="dash-table-wrap">
                    <table class="dash-table">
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

                <div class="dash-table-footer">
                    <div id="creator-link-status" class="dash-transaction-status">
                        Memuat affiliate link...
                    </div>
                </div>
            </section>

            <section class="dash-section">
                <div class="dash-section-head">
                    <div>
                        <h3>Riwayat Klik Affiliate Saya</h3>
                        <p class="dash-section-desc">Rekam jejak klik yang masuk lewat tautan affiliate kamu.</p>
                    </div>
                </div>

                <div class="dash-table-wrap">
                    <table class="dash-table">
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

                <div class="dash-table-footer">
                    <div id="creator-click-status" class="dash-transaction-status">
                        Memuat data klik...
                    </div>
                </div>
            </section>

            <section class="dash-section">
                <div class="dash-section-head">
                    <div>
                        <h3>Riwayat Pencairan Dana Saya</h3>
                        <p class="dash-section-desc">Status pencairan affiliate kamu yang dicatat oleh Admin (hanya lihat).</p>
                    </div>
                </div>

                <div class="dash-table-wrap">
                    <table class="dash-table">
                        <thead>
                            <tr>
                                <th>Payout ID</th>
                                <th>Nominal</th>
                                <th>Metode</th>
                                <th>Catatan</th>
                                <th>Status</th>
                                <th>Waktu Bayar</th>
                            </tr>
                        </thead>

                        <tbody id="creator-payout-table-body">
                            <tr>
                                <td colspan="6">Memuat riwayat pencairan...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="dash-table-footer">
                    <div id="creator-payout-status" class="dash-transaction-status">
                        Memuat data pencairan...
                    </div>
                </div>
            </section>

        </section>

        <div id="dashboard-status" class="dash-status" role="status" aria-live="polite">
            Memverifikasi identitas pengguna...
        </div>

    </main>

    <div
        id="tx-detail-modal"
        class="dash-modal-backdrop"
        role="dialog"
        aria-modal="true"
        aria-labelledby="tx-detail-title"
        hidden
    >
        <div class="dash-modal-card">
            <div class="dash-modal-head">
                <div>
                    <h2 id="tx-detail-title">Detail Transaksi Affiliate</h2>
                    <p id="tx-detail-subtitle" class="dash-modal-sub">-</p>
                </div>
                <button
                    type="button"
                    id="tx-detail-close"
                    class="dash-modal-close"
                    aria-label="Tutup modal detail"
                >
                    &times;
                </button>
            </div>

            <div id="tx-detail-status" class="dash-modal-status" role="status" aria-live="polite"></div>

            <dl id="tx-detail-grid" class="dash-detail-grid" hidden></dl>

            <div class="dash-modal-footer">
                <button type="button" id="tx-detail-done" class="dash-tx-detail-btn">
                    Tutup
                </button>
            </div>
        </div>
    </div>

</body>
</html>