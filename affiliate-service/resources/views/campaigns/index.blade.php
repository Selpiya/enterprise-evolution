<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Campaign Management - Bintang Agency</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6fa;
            color: #17243d;
        }

        .navbar {
            background: #172b4d;
            color: white;
            padding: 20px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar strong {
            font-size: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 25px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
        }

        .page-header p {
            color: #718096;
        }

        .panel {
            background: white;
            padding: 25px;
            border-radius: 12px;
            border: 1px solid #e5eaf1;
            margin-bottom: 25px;
        }

        .button {
            border: none;
            padding: 11px 18px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
        }

        .primary {
            background: #294b91;
            color: white;
        }

        .secondary {
            background: #e8edf5;
            color: #172b4d;
        }

        .danger {
            background: #e05252;
            color: white;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .form-field {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-field.full {
            grid-column: 1 / -1;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #d5dce6;
            border-radius: 7px;
            font: inherit;
        }

        textarea {
            min-height: 90px;
            resize: vertical;
        }

        .product-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 10px;
        }

        .product-option {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px;
            background: #f5f7fb;
            border-radius: 7px;
        }

        .product-option input {
            width: auto;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #e5eaf1;
            font-size: 13px;
        }

        th {
            background: #f4f6fa;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 10px;
            background: #e8edf5;
            border-radius: 20px;
            font-size: 12px;
        }

        .notice {
            padding: 12px 15px;
            border-radius: 7px;
            margin-bottom: 18px;
            background: #edf3ff;
            color: #294b91;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        [hidden] {
            display: none !important;
        }

        @media (max-width: 650px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .page-header {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<header class="navbar">
    <strong>Bintang Agency</strong>

    <button
        class="button danger"
        id="campaign-logout"
        type="button"
    >
        Logout
    </button>
</header>

<main
    id="campaign-management-page"
    class="container"
>

    <div class="page-header">

        <div>
            <h1>Campaign Management</h1>

            <p>
                Mengelola campaign dan informasi brand
                Bintang Agency.
            </p>
        </div>

        <a href="/dashboard" class="button secondary">
            ← Kembali ke Dashboard
        </a>

    </div>

    <div
        id="campaign-page-status"
        class="notice"
        role="status"
    >
        Memuat Campaign Management...
    </div>

    <!-- FORM CAMPAIGN -->

    <section
        id="campaign-form-panel"
        class="panel"
        hidden
    >

        <h2 id="campaign-form-title">
            Tambah Campaign
        </h2>

        <form id="campaign-form">

            <div class="form-grid">

                <div class="form-field full">

                    <label for="campaign-name">
                        Nama Campaign
                    </label>

                    <input
                        id="campaign-name"
                        type="text"
                        maxlength="200"
                        required
                    >

                </div>

                <div class="form-field">

                    <label for="campaign-brand">
                        Brand
                    </label>

                    <select
                        id="campaign-brand"
                        required
                    >
                        <option value="">
                            Pilih Brand
                        </option>
                    </select>

                </div>

                <div class="form-field">

                    <label for="campaign-status">
                        Status Campaign
                    </label>

                    <select id="campaign-status" required>

                        <option value="draft">Draft</option>
                        <option value="active">Active</option>
                        <option value="paused">Paused</option>
                        <option value="completed">Completed</option>

                    </select>

                </div>

                <div class="form-field full">

                    <label for="campaign-description">
                        Deskripsi
                    </label>

                    <textarea
                        id="campaign-description"
                    ></textarea>

                </div>

                <div class="form-field full">

                    <label for="campaign-url">
                        Destination URL
                    </label>

                    <input
                        id="campaign-url"
                        type="url"
                        placeholder="https://example.com/produk"
                        required
                    >

                </div>

                <div class="form-field">

                    <label for="campaign-start">
                        Tanggal Mulai
                    </label>

                    <input
                        id="campaign-start"
                        type="date"
                        required
                    >

                </div>

                <div class="form-field">

                    <label for="campaign-end">
                        Tanggal Selesai
                    </label>

                    <input
                        id="campaign-end"
                        type="date"
                        required
                    >

                </div>

                <div class="form-field full">

                    <label>
                        Produk Campaign
                    </label>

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

            <p
                id="campaign-form-status"
                role="status"
            ></p>

        </form>

    </section>

    <!-- DAFTAR CAMPAIGN -->

    <section class="panel">

        <div class="page-header">

            <h2>Daftar Campaign</h2>

            <button
                type="button"
                class="button primary"
                id="campaign-add"
            >
                + Tambah Campaign
            </button>

        </div>

        <div class="table-wrapper">

            <table>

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
                        <td colspan="7">
                            Memuat data campaign...
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>

    </section>

</main>

</body>
</html>
