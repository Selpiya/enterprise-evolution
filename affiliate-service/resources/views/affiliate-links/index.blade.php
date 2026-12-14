<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Affiliate Link Management - Bintang Agency</title>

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

        .navbar a {
            color: white;
            text-decoration: none;
        }

        .container {
            max-width: 1250px;
            margin: 40px auto;
            padding: 0 25px;
        }

        .page-header {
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

        .form-field label {
            font-weight: 600;
        }

        .form-field input,
        .form-field select {
            padding: 12px;
            border: 1px solid #dce3ed;
            border-radius: 7px;
            font-size: 14px;
            background: white;
        }

        .button {
            border: none;
            padding: 11px 18px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: 600;
        }

        .primary {
            background: #294b91;
            color: white;
        }

        .secondary {
            background: #e8edf5;
            color: #172b4d;
        }

        .button:disabled {
            opacity: .6;
            cursor: not-allowed;
        }

        .form-actions {
            margin-top: 20px;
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
            background: #f7f9fc;
        }

        td a {
            color: #294b91;
            word-break: break-all;
        }

        .badge {
            background: #e4f8ed;
            color: #18794e;
            padding: 5px 10px;
            border-radius: 20px;
        }

        .status {
            margin-top: 15px;
            color: #64748b;
            font-size: 14px;
        }

        .form-status {
            margin-top: 15px;
            font-size: 14px;
        }

        @media (max-width: 700px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .container {
                margin-top: 25px;
            }
        }
    </style>
</head>

<body>

<div id="affiliate-link-management-page">

    <nav class="navbar">
        <strong>BINTANG AGENCY</strong>

        <a href="/dashboard">← Kembali ke Dashboard</a>
    </nav>

    <main class="container">

        <header class="page-header">
            <h1>Affiliate Link Management</h1>

            <p>
                Kelola dan bagikan affiliate link kepada Creator
                berdasarkan Campaign yang diikuti.
            </p>
        </header>

        <div id="affiliate-link-page-status" class="status">
            Menghubungkan sistem...
        </div>

        <div id="affiliate-link-content">

            <section class="panel">

                <h2>Buat Affiliate Link</h2>

                <p>
                    Pilih Campaign dan Creator untuk membuat
                    affiliate link secara otomatis.
                </p>

                <form id="affiliate-link-form">

                    <div class="form-grid">

                        <div class="form-field">

                            <label for="affiliate-campaign">
                                Campaign
                            </label>

                            <select
                                id="affiliate-campaign"
                                name="campaign_id"
                                required
                            >
                                <option value="">
                                    Memuat Campaign...
                                </option>
                            </select>

                        </div>

                        <div class="form-field">

                            <label for="affiliate-creator">
                                Creator
                            </label>

                            <select
                                id="affiliate-creator"
                                name="creator_id"
                                required
                                disabled
                            >
                                <option value="">
                                    Pilih Campaign terlebih dahulu
                                </option>
                            </select>

                        </div>

                    </div>

                    <div class="form-actions">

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
                    class="form-status"
                    role="status"
                    aria-live="polite"
                ></div>

            </section>

            <section class="panel">

                <h2>Daftar Affiliate Link</h2>

                <div class="table-wrapper">

                    <table>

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
                                <td colspan="6">
                                    Memuat data affiliate link...
                                </td>
                            </tr>

                        </tbody>

                    </table>

                </div>

                <div
                    id="affiliate-link-table-status"
                    class="status"
                ></div>

            </section>

        </div>

    </main>

</div>

</body>
</html>
