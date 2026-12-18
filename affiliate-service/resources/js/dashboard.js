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

    const dateTimeFormatter = new Intl.DateTimeFormat('id-ID', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
    });

    const formatDateTime = (value) => {
        if (!value) return '-';
        const date = new Date(value);
        if (Number.isNaN(date.getTime())) return String(value);
        return dateTimeFormatter.format(date);
    };

    const createStatusBadge = (status) => {
        const badge = document.createElement('span');
        const label = status ?? '-';
        const normalized = String(label).trim().toLowerCase();

        let variant = 'ba-badge-info';
        if (['active', 'aktif', 'approved', 'joined', 'paid'].includes(normalized)) {
            variant = 'ba-badge-active';
        } else if (['draft', 'pending', 'menunggu'].includes(normalized)) {
            variant = 'ba-badge-draft';
        } else if (['inactive', 'nonaktif', 'rejected', 'closed', 'ended'].includes(normalized)) {
            variant = 'ba-badge-inactive';
        }

        badge.className = `ba-badge ${variant}`;

        const dot = document.createElement('span');
        dot.className = 'ba-badge-dot';
        dot.setAttribute('aria-hidden', 'true');

        badge.appendChild(dot);
        badge.appendChild(document.createTextNode(label));

        return badge;
    };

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
    // STATE & KONTROL FILTER TRANSAKSI ADMIN
    // ==========================================

    const txSearchInput = document.getElementById('tx-search');
    const txCreatorSelect = document.getElementById('tx-filter-creator');
    const txCampaignSelect = document.getElementById('tx-filter-campaign');
    const txPageSizeSelect = document.getElementById('tx-page-size');
    const txResetButton = document.getElementById('tx-filter-reset');
    const txPagination = document.getElementById('tx-pagination');
    const txTotalBadge = document.getElementById('tx-total-badge');

    const txState = {
        allItems: [],
        totalFromApi: 0,
        isPartial: false,
        search: '',
        creator: '',
        campaign: '',
        pageSize: txPageSizeSelect?.value || '10',
        page: 1,
    };

    function populateFilterSelect(selectElement, placeholder, values, currentValue) {
        if (!selectElement) return '';

        const sorted = [...values].sort((a, b) =>
            String(a).localeCompare(String(b), 'id-ID')
        );

        selectElement.replaceChildren();

        const defaultOption = document.createElement('option');
        defaultOption.value = '';
        defaultOption.textContent = placeholder;
        selectElement.appendChild(defaultOption);

        sorted.forEach((value) => {
            const option = document.createElement('option');
            option.value = value;
            option.textContent = value;
            selectElement.appendChild(option);
        });

        const nextValue = sorted.includes(currentValue) ? currentValue : '';
        selectElement.value = nextValue;
        return nextValue;
    }

    function syncTransactionFilters() {
        const creators = new Set();
        const campaigns = new Set();

        txState.allItems.forEach((tx) => {
            if (tx.creator_id) creators.add(String(tx.creator_id));
            if (tx.campaign_id) campaigns.add(String(tx.campaign_id));
        });

        txState.creator = populateFilterSelect(
            txCreatorSelect,
            'Semua Creator',
            creators,
            txState.creator
        );

        txState.campaign = populateFilterSelect(
            txCampaignSelect,
            'Semua Campaign',
            campaigns,
            txState.campaign
        );
    }

    function getFilteredTransactions() {
        const query = txState.search.trim().toLowerCase();

        return txState.allItems.filter((tx) => {
            if (txState.creator && String(tx.creator_id ?? '') !== txState.creator) {
                return false;
            }

            if (txState.campaign && String(tx.campaign_id ?? '') !== txState.campaign) {
                return false;
            }

            if (query) {
                const haystack = [
                    tx.transaction_id,
                    tx.creator_id,
                    tx.campaign_id,
                ]
                    .map((field) => String(field ?? '').toLowerCase())
                    .join(' ');

                if (!haystack.includes(query)) {
                    return false;
                }
            }

            return true;
        });
    }

    function buildPageItems(currentPage, totalPages) {
        if (totalPages <= 7) {
            return Array.from({ length: totalPages }, (_, idx) => idx + 1);
        }

        const pages = new Set([
            1,
            totalPages,
            currentPage - 1,
            currentPage,
            currentPage + 1,
        ]);

        const valid = [...pages]
            .filter((page) => page >= 1 && page <= totalPages)
            .sort((a, b) => a - b);

        const items = [];
        valid.forEach((page, idx) => {
            if (idx > 0 && page - valid[idx - 1] > 1) {
                items.push('...');
            }
            items.push(page);
        });

        return items;
    }

    function renderPaginationControls(totalPages) {
        if (!txPagination) return;

        txPagination.replaceChildren();

        if (txState.pageSize === 'all' || totalPages <= 1) {
            return;
        }

        const createButton = (label, targetPage, { disabled = false, active = false } = {}) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = active ? 'dash-page-btn is-active' : 'dash-page-btn';
            button.textContent = label;
            button.disabled = disabled;

            if (active) {
                button.setAttribute('aria-current', 'page');
            }

            if (!disabled && !active) {
                button.addEventListener('click', () => {
                    txState.page = targetPage;
                    renderAdminTransactions();
                });
            }

            return button;
        };

        txPagination.appendChild(
            createButton('‹', txState.page - 1, { disabled: txState.page <= 1 })
        );

        buildPageItems(txState.page, totalPages).forEach((item) => {
            if (item === '...') {
                const ellipsis = document.createElement('span');
                ellipsis.textContent = '…';
                ellipsis.style.padding = '0 0.25rem';
                ellipsis.style.color = '#8A766F';
                ellipsis.style.fontWeight = '700';
                txPagination.appendChild(ellipsis);
                return;
            }

            txPagination.appendChild(
                createButton(String(item), item, { active: item === txState.page })
            );
        });

        txPagination.appendChild(
            createButton('›', txState.page + 1, { disabled: txState.page >= totalPages })
        );
    }

    function renderAdminTransactions() {
        const tbody = document.getElementById('transaction-table-body');
        const tableStatus = document.getElementById('transaction-status');

        if (!tbody || !tableStatus) return;

        const filtered = getFilteredTransactions();
        const totalLoaded = txState.allItems.length;
        const hasFilter = Boolean(
            txState.search.trim() || txState.creator || txState.campaign
        );

        if (txTotalBadge) {
            if (totalLoaded === 0) {
                txTotalBadge.textContent = '0 Transaksi';
            } else if (hasFilter) {
                txTotalBadge.textContent =
                    `${formatNumber(filtered.length)} dari ${formatNumber(totalLoaded)} Transaksi`;
            } else {
                txTotalBadge.textContent = `${formatNumber(totalLoaded)} Transaksi`;
            }
        }

        tbody.replaceChildren();

        if (totalLoaded === 0) {
            const row = tbody.insertRow();
            const cell = row.insertCell();
            cell.colSpan = 7;
            cell.className = 'ba-empty';
            cell.textContent = 'Belum ada transaksi affiliate.';

            tableStatus.textContent = 'Tidak ada data transaksi untuk ditampilkan.';
            renderPaginationControls(1);
            return;
        }

        if (filtered.length === 0) {
            const row = tbody.insertRow();
            const cell = row.insertCell();
            cell.colSpan = 7;
            cell.className = 'ba-empty';
            cell.textContent =
                'Tidak ada transaksi yang cocok dengan pencarian atau filter.';

            tableStatus.textContent =
                `0 transaksi cocok dari ${formatNumber(totalLoaded)} transaksi yang dimuat.`;
            renderPaginationControls(1);
            return;
        }

        const isShowAll = txState.pageSize === 'all';
        const pageSize = isShowAll ? filtered.length : Math.max(1, Number(txState.pageSize) || 10);
        const totalPages = Math.max(1, Math.ceil(filtered.length / pageSize));

        if (txState.page > totalPages) txState.page = totalPages;
        if (txState.page < 1) txState.page = 1;

        const startIndex = (txState.page - 1) * pageSize;
        const visibleRows = filtered.slice(startIndex, startIndex + pageSize);
        const endNumber = startIndex + visibleRows.length;

        visibleRows.forEach((transaction) => {
            const row = tbody.insertRow();

            const idCell = row.insertCell();
            idCell.className = 'ba-mono';
            idCell.style.fontWeight = '600';
            idCell.style.color = '#6B0B0C';
            idCell.textContent = transaction.transaction_id ?? '-';

            const creatorCell = row.insertCell();
            const creatorBadge = document.createElement('span');
            creatorBadge.className = 'ba-badge ba-badge-cream';
            creatorBadge.textContent = transaction.creator_id ?? '-';
            creatorCell.appendChild(creatorBadge);

            const campaignCell = row.insertCell();
            campaignCell.className = 'ba-mono';
            campaignCell.textContent = transaction.campaign_id ?? '-';

            const nominalCell = row.insertCell();
            nominalCell.style.fontWeight = '600';
            nominalCell.textContent = formatCurrency(transaction.nominal_transaksi);

            const nmvCell = row.insertCell();
            nmvCell.style.fontWeight = '700';
            nmvCell.style.color = '#2D120D';
            nmvCell.textContent = formatCurrency(transaction.nmv);

            const timeCell = row.insertCell();
            timeCell.style.whiteSpace = 'nowrap';
            timeCell.textContent = formatDateTime(transaction.occurred_at);

            const actionCell = row.insertCell();
            actionCell.style.whiteSpace = 'nowrap';
            const detailBtn = document.createElement('button');
            detailBtn.type = 'button';
            detailBtn.className = 'dash-tx-detail-btn';
            detailBtn.dataset.txDetail = transaction.transaction_id ?? '';
            detailBtn.disabled = !transaction.transaction_id;
            detailBtn.textContent = 'Detail';
            actionCell.appendChild(detailBtn);
        });

        const baseNote = isShowAll
            ? `Menampilkan semua ${formatNumber(filtered.length)} transaksi`
            : `Menampilkan ${formatNumber(startIndex + 1)}–${formatNumber(endNumber)} dari ${formatNumber(filtered.length)} transaksi`;

        const filterNote = hasFilter
            ? ` (difilter dari ${formatNumber(totalLoaded)} transaksi).`
            : '.';

        const partialNote = txState.isPartial
            ? ` (sebagian data dimuat dari total ${formatNumber(txState.totalFromApi)})`
            : '';

        tableStatus.textContent = `${baseNote}${filterNote}${partialNote}`;
        renderPaginationControls(totalPages);
    }

    function bindTransactionFilterEvents() {
        if (txSearchInput) {
            txSearchInput.addEventListener('input', (event) => {
                txState.search = event.target.value;
                txState.page = 1;
                renderAdminTransactions();
            });
        }

        if (txCreatorSelect) {
            txCreatorSelect.addEventListener('change', (event) => {
                txState.creator = event.target.value;
                txState.page = 1;
                renderAdminTransactions();
            });
        }

        if (txCampaignSelect) {
            txCampaignSelect.addEventListener('change', (event) => {
                txState.campaign = event.target.value;
                txState.page = 1;
                renderAdminTransactions();
            });
        }

        if (txPageSizeSelect) {
            txPageSizeSelect.addEventListener('change', (event) => {
                txState.pageSize = event.target.value;
                txState.page = 1;
                renderAdminTransactions();
            });
        }

        if (txResetButton) {
            txResetButton.addEventListener('click', () => {
                txState.search = '';
                txState.creator = '';
                txState.campaign = '';
                txState.pageSize = '10';
                txState.page = 1;

                if (txSearchInput) txSearchInput.value = '';
                if (txCreatorSelect) txCreatorSelect.value = '';
                if (txCampaignSelect) txCampaignSelect.value = '';
                if (txPageSizeSelect) txPageSizeSelect.value = '10';

                renderAdminTransactions();
            });
        }
    }

    bindTransactionFilterEvents();

    // ==========================================
    // MODAL DETAIL TRANSAKSI ADMIN
    // ==========================================

    const txDetailModal = document.getElementById('tx-detail-modal');
    const txDetailSubtitle = document.getElementById('tx-detail-subtitle');
    const txDetailStatus = document.getElementById('tx-detail-status');
    const txDetailGrid = document.getElementById('tx-detail-grid');
    const txDetailClose = document.getElementById('tx-detail-close');
    const txDetailDone = document.getElementById('tx-detail-done');
    const adminTxTableBody = document.getElementById('transaction-table-body');
    let txDetailToken = 0;

    function setTxDetailStatus(message, tone = 'info') {
        if (!txDetailStatus) return;
        txDetailStatus.textContent = message;
        if (!message) return;
        const tones = {
            info: { bg: '#EAF4F6', border: '#C8DFE4', color: '#1F4E59' },
            error: { bg: '#F8E2E2', border: '#E4B7B7', color: '#6B0B0C' },
        };
        const style = tones[tone] ?? tones.info;
        txDetailStatus.style.background = style.bg;
        txDetailStatus.style.borderColor = style.border;
        txDetailStatus.style.color = style.color;
    }

    function appendDetailItem(label, value, { full = false, mono = false, accent = false } = {}) {
        if (!txDetailGrid) return;
        const wrap = document.createElement('div');
        wrap.className = full ? 'dash-detail-item full' : 'dash-detail-item';

        const dt = document.createElement('dt');
        dt.textContent = label;

        const dd = document.createElement('dd');
        if (mono) dd.className = 'ba-mono';
        if (accent) dd.style.color = '#6B0B0C';
        dd.textContent = value ?? '-';

        wrap.appendChild(dt);
        wrap.appendChild(dd);
        txDetailGrid.appendChild(wrap);
    }

    async function openTransactionDetail(transactionId) {
        if (!txDetailModal || !transactionId) return;

        const currentToken = ++txDetailToken;
        if (txDetailSubtitle) txDetailSubtitle.textContent = `ID: ${transactionId}`;
        if (txDetailGrid) {
            txDetailGrid.hidden = true;
            txDetailGrid.replaceChildren();
        }
        setTxDetailStatus('Mengambil detail transaksi dari Monitoring Service...', 'info');

        txDetailModal.hidden = false;
        document.body.style.overflow = 'hidden';

        try {
            const response = await monitoringRequest(
                `transaksi-affiliate/${encodeURIComponent(transactionId)}`
            );
            const result = await response.json().catch(() => ({}));

            if (currentToken !== txDetailToken) return;

            if (!response.ok) {
                throw new Error(
                    result.detail || result.title || result.message || `HTTP ${response.status}`
                );
            }

            const detail = result.data ?? {};
            if (txDetailGrid) {
                txDetailGrid.replaceChildren();

                appendDetailItem('Transaction ID', detail.transaction_id ?? '-', {
                    full: true,
                    mono: true,
                    accent: true,
                });
                appendDetailItem('Creator ID', detail.creator_id ?? '-', { mono: true });
                appendDetailItem('Campaign ID', detail.campaign_id ?? '-', { mono: true });
                appendDetailItem('Nominal Transaksi', formatCurrency(detail.nominal_transaksi));
                appendDetailItem('NMV', formatCurrency(detail.nmv));
                appendDetailItem('Waktu Transaksi', formatDateTime(detail.occurred_at), { full: true });

                if (detail.created_at) {
                    appendDetailItem('Diterima Monitoring', formatDateTime(detail.created_at));
                }
                if (detail.updated_at) {
                    appendDetailItem('Terakhir Diperbarui', formatDateTime(detail.updated_at));
                }

                txDetailGrid.hidden = false;
            }

            setTxDetailStatus('');
        } catch (error) {
            if (currentToken !== txDetailToken) return;
            setTxDetailStatus(`Gagal memuat detail transaksi: ${error.message}`, 'error');
        }
    }

    function closeTransactionDetail() {
        if (!txDetailModal) return;
        txDetailModal.hidden = true;
        document.body.style.overflow = '';
        txDetailToken += 1;
        setTxDetailStatus('');
    }

    txDetailClose?.addEventListener('click', closeTransactionDetail);
    txDetailDone?.addEventListener('click', closeTransactionDetail);
    txDetailModal?.addEventListener('click', (event) => {
        if (event.target === txDetailModal) closeTransactionDetail();
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && txDetailModal && !txDetailModal.hidden) {
            closeTransactionDetail();
        }
    });
    adminTxTableBody?.addEventListener('click', (event) => {
        const button = event.target.closest('[data-tx-detail]');
        if (button && !button.disabled) {
            openTransactionDetail(button.dataset.txDetail);
        }
    });

    // ==========================================
    // DASHBOARD ADMIN (AMBIL SEMUA HALAMAN API)
    // ==========================================

    async function fetchTransactionPage(perPage, page) {
        const response = await monitoringRequest(
            `transaksi-affiliate?per_page=${perPage}&page=${page}`
        );
        const result = await response.json().catch(() => ({}));
        return { response, result };
    }

    async function fetchAllAdminTransactions() {
        const candidates = [100, 50, 25, 10];
        let activePerPage = 100;
        let firstPayload = null;

        for (const candidate of candidates) {
            const { response, result } = await fetchTransactionPage(candidate, 1);

            if (response.ok) {
                activePerPage = candidate;
                firstPayload = result;
                break;
            }

            if (response.status !== 422) {
                throw new Error(`HTTP ${response.status}`);
            }
        }

        if (!firstPayload) {
            throw new Error('HTTP 422');
        }

        const collected = [];
        const seenIds = new Set();

        const appendBatch = (items) => {
            items.forEach((item) => {
                const key = item?.transaction_id ?? JSON.stringify(item);
                if (!seenIds.has(key)) {
                    seenIds.add(key);
                    collected.push(item);
                }
            });
        };

        const firstBatch = Array.isArray(firstPayload.data) ? firstPayload.data : [];
        appendBatch(firstBatch);

        const meta = firstPayload.meta ?? {};
        const expectedTotal = Number(meta.total ?? firstBatch.length);
        const lastPage = Number(meta.last_page ?? 1);
        const maxPages = Math.min(Math.max(lastPage, 1), 50);

        if (lastPage > 1) {
            for (let page = 2; page <= maxPages; page += 1) {
                const { response, result } = await fetchTransactionPage(activePerPage, page);
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}`);
                }
                const batch = Array.isArray(result.data) ? result.data : [];
                if (batch.length === 0) break;
                appendBatch(batch);
            }
        } else if (expectedTotal > collected.length && firstBatch.length > 0) {
            let page = 2;
            while (collected.length < expectedTotal && page <= 50) {
                const { response, result } = await fetchTransactionPage(activePerPage, page);
                if (!response.ok) break;
                const batch = Array.isArray(result.data) ? result.data : [];
                if (batch.length === 0) break;
                appendBatch(batch);
                page += 1;
            }
        }

        return {
            items: collected,
            totalFromApi: Number.isFinite(expectedTotal)
                ? Math.max(expectedTotal, collected.length)
                : collected.length,
            isPartial: collected.length < expectedTotal,
        };
    }

    async function loadRecentTransactions({ resetPage = false } = {}) {
        const tbody = document.getElementById('transaction-table-body');
        const tableStatus = document.getElementById('transaction-status');

        try {
            const { items, totalFromApi, isPartial } = await fetchAllAdminTransactions();

            txState.allItems = items;
            txState.totalFromApi = totalFromApi;
            txState.isPartial = isPartial;
            if (resetPage) txState.page = 1;

            syncTransactionFilters();
            renderAdminTransactions();
        } catch (error) {
            if (tbody) {
                tbody.replaceChildren();
                const row = tbody.insertRow();
                const cell = row.insertCell();
                cell.colSpan = 7;
                cell.className = 'ba-empty';
                cell.textContent = 'Gagal memuat transaksi.';
            }

            if (tableStatus) {
                tableStatus.textContent = `Terjadi kesalahan: ${error.message}`;
            }

            if (txTotalBadge) {
                txTotalBadge.textContent = 'Gagal memuat';
            }

            console.error('Transaction API error:', error);
        }
    }

    async function testMonitoringApi({ resetPage = false } = {}) {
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

                await loadRecentTransactions({ resetPage });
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
        adminTransactionForm.addEventListener('submit', async (event) => {
            event.preventDefault();

            const formData = new FormData(adminTransactionForm);

            const payload = {
                creator_id: String(formData.get('creator_id')).trim(),
                campaign_id: String(formData.get('campaign_id')).trim(),
                nominal_transaksi: Number(formData.get('nominal_transaksi')),
                nmv: Number(formData.get('nmv')),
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
            adminTransactionStatus.textContent = 'Sedang menyimpan transaksi...';

            try {
                await keycloak.updateToken(30);

                const response = await fetch('/api/v1/transaksi-affiliate', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'Authorization': `Bearer ${keycloak.token}`,
                    },
                    body: JSON.stringify(payload),
                });

                const result = await response.json().catch(() => ({}));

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

                console.log('Transaksi berhasil:', transaction);

                // Memberikan waktu bagi consumer RabbitMQ
                // untuk memproses event transaksi.
                await new Promise((resolve) => setTimeout(resolve, 1000));

                // Memperbarui statistik dan tabel Admin.
                await testMonitoringApi({ resetPage: true });
            } catch (error) {
                adminTransactionStatus.textContent =
                    `Gagal menyimpan transaksi: ${error.message}`;

                console.error('Submit transaction error:', error);
            } finally {
                adminTransactionSubmit.disabled = false;
            }
        });
    }

    // ==========================================
    // DASHBOARD CREATOR
    // ==========================================

    async function loadCreatorDashboard() {
        const tbody = document.getElementById('creator-transaction-table-body');
        const campaignBody = document.getElementById('creator-campaign-table-body');
        const linkBody = document.getElementById('creator-link-table-body');
        const clickBody = document.getElementById('creator-click-table-body');
        const clickStatus = document.getElementById('creator-click-status');
        const totalClicksElement = document.getElementById('creator-stat-total-klik');
        const tableStatus = document.getElementById('creator-transaction-status');
        const payoutBody = document.getElementById('creator-payout-table-body');
        const payoutStatus = document.getElementById('creator-payout-status');
        const totalPaidElement = document.getElementById('creator-stat-total-paid');
        const pendingPayoutElement = document.getElementById('creator-stat-payout-pending');

        try {
            await keycloak.updateToken(30);

            const headers = {
                'Accept': 'application/json',
                'Authorization': `Bearer ${keycloak.token}`,
            };

            const [
                summaryResponse,
                transactionsResponse,
                campaignsResponse,
                linksResponse,
                clicksResponse,
                payoutsResponse,
            ] = await Promise.all([
                fetch('http://localhost:8081/api/v1/creator/me/ringkasan', {
                    method: 'GET',
                    headers,
                }),
                fetch('http://localhost:8081/api/v1/creator/me/transaksi-affiliate?per_page=10', {
                    method: 'GET',
                    headers,
                }),
                fetch('/api/v1/creator/me/campaigns?per_page=20', {
                    method: 'GET',
                    headers,
                }),
                fetch('/api/v1/creator/me/affiliate-links?per_page=20', {
                    method: 'GET',
                    headers,
                }),
                fetch('http://localhost:8081/api/v1/creator/me/clicks?per_page=10', {
                    method: 'GET',
                    headers,
                }),
                fetch('/api/v1/creator/me/payouts?per_page=20', {
                    method: 'GET',
                    headers,
                }),
            ]);

            const responses = [
                summaryResponse,
                transactionsResponse,
                campaignsResponse,
                linksResponse,
                clicksResponse,
                payoutsResponse,
            ];

            const results = await Promise.all(
                responses.map((response) => response.json().catch(() => ({})))
            );

            const failedIndex = responses.findIndex((response) => !response.ok);

            if (failedIndex !== -1) {
                const failed = responses[failedIndex];
                const result = results[failedIndex];

                throw new Error(
                    `HTTP ${failed.status}: ${
                        result.detail ?? 'Gagal mengambil data Creator.'
                    }`
                );
            }

            const summary = results[0].data ?? {};
            const transactions = results[1].data ?? [];
            const campaigns = results[2].data ?? [];
            const links = results[3].data ?? [];
            const clicks = results[4].data ?? [];
            const payouts = results[5].data ?? [];
            const payoutMeta = results[5].meta ?? {};

            if (!summary.creator_id) {
                throw new Error('Identitas Creator tidak ditemukan.');
            }

            if (!transactions.every((item) => item.creator_id === summary.creator_id)) {
                throw new Error(
                    'Ditemukan transaksi dengan identitas Creator berbeda.'
                );
            }

            document.getElementById('creator-id').textContent = summary.creator_id;

            document.getElementById('creator-stat-total-transaksi').textContent =
                formatNumber(summary.total_transaksi);

            document.getElementById('creator-stat-total-nominal').textContent =
                formatCurrency(summary.total_nominal_transaksi);

            document.getElementById('creator-stat-total-nmv').textContent =
                formatCurrency(summary.total_nmv);

            document.getElementById('creator-stat-total-campaign').textContent =
                formatNumber(results[2].meta?.total ?? campaigns.length);

            if (totalClicksElement) {
                totalClicksElement.textContent = formatNumber(
                    results[4].meta?.total ?? clicks.length
                );
            }

            if (totalPaidElement) {
                totalPaidElement.textContent = formatCurrency(payoutMeta.total_paid ?? 0);
            }

            if (pendingPayoutElement) {
                pendingPayoutElement.textContent = formatNumber(payoutMeta.pending_count ?? 0);
            }

            // RIWAYAT TRANSAKSI CREATOR
            tbody.replaceChildren();

            if (transactions.length === 0) {
                const row = tbody.insertRow();
                const cell = row.insertCell();
                cell.colSpan = 5;
                cell.className = 'ba-empty';
                cell.textContent = 'Belum ada transaksi affiliate.';
            } else {
                transactions.forEach((transaction) => {
                    const row = tbody.insertRow();

                    const idCell = row.insertCell();
                    idCell.className = 'ba-mono';
                    idCell.style.fontWeight = '600';
                    idCell.style.color = '#6B0B0C';
                    idCell.textContent = transaction.transaction_id ?? '-';

                    const campaignCell = row.insertCell();
                    campaignCell.className = 'ba-mono';
                    campaignCell.textContent = transaction.campaign_id ?? '-';

                    const nominalCell = row.insertCell();
                    nominalCell.textContent = formatCurrency(transaction.nominal_transaksi);

                    const nmvCell = row.insertCell();
                    nmvCell.style.fontWeight = '700';
                    nmvCell.textContent = formatCurrency(transaction.nmv);

                    const timeCell = row.insertCell();
                    timeCell.style.whiteSpace = 'nowrap';
                    timeCell.textContent = formatDateTime(transaction.occurred_at);
                });
            }

            tableStatus.textContent =
                `Menampilkan ${transactions.length} dari ${
                    results[1].meta?.total ?? transactions.length
                } transaksi terbaru.`;

            // CAMPAIGN SAYA
            campaignBody.replaceChildren();

            if (campaigns.length === 0) {
                const row = campaignBody.insertRow();
                const cell = row.insertCell();
                cell.colSpan = 4;
                cell.className = 'ba-empty';
                cell.textContent = 'Belum ada campaign yang ditugaskan.';
            } else {
                campaigns.forEach((campaign) => {
                    const row = campaignBody.insertRow();

                    const nameCell = row.insertCell();
                    nameCell.style.fontWeight = '600';
                    nameCell.textContent = campaign.campaign_name ?? '-';

                    const idCell = row.insertCell();
                    idCell.className = 'ba-mono';
                    idCell.textContent = campaign.campaign_id ?? '-';

                    const statusCell = row.insertCell();
                    statusCell.appendChild(createStatusBadge(campaign.participation_status));

                    const periodCell = row.insertCell();
                    periodCell.style.whiteSpace = 'nowrap';
                    periodCell.textContent =
                        `${campaign.start_date ?? '-'} s.d. ${campaign.end_date ?? '-'}`;
                });
            }

            document.getElementById('creator-campaign-status').textContent =
                `Menampilkan ${campaigns.length} campaign.`;

            // AFFILIATE LINK SAYA
            linkBody.replaceChildren();

            if (links.length === 0) {
                const row = linkBody.insertRow();
                const cell = row.insertCell();
                cell.colSpan = 5;
                cell.className = 'ba-empty';
                cell.textContent = 'Belum ada affiliate link.';
            } else {
                links.forEach((link) => {
                    const row = linkBody.insertRow();

                    row.insertCell().textContent =
                        link.campaign_name ?? link.campaign_id ?? '-';

                    const codeCell = row.insertCell();
                    codeCell.className = 'ba-mono';
                    codeCell.style.fontWeight = '600';
                    codeCell.textContent = link.affiliate_code ?? '-';

                    const urlCell = row.insertCell();
                    const anchor = document.createElement('a');
                    anchor.href = link.affiliate_url;
                    anchor.textContent = link.affiliate_url;
                    anchor.target = '_blank';
                    anchor.rel = 'noopener noreferrer';
                    urlCell.appendChild(anchor);

                    const statusCell = row.insertCell();
                    statusCell.appendChild(createStatusBadge(link.status));

                    const actionCell = row.insertCell();
                    const copyButton = document.createElement('button');
                    copyButton.type = 'button';
                    copyButton.textContent = 'Salin Link';

                    copyButton.addEventListener('click', async () => {
                        try {
                            await navigator.clipboard.writeText(link.affiliate_url);
                            copyButton.textContent = 'Tersalin!';
                            setTimeout(() => {
                                copyButton.textContent = 'Salin Link';
                            }, 2000);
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

            document.getElementById('creator-link-status').textContent =
                `Menampilkan ${links.length} affiliate link.`;

            // RIWAYAT KLIK AFFILIATE CREATOR
            if (clickBody) {
                clickBody.replaceChildren();

                if (clicks.length === 0) {
                    const row = clickBody.insertRow();
                    const cell = row.insertCell();
                    cell.colSpan = 4;
                    cell.className = 'ba-empty';
                    cell.textContent = 'Belum ada klik affiliate.';
                } else {
                    clicks.forEach((click) => {
                        const row = clickBody.insertRow();

                        const idCell = row.insertCell();
                        idCell.className = 'ba-mono';
                        idCell.textContent = click.click_id ?? '-';

                        const codeCell = row.insertCell();
                        codeCell.className = 'ba-mono';
                        codeCell.style.fontWeight = '600';
                        codeCell.textContent = click.affiliate_code ?? '-';

                        const campaignCell = row.insertCell();
                        campaignCell.className = 'ba-mono';
                        campaignCell.textContent = click.campaign_id ?? '-';

                        const timeCell = row.insertCell();
                        timeCell.style.whiteSpace = 'nowrap';
                        timeCell.textContent = formatDateTime(click.clicked_at);
                    });
                }
            }

            if (clickStatus) {
                clickStatus.textContent =
                    `Menampilkan ${clicks.length} dari ${
                        results[4].meta?.total ?? clicks.length
                    } klik terbaru.`;
            }

            // RIWAYAT PENCAIRAN DANA CREATOR (READ-ONLY)
            if (payoutBody) {
                payoutBody.replaceChildren();

                if (payouts.length === 0) {
                    const row = payoutBody.insertRow();
                    const cell = row.insertCell();
                    cell.colSpan = 6;
                    cell.className = 'ba-empty';
                    cell.textContent = 'Belum ada riwayat pencairan dana.';
                } else {
                    payouts.forEach((payout) => {
                        const row = payoutBody.insertRow();

                        const idCell = row.insertCell();
                        idCell.className = 'ba-mono';
                        idCell.style.fontWeight = '600';
                        idCell.style.color = '#6B0B0C';
                        idCell.style.whiteSpace = 'nowrap';
                        idCell.textContent = payout.payout_id ?? '-';

                        const amountCell = row.insertCell();
                        amountCell.style.fontWeight = '700';
                        amountCell.style.whiteSpace = 'nowrap';
                        amountCell.textContent = formatCurrency(payout.amount);

                        row.insertCell().textContent = payout.payment_method ?? '-';

                        row.insertCell().textContent = payout.notes || '-';

                        const statusCell = row.insertCell();
                        statusCell.appendChild(createStatusBadge(payout.status));

                        const paidAtCell = row.insertCell();
                        paidAtCell.style.whiteSpace = 'nowrap';
                        paidAtCell.textContent = formatDateTime(payout.paid_at);
                    });
                }
            }

            if (payoutStatus) {
                payoutStatus.textContent =
                    `Menampilkan ${payouts.length} dari ${
                        payoutMeta.total ?? payouts.length
                    } pencairan terbaru.`;
            }

            statusElement.textContent = 'Dashboard Creator berhasil dimuat.';

            console.log('Creator Summary:', summary);
            console.log('Creator Campaigns:', campaigns);
            console.log('Creator Affiliate Links:', links);
            console.log('Creator Affiliate Clicks:', clicks);
            console.log('Creator Payouts:', payouts);
        } catch (error) {
            tbody.replaceChildren();
            campaignBody.replaceChildren();
            linkBody.replaceChildren();
            if (clickBody) clickBody.replaceChildren();
            if (payoutBody) payoutBody.replaceChildren();

            const messages = [
                [tbody, 5],
                [campaignBody, 4],
                [linkBody, 5],
            ];
            if (clickBody) messages.push([clickBody, 4]);
            if (payoutBody) messages.push([payoutBody, 6]);

            messages.forEach(([body, colspan]) => {
                const row = body.insertRow();
                const cell = row.insertCell();
                cell.colSpan = colspan;
                cell.className = 'ba-empty';
                cell.textContent = 'Gagal memuat data.';
            });

            tableStatus.textContent = error.message;
            document.getElementById('creator-campaign-status').textContent = error.message;
            document.getElementById('creator-link-status').textContent = error.message;
            if (clickStatus) clickStatus.textContent = error.message;
            if (totalClicksElement) totalClicksElement.textContent = '-';
            if (payoutStatus) payoutStatus.textContent = error.message;
            if (totalPaidElement) totalPaidElement.textContent = '-';
            if (pendingPayoutElement) pendingPayoutElement.textContent = '-';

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
            const username = claims.preferred_username ?? 'Pengguna';

            usernameElement.textContent = `Username: ${username}`;

            if (roles.includes('admin')) {
                roleElement.textContent = 'Role: Admin Bintang Agency';
                adminPanel.hidden = false;
                creatorPanel.hidden = true;
                statusElement.textContent = 'Menghubungkan ke Monitoring API...';
                await testMonitoringApi();
            } else if (roles.includes('creator')) {
                roleElement.textContent = 'Role: Affiliate Creator';
                adminPanel.hidden = true;
                creatorPanel.hidden = false;
                statusElement.textContent = 'Memuat Dashboard Creator...';
                await loadCreatorDashboard();
            } else {
                roleElement.textContent = 'Role: Tidak memiliki akses aplikasi';
                adminPanel.hidden = true;
                creatorPanel.hidden = true;
                statusElement.textContent =
                    'Akses ditolak. Akun tidak memiliki role Admin atau Creator.';
            }
        } catch (error) {
            statusElement.textContent = 'Gagal memverifikasi identitas pengguna.';
            console.error('Dashboard authentication error:', error);
        }
    }

    // ==========================================
    // LOGOUT
    // ==========================================

    logoutButton.addEventListener('click', async () => {
        try {
            await keycloak.logout({
                redirectUri: window.location.origin + '/login',
            });
        } catch (error) {
            console.error('Logout error:', error);
        }
    });

    startDashboard();
}