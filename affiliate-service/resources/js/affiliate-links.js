import keycloak, { initKeycloak } from './keycloak';

const page = document.getElementById('affiliate-link-management-page');

if (page) {
    const API = '/api/v1';

    const pageStatus = document.getElementById('affiliate-link-page-status');
    const content = document.getElementById('affiliate-link-content');
    const logoutButton = document.getElementById('affiliate-link-logout');

    const campaignSelect = document.getElementById('affiliate-campaign');
    const creatorSelect = document.getElementById('affiliate-creator');
    const form = document.getElementById('affiliate-link-form');
    const submitButton = document.getElementById('affiliate-submit');
    const formStatus = document.getElementById('affiliate-link-form-status');

    const tableBody = document.getElementById('affiliate-link-table-body');
    const tableStatus = document.getElementById('affiliate-link-table-status');
    const totalBadge = document.getElementById('link-total-badge');

    // Kontrol Search, Filter & Pagination
    const searchInput = document.getElementById('link-search');
    const filterCampaignSelect = document.getElementById('link-filter-campaign');
    const filterCreatorSelect = document.getElementById('link-filter-creator');
    const filterStatusSelect = document.getElementById('link-filter-status');
    const pageSizeSelect = document.getElementById('link-page-size');
    const resetButton = document.getElementById('link-filter-reset');
    const paginationEl = document.getElementById('link-pagination');

    let allLinks = [];
    let creatorRequestToken = 0;

    const filterState = {
        search: '',
        campaign: '',
        creator: '',
        status: '',
        pageSize: pageSizeSelect?.value || '10',
        page: 1,
    };

    function setPageStatus(message, tone = 'info') {
        if (!pageStatus) return;
        pageStatus.textContent = message;

        const tones = {
            info: { bg: '#EAF4F6', border: '#C8DFE4', color: '#1F4E59' },
            success: { bg: '#DDF2E5', border: '#B3DFC4', color: '#1B5A38' },
            error: { bg: '#F8E2E2', border: '#E4B7B7', color: '#6B0B0C' },
        };

        const style = tones[tone] ?? tones.info;
        pageStatus.style.background = style.bg;
        pageStatus.style.borderColor = style.border;
        pageStatus.style.color = style.color;
    }

    function applyFormStatusTone(tone = 'info') {
        if (!formStatus) return;

        const tones = {
            info: { bg: '#EAF4F6', border: '#C8DFE4', color: '#1F4E59' },
            success: { bg: '#DDF2E5', border: '#B3DFC4', color: '#1B5A38' },
            error: { bg: '#F8E2E2', border: '#E4B7B7', color: '#6B0B0C' },
        };

        const style = tones[tone] ?? tones.info;
        formStatus.style.background = style.bg;
        formStatus.style.borderColor = style.border;
        formStatus.style.color = style.color;
    }

    function setFormStatus(message, tone = 'info') {
        if (!formStatus) return;
        formStatus.replaceChildren();
        if (!message) return;
        formStatus.textContent = message;
        applyFormStatusTone(tone);
    }

    function isSafeUrl(url) {
        if (!url) return false;
        const trimmed = String(url).trim();
        if (trimmed.startsWith('/')) return true;
        try {
            const parsed = new URL(trimmed);
            return parsed.protocol === 'http:' || parsed.protocol === 'https:';
        } catch {
            return false;
        }
    }

    function setFormSuccessWithLink(link) {
        if (!formStatus) return;
        formStatus.replaceChildren();
        applyFormStatusTone('success');

        const textWrap = document.createElement('span');
        textWrap.textContent =
            `Affiliate link berhasil dibuat! Kode: ${link.affiliate_code ?? '-'} · URL: ${link.affiliate_url ?? '-'}`;
        formStatus.appendChild(textWrap);

        if (link.affiliate_url) {
            const copyBtn = document.createElement('button');
            copyBtn.type = 'button';
            copyBtn.className = 'link-btn-copy-inline';
            copyBtn.textContent = 'Salin URL';

            let resetTimer;
            copyBtn.addEventListener('click', async () => {
                try {
                    await navigator.clipboard.writeText(link.affiliate_url);
                    copyBtn.textContent = 'Tersalin!';
                    clearTimeout(resetTimer);
                    resetTimer = setTimeout(() => {
                        copyBtn.textContent = 'Salin URL';
                    }, 2000);
                } catch {
                    window.prompt(
                        'Salin affiliate link berikut:',
                        link.affiliate_url
                    );
                }
            });

            formStatus.appendChild(copyBtn);
        }
    }

    function createStatusBadge(status) {
        const label = String(status ?? '-');
        const normalized = label.trim().toLowerCase();

        const badge = document.createElement('span');
        let variant = 'ba-badge-info';

        if (['active', 'aktif'].includes(normalized)) {
            variant = 'ba-badge-active';
        } else if (['draft', 'pending'].includes(normalized)) {
            variant = 'ba-badge-draft';
        } else if (['inactive', 'nonaktif', 'disabled'].includes(normalized)) {
            variant = 'link-badge-muted';
        } else if (['revoked', 'expired', 'suspended', 'blocked'].includes(normalized)) {
            variant = 'ba-badge-inactive';
        }

        badge.className = `ba-badge ${variant}`;
        badge.style.textTransform = 'capitalize';

        const dot = document.createElement('span');
        dot.className = 'ba-badge-dot';
        dot.setAttribute('aria-hidden', 'true');

        badge.appendChild(dot);
        badge.appendChild(document.createTextNode(label));

        return badge;
    }

    function renderEmptyRow(message) {
        tableBody.replaceChildren();
        const row = tableBody.insertRow();
        const cell = row.insertCell();
        cell.colSpan = 6;
        cell.className = 'ba-empty';
        cell.textContent = message;
    }

    function setSelectPlaceholder(selectEl, text) {
        selectEl.replaceChildren();
        const opt = document.createElement('option');
        opt.value = '';
        opt.textContent = text;
        selectEl.appendChild(opt);
    }

    async function apiRequest(path, options = {}) {
        await keycloak.updateToken(30);

        const response = await fetch(`${API}/${path}`, {
            ...options,
            headers: {
                'Accept': 'application/json',
                'Authorization': `Bearer ${keycloak.token}`,
                ...(options.body ? { 'Content-Type': 'application/json' } : {}),
                ...(options.headers ?? {}),
            },
        });

        const result = await response.json().catch(() => ({}));

        if (!response.ok) {
            const errors = Object.values(result.errors ?? {}).flat();
            const error = new Error(
                result.detail ||
                errors.join(' ') ||
                result.message ||
                result.title ||
                `HTTP ${response.status}`
            );
            error.status = response.status;
            throw error;
        }

        return result;
    }

    async function fetchAllPages(resourcePath, keySelector) {
        const candidates = [100, 50, 25, 10];
        const separator = resourcePath.includes('?') ? '&' : '?';
        let activePerPage = 100;
        let firstPayload = null;

        for (const candidate of candidates) {
            try {
                firstPayload = await apiRequest(
                    `${resourcePath}${separator}per_page=${candidate}&page=1`
                );
                activePerPage = candidate;
                break;
            } catch (error) {
                if (error.status !== 422) throw error;
            }
        }

        if (!firstPayload) {
            throw new Error(`Tidak dapat memuat data dari ${resourcePath}.`);
        }

        const collected = [];
        const seenKeys = new Set();

        const appendBatch = (items) => {
            items.forEach((item) => {
                const key = keySelector(item);
                if (!seenKeys.has(key)) {
                    seenKeys.add(key);
                    collected.push(item);
                }
            });
        };

        const firstBatch = Array.isArray(firstPayload.data) ? firstPayload.data : [];
        appendBatch(firstBatch);

        const lastPage = Math.min(
            Math.max(Number(firstPayload.meta?.last_page ?? 1), 1),
            50
        );

        for (let pageNumber = 2; pageNumber <= lastPage; pageNumber += 1) {
            const payload = await apiRequest(
                `${resourcePath}${separator}per_page=${activePerPage}&page=${pageNumber}`
            );
            const batch = Array.isArray(payload.data) ? payload.data : [];
            if (batch.length === 0) break;
            appendBatch(batch);
        }

        return collected;
    }

    // ==========================================
    // MEMUAT CAMPAIGN & CREATOR UNTUK FORM
    // ==========================================

    async function loadCampaigns() {
        const allCampaigns = await fetchAllPages(
            'campaigns',
            (item) => item?.campaign_id ?? JSON.stringify(item)
        );

        const campaigns = allCampaigns.filter(
            (campaign) => campaign.destination_url
        );

        if (campaigns.length === 0) {
            setSelectPlaceholder(
                campaignSelect,
                'Belum ada Campaign dengan Destination URL'
            );
            campaignSelect.disabled = true;
            return;
        }

        campaignSelect.disabled = false;
        setSelectPlaceholder(campaignSelect, 'Pilih Campaign');

        campaigns.forEach((campaign) => {
            const option = document.createElement('option');
            option.value = campaign.campaign_id;
            option.textContent = `${campaign.name} (${campaign.campaign_id})`;
            campaignSelect.appendChild(option);
        });
    }

    async function loadCreators() {
        const currentToken = ++creatorRequestToken;
        const campaignId = campaignSelect.value;

        creatorSelect.disabled = true;

        if (!campaignId) {
            setSelectPlaceholder(creatorSelect, 'Pilih Campaign terlebih dahulu');
            return;
        }

        setSelectPlaceholder(creatorSelect, 'Memuat Creator...');

        try {
            const participants = await fetchAllPages(
                `campaigns/${encodeURIComponent(campaignId)}/creators`,
                (item) => item?.creator_id ?? JSON.stringify(item)
            );

            if (currentToken !== creatorRequestToken) return;

            const activeCreators = participants.filter(
                (item) => item.status === 'active'
            );

            if (activeCreators.length === 0) {
                setSelectPlaceholder(
                    creatorSelect,
                    'Belum ada Creator aktif pada Campaign ini'
                );
                return;
            }

            setSelectPlaceholder(creatorSelect, 'Pilih Creator');

            activeCreators.forEach((item) => {
                const option = document.createElement('option');
                option.value = item.creator_id;
                option.textContent =
                    `${item.creator?.name ?? item.creator_id} (${item.creator_id})`;
                creatorSelect.appendChild(option);
            });

            creatorSelect.disabled = false;
        } catch (error) {
            if (currentToken !== creatorRequestToken) return;
            setSelectPlaceholder(creatorSelect, 'Gagal memuat Creator');
            setFormStatus(`Gagal memuat Creator: ${error.message}`, 'error');
            console.error(error);
        }
    }

    // ==========================================
    // FILTER, SEARCH & PAGINATION DAFTAR LINK
    // ==========================================

    function populateFilterSelect(selectEl, placeholder, values, currentValue) {
        if (!selectEl) return '';

        const sorted = [...values].sort((a, b) =>
            String(a).localeCompare(String(b), 'id-ID')
        );

        setSelectPlaceholder(selectEl, placeholder);

        sorted.forEach((value) => {
            const option = document.createElement('option');
            option.value = value;
            option.textContent = value;
            selectEl.appendChild(option);
        });

        const nextValue = sorted.includes(currentValue) ? currentValue : '';
        selectEl.value = nextValue;
        return nextValue;
    }

    function syncFilterOptions() {
        const campaigns = new Set();
        const creators = new Set();
        const statuses = new Set();

        allLinks.forEach((link) => {
            if (link.campaign_id) campaigns.add(String(link.campaign_id));
            if (link.creator_id) creators.add(String(link.creator_id));
            if (link.status) statuses.add(String(link.status).trim().toLowerCase());
        });

        filterState.campaign = populateFilterSelect(
            filterCampaignSelect,
            'Semua Campaign',
            campaigns,
            filterState.campaign
        );

        filterState.creator = populateFilterSelect(
            filterCreatorSelect,
            'Semua Creator',
            creators,
            filterState.creator
        );

        filterState.status = populateFilterSelect(
            filterStatusSelect,
            'Semua Status',
            statuses,
            filterState.status
        );
    }

    function getFilteredLinks() {
        const query = filterState.search.trim().toLowerCase();

        return allLinks.filter((link) => {
            if (
                filterState.campaign &&
                String(link.campaign_id ?? '') !== filterState.campaign
            ) {
                return false;
            }

            if (
                filterState.creator &&
                String(link.creator_id ?? '') !== filterState.creator
            ) {
                return false;
            }

            if (
                filterState.status &&
                String(link.status ?? '').trim().toLowerCase() !== filterState.status
            ) {
                return false;
            }

            if (query) {
                const haystack = [
                    link.creator_id,
                    link.campaign_id,
                    link.affiliate_code,
                    link.affiliate_url,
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
            .filter((p) => p >= 1 && p <= totalPages)
            .sort((a, b) => a - b);

        const items = [];
        valid.forEach((p, idx) => {
            if (idx > 0 && p - valid[idx - 1] > 1) {
                items.push('...');
            }
            items.push(p);
        });

        return items;
    }

    function renderPagination(totalPages) {
        if (!paginationEl) return;
        paginationEl.replaceChildren();

        if (filterState.pageSize === 'all' || totalPages <= 1) {
            return;
        }

        const createButton = (label, targetPage, { disabled = false, active = false } = {}) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = active ? 'link-page-btn is-active' : 'link-page-btn';
            button.textContent = label;
            button.disabled = disabled;

            if (active) button.setAttribute('aria-current', 'page');

            if (!disabled && !active) {
                button.addEventListener('click', () => {
                    filterState.page = targetPage;
                    renderAffiliateLinks();
                });
            }

            return button;
        };

        paginationEl.appendChild(
            createButton('‹', filterState.page - 1, { disabled: filterState.page <= 1 })
        );

        buildPageItems(filterState.page, totalPages).forEach((item) => {
            if (item === '...') {
                const ellipsis = document.createElement('span');
                ellipsis.textContent = '…';
                ellipsis.style.padding = '0 0.25rem';
                ellipsis.style.color = '#8A766F';
                ellipsis.style.fontWeight = '700';
                paginationEl.appendChild(ellipsis);
                return;
            }

            paginationEl.appendChild(
                createButton(String(item), item, { active: item === filterState.page })
            );
        });

        paginationEl.appendChild(
            createButton('›', filterState.page + 1, { disabled: filterState.page >= totalPages })
        );
    }

    function renderAffiliateLinks() {
        const filtered = getFilteredLinks();
        const totalAll = allLinks.length;
        const hasFilter = Boolean(
            filterState.search.trim() ||
            filterState.campaign ||
            filterState.creator ||
            filterState.status
        );

        if (totalBadge) {
            if (totalAll === 0) {
                totalBadge.textContent = '0 Link';
            } else if (hasFilter) {
                totalBadge.textContent =
                    `${filtered.length.toLocaleString('id-ID')} dari ${totalAll.toLocaleString('id-ID')} Link`;
            } else {
                totalBadge.textContent = `${totalAll.toLocaleString('id-ID')} Link`;
            }
        }

        if (totalAll === 0) {
            renderEmptyRow('Belum ada affiliate link.');
            if (tableStatus) tableStatus.textContent = 'Belum ada data untuk ditampilkan.';
            renderPagination(1);
            return;
        }

        if (filtered.length === 0) {
            renderEmptyRow('Tidak ada affiliate link yang cocok dengan pencarian atau filter.');
            if (tableStatus) {
                tableStatus.textContent =
                    `0 affiliate link cocok dari ${totalAll.toLocaleString('id-ID')} link.`;
            }
            renderPagination(1);
            return;
        }

        const isShowAll = filterState.pageSize === 'all';
        const pageSize = isShowAll
            ? filtered.length
            : Math.max(1, Number(filterState.pageSize) || 10);
        const totalPages = Math.max(1, Math.ceil(filtered.length / pageSize));

        if (filterState.page > totalPages) filterState.page = totalPages;
        if (filterState.page < 1) filterState.page = 1;

        const startIndex = (filterState.page - 1) * pageSize;
        const visibleRows = filtered.slice(startIndex, startIndex + pageSize);
        const endNumber = startIndex + visibleRows.length;

        tableBody.replaceChildren();

        visibleRows.forEach((link) => {
            const row = tableBody.insertRow();

            // Creator ID
            const creatorCell = row.insertCell();
            const creatorBadge = document.createElement('span');
            creatorBadge.className = 'ba-badge ba-badge-cream';
            creatorBadge.textContent = link.creator_id ?? '-';
            creatorCell.appendChild(creatorBadge);

            // Campaign ID
            const campaignCell = row.insertCell();
            campaignCell.className = 'ba-mono';
            campaignCell.style.whiteSpace = 'nowrap';
            campaignCell.textContent = link.campaign_id ?? '-';

            // Affiliate Code
            const codeCell = row.insertCell();
            codeCell.className = 'ba-mono';
            codeCell.style.fontWeight = '600';
            codeCell.style.color = '#6B0B0C';
            codeCell.style.whiteSpace = 'nowrap';
            codeCell.textContent = link.affiliate_code ?? '-';

            // Affiliate URL
            const urlCell = row.insertCell();
            if (isSafeUrl(link.affiliate_url)) {
                const anchor = document.createElement('a');
                anchor.href = link.affiliate_url;
                anchor.textContent = link.affiliate_url;
                anchor.target = '_blank';
                anchor.rel = 'noopener noreferrer';
                urlCell.appendChild(anchor);
            } else {
                urlCell.textContent = link.affiliate_url ?? '-';
            }

            // Status
            const statusCell = row.insertCell();
            statusCell.appendChild(createStatusBadge(link.status));

            // Aksi
            const actionCell = row.insertCell();
            actionCell.style.whiteSpace = 'nowrap';
            const copyButton = document.createElement('button');
            copyButton.type = 'button';
            copyButton.className = 'button secondary';
            copyButton.textContent = 'Salin Link';

            let resetTimer;
            copyButton.addEventListener('click', async () => {
                try {
                    await navigator.clipboard.writeText(link.affiliate_url);
                    copyButton.textContent = 'Tersalin!';
                    clearTimeout(resetTimer);
                    resetTimer = setTimeout(() => {
                        copyButton.textContent = 'Salin Link';
                    }, 2000);
                } catch {
                    window.prompt(
                        'Salin affiliate link berikut:',
                        link.affiliate_url
                    );
                }
            });

            actionCell.appendChild(copyButton);
        });

        if (tableStatus) {
            const baseNote = isShowAll
                ? `Menampilkan semua ${filtered.length.toLocaleString('id-ID')} affiliate link`
                : `Menampilkan ${(startIndex + 1).toLocaleString('id-ID')}–${endNumber.toLocaleString('id-ID')} dari ${filtered.length.toLocaleString('id-ID')} affiliate link`;

            tableStatus.textContent = hasFilter
                ? `${baseNote} (difilter dari ${totalAll.toLocaleString('id-ID')} link).`
                : `${baseNote}.`;
        }

        renderPagination(totalPages);
    }

    function bindFilterEvents() {
        if (searchInput) {
            searchInput.addEventListener('input', (event) => {
                filterState.search = event.target.value;
                filterState.page = 1;
                renderAffiliateLinks();
            });
        }

        if (filterCampaignSelect) {
            filterCampaignSelect.addEventListener('change', (event) => {
                filterState.campaign = event.target.value;
                filterState.page = 1;
                renderAffiliateLinks();
            });
        }

        if (filterCreatorSelect) {
            filterCreatorSelect.addEventListener('change', (event) => {
                filterState.creator = event.target.value;
                filterState.page = 1;
                renderAffiliateLinks();
            });
        }

        if (filterStatusSelect) {
            filterStatusSelect.addEventListener('change', (event) => {
                filterState.status = event.target.value;
                filterState.page = 1;
                renderAffiliateLinks();
            });
        }

        if (pageSizeSelect) {
            pageSizeSelect.addEventListener('change', (event) => {
                filterState.pageSize = event.target.value;
                filterState.page = 1;
                renderAffiliateLinks();
            });
        }

        if (resetButton) {
            resetButton.addEventListener('click', () => {
                filterState.search = '';
                filterState.campaign = '';
                filterState.creator = '';
                filterState.status = '';
                filterState.pageSize = '10';
                filterState.page = 1;

                if (searchInput) searchInput.value = '';
                if (filterCampaignSelect) filterCampaignSelect.value = '';
                if (filterCreatorSelect) filterCreatorSelect.value = '';
                if (filterStatusSelect) filterStatusSelect.value = '';
                if (pageSizeSelect) pageSizeSelect.value = '10';

                renderAffiliateLinks();
            });
        }
    }

    bindFilterEvents();

    async function loadAffiliateLinks({ resetPage = false } = {}) {
        renderEmptyRow('Memuat data affiliate link...');

        try {
            allLinks = await fetchAllPages(
                'affiliate-links',
                (item) => item?.affiliate_code ?? item?.id ?? JSON.stringify(item)
            );

            if (resetPage) filterState.page = 1;
            syncFilterOptions();
            renderAffiliateLinks();
        } catch (error) {
            renderEmptyRow('Gagal memuat affiliate link.');
            if (tableStatus) {
                tableStatus.textContent = `Gagal memuat affiliate link: ${error.message}`;
            }
            if (totalBadge) totalBadge.textContent = 'Gagal memuat';
            renderPagination(1);
            throw error;
        }
    }

    // ==========================================
    // MEMBUAT AFFILIATE LINK
    // ==========================================

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        const payload = {
            campaign_id: campaignSelect.value,
            creator_id: creatorSelect.value,
        };

        if (!payload.campaign_id || !payload.creator_id) {
            setFormStatus('Pilih Campaign dan Creator terlebih dahulu.', 'error');
            return;
        }

        submitButton.disabled = true;
        submitButton.textContent = 'Membuat Link...';
        setFormStatus('Sedang membuat affiliate link...', 'info');

        try {
            const result = await apiRequest('affiliate-links', {
                method: 'POST',
                body: JSON.stringify(payload),
            });

            const link = result.data ?? result;

            setFormSuccessWithLink(link);

            form.reset();
            creatorRequestToken += 1;
            creatorSelect.disabled = true;
            setSelectPlaceholder(creatorSelect, 'Pilih Campaign terlebih dahulu');

            await loadAffiliateLinks({ resetPage: true });
        } catch (error) {
            setFormStatus(`Gagal membuat affiliate link: ${error.message}`, 'error');
            console.error(error);
        } finally {
            submitButton.disabled = false;
            submitButton.textContent = 'Buat Affiliate Link';
        }
    });

    campaignSelect.addEventListener('change', loadCreators);

    if (logoutButton) {
        logoutButton.addEventListener('click', async () => {
            await keycloak.logout({
                redirectUri: window.location.origin + '/login',
            });
        });
    }

    // ==========================================
    // INISIALISASI
    // ==========================================

    async function startAffiliateLinkPage() {
        try {
            const authenticated = await initKeycloak();

            if (!authenticated) {
                window.location.replace('/login');
                return;
            }

            await keycloak.updateToken(30);

            const roles = keycloak.tokenParsed?.realm_access?.roles ?? [];

            if (!roles.includes('admin')) {
                setPageStatus(
                    'Akses ditolak. Halaman ini hanya untuk Admin.',
                    'error'
                );
                content.hidden = true;
                return;
            }

            setPageStatus('Menghubungkan Affiliate Link Management...', 'info');

            await loadCampaigns();
            await loadAffiliateLinks();

            setPageStatus('Affiliate Link Management berhasil dimuat.', 'success');
        } catch (error) {
            setPageStatus(
                `Gagal menginisialisasi halaman: ${error.message}`,
                'error'
            );
            console.error(error);
        }
    }

    startAffiliateLinkPage();
}