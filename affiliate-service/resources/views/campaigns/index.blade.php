<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Campaign Management - Bintang Agency</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .camp-body {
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
        .camp-navbar {
            position: sticky;
            top: 0;
            z-index: 40;
            background: rgba(252, 249, 240, 0.88);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--ba-border, #E6DCC8);
        }

        .camp-navbar-inner {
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

        .camp-brand {
            display: inline-flex;
            align-items: center;
            gap: 0.7rem;
            text-decoration: none;
            color: var(--ba-chocolate, #2D120D);
            font-size: 1.02rem;
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        .camp-brand-mark {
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

        .camp-nav-links {
            display: flex;
            align-items: center;
            gap: 0.25rem;
            padding: 0.28rem;
            border-radius: 999px;
            background: var(--ba-white, #FFFFFF);
            border: 1px solid var(--ba-border, #E6DCC8);
        }

        .camp-nav-link {
            padding: 0.4rem 0.88rem;
            border-radius: 999px;
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--ba-muted, #6F5A54);
            text-decoration: none;
            white-space: nowrap;
            transition: background-color 0.16s ease, color 0.16s ease;
        }

        .camp-nav-link:hover {
            background: var(--ba-light-blue-soft, #EAF4F6);
            color: var(--ba-chocolate, #2D120D);
        }

        .camp-nav-link.is-active {
            background: var(--ba-chocolate, #2D120D);
            color: var(--ba-cream, #FFF8CA);
            font-weight: 700;
        }

        .camp-logout {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.54rem 0.98rem;
            border-radius: 12px;
            border: 1px solid #E4C9C9;
            background: var(--ba-white, #FFFFFF);
            color: var(--ba-burgundy, #6B0B0C);
            font-size: 0.84rem;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.18s ease, border-color 0.18s ease, transform 0.16s ease;
        }

        .camp-logout:hover {
            background: #F8E2E2;
            border-color: var(--ba-burgundy, #6B0B0C);
            transform: translateY(-1px);
        }

        /* ===== LAYOUT & HERO ===== */
        .camp-container {
            width: min(100% - 40px, 1220px);
            margin: 2rem auto 3.5rem;
        }

        .camp-hero {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 1.25rem;
            flex-wrap: wrap;
            margin-bottom: 1.35rem;
        }

        .camp-eyebrow {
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

        .camp-title {
            margin: 0;
            font-size: clamp(1.6rem, 2.7vw, 2.15rem);
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -0.035em;
            color: var(--ba-chocolate, #2D120D);
        }

        .camp-subtitle {
            margin: 0.35rem 0 0;
            color: var(--ba-muted, #6F5A54);
            font-size: 0.92rem;
        }

        /* ===== STATUS NOTICE ===== */
        .notice {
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

        .notice::before {
            content: '';
            width: 7px;
            height: 7px;
            border-radius: 999px;
            background: var(--ba-burgundy, #6B0B0C);
            flex-shrink: 0;
        }

        /* ===== PANELS ===== */
        .panel {
            background: var(--ba-white, #FFFFFF);
            border: 1px solid var(--ba-border, #E6DCC8);
            border-radius: 22px;
            padding: 1.45rem;
            margin-bottom: 1.35rem;
            box-shadow: 0 12px 30px -22px rgba(45, 18, 13, 0.14);
        }

        .camp-panel-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 1.2rem;
        }

        .camp-panel-head h2,
        #campaign-form-title {
            margin: 0;
            font-size: 1.08rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--ba-chocolate, #2D120D);
        }

        .camp-panel-desc {
            margin: 0.22rem 0 0;
            font-size: 0.84rem;
            color: var(--ba-muted, #6F5A54);
        }

        .camp-pill-note {
            display: inline-flex;
            align-items: center;
            padding: 0.28rem 0.72rem;
            border-radius: 999px;
            background: var(--ba-cream-soft, #FFFCE2);
            border: 1px solid #EFE4B3;
            color: var(--ba-chocolate, #2D120D);
            font-size: 0.73rem;
            font-weight: 700;
            white-space: nowrap;
        }

        /* ===== BUTTONS (kompatibel dengan class lama di JS) ===== */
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
            cursor: wait;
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

        .danger {
            background: #F8E2E2;
            color: var(--ba-burgundy, #6B0B0C);
            border-color: #E4B7B7;
        }

        .danger:hover:not(:disabled) {
            background: var(--ba-burgundy, #6B0B0C);
            color: var(--ba-white, #FFFFFF);
            border-color: var(--ba-burgundy, #6B0B0C);
        }

        /* ===== FORMS ===== */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1rem;
        }

        .form-field {
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
        }

        .form-field.full {
            grid-column: 1 / -1;
        }

        .form-field > label {
            font-size: 0.78rem;
            font-weight: 700;
            color: var(--ba-chocolate, #2D120D);
        }

        .camp-body input[type="text"],
        .camp-body input[type="url"],
        .camp-body input[type="date"],
        .camp-body input[type="search"],
        .camp-body select,
        .camp-body textarea {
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

        .camp-body input::placeholder,
        .camp-body textarea::placeholder {
            color: #9F8E87;
        }

        .camp-body input:focus,
        .camp-body select:focus,
        .camp-body textarea:focus {
            background: var(--ba-white, #FFFFFF);
            border-color: var(--ba-burgundy, #6B0B0C);
            box-shadow: 0 0 0 3px rgba(205, 227, 232, 0.75);
        }

        .camp-body textarea {
            min-height: 96px;
            resize: vertical;
        }

        /* ===== PRODUCT CHECKBOX TRAY ===== */
        .product-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 0.65rem;
            padding: 0.9rem;
            border-radius: 14px;
            background: #FBF8F1;
            border: 1px dashed #DED3BE;
            color: var(--ba-muted, #6F5A54);
            font-size: 0.84rem;
        }

        .product-option {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.72rem 0.9rem;
            border-radius: 12px;
            background: var(--ba-white, #FFFFFF);
            border: 1px solid #E8DFCE;
            color: var(--ba-chocolate, #2D120D);
            font-size: 0.84rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.16s ease, border-color 0.16s ease;
        }

        .product-option:hover {
            background: var(--ba-light-blue-soft, #EAF4F6);
            border-color: #B4D0D7;
        }

        .product-option:has(input:checked) {
            background: var(--ba-light-blue-soft, #EAF4F6);
            border-color: #5598A8;
        }

        .product-option input[type="checkbox"],
        .product-option input {
            width: 16px;
            height: 16px;
            min-height: auto;
            margin: 0;
            accent-color: var(--ba-burgundy, #6B0B0C);
            cursor: pointer;
            flex-shrink: 0;
        }

        .form-actions {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            flex-wrap: wrap;
            margin-top: 1.25rem;
            padding-top: 1.1rem;
            border-top: 1px solid #EFE7D8;
        }

        #campaign-form-status {
            margin: 0.9rem 0 0;
            padding: 0.65rem 0.9rem;
            border-radius: 12px;
            background: #F4F7F8;
            color: #466066;
            font-size: 0.82rem;
            font-weight: 600;
        }

        #campaign-form-status:empty {
            display: none;
        }

        /* ===== TABLE ===== */
        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border-radius: 14px;
            border: 1px solid #EDE5D6;
            background: var(--ba-white, #FFFFFF);
            scrollbar-width: thin;
            scrollbar-color: #D8CBB4 transparent;
        }

        .camp-table {
            width: 100%;
            min-width: 860px;
            border-collapse: collapse;
            text-align: left;
            font-size: 0.84rem;
        }

        .camp-table thead th {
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

        .camp-table tbody td {
            padding: 0.85rem 0.95rem;
            border-bottom: 1px solid #F1EAE0;
            color: #46322D;
            vertical-align: middle;
        }

        .camp-table tbody tr:last-child td {
            border-bottom: none;
        }

        .camp-table tbody tr:hover td {
            background: rgba(205, 227, 232, 0.22);
        }

        .camp-table td .button {
            padding: 0.38rem 0.76rem;
            border-radius: 9px;
            font-size: 0.76rem;
            box-shadow: none;
        }

        .camp-table td .button + .button {
            margin-left: 0.35rem;
        }

        /* Status badge (kompatibel dengan class lama dari JS) */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.26rem 0.7rem;
            border-radius: 999px;
            background: var(--ba-light-blue, #CDE3E8);
            color: var(--ba-light-blue-ink, #1F4E59);
            border: 1px solid #B0D0D8;
            font-size: 0.74rem;
            font-weight: 700;
            text-transform: capitalize;
            white-space: nowrap;
        }

        [hidden] {
            display: none !important;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 780px) {
            .camp-nav-links {
                order: 3;
                width: 100%;
                overflow-x: auto;
                justify-content: flex-start;
            }
        }

        @media (max-width: 650px) {
            .camp-navbar-inner,
            .camp-container {
                width: calc(100% - 28px);
            }

            .panel {
                padding: 1.15rem;
                border-radius: 18px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .camp-hero,
            .camp-panel-head {
                align-items: flex-start;
                flex-direction: column;
            }

            .form-actions .button {
                flex: 1 1 auto;
            }
        }

        /* ===== FILTER TOOLBAR, CHIPS & PAGINATION ===== */
        .camp-toolbar {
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

        .camp-toolbar-search {
            position: relative;
            flex: 1 1 240px;
            min-width: 200px;
        }

        .camp-toolbar-search svg {
            position: absolute;
            left: 0.8rem;
            top: 50%;
            transform: translateY(-50%);
            color: #9A8882;
            pointer-events: none;
        }

        .camp-body .camp-toolbar-search input[type="search"] {
            min-height: 38px;
            padding: 0.45rem 0.85rem 0.45rem 2.3rem;
            background: var(--ba-white, #FFFFFF);
            font-size: 0.84rem;
        }

        .camp-toolbar-filters {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .camp-body .camp-toolbar-filters select {
            width: auto;
            min-width: 140px;
            min-height: 38px;
            padding: 0.4rem 0.78rem;
            background: var(--ba-white, #FFFFFF);
            font-size: 0.82rem;
            font-weight: 600;
        }

        .camp-btn-reset {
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

        .camp-btn-reset:hover {
            background: var(--ba-light-blue-soft, #EAF4F6);
            color: var(--ba-chocolate, #2D120D);
            border-color: #B4D0D7;
        }

        .camp-product-list {
            display: flex;
            flex-wrap: wrap;
            gap: 0.3rem;
        }

        .camp-product-chip {
            display: inline-block;
            padding: 0.2rem 0.55rem;
            border-radius: 8px;
            background: #F6F1E6;
            border: 1px solid #E6DCC8;
            color: #46322D;
            font-size: 0.74rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .camp-table-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            flex-wrap: wrap;
            margin-top: 0.9rem;
        }

        .camp-table-status {
            color: var(--ba-muted, #6F5A54);
            font-size: 0.8rem;
            font-weight: 500;
        }

        .camp-pagination {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            flex-wrap: wrap;
        }

        .camp-page-btn {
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

        .camp-page-btn:hover:not(:disabled) {
            background: var(--ba-light-blue-soft, #EAF4F6);
            border-color: #9CC1CA;
        }

        .camp-page-btn.is-active {
            background: var(--ba-chocolate, #2D120D);
            color: var(--ba-cream, #FFF8CA);
            border-color: var(--ba-chocolate, #2D120D);
        }

        .camp-page-btn:disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }

        @media (max-width: 650px) {
            .camp-toolbar-filters {
                width: 100%;
            }

            .camp-body .camp-toolbar-filters select {
                flex: 1 1 120px;
            }
        }

        /* ===== AKSI & MODAL KELOLA CREATOR ===== */
     .camp-row-actions {
         display: inline-flex;
         align-items: center;
         gap: 0.38rem;
         flex-wrap: nowrap;
     }

     .camp-modal-backdrop {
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

     .camp-modal-card {
         width: min(100%, 760px);
         max-height: 88vh;
         overflow-y: auto;
         border-radius: 22px;
         background: var(--ba-white, #FFFFFF);
         border: 1px solid var(--ba-border, #E6DCC8);
         box-shadow: 0 28px 65px -25px rgba(45, 18, 13, 0.42);
         padding: 1.45rem;
     }

     .camp-modal-head {
         display: flex;
         align-items: flex-start;
         justify-content: space-between;
         gap: 1rem;
         padding-bottom: 0.95rem;
         border-bottom: 1px solid #EFE7D8;
     }

     .camp-modal-head h2 {
         margin: 0;
         font-size: 1.12rem;
         font-weight: 800;
         color: var(--ba-chocolate, #2D120D);
     }

     .camp-modal-sub {
         margin: 0.25rem 0 0;
         font-size: 0.8rem;
         color: var(--ba-muted, #6F5A54);
     }

     .camp-modal-close {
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

     .camp-modal-close:hover {
         background: #F8E2E2;
         border-color: #E4B7B7;
         color: var(--ba-burgundy, #6B0B0C);
     }

     .camp-modal-status {
         margin: 0.95rem 0 0;
         padding: 0.68rem 0.9rem;
         border-radius: 12px;
         background: #EAF4F6;
         border: 1px solid #C8DFE4;
         color: #1F4E59;
         font-size: 0.82rem;
         font-weight: 600;
     }

     .camp-modal-status:empty {
         display: none;
     }

     .camp-assign-box {
         margin-top: 1rem;
         padding: 1rem;
         border-radius: 14px;
         background: #FBF8F1;
         border: 1px solid #ECE3D1;
     }

     .camp-assign-label {
         display: block;
         margin-bottom: 0.45rem;
         font-size: 0.78rem;
         font-weight: 700;
         color: var(--ba-chocolate, #2D120D);
     }

     .camp-assign-row {
         display: flex;
         align-items: center;
         gap: 0.6rem;
         flex-wrap: wrap;
     }

     .camp-assign-row select {
         flex: 1 1 260px;
         min-height: 40px;
         padding: 0.5rem 0.82rem;
         border-radius: 11px;
         border: 1px solid #DED3BE;
         background: #FFFFFF;
         color: var(--ba-chocolate, #2D120D);
         font: inherit;
         font-size: 0.85rem;
     }

     .camp-modal-list-head {
         display: flex;
         align-items: center;
         justify-content: space-between;
         gap: 0.5rem;
         margin: 1.15rem 0 0.65rem;
     }

     .camp-modal-list-head h3 {
         margin: 0;
         font-size: 0.92rem;
         font-weight: 800;
         color: var(--ba-chocolate, #2D120D);
     }

     .camp-modal-table-wrap {
         overflow-x: auto;
         border-radius: 12px;
         border: 1px solid #EDE5D6;
     }

     .camp-modal-table {
         width: 100%;
         min-width: 540px;
         border-collapse: collapse;
         font-size: 0.82rem;
         text-align: left;
     }

     .camp-modal-table thead th {
         padding: 0.68rem 0.85rem;
         background: #F6F1E6;
         color: var(--ba-chocolate, #2D120D);
         font-size: 0.7rem;
         font-weight: 800;
         letter-spacing: 0.04em;
         text-transform: uppercase;
         border-bottom: 1px solid #E6DCC8;
     }

     .camp-modal-table tbody td {
         padding: 0.72rem 0.85rem;
         border-bottom: 1px solid #F1EAE0;
         color: #46322D;
         vertical-align: middle;
     }

     .camp-modal-table tbody tr:last-child td {
         border-bottom: none;
     }

     .camp-creator-email {
         display: block;
         font-size: 0.74rem;
         color: var(--ba-muted, #6F5A54);
     }

     .camp-badge-muted {
         background: #EFECE6;
         color: #5C4F4A;
         border-color: #DCD4C8;
     }

     .camp-modal-footer {
         display: flex;
         justify-content: flex-end;
         margin-top: 1.15rem;
         padding-top: 0.9rem;
         border-top: 1px solid #EFE7D8;
     }

    </style>
</head>

<body class="camp-body">

<header class="camp-navbar">
    <div class="camp-navbar-inner">
        <a href="/dashboard" class="camp-brand">
            <span class="camp-brand-mark" aria-hidden="true">B</span>
            <span>Bintang Agency</span>
        </a>

        <nav class="camp-nav-links" aria-label="Navigasi utama">
            <a href="/dashboard" class="camp-nav-link">Dashboard</a>
            <a href="/campaigns" class="camp-nav-link is-active" aria-current="page">Campaign</a>
            <a href="/creators" class="camp-nav-link">Creator</a>
            <a href="/affiliate-links" class="camp-nav-link">Affiliate Link</a>
            <a href="/payouts" class="camp-nav-link">Pencairan</a>
            <a href="/brands" class="camp-nav-link">Brand &amp; Produk</a>
        </nav>

        <button
            class="camp-logout"
            id="campaign-logout"
            type="button"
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

<main
    id="campaign-management-page"
    class="camp-container"
>

    <section class="camp-hero">
        <div>
            <span class="camp-eyebrow">Admin Workspace</span>
            <h1 class="camp-title">Campaign Management</h1>
            <p class="camp-subtitle">
                Kelola campaign, informasi brand, periode tayang, dan produk afiliasi Bintang Agency.
            </p>
        </div>

        <a href="/dashboard" class="button secondary">
            &larr; Kembali ke Dashboard
        </a>
    </section>

    <div
        id="campaign-page-status"
        class="notice"
        role="status"
        aria-live="polite"
    >
        Memuat Campaign Management...
    </div>

    <!-- FORM CAMPAIGN -->
    <section
        id="campaign-form-panel"
        class="panel"
        hidden
    >
        <div class="camp-panel-head">
            <div>
                <h2 id="campaign-form-title">Tambah Campaign</h2>
                <p class="camp-panel-desc">Lengkapi detail campaign dan pilih produk yang dipromosikan.</p>
            </div>
            <span class="camp-pill-note">Form Campaign</span>
        </div>

        <form id="campaign-form">
            <div class="form-grid">

                <div class="form-field full">
                    <label for="campaign-name">Nama Campaign</label>
                    <input
                        id="campaign-name"
                        type="text"
                        maxlength="200"
                        placeholder="Contoh: KIME GMV Race Batch 2"
                        required
                    >
                </div>

                <div class="form-field">
                    <label for="campaign-brand">Brand</label>
                    <select id="campaign-brand" required>
                        <option value="">Pilih Brand</option>
                    </select>
                </div>

                <div class="form-field">
                    <label for="campaign-status">Status Campaign</label>
                    <select id="campaign-status" required>
                        <option value="draft">Draft</option>
                        <option value="active">Active</option>
                        <option value="paused">Paused</option>
                        <option value="completed">Completed</option>
                    </select>
                </div>

                <div class="form-field full">
                    <label for="campaign-description">Deskripsi</label>
                    <textarea
                        id="campaign-description"
                        placeholder="Tuliskan ringkasan singkat, mekanisme, atau catatan campaign..."
                    ></textarea>
                </div>

                <div class="form-field full">
                    <label for="campaign-url">Destination URL</label>
                    <input
                        id="campaign-url"
                        type="url"
                        placeholder="https://example.com/produk"
                        required
                    >
                </div>

                <div class="form-field">
                    <label for="campaign-start">Tanggal Mulai</label>
                    <input
                        id="campaign-start"
                        type="date"
                        required
                    >
                </div>

                <div class="form-field">
                    <label for="campaign-end">Tanggal Selesai</label>
                    <input
                        id="campaign-end"
                        type="date"
                        required
                    >
                </div>

                <div class="form-field full">
                    <label>Produk Campaign</label>
                    <div
                        id="campaign-product-options"
                        class="product-options"
                    >
                        Pilih brand terlebih dahulu.
                    </div>
                </div>

            </div>

            <div class="form-actions">
                <button
                    type="submit"
                    class="button primary"
                    id="campaign-submit"
                >
                    Simpan Campaign
                </button>

                <button
                    type="button"
                    class="button secondary"
                    id="campaign-cancel"
                >
                    Batal
                </button>
            </div>

            <p id="campaign-form-status" role="status"></p>
        </form>
    </section>

    <!-- DAFTAR CAMPAIGN -->
    <section class="panel">
        <div class="camp-panel-head">
            <div>
                <h2>Daftar Campaign</h2>
                <p class="camp-panel-desc">Semua campaign yang terdaftar dalam sistem affiliate.</p>
            </div>

            <button
                type="button"
                class="button primary"
                id="campaign-add"
            >
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="12" y1="5" x2="12" y2="19"/>
                    <line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                Tambah Campaign
            </button>
        </div>

        <div class="camp-toolbar">
            <div class="camp-toolbar-search">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="8"/>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <input
                    type="search"
                    id="camp-search"
                    placeholder="Cari ID, nama campaign, brand, atau produk..."
                    aria-label="Cari campaign"
                >
            </div>

            <div class="camp-toolbar-filters">
                <select id="camp-filter-brand" aria-label="Filter Brand">
                    <option value="">Semua Brand</option>
                </select>

                <select id="camp-filter-status" aria-label="Filter Status">
                    <option value="">Semua Status</option>
                    <option value="draft">Draft</option>
                    <option value="active">Active</option>
                    <option value="paused">Paused</option>
                    <option value="completed">Completed</option>
                </select>

                <select id="camp-page-size" aria-label="Jumlah baris per halaman">
                    <option value="10" selected>10 / halaman</option>
                    <option value="25">25 / halaman</option>
                    <option value="50">50 / halaman</option>
                    <option value="all">Tampilkan Semua</option>
                </select>

                <button type="button" id="camp-filter-reset" class="camp-btn-reset">
                    Reset
                </button>
            </div>
        </div>

        <div class="table-wrapper">
            <table class="camp-table">
                <thead>
                    <tr>
                        <th>Campaign ID</th>
                        <th>Nama Campaign</th>
                        <th>Brand</th>
                        <th>Periode</th>
                        <th>Produk</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="campaign-table-body">
                    <tr>
                        <td colspan="7">Memuat data campaign...</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="camp-table-footer">
            <div id="camp-table-status" class="camp-table-status">
                Memuat data campaign...
            </div>
            <div id="camp-pagination" class="camp-pagination" aria-label="Navigasi halaman campaign"></div>
        </div>

    </section>

</main>

<div
    id="campaign-creators-modal"
    class="camp-modal-backdrop"
    role="dialog"
    aria-modal="true"
    aria-labelledby="campaign-creators-title"
    hidden
>
    <div class="camp-modal-card">
        <div class="camp-modal-head">
            <div>
                <h2 id="campaign-creators-title">Kelola Creator Campaign</h2>
                <p id="campaign-creators-subtitle" class="camp-modal-sub">-</p>
            </div>
            <button
                type="button"
                id="campaign-creators-close"
                class="camp-modal-close"
                aria-label="Tutup modal kelola creator"
            >
                &times;
            </button>
        </div>

        <div id="campaign-creators-status" class="camp-modal-status" role="status" aria-live="polite"></div>

    <form id="campaign-creator-assign-form" class="camp-assign-box">
        <label for="campaign-creator-select" class="camp-assign-label">
            Tambahkan Creator Aktif ke Campaign Ini
        </label>
        <div class="camp-assign-row">
            <select id="campaign-creator-select" required disabled>
                <option value="">Memuat daftar Creator...</option>
            </select>
            <button type="submit" id="campaign-creator-assign-btn" class="button primary" disabled>
                + Assign Creator
            </button>
        </div>
    </form>

    <div class="camp-modal-list-head">
        <h3>Creator Terdaftar</h3>
        <span id="campaign-creators-count" class="ba-badge ba-badge-cream">0 Creator</span>
    </div>

    <div class="camp-modal-table-wrap">
        <table class="camp-modal-table">
            <thead>
                <tr>
                    <th>Creator</th>
                    <th>Bergabung</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="campaign-creators-tbody">
                <tr>
                    <td colspan="4">Memuat data partisipasi creator...</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="camp-modal-footer">
        <button type="button" id="campaign-creators-done" class="button secondary">
            Tutup
        </button>
    </div>
    </div>
</div>

</body>
</html>