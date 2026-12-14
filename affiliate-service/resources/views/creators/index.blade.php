<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Creator Management - Bintang Agency</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            background: #f5f7fb;
            color: #202938;
            font-family: Arial, sans-serif;
        }

        .creator-container {
            max-width: 1200px;
            margin: 35px auto;
            padding: 0 22px;
        }

        .creator-header {
            background: #fff;
            padding: 18px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e5e7eb;
        }

        .creator-brand {
            font-size: 20px;
            font-weight: bold;
        }

        .creator-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .creator-panel {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,.04);
        }

        .creator-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .creator-field {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .creator-field.full {
            grid-column: 1 / -1;
        }

        .creator-field input,
        .creator-field select {
            padding: 11px;
            border: 1px solid #d5dbe5;
            border-radius: 7px;
            width: 100%;
        }

        .creator-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .creator-button {
            padding: 10px 17px;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-weight: 600;
        }

        .creator-primary {
            background: #2563eb;
            color: white;
        }

        .creator-secondary {
            background: #e9edf5;
            color: #263247;
        }

        .creator-danger {
            background: #dc2626;
            color: white;
        }

        .creator-notice {
            padding: 13px;
            background: #eaf1ff;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .creator-table-wrapper {
            overflow-x: auto;
        }

        .creator-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        .creator-table th,
        .creator-table td {
            padding: 13px;
            text-align: left;
            border-bottom: 1px solid #e8ebf0;
        }

        .creator-table th {
            background: #f7f8fa;
        }

        .creator-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .creator-active {
            background: #dcfce7;
            color: #166534;
        }

        .creator-inactive {
            background: #e5e7eb;
            color: #374151;
        }

        .creator-suspended {
            background: #fee2e2;
            color: #991b1b;
        }

        @media(max-width: 650px) {
            .creator-grid {
                grid-template-columns: 1fr;
            }

            .creator-heading {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<header class="creator-header">
    <div class="creator-brand">
        BINTANG AGENCY
    </div>

    <button
        type="button"
        class="creator-button creator-danger"
        id="creator-logout"
    >
        Logout
    </button>
</header>

<main id="creator-management-page" class="creator-container">

    <div class="creator-heading">
        <div>
            <h1>Creator Management</h1>
            <p>Mengelola data dan identitas affiliate creator.</p>
        </div>

        <a href="/dashboard" class="creator-button creator-secondary">
            ← Kembali ke Dashboard
        </a>
    </div>

    <div
        id="creator-page-status"
        class="creator-notice"
        role="status"
    >
        Memuat Creator Management...
    </div>

    <!-- FORM CREATOR -->

    <section
        id="creator-form-panel"
        class="creator-panel"
        hidden
    >

        <h2 id="creator-form-title">
            Tambah Creator
        </h2>

        <form id="creator-form">

            <div class="creator-grid">

                <div class="creator-field" id="creator-id-field">

                    <label for="creator-id-input">
                        Creator ID
                    </label>

                    <input
                        id="creator-id-input"
                        type="text"
                        placeholder="Contoh: CRT-001"
                        maxlength="100"
                        required
                    >

                </div>

                <div class="creator-field" id="creator-keycloak-field">

                    <label for="creator-keycloak-input">
                        Keycloak User ID
                    </label>

                    <input
                        id="creator-keycloak-input"
                        type="text"
                        placeholder="UUID dari Keycloak"
                        pattern="[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}"
                        required
                    >

                </div>

                <div class="creator-field">

                    <label for="creator-name">
                        Nama Creator
                    </label>

                    <input
                        id="creator-name"
                        type="text"
                        maxlength="150"
                        required
                    >

                </div>

                <div class="creator-field">

                    <label for="creator-email">
                        Email
                    </label>

                    <input
                        id="creator-email"
                        type="email"
                        maxlength="150"
                        required
                    >

                </div>

                <div class="creator-field">

                    <label for="creator-phone">
                        Nomor Telepon
                    </label>

                    <input
                        id="creator-phone"
                        type="text"
                        maxlength="30"
                        placeholder="08xxxxxxxxxx"
                    >

                </div>

                <div class="creator-field">

                    <label for="creator-status">
                        Status Creator
                    </label>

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

        <div class="creator-heading">

            <h2>Daftar Creator</h2>

            <button
                type="button"
                id="creator-add"
                class="creator-button creator-primary"
            >
                + Tambah Creator
            </button>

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
                        <td colspan="7">
                            Memuat data Creator...
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>

    </section>

</main>

</body>
</html>
