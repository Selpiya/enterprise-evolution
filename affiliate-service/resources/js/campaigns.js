import keycloak, { initKeycloak } from './keycloak';

const page = document.getElementById('campaign-management-page');

if (page) {
    const API = '/api/v1';

    const statusBox = document.getElementById('campaign-page-status');
    const formPanel = document.getElementById('campaign-form-panel');
    const campaignForm = document.getElementById('campaign-form');
    const addButton = document.getElementById('campaign-add');
    const cancelButton = document.getElementById('campaign-cancel');
    const submitButton = document.getElementById('campaign-submit');
    const formTitle = document.getElementById('campaign-form-title');
    const brandSelect = document.getElementById('campaign-brand');
    const statusSelect = document.getElementById('campaign-status');
    const productOptions = document.getElementById('campaign-product-options');
    const tableBody = document.getElementById('campaign-table-body');
    const formStatus = document.getElementById('campaign-form-status');

    // Kontrol Search, Filter & Pagination
    const searchInput = document.getElementById('camp-search');
    const filterBrandSelect = document.getElementById('camp-filter-brand');
    const filterStatusSelect = document.getElementById('camp-filter-status');
    const pageSizeSelect = document.getElementById('camp-page-size');
    const resetButton = document.getElementById('camp-filter-reset');
    const tableStatus = document.getElementById('camp-table-status');
    const paginationEl = document.getElementById('camp-pagination');

    // Elemen Modal Kelola Creator
    const creatorsModal = document.getElementById('campaign-creators-modal');
    const creatorsTitle = document.getElementById('campaign-creators-title');
    const creatorsSubtitle = document.getElementById('campaign-creators-subtitle');
    const creatorsCloseBtn = document.getElementById('campaign-creators-close');
    const creatorsDoneBtn = document.getElementById('campaign-creators-done');
    const creatorsStatusEl = document.getElementById('campaign-creators-status');
    const creatorAssignForm = document.getElementById('campaign-creator-assign-form');
    const creatorSelect = document.getElementById('campaign-creator-select');
    const creatorAssignBtn = document.getElementById('campaign-creator-assign-btn');
    const creatorsCountBadge = document.getElementById('campaign-creators-count');
    const creatorsTableBody = document.getElementById('campaign-creators-tbody');

    let brands = [];
    let campaigns = [];
    let editingCampaignId = null;
    let productRequestToken = 0;

    let activeCampaignForCreators = null;
    let modalRequestToken = 0;
    let allCreatorsCache = [];
    let currentParticipations = [];

    const filterState = {
        search: '',
        brand: '',
        status: '',
        pageSize: pageSizeSelect?.value || '10',
        page: 1,
    };

    const dateFormatter = new Intl.DateTimeFormat('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
    });

    const dateTimeFormatter = new Intl.DateTimeFormat('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });

    function formatDate(value) {
        if (!value) return '-';
        const match = String(value).match(/^(\d{4})-(\d{2})-(\d{2})/);
        if (match) {
            const [, year, month, day] = match;
            return dateFormatter.format(
                new Date(Number(year), Number(month) - 1, Number(day))
            );
        }
        const parsed = new Date(value);
        if (Number.isNaN(parsed.getTime())) return String(value);
        return dateFormatter.format(parsed);
    }

    function formatDateTime(value) {
        if (!value) return '-';
        const parsed = new Date(value);
        if (Number.isNaN(parsed.getTime())) return String(value);
        return dateTimeFormatter.format(parsed);
    }

    function formatCurrency(value) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0,
        }).format(Number(value ?? 0));
    }

    function setStatus(message, tone = 'info') {
        if (!statusBox) return;
        statusBox.textContent = message;

        const tones = {
            info: { bg: '#EAF4F6', border: '#C8DFE4', color: '#1F4E59' },
            success: { bg: '#DDF2E5', border: '#B3DFC4', color: '#1B5A38' },
            error: { bg: '#F8E2E2', border: '#E4B7B7', color: '#6B0B0C' },
        };

        const style = tones[tone] ?? tones.info;
        statusBox.style.background = style.bg;
        statusBox.style.borderColor = style.border;
        statusBox.style.color = style.color;
    }

    function setModalStatus(message, tone = 'info') {
        if (!creatorsStatusEl) return;
        creatorsStatusEl.textContent = message;
        if (!message) return;

        const tones = {
            info: { bg: '#EAF4F6', border: '#C8DFE4', color: '#1F4E59' },
            success: { bg: '#DDF2E5', border: '#B3DFC4', color: '#1B5A38' },
            error: { bg: '#F8E2E2', border: '#E4B7B7', color: '#6B0B0C' },
        };

        const style = tones[tone] ?? tones.info;
        creatorsStatusEl.style.background = style.bg;
        creatorsStatusEl.style.borderColor = style.border;
        creatorsStatusEl.style.color = style.color;
    }

    function createStatusBadge(status) {
        const label = String(status ?? '-');
        const normalized = label.trim().toLowerCase();

        const badge = document.createElement('span');
        let variant = 'ba-badge-info';

        if (normalized === 'active') {
            variant = 'ba-badge-active';
        } else if (normalized === 'draft') {
            variant = 'ba-badge-draft';
        } else if (normalized === 'paused') {
            variant = 'ba-badge-info';
        } else if (normalized === 'completed') {
            variant = 'ba-badge-choco';
        } else if (['inactive', 'cancelled', 'rejected'].includes(normalized)) {
            variant = normalized === 'inactive' ? 'camp-badge-muted' : 'ba-badge-inactive';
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
        cell.colSpan = 7;
        cell.className = 'ba-empty';
        cell.textContent = message;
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
        const seenIds = new Set();

        const appendBatch = (items) => {
            items.forEach((item) => {
                const key = keySelector(item);
                if (!seenIds.has(key)) {
                    seenIds.add(key);
                    collected.push(item);
                }
            });
        };

        appendBatch(Array.isArray(firstPayload.data) ? firstPayload.data : []);
        const lastPage = Math.min(Math.max(Number(firstPayload.meta?.last_page ?? 1), 1), 50);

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
    // MEMUAT BRAND & PRODUK
    // ==========================================

    async function loadBrands() {
        const allBrands = await fetchAllPages(
            'brands',
            (brand) => brand?.id ?? JSON.stringify(brand)
        );
        brands = allBrands.filter((brand) => brand.is_active);

        brandSelect.replaceChildren();
        const defaultOption = document.createElement('option');
        defaultOption.value = '';
        defaultOption.textContent = 'Pilih Brand';
        brandSelect.appendChild(defaultOption);

        brands.forEach((brand) => {
            const option = document.createElement('option');
            option.value = String(brand.id);
            option.textContent = brand.name;
            brandSelect.appendChild(option);
        });
    }

    async function loadProducts(brandId, selectedIds = []) {
        const currentToken = ++productRequestToken;

        if (!brandId) {
            productOptions.textContent = 'Pilih brand terlebih dahulu.';
            return;
        }

        productOptions.textContent = 'Memuat produk...';

        try {
            const products = await fetchAllPages(
                `products?brand_id=${encodeURIComponent(brandId)}&is_active=1`,
                (product) => product?.id ?? JSON.stringify(product)
            );

            if (currentToken !== productRequestToken) return;

            if (products.length === 0) {
                productOptions.textContent = 'Belum ada produk aktif pada brand ini.';
                return;
            }

            const selectedSet = new Set(selectedIds.map((id) => Number(id)));
            productOptions.replaceChildren();

            products.forEach((product) => {
                const label = document.createElement('label');
                label.className = 'product-option';

                const checkbox = document.createElement('input');
                checkbox.type = 'checkbox';
                checkbox.name = 'product_ids';
                checkbox.value = String(product.id);
                checkbox.checked = selectedSet.has(Number(product.id));

                const text = document.createElement('span');
                text.textContent = `${product.name} — ${formatCurrency(product.price)}`;

                label.appendChild(checkbox);
                label.appendChild(text);
                productOptions.appendChild(label);
            });
        } catch (error) {
            if (currentToken !== productRequestToken) return;
            productOptions.textContent = `Gagal memuat produk: ${error.message}`;
        }
    }

    // ==========================================
    // FILTER, SEARCH & PAGINATION CAMPAIGN
    // ==========================================

    function syncBrandFilterOptions() {
        if (!filterBrandSelect) return;

        const brandNames = new Set();
        campaigns.forEach((campaign) => {
            const name = campaign.brand?.name;
            if (name) brandNames.add(String(name));
        });
        brands.forEach((brand) => {
            if (brand.name) brandNames.add(String(brand.name));
        });

        const sorted = [...brandNames].sort((a, b) => a.localeCompare(b, 'id-ID'));

        filterBrandSelect.replaceChildren();
        const defaultOption = document.createElement('option');
        defaultOption.value = '';
        defaultOption.textContent = 'Semua Brand';
        filterBrandSelect.appendChild(defaultOption);

        sorted.forEach((name) => {
            const option = document.createElement('option');
            option.value = name;
            option.textContent = name;
            filterBrandSelect.appendChild(option);
        });

        if (sorted.includes(filterState.brand)) {
            filterBrandSelect.value = filterState.brand;
        } else {
            filterState.brand = '';
            filterBrandSelect.value = '';
        }
    }

    function getFilteredCampaigns() {
        const query = filterState.search.trim().toLowerCase();

        return campaigns.filter((campaign) => {
            if (
                filterState.brand &&
                String(campaign.brand?.name ?? '') !== filterState.brand
            ) {
                return false;
            }

            if (
                filterState.status &&
                String(campaign.status ?? '').toLowerCase() !== filterState.status
            ) {
                return false;
            }

            if (query) {
                const productNames = (campaign.products ?? [])
                    .map((product) => product.name ?? '')
                    .join(' ');

                const haystack = [
                    campaign.campaign_id,
                    campaign.name,
                    campaign.brand?.name,
                    productNames,
                ]
                    .map((field) => String(field ?? '').toLowerCase())
                    .join(' ');

                if (!haystack.includes(query)) return false;
            }

            return true;
        });
    }

    function buildPageItems(currentPage, totalPages) {
        if (totalPages <= 7) {
            return Array.from({ length: totalPages }, (_, idx) => idx + 1);
        }

        const pages = new Set([1, totalPages, currentPage - 1, currentPage, currentPage + 1]);
        const valid = [...pages]
            .filter((p) => p >= 1 && p <= totalPages)
            .sort((a, b) => a - b);

        const items = [];
        valid.forEach((p, idx) => {
            if (idx > 0 && p - valid[idx - 1] > 1) items.push('...');
            items.push(p);
        });

        return items;
    }

    function renderPagination(totalPages) {
        if (!paginationEl) return;
        paginationEl.replaceChildren();

        if (filterState.pageSize === 'all' || totalPages <= 1) return;

        const createButton = (label, targetPage, { disabled = false, active = false } = {}) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = active ? 'camp-page-btn is-active' : 'camp-page-btn';
            button.textContent = label;
            button.disabled = disabled;

            if (active) button.setAttribute('aria-current', 'page');

            if (!disabled && !active) {
                button.addEventListener('click', () => {
                    filterState.page = targetPage;
                    renderCampaigns();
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

    function renderCampaigns() {
        const filtered = getFilteredCampaigns();
        const totalAll = campaigns.length;
        const hasFilter = Boolean(
            filterState.search.trim() || filterState.brand || filterState.status
        );

        if (totalAll === 0) {
            renderEmptyRow('Belum ada campaign.');
            if (tableStatus) tableStatus.textContent = 'Tidak ada data campaign.';
            renderPagination(1);
            return;
        }

        if (filtered.length === 0) {
            renderEmptyRow('Tidak ada campaign yang cocok dengan pencarian atau filter.');
            if (tableStatus) {
                tableStatus.textContent =
                    `0 campaign cocok dari ${totalAll.toLocaleString('id-ID')} campaign.`;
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

        visibleRows.forEach((campaign) => {
            const row = tableBody.insertRow();

            // Campaign ID
            const idCell = row.insertCell();
            idCell.className = 'ba-mono';
            idCell.style.fontWeight = '600';
            idCell.style.color = '#6B0B0C';
            idCell.style.whiteSpace = 'nowrap';
            idCell.textContent = campaign.campaign_id ?? '-';

            // Nama Campaign
            const nameCell = row.insertCell();
            nameCell.style.fontWeight = '700';
            nameCell.style.color = '#2D120D';
            nameCell.textContent = campaign.name ?? '-';

            // Brand
            const brandCell = row.insertCell();
            if (campaign.brand?.name) {
                const brandBadge = document.createElement('span');
                brandBadge.className = 'ba-badge ba-badge-cream';
                brandBadge.textContent = campaign.brand.name;
                brandCell.appendChild(brandBadge);
            } else {
                brandCell.textContent = '-';
            }

            // Periode
            const periodCell = row.insertCell();
            periodCell.style.whiteSpace = 'nowrap';
            periodCell.textContent =
                `${formatDate(campaign.start_date)} s.d. ${formatDate(campaign.end_date)}`;

            // Produk
            const productsCell = row.insertCell();
            const products = campaign.products ?? [];
            if (products.length === 0) {
                productsCell.textContent = '-';
            } else {
                const list = document.createElement('div');
                list.className = 'camp-product-list';
                products.forEach((product) => {
                    const chip = document.createElement('span');
                    chip.className = 'camp-product-chip';
                    chip.textContent = product.name ?? '-';
                    list.appendChild(chip);
                });
                productsCell.appendChild(list);
            }

            // Status
            const statusCell = row.insertCell();
            statusCell.appendChild(createStatusBadge(campaign.status));

            // Aksi
            const actionCell = row.insertCell();
            actionCell.style.whiteSpace = 'nowrap';

            const actionsWrap = document.createElement('div');
            actionsWrap.className = 'camp-row-actions';

            const creatorsBtn = document.createElement('button');
            creatorsBtn.type = 'button';
            creatorsBtn.className = 'button primary';
            creatorsBtn.dataset.manageCreatorsId = campaign.campaign_id;
            creatorsBtn.textContent = 'Kelola Creator';
            actionsWrap.appendChild(creatorsBtn);

            const editButton = document.createElement('button');
            editButton.type = 'button';
            editButton.className = 'button secondary';
            editButton.dataset.editId = campaign.campaign_id;
            editButton.textContent = 'Edit';
            actionsWrap.appendChild(editButton);

            actionCell.appendChild(actionsWrap);
        });

        if (tableStatus) {
            const baseNote = isShowAll
                ? `Menampilkan semua ${filtered.length.toLocaleString('id-ID')} campaign`
                : `Menampilkan ${(startIndex + 1).toLocaleString('id-ID')}–${endNumber.toLocaleString('id-ID')} dari ${filtered.length.toLocaleString('id-ID')} campaign`;

            tableStatus.textContent = hasFilter
                ? `${baseNote} (difilter dari ${totalAll.toLocaleString('id-ID')} campaign).`
                : `${baseNote}.`;
        }

        renderPagination(totalPages);
    }

    function bindFilterEvents() {
        searchInput?.addEventListener('input', (event) => {
            filterState.search = event.target.value;
            filterState.page = 1;
            renderCampaigns();
        });

        filterBrandSelect?.addEventListener('change', (event) => {
            filterState.brand = event.target.value;
            filterState.page = 1;
            renderCampaigns();
        });

        filterStatusSelect?.addEventListener('change', (event) => {
            filterState.status = event.target.value;
            filterState.page = 1;
            renderCampaigns();
        });

        pageSizeSelect?.addEventListener('change', (event) => {
            filterState.pageSize = event.target.value;
            filterState.page = 1;
            renderCampaigns();
        });

        resetButton?.addEventListener('click', () => {
            filterState.search = '';
            filterState.brand = '';
            filterState.status = '';
            filterState.pageSize = '10';
            filterState.page = 1;

            if (searchInput) searchInput.value = '';
            if (filterBrandSelect) filterBrandSelect.value = '';
            if (filterStatusSelect) filterStatusSelect.value = '';
            if (pageSizeSelect) pageSizeSelect.value = '10';

            renderCampaigns();
        });
    }

    bindFilterEvents();

    // ==========================================
    // MEMUAT SEMUA HALAMAN CAMPAIGN
    // ==========================================

    async function loadCampaigns({ statusMessage, statusTone = 'info' } = {}) {
        renderEmptyRow('Memuat data...');

        try {
            campaigns = await fetchAllPages(
                'campaigns',
                (item) => item?.campaign_id ?? JSON.stringify(item)
            );
            syncBrandFilterOptions();
            renderCampaigns();

            setStatus(
                statusMessage ||
                    `Berhasil memuat ${campaigns.length.toLocaleString('id-ID')} campaign.`,
                statusTone
            );
        } catch (error) {
            renderEmptyRow('Gagal memuat campaign.');
            if (tableStatus) tableStatus.textContent = `Gagal memuat campaign: ${error.message}`;
            renderPagination(1);
            setStatus(`Gagal memuat campaign: ${error.message}`, 'error');
        }
    }

    // ==========================================
    // MODAL KELOLA CREATOR CAMPAIGN
    // ==========================================

    function renderModalCreatorSelect() {
        if (!creatorSelect || !creatorAssignBtn) return;

        const assignedIds = new Set(
            currentParticipations.map((item) => String(item.creator_id))
        );

        const available = allCreatorsCache.filter(
            (creator) =>
                creator.status === 'active' &&
                !assignedIds.has(String(creator.creator_id))
        );

        creatorSelect.replaceChildren();

        if (available.length === 0) {
            const opt = document.createElement('option');
            opt.value = '';
            opt.textContent =
                currentParticipations.length > 0
                    ? 'Semua Creator aktif sudah tergabung di campaign ini'
                    : 'Belum ada Creator aktif yang tersedia';
            creatorSelect.appendChild(opt);
            creatorSelect.disabled = true;
            creatorAssignBtn.disabled = true;
            return;
        }

        const placeholder = document.createElement('option');
        placeholder.value = '';
        placeholder.textContent = 'Pilih Creator aktif';
        creatorSelect.appendChild(placeholder);

        available.forEach((creator) => {
            const opt = document.createElement('option');
            opt.value = creator.creator_id;
            opt.textContent = `${creator.name} (${creator.creator_id})`;
            creatorSelect.appendChild(opt);
        });

        creatorSelect.disabled = false;
        creatorAssignBtn.disabled = false;
    }

    function renderModalParticipations() {
        if (!creatorsTableBody) return;

        if (creatorsCountBadge) {
            creatorsCountBadge.textContent =
                `${currentParticipations.length.toLocaleString('id-ID')} Creator`;
        }

        creatorsTableBody.replaceChildren();

        if (currentParticipations.length === 0) {
            const row = creatorsTableBody.insertRow();
            const cell = row.insertCell();
            cell.colSpan = 4;
            cell.className = 'ba-empty';
            cell.textContent = 'Belum ada creator yang ditugaskan ke campaign ini.';
            return;
        }

        currentParticipations.forEach((participation) => {
            const row = creatorsTableBody.insertRow();

            const creatorCell = row.insertCell();
            const nameText = document.createElement('strong');
            nameText.textContent = participation.creator?.name
                ? `${participation.creator.name} (${participation.creator_id})`
                : participation.creator_id ?? '-';
            creatorCell.appendChild(nameText);

            if (participation.creator?.email) {
                const emailEl = document.createElement('span');
                emailEl.className = 'camp-creator-email';
                emailEl.textContent = participation.creator.email;
                creatorCell.appendChild(emailEl);
            }

            const joinedCell = row.insertCell();
            joinedCell.style.whiteSpace = 'nowrap';
            joinedCell.textContent = formatDateTime(participation.joined_at);

            const statusCell = row.insertCell();
            statusCell.appendChild(createStatusBadge(participation.status));

            const actionCell = row.insertCell();
            actionCell.style.whiteSpace = 'nowrap';
            const toggleBtn = document.createElement('button');
            toggleBtn.type = 'button';
            const isActive = participation.status === 'active';
            toggleBtn.className = isActive ? 'button secondary' : 'button primary';
            toggleBtn.dataset.toggleCreatorId = participation.creator_id;
            toggleBtn.dataset.nextCreatorStatus = isActive ? 'inactive' : 'active';
            toggleBtn.textContent = isActive ? 'Nonaktifkan' : 'Aktifkan';
            actionCell.appendChild(toggleBtn);
        });
    }

    async function refreshCampaignCreators(campaignId, { statusMessage, statusTone = 'info' } = {}) {
        const currentToken = ++modalRequestToken;

        try {
            const [participations, creatorsList] = await Promise.all([
                fetchAllPages(
                    `campaigns/${encodeURIComponent(campaignId)}/creators`,
                    (item) => item?.creator_id ?? JSON.stringify(item)
                ),
                fetchAllPages(
                    'creators',
                    (item) => item?.creator_id ?? JSON.stringify(item)
                ),
            ]);

            if (currentToken !== modalRequestToken) return;

            currentParticipations = participations;
            allCreatorsCache = creatorsList;

            renderModalParticipations();
            renderModalCreatorSelect();
            setModalStatus(statusMessage ?? '', statusTone);
        } catch (error) {
            if (currentToken !== modalRequestToken) return;
            setModalStatus(`Gagal memuat data creator: ${error.message}`, 'error');
        }
    }

    async function openCreatorsModal(campaign) {
        if (!creatorsModal) return;

        activeCampaignForCreators = campaign;
        creatorsTitle.textContent = `Kelola Creator: ${campaign.name}`;
        creatorsSubtitle.textContent = `Campaign ID: ${campaign.campaign_id}`;
        setModalStatus('Memuat daftar creator...', 'info');

        if (creatorSelect) {
            creatorSelect.disabled = true;
            creatorSelect.replaceChildren(new Option('Memuat daftar Creator...', ''));
        }
        if (creatorAssignBtn) creatorAssignBtn.disabled = true;

        if (creatorsTableBody) {
            creatorsTableBody.replaceChildren();
            const row = creatorsTableBody.insertRow();
            const cell = row.insertCell();
            cell.colSpan = 4;
            cell.textContent = 'Memuat data partisipasi creator...';
        }

        creatorsModal.hidden = false;
        document.body.style.overflow = 'hidden';

        await refreshCampaignCreators(campaign.campaign_id);
    }

    function closeCreatorsModal() {
        if (!creatorsModal) return;
        creatorsModal.hidden = true;
        document.body.style.overflow = '';
        activeCampaignForCreators = null;
        modalRequestToken += 1;
        setModalStatus('');
    }

    creatorsCloseBtn?.addEventListener('click', closeCreatorsModal);
    creatorsDoneBtn?.addEventListener('click', closeCreatorsModal);

    creatorsModal?.addEventListener('click', (event) => {
        if (event.target === creatorsModal) closeCreatorsModal();
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && creatorsModal && !creatorsModal.hidden) {
            closeCreatorsModal();
        }
    });

    creatorAssignForm?.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (!activeCampaignForCreators) return;

        const creatorId = creatorSelect.value;
        if (!creatorId) {
            setModalStatus('Pilih Creator aktif terlebih dahulu.', 'error');
            return;
        }

        const campaignId = activeCampaignForCreators.campaign_id;
        creatorAssignBtn.disabled = true;
        creatorAssignBtn.textContent = 'Menambahkan...';
        setModalStatus('Menugaskan creator ke campaign...', 'info');

        try {
            await apiRequest(`campaigns/${encodeURIComponent(campaignId)}/creators`, {
                method: 'POST',
                body: JSON.stringify({ creator_id: creatorId }),
            });

            await refreshCampaignCreators(campaignId, {
                statusMessage: `Creator ${creatorId} berhasil ditambahkan ke campaign.`,
                statusTone: 'success',
            });
        } catch (error) {
            setModalStatus(`Gagal menugaskan creator: ${error.message}`, 'error');
        } finally {
            creatorAssignBtn.textContent = '+ Assign Creator';
            renderModalCreatorSelect();
        }
    });

    creatorsTableBody?.addEventListener('click', async (event) => {
        const toggleBtn = event.target.closest('[data-toggle-creator-id]');
        if (!toggleBtn || !activeCampaignForCreators) return;

        const campaignId = activeCampaignForCreators.campaign_id;
        const creatorId = toggleBtn.dataset.toggleCreatorId;
        const nextStatus = toggleBtn.dataset.nextCreatorStatus;

        toggleBtn.disabled = true;

        try {
            await apiRequest(
                `campaigns/${encodeURIComponent(campaignId)}/creators/${encodeURIComponent(creatorId)}`,
                {
                    method: 'PATCH',
                    body: JSON.stringify({ status: nextStatus }),
                }
            );

            await refreshCampaignCreators(campaignId, {
                statusMessage: `Status ${creatorId} berhasil diubah menjadi ${nextStatus}.`,
                statusTone: 'success',
            });
        } catch (error) {
            setModalStatus(`Gagal memperbarui status creator: ${error.message}`, 'error');
            toggleBtn.disabled = false;
        }
    });

    // ==========================================
    // FORM TAMBAH & EDIT CAMPAIGN
    // ==========================================

    async function openCreateForm() {
        editingCampaignId = null;
        campaignForm.reset();
        brandSelect.disabled = false;

        formTitle.textContent = 'Tambah Campaign';
        submitButton.textContent = 'Simpan Campaign';
        formStatus.textContent = '';
        formPanel.hidden = false;

        if (brands.length > 0) {
            brandSelect.value = String(brands[0].id);
            await loadProducts(brands[0].id);
        } else {
            productOptions.textContent = 'Tambahkan brand aktif terlebih dahulu.';
        }

        formPanel.scrollIntoView({ behavior: 'smooth' });
    }

    async function openEditForm(campaign) {
        editingCampaignId = campaign.campaign_id;
        campaignForm.reset();

        const brandIdValue = String(campaign.brand_id);
        if (![...brandSelect.options].some((option) => option.value === brandIdValue)) {
            brandSelect.add(
                new Option(campaign.brand?.name ?? `Brand #${brandIdValue}`, brandIdValue)
            );
        }
        brandSelect.value = brandIdValue;
        brandSelect.disabled = true;

        formTitle.textContent = 'Edit Campaign';
        submitButton.textContent = 'Simpan Perubahan';

        document.getElementById('campaign-name').value = campaign.name ?? '';
        document.getElementById('campaign-description').value = campaign.description ?? '';
        document.getElementById('campaign-url').value = campaign.destination_url ?? '';
        document.getElementById('campaign-start').value = String(campaign.start_date ?? '').slice(0, 10);
        document.getElementById('campaign-end').value = String(campaign.end_date ?? '').slice(0, 10);

        if (![...statusSelect.options].some((option) => option.value === campaign.status)) {
            statusSelect.add(new Option(campaign.status, campaign.status));
        }
        statusSelect.value = campaign.status;

        const selectedIds = (campaign.products ?? []).map((product) => Number(product.id));
        await loadProducts(campaign.brand_id, selectedIds);

        formStatus.textContent = '';
        formPanel.hidden = false;
        formPanel.scrollIntoView({ behavior: 'smooth' });
    }

    brandSelect.addEventListener('change', async () => {
        await loadProducts(brandSelect.value);
    });

    addButton.addEventListener('click', openCreateForm);

    cancelButton.addEventListener('click', () => {
        formPanel.hidden = true;
        campaignForm.reset();
        brandSelect.disabled = false;
        editingCampaignId = null;
        formStatus.textContent = '';
    });

    tableBody.addEventListener('click', async (event) => {
        const manageBtn = event.target.closest('[data-manage-creators-id]');
        if (manageBtn) {
            const campaign = campaigns.find(
                (item) => item.campaign_id === manageBtn.dataset.manageCreatorsId
            );
            if (campaign) await openCreatorsModal(campaign);
            return;
        }

        const button = event.target.closest('[data-edit-id]');
        if (!button) return;

        const campaign = campaigns.find(
            (item) => item.campaign_id === button.dataset.editId
        );
        if (campaign) await openEditForm(campaign);
    });

    campaignForm.addEventListener('submit', async (event) => {
        event.preventDefault();

        const selectedProducts = [
            ...productOptions.querySelectorAll('input[name="product_ids"]:checked'),
        ].map((input) => Number(input.value));

        if (selectedProducts.length === 0) {
            formStatus.textContent = 'Pilih minimal satu produk campaign.';
            return;
        }

        const startDate = document.getElementById('campaign-start').value;
        const endDate = document.getElementById('campaign-end').value;

        if (startDate && endDate && endDate < startDate) {
            formStatus.textContent = 'Tanggal selesai tidak boleh sebelum tanggal mulai.';
            return;
        }

        const isEditing = Boolean(editingCampaignId);
        const payload = {
            name: document.getElementById('campaign-name').value.trim(),
            description: document.getElementById('campaign-description').value.trim() || null,
            destination_url: document.getElementById('campaign-url').value.trim(),
            start_date: startDate,
            end_date: endDate,
            status: statusSelect.value,
            product_ids: selectedProducts,
        };

        if (!isEditing) {
            payload.brand_id = Number(brandSelect.value);
        }

        submitButton.disabled = true;
        formStatus.textContent = 'Menyimpan campaign...';

        try {
            const path = isEditing
                ? `campaigns/${encodeURIComponent(editingCampaignId)}`
                : 'campaigns';

            await apiRequest(path, {
                method: isEditing ? 'PATCH' : 'POST',
                body: JSON.stringify(payload),
            });

            formPanel.hidden = true;
            campaignForm.reset();
            brandSelect.disabled = false;
            editingCampaignId = null;
            formStatus.textContent = '';

            await loadCampaigns({
                statusMessage: isEditing
                    ? 'Perubahan campaign berhasil disimpan.'
                    : 'Campaign baru berhasil ditambahkan.',
                statusTone: 'success',
            });
        } catch (error) {
            formStatus.textContent = `Gagal menyimpan campaign: ${error.message}`;
        } finally {
            submitButton.disabled = false;
        }
    });

    // ==========================================
    // LOGOUT & INISIALISASI
    // ==========================================

    document.getElementById('campaign-logout').addEventListener('click', async () => {
        await keycloak.logout({
            redirectUri: window.location.origin + '/login',
        });
    });

    async function startCampaignPage() {
        try {
            const authenticated = await initKeycloak();

            if (!authenticated) {
                window.location.replace('/login');
                return;
            }

            await keycloak.updateToken(30);

            const roles = keycloak.tokenParsed?.realm_access?.roles ?? [];

            if (!roles.includes('admin')) {
                if (addButton) addButton.disabled = true;
                if (tableStatus) tableStatus.textContent = 'Akses terbatas.';
                renderEmptyRow('Halaman ini hanya dapat diakses oleh Admin.');
                setStatus('Akses ditolak. Halaman ini hanya untuk Admin.', 'error');
                return;
            }

            setStatus('Menghubungkan Campaign Management...');

            await loadBrands();
            await loadCampaigns();
        } catch (error) {
            setStatus(`Gagal menginisialisasi halaman: ${error.message}`, 'error');
            console.error(error);
        }
    }

    startCampaignPage();
}