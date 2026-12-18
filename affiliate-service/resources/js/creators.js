import keycloak, { initKeycloak } from './keycloak';

const page = document.getElementById('creator-management-page');

if (page) {
    const API = '/api/v1';

    const statusBox = document.getElementById('creator-page-status');
    const formPanel = document.getElementById('creator-form-panel');
    const form = document.getElementById('creator-form');
    const tableBody = document.getElementById('creator-table-body');
    const formStatus = document.getElementById('creator-form-status');
    const addButton = document.getElementById('creator-add');
    const submitButton = document.getElementById('creator-submit');
    const createIdField = document.getElementById('creator-id-field');
    const createKeycloakField = document.getElementById('creator-keycloak-field');

    // Kontrol Search, Filter & Pagination
    const searchInput = document.getElementById('creator-search');
    const filterStatusSelect = document.getElementById('creator-filter-status');
    const filterKeycloakSelect = document.getElementById('creator-filter-keycloak');
    const pageSizeSelect = document.getElementById('creator-page-size');
    const resetButton = document.getElementById('creator-filter-reset');
    const tableStatus = document.getElementById('creator-table-status');
    const paginationEl = document.getElementById('creator-pagination');
    const totalBadge = document.getElementById('creator-total-badge');

    let creators = [];
    let editingId = null;

    const filterState = {
        search: '',
        status: '',
        keycloak: '',
        pageSize: pageSizeSelect?.value || '10',
        page: 1,
    };

    const input = (id) => document.getElementById(id);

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

    function setFormStatus(message, tone = 'info') {
        if (!formStatus) return;
        formStatus.textContent = message;
        if (!message) return;

        const tones = {
            info: { bg: '#F4F7F8', color: '#466066' },
            error: { bg: '#F8E2E2', color: '#6B0B0C' },
        };

        const style = tones[tone] ?? tones.info;
        formStatus.style.background = style.bg;
        formStatus.style.color = style.color;
    }

    function createStatusBadge(status) {
        const label = String(status ?? '-');
        const normalized = label.trim().toLowerCase();

        const badge = document.createElement('span');
        let variant = 'creator-badge-muted';

        if (normalized === 'active') {
            variant = 'ba-badge-active';
        } else if (normalized === 'suspended') {
            variant = 'ba-badge-inactive';
        } else if (normalized === 'inactive') {
            variant = 'creator-badge-muted';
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

    function createKeycloakBadge(isLinked) {
        const badge = document.createElement('span');
        badge.className = isLinked
            ? 'ba-badge ba-badge-info'
            : 'ba-badge ba-badge-draft';

        const dot = document.createElement('span');
        dot.className = 'ba-badge-dot';
        dot.setAttribute('aria-hidden', 'true');

        badge.appendChild(dot);
        badge.appendChild(
            document.createTextNode(isLinked ? 'Terhubung' : 'Belum terhubung')
        );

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

    // ==========================================
    // FILTER, SEARCH & PAGINATION
    // ==========================================

    function getFilteredCreators() {
        const query = filterState.search.trim().toLowerCase();

        return creators.filter((creator) => {
            if (
                filterState.status &&
                String(creator.status ?? '').toLowerCase() !== filterState.status
            ) {
                return false;
            }

            if (filterState.keycloak === 'linked' && !creator.identity_linked) {
                return false;
            }

            if (filterState.keycloak === 'unlinked' && creator.identity_linked) {
                return false;
            }

            if (query) {
                const haystack = [
                    creator.creator_id,
                    creator.name,
                    creator.email,
                    creator.phone,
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
            button.className = active ? 'creator-page-btn is-active' : 'creator-page-btn';
            button.textContent = label;
            button.disabled = disabled;

            if (active) button.setAttribute('aria-current', 'page');

            if (!disabled && !active) {
                button.addEventListener('click', () => {
                    filterState.page = targetPage;
                    renderCreators();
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

    function renderCreators() {
        const filtered = getFilteredCreators();
        const totalAll = creators.length;
        const hasFilter = Boolean(
            filterState.search.trim() || filterState.status || filterState.keycloak
        );

        if (totalBadge) {
            if (totalAll === 0) {
                totalBadge.textContent = '0 Creator';
            } else if (hasFilter) {
                totalBadge.textContent =
                    `${filtered.length.toLocaleString('id-ID')} dari ${totalAll.toLocaleString('id-ID')} Creator`;
            } else {
                totalBadge.textContent = `${totalAll.toLocaleString('id-ID')} Creator`;
            }
        }

        if (totalAll === 0) {
            renderEmptyRow('Belum ada Creator terdaftar.');
            if (tableStatus) tableStatus.textContent = 'Tidak ada data Creator.';
            renderPagination(1);
            return;
        }

        if (filtered.length === 0) {
            renderEmptyRow('Tidak ada Creator yang cocok dengan pencarian atau filter.');
            if (tableStatus) {
                tableStatus.textContent =
                    `0 Creator cocok dari ${totalAll.toLocaleString('id-ID')} Creator.`;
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

        visibleRows.forEach((creator) => {
            const row = tableBody.insertRow();

            // Creator ID
            const idCell = row.insertCell();
            idCell.className = 'ba-mono';
            idCell.style.fontWeight = '600';
            idCell.style.color = '#6B0B0C';
            idCell.style.whiteSpace = 'nowrap';
            idCell.textContent = creator.creator_id ?? '-';

            // Nama
            const nameCell = row.insertCell();
            nameCell.style.fontWeight = '700';
            nameCell.style.color = '#2D120D';
            nameCell.textContent = creator.name ?? '-';

            // Email
            const emailCell = row.insertCell();
            emailCell.textContent = creator.email ?? '-';

            // Telepon
            const phoneCell = row.insertCell();
            phoneCell.style.whiteSpace = 'nowrap';
            phoneCell.style.fontVariantNumeric = 'tabular-nums';
            phoneCell.textContent = creator.phone || '-';

            // Status
            const statusCell = row.insertCell();
            statusCell.appendChild(createStatusBadge(creator.status));

            // Keycloak
            const keycloakCell = row.insertCell();
            keycloakCell.appendChild(createKeycloakBadge(Boolean(creator.identity_linked)));

            // Aksi
            const actionCell = row.insertCell();
            actionCell.style.whiteSpace = 'nowrap';
            const editButton = document.createElement('button');
            editButton.type = 'button';
            editButton.className = 'creator-button creator-secondary';
            editButton.dataset.edit = String(creator.id);
            editButton.textContent = 'Edit';
            actionCell.appendChild(editButton);
        });

        if (tableStatus) {
            const baseNote = isShowAll
                ? `Menampilkan semua ${filtered.length.toLocaleString('id-ID')} Creator`
                : `Menampilkan ${(startIndex + 1).toLocaleString('id-ID')}–${endNumber.toLocaleString('id-ID')} dari ${filtered.length.toLocaleString('id-ID')} Creator`;

            tableStatus.textContent = hasFilter
                ? `${baseNote} (difilter dari ${totalAll.toLocaleString('id-ID')} Creator).`
                : `${baseNote}.`;
        }

        renderPagination(totalPages);
    }

    function bindFilterEvents() {
        if (searchInput) {
            searchInput.addEventListener('input', (event) => {
                filterState.search = event.target.value;
                filterState.page = 1;
                renderCreators();
            });
        }

        if (filterStatusSelect) {
            filterStatusSelect.addEventListener('change', (event) => {
                filterState.status = event.target.value;
                filterState.page = 1;
                renderCreators();
            });
        }

        if (filterKeycloakSelect) {
            filterKeycloakSelect.addEventListener('change', (event) => {
                filterState.keycloak = event.target.value;
                filterState.page = 1;
                renderCreators();
            });
        }

        if (pageSizeSelect) {
            pageSizeSelect.addEventListener('change', (event) => {
                filterState.pageSize = event.target.value;
                filterState.page = 1;
                renderCreators();
            });
        }

        if (resetButton) {
            resetButton.addEventListener('click', () => {
                filterState.search = '';
                filterState.status = '';
                filterState.keycloak = '';
                filterState.pageSize = '10';
                filterState.page = 1;

                if (searchInput) searchInput.value = '';
                if (filterStatusSelect) filterStatusSelect.value = '';
                if (filterKeycloakSelect) filterKeycloakSelect.value = '';
                if (pageSizeSelect) pageSizeSelect.value = '10';

                renderCreators();
            });
        }
    }

    bindFilterEvents();

    // ==========================================
    // MEMUAT SEMUA HALAMAN CREATOR
    // ==========================================

    async function fetchAllCreators() {
        const candidates = [100, 50, 25, 10];
        let activePerPage = 100;
        let firstPayload = null;

        for (const candidate of candidates) {
            try {
                firstPayload = await apiRequest(`creators?per_page=${candidate}&page=1`);
                activePerPage = candidate;
                break;
            } catch (error) {
                if (error.status !== 422) throw error;
            }
        }

        if (!firstPayload) {
            throw new Error('Tidak dapat memuat daftar Creator.');
        }

        const collected = [];
        const seenIds = new Set();

        const appendBatch = (items) => {
            items.forEach((item) => {
                const key = item?.id ?? item?.creator_id ?? JSON.stringify(item);
                if (!seenIds.has(key)) {
                    seenIds.add(key);
                    collected.push(item);
                }
            });
        };

        const firstBatch = Array.isArray(firstPayload.data) ? firstPayload.data : [];
        appendBatch(firstBatch);

        const lastPage = Math.min(Math.max(Number(firstPayload.meta?.last_page ?? 1), 1), 50);

        for (let pageNumber = 2; pageNumber <= lastPage; pageNumber += 1) {
            const payload = await apiRequest(
                `creators?per_page=${activePerPage}&page=${pageNumber}`
            );
            const batch = Array.isArray(payload.data) ? payload.data : [];
            if (batch.length === 0) break;
            appendBatch(batch);
        }

        return collected;
    }

    async function loadCreators({ statusMessage, statusTone = 'info' } = {}) {
        renderEmptyRow('Memuat data Creator...');
        setStatus('Memuat daftar Creator...', 'info');

        try {
            creators = await fetchAllCreators();
            renderCreators();

            setStatus(
                statusMessage || `Berhasil memuat ${creators.length.toLocaleString('id-ID')} Creator.`,
                statusTone
            );
        } catch (error) {
            renderEmptyRow('Gagal memuat data Creator.');
            if (tableStatus) tableStatus.textContent = `Gagal memuat Creator: ${error.message}`;
            if (totalBadge) totalBadge.textContent = 'Gagal memuat';
            renderPagination(1);
            setStatus(`Gagal memuat Creator: ${error.message}`, 'error');
            throw error;
        }
    }

    // ==========================================
    // FORM TAMBAH & EDIT
    // ==========================================

    function openCreateForm() {
        editingId = null;
        form.reset();
        formPanel.hidden = false;

        createIdField.hidden = false;
        createKeycloakField.hidden = false;

        input('creator-id-input').required = true;
        input('creator-keycloak-input').required = true;

        input('creator-status').value = 'active';
        input('creator-form-title').textContent = 'Tambah Creator';
        submitButton.textContent = 'Simpan Creator';
        setFormStatus('');

        formPanel.scrollIntoView({ behavior: 'smooth' });
    }

    function openEditForm(creator) {
        editingId = creator.id;
        form.reset();
        formPanel.hidden = false;

        createIdField.hidden = true;
        createKeycloakField.hidden = true;

        input('creator-id-input').required = false;
        input('creator-keycloak-input').required = false;

        input('creator-name').value = creator.name ?? '';
        input('creator-email').value = creator.email ?? '';
        input('creator-phone').value = creator.phone ?? '';

        const statusSelect = input('creator-status');
        if (creator.status && ![...statusSelect.options].some((opt) => opt.value === creator.status)) {
            statusSelect.add(new Option(creator.status, creator.status));
        }
        statusSelect.value = creator.status ?? 'active';

        input('creator-form-title').textContent = `Edit Creator: ${creator.creator_id}`;
        submitButton.textContent = 'Simpan Perubahan';
        setFormStatus('');

        formPanel.scrollIntoView({ behavior: 'smooth' });
    }

    addButton.addEventListener('click', openCreateForm);

    input('creator-cancel').addEventListener('click', () => {
        formPanel.hidden = true;
        form.reset();
        editingId = null;
        setFormStatus('');
    });

    tableBody.addEventListener('click', (event) => {
        const button = event.target.closest('[data-edit]');
        if (!button) return;

        const creator = creators.find(
            (item) => Number(item.id) === Number(button.dataset.edit)
        );
        if (creator) {
            openEditForm(creator);
        }
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        const isEditing = Boolean(editingId);
        const payload = {
            name: input('creator-name').value.trim(),
            email: input('creator-email').value.trim(),
            phone: input('creator-phone').value.trim() || null,
            status: input('creator-status').value,
        };

        if (!isEditing) {
            payload.creator_id = input('creator-id-input').value.trim();
            payload.keycloak_sub = input('creator-keycloak-input').value.trim();
        }

        submitButton.disabled = true;
        submitButton.textContent = 'Menyimpan...';
        setFormStatus('Sedang menyimpan data Creator...', 'info');

        try {
            if (isEditing) {
                await apiRequest(`creators/${editingId}`, {
                    method: 'PUT',
                    body: JSON.stringify(payload),
                });
            } else {
                await apiRequest('creators', {
                    method: 'POST',
                    body: JSON.stringify(payload),
                });
            }

            form.reset();
            formPanel.hidden = true;
            editingId = null;
            setFormStatus('');

            await loadCreators({
                statusMessage: isEditing
                    ? 'Data Creator berhasil diperbarui.'
                    : 'Creator baru berhasil didaftarkan.',
                statusTone: 'success',
            });
        } catch (error) {
            setFormStatus(`Gagal menyimpan Creator: ${error.message}`, 'error');
            console.error('Creator save error:', error);

            // Muat ulang daftar untuk menghindari pendaftaran ganda
            // jika respons gagal setelah data sempat tersimpan.
            try {
                await loadCreators({
                    statusMessage: `Gagal menyimpan Creator: ${error.message}. Daftar telah dimuat ulang untuk mencegah duplikasi.`,
                    statusTone: 'error',
                });
            } catch (loadError) {
                console.error(loadError);
            }
        } finally {
            submitButton.disabled = false;
            submitButton.textContent = editingId
                ? 'Simpan Perubahan'
                : 'Simpan Creator';
        }
    });

    // ==========================================
    // LOGOUT & INISIALISASI
    // ==========================================

    input('creator-logout').addEventListener('click', async () => {
        await keycloak.logout({
            redirectUri: window.location.origin + '/login',
        });
    });

    async function start() {
        const authenticated = await initKeycloak();

        if (!authenticated) {
            setStatus('Mengalihkan ke halaman login...', 'info');
            await keycloak.login({
                redirectUri: window.location.href,
            });
            return;
        }

        await keycloak.updateToken(30);

        const roles = keycloak.tokenParsed?.realm_access?.roles ?? [];

        if (!roles.includes('admin')) {
            if (addButton) addButton.disabled = true;
            if (tableStatus) tableStatus.textContent = 'Akses terbatas.';
            if (totalBadge) totalBadge.textContent = 'Akses ditolak';
            renderEmptyRow('Halaman ini hanya dapat diakses oleh Admin.');
            setStatus('Akses ditolak. Halaman ini hanya dapat diakses Admin.', 'error');
            formPanel.hidden = true;
            return;
        }

        await loadCreators();
    }

    start().catch((error) => {
        setStatus(`Gagal membuka Creator Management: ${error.message}`, 'error');
        console.error(error);
    });
}