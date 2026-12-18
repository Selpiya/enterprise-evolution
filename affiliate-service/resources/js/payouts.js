import keycloak, { initKeycloak } from './keycloak';

const page = document.getElementById('payout-management-page');

if (page) {
    const API = '/api/v1';

    const pageStatus = document.getElementById('payout-page-status');
    const content = document.getElementById('payout-content');
    const logoutButton = document.getElementById('payout-logout');

    const formPanel = document.getElementById('payout-form-panel');
    const formTitle = document.getElementById('payout-form-title');
    const formDesc = document.getElementById('payout-form-desc');
    const form = document.getElementById('payout-form');
    const creatorSelect = document.getElementById('payout-creator');
    const amountInput = document.getElementById('payout-amount');
    const methodSelect = document.getElementById('payout-method');
    const statusSelect = document.getElementById('payout-status');
    const notesInput = document.getElementById('payout-notes');
    const submitButton = document.getElementById('payout-submit');
    const cancelButton = document.getElementById('payout-cancel');
    const formStatus = document.getElementById('payout-form-status');

    const statPaidEl = document.getElementById('payout-stat-paid');
    const statPendingEl = document.getElementById('payout-stat-pending');
    const totalBadge = document.getElementById('payout-total-badge');

    const searchInput = document.getElementById('payout-search');
    const filterCreatorSelect = document.getElementById('payout-filter-creator');
    const filterStatusSelect = document.getElementById('payout-filter-status');
    const pageSizeSelect = document.getElementById('payout-page-size');
    const resetButton = document.getElementById('payout-filter-reset');

    const tableBody = document.getElementById('payout-table-body');
    const tableStatus = document.getElementById('payout-table-status');
    const paginationEl = document.getElementById('payout-pagination');

    let allPayouts = [];
    let creatorOptions = [];
    let editingPayoutId = null;

    const filterState = {
        search: '',
        creator: '',
        status: '',
        pageSize: pageSizeSelect?.value || '10',
        page: 1,
    };

    const formatCurrency = (value) =>
        new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0,
        }).format(Number(value ?? 0));

    const dateTimeFormatter = new Intl.DateTimeFormat('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });

    const formatDateTime = (value) => {
        if (!value) return '-';
        const date = new Date(value);
        if (Number.isNaN(date.getTime())) return String(value);
        return dateTimeFormatter.format(date);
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

    function setFormStatus(message, tone = 'info') {
        if (!formStatus) return;
        formStatus.textContent = message;
        if (!message) return;

        const tones = {
            info: { bg: '#EAF4F6', color: '#1F4E59' },
            success: { bg: '#DDF2E5', color: '#1B5A38' },
            error: { bg: '#F8E2E2', color: '#6B0B0C' },
        };

        const style = tones[tone] ?? tones.info;
        formStatus.style.background = style.bg;
        formStatus.style.color = style.color;
    }

    function ensureOption(selectEl, value, label) {
        if (!selectEl || !value) return;
        const stringValue = String(value);
        const exists = [...selectEl.options].some((opt) => opt.value === stringValue);
        if (!exists) {
            selectEl.add(new Option(label ?? stringValue, stringValue));
        }
    }

    function resetFormMode({ clearStatus = true } = {}) {
        editingPayoutId = null;
        form.reset();
        creatorSelect.disabled = false;

        if (formTitle) formTitle.textContent = 'Catat Pencairan Baru';
        if (formDesc) {
            formDesc.textContent =
                'Isi detail pencairan untuk Creator yang terdaftar di Bintang Agency.';
        }
        submitButton.textContent = 'Simpan Pencairan';
        if (cancelButton) cancelButton.hidden = true;
        if (clearStatus) setFormStatus('');
    }

    function openEditForm(item) {
        editingPayoutId = item.payout_id;

        ensureOption(
            creatorSelect,
            item.creator_id,
            item.creator?.name
                ? `${item.creator.name} (${item.creator_id})`
                : item.creator_id
        );
        creatorSelect.value = item.creator_id ?? '';
        creatorSelect.disabled = true;

        amountInput.value = String(item.amount ?? '');

        ensureOption(methodSelect, item.payment_method, item.payment_method);
        methodSelect.value = item.payment_method ?? 'Transfer Bank';

        ensureOption(statusSelect, item.status, item.status);
        statusSelect.value = item.status ?? 'pending';

        notesInput.value = item.notes ?? '';

        if (formTitle) formTitle.textContent = `Edit Pencairan: ${item.payout_id}`;
        if (formDesc) {
            formDesc.textContent =
                'Perbarui nominal, metode, status, atau catatan. Creator tidak dapat diubah untuk menjaga riwayat audit.';
        }
        submitButton.textContent = 'Simpan Perubahan';
        if (cancelButton) cancelButton.hidden = false;
        setFormStatus('');

        (formPanel ?? form).scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    function createStatusBadge(status) {
        const label = String(status ?? '-');
        const normalized = label.trim().toLowerCase();

        const badge = document.createElement('span');
        let variant = 'ba-badge-draft';

        if (normalized === 'paid') {
            variant = 'ba-badge-active';
        } else if (normalized === 'rejected') {
            variant = 'ba-badge-inactive';
        } else if (normalized === 'pending') {
            variant = 'ba-badge-draft';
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
        cell.colSpan = 8;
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
        let activePerPage = 100;
        let firstPayload = null;

        for (const candidate of candidates) {
            try {
                firstPayload = await apiRequest(
                    `${resourcePath}?per_page=${candidate}&page=1`
                );
                activePerPage = candidate;
                break;
            } catch (error) {
                if (error.status !== 422) throw error;
            }
        }

        if (!firstPayload) throw new Error(`Gagal memuat ${resourcePath}.`);

        const collected = [];
        const seen = new Set();

        const appendBatch = (items) => {
            items.forEach((item) => {
                const key = keySelector(item);
                if (!seen.has(key)) {
                    seen.add(key);
                    collected.push(item);
                }
            });
        };

        appendBatch(Array.isArray(firstPayload.data) ? firstPayload.data : []);
        const lastPage = Math.min(Math.max(Number(firstPayload.meta?.last_page ?? 1), 1), 50);

        for (let p = 2; p <= lastPage; p += 1) {
            const payload = await apiRequest(
                `${resourcePath}?per_page=${activePerPage}&page=${p}`
            );
            const batch = Array.isArray(payload.data) ? payload.data : [];
            if (batch.length === 0) break;
            appendBatch(batch);
        }

        return collected;
    }

    async function loadCreators() {
        creatorOptions = await fetchAllPages(
            'creators',
            (item) => item?.creator_id ?? JSON.stringify(item)
        );

        creatorSelect.replaceChildren();
        const placeholder = document.createElement('option');
        placeholder.value = '';
        placeholder.textContent = 'Pilih Creator';
        creatorSelect.appendChild(placeholder);

        creatorOptions.forEach((creator) => {
            const opt = document.createElement('option');
            opt.value = creator.creator_id;
            opt.textContent = `${creator.name} (${creator.creator_id})`;
            creatorSelect.appendChild(opt);
        });
    }

    function updateSummaryStats() {
        const totalPaid = allPayouts
            .filter((item) => item.status === 'paid')
            .reduce((sum, item) => sum + Number(item.amount ?? 0), 0);

        const totalPending = allPayouts.filter((item) => item.status === 'pending').length;

        if (statPaidEl) statPaidEl.textContent = formatCurrency(totalPaid);
        if (statPendingEl) statPendingEl.textContent = totalPending.toLocaleString('id-ID');
    }

    function syncCreatorFilter() {
        const ids = new Set();
        allPayouts.forEach((item) => {
            if (item.creator_id) ids.add(String(item.creator_id));
        });
        const sorted = [...ids].sort((a, b) => a.localeCompare(b, 'id-ID'));

        filterCreatorSelect.replaceChildren();
        const defaultOpt = document.createElement('option');
        defaultOpt.value = '';
        defaultOpt.textContent = 'Semua Creator';
        filterCreatorSelect.appendChild(defaultOpt);

        sorted.forEach((id) => {
            const opt = document.createElement('option');
            opt.value = id;
            opt.textContent = id;
            filterCreatorSelect.appendChild(opt);
        });

        if (sorted.includes(filterState.creator)) {
            filterCreatorSelect.value = filterState.creator;
        } else {
            filterState.creator = '';
            filterCreatorSelect.value = '';
        }
    }

    function getFilteredPayouts() {
        const query = filterState.search.trim().toLowerCase();

        return allPayouts.filter((item) => {
            if (filterState.creator && String(item.creator_id ?? '') !== filterState.creator) {
                return false;
            }
            if (filterState.status && String(item.status ?? '').toLowerCase() !== filterState.status) {
                return false;
            }
            if (query) {
                const haystack = [
                    item.payout_id,
                    item.creator_id,
                    item.creator?.name,
                    item.payment_method,
                    item.notes,
                ]
                    .map((v) => String(v ?? '').toLowerCase())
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
        paginationEl.replaceChildren();
        if (filterState.pageSize === 'all' || totalPages <= 1) return;

        const createBtn = (label, target, { disabled = false, active = false } = {}) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = active ? 'payout-page-btn is-active' : 'payout-page-btn';
            btn.textContent = label;
            btn.disabled = disabled;
            if (!disabled && !active) {
                btn.addEventListener('click', () => {
                    filterState.page = target;
                    renderPayouts();
                });
            }
            return btn;
        };

        paginationEl.appendChild(createBtn('‹', filterState.page - 1, { disabled: filterState.page <= 1 }));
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
            paginationEl.appendChild(createBtn(String(item), item, { active: item === filterState.page }));
        });
        paginationEl.appendChild(createBtn('›', filterState.page + 1, { disabled: filterState.page >= totalPages }));
    }

    function renderPayouts() {
        const filtered = getFilteredPayouts();
        const totalAll = allPayouts.length;
        const hasFilter = Boolean(
            filterState.search.trim() || filterState.creator || filterState.status
        );

        if (totalBadge) {
            totalBadge.textContent = hasFilter
                ? `${filtered.length.toLocaleString('id-ID')} dari ${totalAll.toLocaleString('id-ID')} Data`
                : `${totalAll.toLocaleString('id-ID')} Data`;
        }

        if (totalAll === 0) {
            renderEmptyRow('Belum ada data pencairan dana.');
            tableStatus.textContent = 'Belum ada data untuk ditampilkan.';
            renderPagination(1);
            return;
        }

        if (filtered.length === 0) {
            renderEmptyRow('Tidak ada pencairan yang cocok dengan pencarian atau filter.');
            tableStatus.textContent = `0 data cocok dari ${totalAll.toLocaleString('id-ID')} pencairan.`;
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

        visibleRows.forEach((item) => {
            const row = tableBody.insertRow();

            const idCell = row.insertCell();
            idCell.className = 'ba-mono';
            idCell.style.fontWeight = '600';
            idCell.style.color = '#6B0B0C';
            idCell.style.whiteSpace = 'nowrap';
            idCell.textContent = item.payout_id ?? '-';

            const creatorCell = row.insertCell();
            const badge = document.createElement('span');
            badge.className = 'ba-badge ba-badge-cream';
            badge.textContent = item.creator?.name
                ? `${item.creator.name} (${item.creator_id})`
                : item.creator_id ?? '-';
            creatorCell.appendChild(badge);

            const amountCell = row.insertCell();
            amountCell.style.fontWeight = '700';
            amountCell.style.whiteSpace = 'nowrap';
            amountCell.textContent = formatCurrency(item.amount);

            row.insertCell().textContent = item.payment_method ?? '-';

            const notesCell = row.insertCell();
            notesCell.textContent = item.notes || '-';

            const statusCell = row.insertCell();
            statusCell.appendChild(createStatusBadge(item.status));

            const paidAtCell = row.insertCell();
            paidAtCell.style.whiteSpace = 'nowrap';
            paidAtCell.textContent = formatDateTime(item.paid_at);

            const actionCell = row.insertCell();
            actionCell.style.whiteSpace = 'nowrap';

            const editBtn = document.createElement('button');
            editBtn.type = 'button';
            editBtn.className = 'button secondary';
            editBtn.dataset.editPayout = item.payout_id;
            editBtn.textContent = 'Edit';
            actionCell.appendChild(editBtn);

            if (item.status === 'pending') {
                const paidBtn = document.createElement('button');
                paidBtn.type = 'button';
                paidBtn.className = 'button primary';
                paidBtn.dataset.payoutId = item.payout_id;
                paidBtn.dataset.nextStatus = 'paid';
                paidBtn.textContent = 'Tandai Paid';
                actionCell.appendChild(paidBtn);

                const rejectBtn = document.createElement('button');
                rejectBtn.type = 'button';
                rejectBtn.className = 'button secondary';
                rejectBtn.dataset.payoutId = item.payout_id;
                rejectBtn.dataset.nextStatus = 'rejected';
                rejectBtn.textContent = 'Tolak';
                actionCell.appendChild(rejectBtn);
            } else {
                const resetBtn = document.createElement('button');
                resetBtn.type = 'button';
                resetBtn.className = 'button secondary';
                resetBtn.dataset.payoutId = item.payout_id;
                resetBtn.dataset.nextStatus = 'pending';
                resetBtn.textContent = 'Set Pending';
                actionCell.appendChild(resetBtn);
            }
        });

        const baseNote = isShowAll
            ? `Menampilkan semua ${filtered.length.toLocaleString('id-ID')} pencairan`
            : `Menampilkan ${(startIndex + 1).toLocaleString('id-ID')}–${endNumber.toLocaleString('id-ID')} dari ${filtered.length.toLocaleString('id-ID')} pencairan`;

        tableStatus.textContent = hasFilter
            ? `${baseNote} (difilter dari ${totalAll.toLocaleString('id-ID')} data).`
            : `${baseNote}.`;

        renderPagination(totalPages);
    }

    async function loadPayouts({ statusMessage, statusTone = 'info' } = {}) {
        allPayouts = await fetchAllPages(
            'payouts',
            (item) => item?.payout_id ?? item?.id ?? JSON.stringify(item)
        );
        updateSummaryStats();
        syncCreatorFilter();
        renderPayouts();

        setPageStatus(
            statusMessage || `Berhasil memuat ${allPayouts.length.toLocaleString('id-ID')} data pencairan dana.`,
            statusTone
        );
    }

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        const amount = Number(amountInput.value);
        if (!Number.isInteger(amount) || amount < 10000 || amount > 10000000) {
            setFormStatus(
                'Nominal pencairan harus berupa bilangan bulat antara Rp 10.000 hingga Rp 10.000.000.',
                'error'
            );
            return;
        }

        const isEditing = Boolean(editingPayoutId);
        const targetPayoutId = editingPayoutId;

        const payload = {
            amount,
            payment_method: methodSelect.value,
            status: statusSelect.value,
            notes: notesInput.value.trim() || null,
        };

        if (!isEditing) {
            payload.creator_id = creatorSelect.value;
        }

        submitButton.disabled = true;
        submitButton.textContent = 'Menyimpan...';
        setFormStatus(
            isEditing ? 'Memperbarui pencairan dana...' : 'Menyimpan pencairan dana...',
            'info'
        );

        try {
            const result = await apiRequest(
                isEditing
                    ? `payouts/${encodeURIComponent(targetPayoutId)}`
                    : 'payouts',
                {
                    method: isEditing ? 'PATCH' : 'POST',
                    body: JSON.stringify(payload),
                }
            );

            const savedId = result.data?.payout_id ?? targetPayoutId ?? '-';
            resetFormMode({ clearStatus: false });
            setFormStatus(
                isEditing
                    ? `Pencairan ${savedId} berhasil diperbarui.`
                    : `Pencairan berhasil dicatat! ID: ${savedId}`,
                'success'
            );

            if (!isEditing) filterState.page = 1;

            await loadPayouts({
                statusMessage: isEditing
                    ? `Perubahan pencairan ${savedId} berhasil disimpan.`
                    : `Pencairan ${savedId} berhasil ditambahkan.`,
                statusTone: 'success',
            });
        } catch (error) {
            setFormStatus(`Gagal menyimpan pencairan: ${error.message}`, 'error');
        } finally {
            submitButton.disabled = false;
            submitButton.textContent = editingPayoutId
                ? 'Simpan Perubahan'
                : 'Simpan Pencairan';
        }
    });

    cancelButton?.addEventListener('click', () => {
        resetFormMode();
    });

    tableBody.addEventListener('click', async (event) => {
        const editBtn = event.target.closest('[data-edit-payout]');
        if (editBtn) {
            const payout = allPayouts.find(
                (item) => item.payout_id === editBtn.dataset.editPayout
            );
            if (payout) openEditForm(payout);
            return;
        }

        const statusBtn = event.target.closest('[data-payout-id]');
        if (!statusBtn) return;

        const payoutId = statusBtn.dataset.payoutId;
        const nextStatus = statusBtn.dataset.nextStatus;
        statusBtn.disabled = true;

        try {
            await apiRequest(`payouts/${encodeURIComponent(payoutId)}`, {
                method: 'PATCH',
                body: JSON.stringify({ status: nextStatus }),
            });

            if (editingPayoutId === payoutId) {
                resetFormMode();
            }

            await loadPayouts({
                statusMessage: `Status pencairan ${payoutId} berhasil diubah menjadi ${nextStatus}.`,
                statusTone: 'success',
            });
        } catch (error) {
            setPageStatus(`Gagal memperbarui status: ${error.message}`, 'error');
            statusBtn.disabled = false;
        }
    });

    searchInput?.addEventListener('input', (e) => {
        filterState.search = e.target.value;
        filterState.page = 1;
        renderPayouts();
    });

    filterCreatorSelect?.addEventListener('change', (e) => {
        filterState.creator = e.target.value;
        filterState.page = 1;
        renderPayouts();
    });

    filterStatusSelect?.addEventListener('change', (e) => {
        filterState.status = e.target.value;
        filterState.page = 1;
        renderPayouts();
    });

    pageSizeSelect?.addEventListener('change', (e) => {
        filterState.pageSize = e.target.value;
        filterState.page = 1;
        renderPayouts();
    });

    resetButton?.addEventListener('click', () => {
        filterState.search = '';
        filterState.creator = '';
        filterState.status = '';
        filterState.pageSize = '10';
        filterState.page = 1;
        if (searchInput) searchInput.value = '';
        if (filterCreatorSelect) filterCreatorSelect.value = '';
        if (filterStatusSelect) filterStatusSelect.value = '';
        if (pageSizeSelect) pageSizeSelect.value = '10';
        renderPayouts();
    });

    logoutButton?.addEventListener('click', async () => {
        await keycloak.logout({
            redirectUri: window.location.origin + '/login',
        });
    });

    async function start() {
        try {
            const authenticated = await initKeycloak();
            if (!authenticated) {
                window.location.replace('/login');
                return;
            }

            await keycloak.updateToken(30);
            const roles = keycloak.tokenParsed?.realm_access?.roles ?? [];

            if (!roles.includes('admin')) {
                content.hidden = true;
                setPageStatus('Akses ditolak. Halaman ini hanya untuk Admin.', 'error');
                return;
            }

            await loadCreators();
            await loadPayouts();
        } catch (error) {
            setPageStatus(`Gagal membuka Pencairan Dana: ${error.message}`, 'error');
            console.error(error);
        }
    }

    start();
}