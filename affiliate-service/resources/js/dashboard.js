import keycloak, { initKeycloak } from './keycloak';

const dashboardPage = document.getElementById('affiliate-dashboard');

if (dashboardPage) {
    const usernameElement = document.getElementById('dashboard-username');
    const roleElement = document.getElementById('dashboard-role');

    const adminPanel = document.getElementById('admin-panel');
    const creatorPanel = document.getElementById('creator-panel');

    const statusElement = document.getElementById('dashboard-status');
    const logoutButton = document.getElementById('dashboard-logout');

    const monitoringUrl = 'http://localhost:8081/api/v1/monitoring';

    const formatCurrency = (value) =>
        new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0,
        }).format(Number(value ?? 0));

    const formatNumber = (value) =>
        Number(value ?? 0).toLocaleString('id-ID');

    async function monitoringRequest(endpoint) {
        await keycloak.updateToken(30);

        return fetch(`${monitoringUrl}/${endpoint}`, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'Authorization': `Bearer ${keycloak.token}`,
            },
        });
    }

    // ==========================================
    // DASHBOARD ADMIN
    // ==========================================

    async function loadRecentTransactions() {
        const tbody = document.getElementById('transaction-table-body');
        const tableStatus = document.getElementById('transaction-status');

        try {
            const response = await monitoringRequest(
                'transaksi-affiliate?per_page=10'
            );

            const result = await response.json().catch(() => ({}));

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }

            tbody.replaceChildren();

            const transactions = result.data ?? [];

            if (transactions.length === 0) {
                const row = tbody.insertRow();
                const cell = row.insertCell();

                cell.colSpan = 6;
                cell.textContent = 'Belum ada transaksi affiliate.';

                tableStatus.textContent =
                    'Tidak ada data transaksi untuk ditampilkan.';

                return;
            }

            transactions.forEach((transaction) => {
                const row = tbody.insertRow();

                const values = [
                    transaction.transaction_id,
                    transaction.creator_id,
                    transaction.campaign_id,
                    formatCurrency(transaction.nominal_transaksi),
                    formatCurrency(transaction.nmv),
                    transaction.occurred_at
                        ? new Date(transaction.occurred_at)
                            .toLocaleString('id-ID')
                        : '-',
                ];

                values.forEach((value) => {
                    const cell = row.insertCell();
                    cell.textContent = value ?? '-';
                });
            });

            tableStatus.textContent =
                `Menampilkan ${transactions.length} transaksi terbaru dari ${result.meta?.total ?? transactions.length} transaksi.`;

        } catch (error) {
            tbody.replaceChildren();

            const row = tbody.insertRow();
            const cell = row.insertCell();

            cell.colSpan = 6;
            cell.textContent = 'Gagal memuat transaksi.';

            tableStatus.textContent =
                `Terjadi kesalahan: ${error.message}`;

            console.error('Transaction API error:', error);
        }
    }

    async function testMonitoringApi() {
        try {
            const response = await monitoringRequest('ringkasan');

            const result = await response.json().catch(() => ({}));

            if (response.ok) {
                const data = result.data ?? {};

                document.getElementById('stat-total-campaign').textContent =
                    formatNumber(data.total_campaign);

                document.getElementById('stat-total-creator').textContent =
                    formatNumber(data.total_creator);

                document.getElementById('stat-total-transaksi').textContent =
                    formatNumber(data.total_transaksi);

                document.getElementById('stat-total-nominal').textContent =
                    formatCurrency(data.total_nominal_transaksi);

                document.getElementById('stat-total-nmv').textContent =
                    formatCurrency(data.total_nmv);

                statusElement.textContent =
                    'Data statistik berhasil dimuat dari Monitoring Service.';

                console.log('Monitoring summary:', data);

                await loadRecentTransactions();

            } else {
                statusElement.textContent =
                    `Monitoring API memberikan HTTP ${response.status}.`;

                console.error('Monitoring API error:', result);
            }

        } catch (error) {
            statusElement.textContent =
                'Gagal menghubungkan Dashboard dengan Monitoring API.';

            console.error('Monitoring connection error:', error);
        }
    }

    // ==========================================
    // FORM PENCATATAN TRANSAKSI ADMIN
    // ==========================================

    const adminTransactionForm = document.getElementById(
        'admin-transaction-form'
    );

    const adminTransactionStatus = document.getElementById(
        'admin-transaction-form-status'
    );

    const adminTransactionSubmit = document.getElementById(
        'admin-submit-transaction'
    );

    if (adminTransactionForm) {

        adminTransactionForm.addEventListener(
            'submit',
            async (event) => {

                event.preventDefault();

                const formData = new FormData(
                    adminTransactionForm
                );

                const payload = {
                    creator_id: String(
                        formData.get('creator_id')
                    ).trim(),

                    campaign_id: String(
                        formData.get('campaign_id')
                    ).trim(),

                    nominal_transaksi: Number(
                        formData.get('nominal_transaksi')
                    ),

                    nmv: Number(
                        formData.get('nmv')
                    ),
                };

                if (
                    !Number.isSafeInteger(payload.nominal_transaksi) ||
                    !Number.isSafeInteger(payload.nmv) ||
                    payload.nominal_transaksi < 0 ||
                    payload.nmv < 0
                ) {
                    adminTransactionStatus.textContent =
                        'Nominal transaksi dan NMV harus berupa bilangan bulat yang valid.';

                    return;
                }

                adminTransactionSubmit.disabled = true;

                adminTransactionStatus.textContent =
                    'Sedang menyimpan transaksi...';

                try {

                    await keycloak.updateToken(30);

                    const response = await fetch(
                        '/api/v1/transaksi-affiliate',
                        {
                            method: 'POST',

                            headers: {
                                'Accept': 'application/json',
                                'Content-Type': 'application/json',
                                'Authorization': `Bearer ${keycloak.token}`,
                            },

                            body: JSON.stringify(payload),
                        }
                    );

                    const result = await response.json()
                        .catch(() => ({}));

                    if (!response.ok) {

                        const validationErrors = Object.values(
                            result.errors ?? {}
                        ).flat();

                        const errorMessage =
                            result.detail ||
                            validationErrors.join(' ') ||
                            result.message ||
                            `HTTP ${response.status}`;

                        throw new Error(errorMessage);
                    }

                    const transaction = result.data ?? {};

                    adminTransactionForm.reset();

                    adminTransactionStatus.textContent =
                        `Transaksi berhasil dicatat! ID: ${
                            transaction.transaction_id ?? '-'
                        }. Data sedang diteruskan ke Monitoring Service.`;

                    console.log(
                        'Transaksi berhasil:',
                        transaction
                    );

                    // Memberikan waktu bagi consumer RabbitMQ
                    // untuk memproses event transaksi.
                    await new Promise(resolve =>
                        setTimeout(resolve, 1000)
                    );

                    // Memperbarui statistik dan tabel Admin.
                    await testMonitoringApi();

                } catch (error) {

                    adminTransactionStatus.textContent =
                        `Gagal menyimpan transaksi: ${error.message}`;

                    console.error(
                        'Submit transaction error:',
                        error
                    );

                } finally {

                    adminTransactionSubmit.disabled = false;

                }
            }
        );
    }

    // ==========================================
    // DASHBOARD CREATOR
    // ==========================================

    async function loadCreatorDashboard() {

        const tbody = document.getElementById(
            'creator-transaction-table-body'
        );

        const campaignBody = document.getElementById(
            'creator-campaign-table-body'
        );

        const linkBody = document.getElementById(
            'creator-link-table-body'
        );

        const clickBody = document.getElementById(
            'creator-click-table-body'
        );

        const clickStatus = document.getElementById(
            'creator-click-status'
        );

        const totalClicksElement = document.getElementById(
            'creator-stat-total-klik'
        );

        const tableStatus = document.getElementById(
            'creator-transaction-status'
        );

        try {

            await keycloak.updateToken(30);

            const headers = {
                'Accept': 'application/json',
                'Authorization': `Bearer ${keycloak.token}`,
            };

            // ======================================
            // MENGAMBIL DATA DARI API
            // ======================================

            const [
                summaryResponse,
                transactionsResponse,
                campaignsResponse,
                linksResponse,
                clicksResponse

            ] = await Promise.all([

                // Ringkasan Creator
                fetch(
                    'http://localhost:8081/api/v1/creator/me/ringkasan',
                    { method: 'GET', headers }
                ),

                // Riwayat Transaksi Creator
                fetch(
                    'http://localhost:8081/api/v1/creator/me/transaksi-affiliate?per_page=10',
                    { method: 'GET', headers }
                ),

                // Campaign Creator
                fetch(
                    '/api/v1/creator/me/campaigns?per_page=20',
                    { method: 'GET', headers }
                ),

                // Affiliate Link Creator
                fetch(
                    '/api/v1/creator/me/affiliate-links?per_page=20',
                    { method: 'GET', headers }
                ),

                // Riwayat Klik Affiliate Creator
                fetch(
                    'http://localhost:8081/api/v1/creator/me/clicks?per_page=10',
                    { method: 'GET', headers }
                ),

            ]);

            // ======================================
            // MEMPROSES RESPONSE API
            // ======================================

            const responses = [
                summaryResponse,
                transactionsResponse,
                campaignsResponse,
                linksResponse,
                clicksResponse
            ];

            const results = await Promise.all(
                responses.map(response =>
                    response.json().catch(() => ({}))
                )
            );

            const failedIndex = responses.findIndex(
                response => !response.ok
            );

            if (failedIndex !== -1) {

                const failed = responses[failedIndex];
                const result = results[failedIndex];

                throw new Error(
                    `HTTP ${failed.status}: ${
                        result.detail ?? 'Gagal mengambil data Creator.'
                    }`
                );
            }

            // Mengambil data masing-masing API.

            const summary = results[0].data ?? {};

            const transactions = results[1].data ?? [];

            const campaigns = results[2].data ?? [];

            const links = results[3].data ?? [];

            const clicks = results[4].data ?? [];

            // ======================================
            // VALIDASI IDENTITAS CREATOR
            // ======================================

            if (!summary.creator_id) {
                throw new Error('Identitas Creator tidak ditemukan.');
            }

            if (!transactions.every(
                item => item.creator_id === summary.creator_id
            )) {
                throw new Error(
                    'Ditemukan transaksi dengan identitas Creator berbeda.'
                );
            }

            // ======================================
            // IDENTITAS CREATOR
            // ======================================

            document.getElementById('creator-id').textContent =
                summary.creator_id;

            // ======================================
            // STATISTIK CREATOR
            // ======================================

            // Total Transaksi
            document.getElementById(
                'creator-stat-total-transaksi'
            ).textContent = formatNumber(
                summary.total_transaksi
            );

            // Total Nominal Transaksi
            document.getElementById(
                'creator-stat-total-nominal'
            ).textContent = formatCurrency(
                summary.total_nominal_transaksi
            );

            // Total NMV
            document.getElementById(
                'creator-stat-total-nmv'
            ).textContent = formatCurrency(
                summary.total_nmv
            );

            // Total Campaign
            document.getElementById(
                'creator-stat-total-campaign'
            ).textContent = formatNumber(
                results[2].meta?.total ?? campaigns.length
            );

            // Total Klik Affiliate
            if (totalClicksElement) {
                totalClicksElement.textContent = formatNumber(
                    results[4].meta?.total ?? clicks.length
                );
            }

            // ======================================
            // RIWAYAT TRANSAKSI CREATOR
            // ======================================

            tbody.replaceChildren();

            if (transactions.length === 0) {

                const row = tbody.insertRow();
                const cell = row.insertCell();

                cell.colSpan = 5;
                cell.textContent = 'Belum ada transaksi affiliate.';

            } else {

                transactions.forEach(transaction => {

                    const row = tbody.insertRow();

                    const values = [
                        transaction.transaction_id,
                        transaction.campaign_id,
                        formatCurrency(transaction.nominal_transaksi),
                        formatCurrency(transaction.nmv),
                        transaction.occurred_at
                            ? new Date(transaction.occurred_at)
                                .toLocaleString('id-ID')
                            : '-',
                    ];

                    values.forEach(value => {

                        const cell = row.insertCell();

                        cell.textContent = value ?? '-';

                    });

                });

            }

            tableStatus.textContent =
                `Menampilkan ${transactions.length} dari ${
                    results[1].meta?.total ?? transactions.length
                } transaksi terbaru.`;

            // ======================================
            // CAMPAIGN SAYA
            // ======================================

            campaignBody.replaceChildren();

            if (campaigns.length === 0) {

                const row = campaignBody.insertRow();
                const cell = row.insertCell();

                cell.colSpan = 4;
                cell.textContent = 'Belum ada campaign yang ditugaskan.';

            } else {

                campaigns.forEach(campaign => {

                    const row = campaignBody.insertRow();

                    const values = [
                        campaign.campaign_name ?? '-',
                        campaign.campaign_id,
                        campaign.participation_status ?? '-',
                        `${campaign.start_date ?? '-'} s.d. ${
                            campaign.end_date ?? '-'
                        }`,
                    ];

                    values.forEach(value => {

                        const cell = row.insertCell();

                        cell.textContent = value ?? '-';

                    });

                });

            }

            document.getElementById(
                'creator-campaign-status'
            ).textContent =
                `Menampilkan ${campaigns.length} campaign.`;

            // ======================================
            // AFFILIATE LINK SAYA
            // ======================================

            linkBody.replaceChildren();

            if (links.length === 0) {

                const row = linkBody.insertRow();
                const cell = row.insertCell();

                cell.colSpan = 5;
                cell.textContent = 'Belum ada affiliate link.';

            } else {

                links.forEach(link => {

                    const row = linkBody.insertRow();

                    row.insertCell().textContent =
                        link.campaign_name ?? link.campaign_id ?? '-';

                    row.insertCell().textContent =
                        link.affiliate_code ?? '-';

                    const urlCell = row.insertCell();

                    const anchor = document.createElement('a');

                    anchor.href = link.affiliate_url;
                    anchor.textContent = link.affiliate_url;
                    anchor.target = '_blank';
                    anchor.rel = 'noopener noreferrer';

                    urlCell.appendChild(anchor);

                    row.insertCell().textContent =
                        link.status ?? '-';

                    const actionCell = row.insertCell();

                    const copyButton = document.createElement('button');

                    copyButton.type = 'button';
                    copyButton.textContent = 'Salin Link';

                    copyButton.addEventListener('click', async () => {

                        try {

                            await navigator.clipboard.writeText(
                                link.affiliate_url
                            );

                            copyButton.textContent = 'Tersalin!';

                        } catch (error) {

                            window.prompt(
                                'Salin affiliate link berikut:',
                                link.affiliate_url
                            );

                        }

                    });

                    actionCell.appendChild(copyButton);

                });

            }

            document.getElementById(
                'creator-link-status'
            ).textContent =
                `Menampilkan ${links.length} affiliate link.`;

            // ======================================
            // RIWAYAT KLIK AFFILIATE CREATOR
            // ======================================

            if (clickBody) {

                clickBody.replaceChildren();

                if (clicks.length === 0) {

                    const row = clickBody.insertRow();
                    const cell = row.insertCell();

                    cell.colSpan = 4;

                    cell.textContent =
                        'Belum ada klik affiliate.';

                } else {

                    clicks.forEach(click => {

                        const row = clickBody.insertRow();

                        const values = [
                            click.click_id,
                            click.affiliate_code,
                            click.campaign_id,
                            click.clicked_at
                                ? new Date(click.clicked_at)
                                    .toLocaleString('id-ID')
                                : '-',
                        ];

                        values.forEach(value => {

                            const cell = row.insertCell();

                            cell.textContent = value ?? '-';

                        });

                    });

                }

            }

            // Status Riwayat Klik
            if (clickStatus) {

                clickStatus.textContent =
                    `Menampilkan ${clicks.length} dari ${
                        results[4].meta?.total ?? clicks.length
                    } klik terbaru.`;

            }

            // ======================================
            // STATUS DASHBOARD CREATOR
            // ======================================

            statusElement.textContent =
                'Dashboard Creator berhasil dimuat.';

            console.log('Creator Summary:', summary);

            console.log('Creator Campaigns:', campaigns);

            console.log('Creator Affiliate Links:', links);

            console.log('Creator Affiliate Clicks:', clicks);

        } catch (error) {

            // ======================================
            // PENANGANAN ERROR DASHBOARD CREATOR
            // ======================================

            tbody.replaceChildren();

            campaignBody.replaceChildren();

            linkBody.replaceChildren();

            if (clickBody) {
                clickBody.replaceChildren();
            }

            const messages = [
                [tbody, 5],
                [campaignBody, 4],
                [linkBody, 5]
            ];

            if (clickBody) {
                messages.push([clickBody, 4]);
            }

            messages.forEach(([body, colspan]) => {

                const row = body.insertRow();

                const cell = row.insertCell();

                cell.colSpan = colspan;

                cell.textContent = 'Gagal memuat data.';

            });

            tableStatus.textContent = error.message;

            document.getElementById(
                'creator-campaign-status'
            ).textContent = error.message;

            document.getElementById(
                'creator-link-status'
            ).textContent = error.message;

            if (clickStatus) {
                clickStatus.textContent = error.message;
            }

            if (totalClicksElement) {
                totalClicksElement.textContent = '-';
            }

            statusElement.textContent =
                `Gagal memuat Dashboard Creator: ${error.message}`;

            console.error('Creator Dashboard Error:', error);

        }

    }

    // ==========================================
    // AUTENTIKASI DAN PEMBAGIAN ROLE
    // ==========================================

    async function startDashboard() {

        try {

            const authenticated = await initKeycloak();

            if (!authenticated) {

                statusElement.textContent =
                    'Sesi tidak ditemukan. Mengarahkan ke halaman login...';

                window.location.replace('/login');

                return;

            }

            await keycloak.updateToken(30);

            const claims = keycloak.tokenParsed ?? {};

            const roles = claims.realm_access?.roles ?? [];

            const username =
                claims.preferred_username ?? 'Pengguna';

            usernameElement.textContent = `Username: ${username}`;

            // ======================================
            // ROLE ADMIN
            // ======================================

            if (roles.includes('admin')) {

                roleElement.textContent = 'Role: Admin Bintang Agency';

                adminPanel.hidden = false;

                creatorPanel.hidden = true;

                statusElement.textContent =
                    'Menghubungkan ke Monitoring API...';

                await testMonitoringApi();

            }

            // ======================================
            // ROLE CREATOR
            // ======================================

            else if (roles.includes('creator')) {

                roleElement.textContent = 'Role: Affiliate Creator';

                adminPanel.hidden = true;

                creatorPanel.hidden = false;

                statusElement.textContent =
                    'Memuat Dashboard Creator...';

                await loadCreatorDashboard();

            }

            // ======================================
            // ROLE TIDAK DIKENAL
            // ======================================

            else {

                roleElement.textContent =
                    'Role: Tidak memiliki akses aplikasi';

                adminPanel.hidden = true;

                creatorPanel.hidden = true;

                statusElement.textContent =
                    'Akses ditolak. Akun tidak memiliki role Admin atau Creator.';

            }

        } catch (error) {

            statusElement.textContent =
                'Gagal memverifikasi identitas pengguna.';

            console.error('Dashboard authentication error:', error);

        }

    }

    // ==========================================
    // LOGOUT
    // ==========================================

    logoutButton.addEventListener('click', async () => {

        try {

            await keycloak.logout({
                redirectUri: window.location.origin + '/login'
            });

        } catch (error) {

            console.error('Logout error:', error);

        }

    });

    // Menjalankan Dashboard
    startDashboard();

}