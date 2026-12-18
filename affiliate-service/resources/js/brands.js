import keycloak, { initKeycloak } from './keycloak';

const page = document.getElementById('brand-product-page');

if (page) {
    const API = '/api/v1';

    const pageStatus = document.getElementById('bp-page-status');
    const content = document.getElementById('bp-content');
    const logoutButton = document.getElementById('bp-logout');

    const statBrandsEl = document.getElementById('bp-stat-brands');
    const statProductsEl = document.getElementById('bp-stat-products');
    const statActiveProductsEl = document.getElementById('bp-stat-active-products');

    // Elemen Brand
    const brandAddBtn = document.getElementById('brand-add');
    const brandTotalBadge = document.getElementById('brand-total-badge');
    const brandFormPanel = document.getElementById('brand-form-panel');
    const brandFormTitle = document.getElementById('brand-form-title');
    const brandForm = document.getElementById('brand-form');
    const brandNameInput = document.getElementById('brand-name');
    const brandDescInput = document.getElementById('brand-description');
    const brandActiveSelect = document.getElementById('brand-active');
    const brandSubmitBtn = document.getElementById('brand-submit');
    const brandCancelBtn = document.getElementById('brand-cancel');
    const brandFormStatus = document.getElementById('brand-form-status');
    const brandSearchInput = document.getElementById('brand-search');
    const brandFilterStatusSelect = document.getElementById('brand-filter-status');
    const brandPageSizeSelect = document.getElementById('brand-page-size');
    const brandResetBtn = document.getElementById('brand-filter-reset');
    const brandTableBody = document.getElementById('brand-table-body');
    const brandTableStatus = document.getElementById('brand-table-status');
    const brandPaginationEl = document.getElementById('brand-pagination');

    // Elemen Produk
    const productsSection = document.getElementById('bp-products-section');
    const productAddBtn = document.getElementById('product-add');
    const productTotalBadge = document.getElementById('product-total-badge');
    const productFormPanel = document.getElementById('product-form-panel');
    const productFormTitle = document.getElementById('product-form-title');
    const productForm = document.getElementById('product-form');
    const productBrandSelect = document.getElementById('product-brand');
    const productNameInput = document.getElementById('product-name');
    const productSkuInput = document.getElementById('product-sku');
    const productPriceInput = document.getElementById('product-price');
    const productActiveSelect = document.getElementById('product-active');
    const productDescInput = document.getElementById('product-description');
    const productSubmitBtn = document.getElementById('product-submit');
    const productCancelBtn = document.getElementById('product-cancel');
    const productFormStatus = document.getElementById('product-form-status');
    const productSearchInput = document.getElementById('product-search');
    const productFilterBrandSelect = document.getElementById('product-filter-brand');
    const productFilterStatusSelect = document.getElementById('product-filter-status');
    const productPageSizeSelect = document.getElementById('product-page-size');
    const productResetBtn = document.getElementById('product-filter-reset');
    const productTableBody = document.getElementById('product-table-body');
    const productTableStatus = document.getElementById('product-table-status');
    const productPaginationEl = document.getElementById('product-pagination');

    let allBrands = [];
    let allProducts = [];
    let editingBrandId = null;
    let editingProductId = null;
    let editingProductOriginalBrandId = null;

    const brandState = {
        search: '',
        status: '',
        pageSize: brandPageSizeSelect?.value || '10',
        page: 1,
    };

    const productState = {
        search: '',
        brandId: '',
        status: '',
        pageSize: productPageSizeSelect?.value || '10',
        page: 1,
    };

    const formatCurrency = (value) =>
        new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0,
        }).format(Number(value ?? 0));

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

    function setInlineStatus(el, message, tone = 'info') {
        if (!el) return;
        el.textContent = message;
        if (!message) return;
        const tones = {
            info: { bg: '#EAF4F6', color: '#1F4E59' },
            success: { bg: '#DDF2E5', color: '#1B5A38' },
            error: { bg: '#F8E2E2', color: '#6B0B0C' },
        };
        const style = tones[tone] ?? tones.info;
        el.style.background = style.bg;
        el.style.color = style.color;
    }

    function createActiveBadge(isActive) {
        const badge = document.createElement('span');
        badge.className = isActive
            ? 'ba-badge ba-badge-active'
            : 'ba-badge bp-badge-muted';

        const dot = document.createElement('span');
        dot.className = 'ba-badge-dot';
        dot.setAttribute('aria-hidden', 'true');

        badge.appendChild(dot);
        badge.appendChild(document.createTextNode(isActive ? 'Aktif' : 'Nonaktif'));
        return badge;
    }

    function renderEmptyRow(tbody, colSpan, message) {
        tbody.replaceChildren();
        const row = tbody.insertRow();
        const cell = row.insertCell();
        cell.colSpan = colSpan;
        cell.className = 'ba-empty';
        cell.textContent = message;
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

    function renderPagination(container, state, totalPages, onNavigate) {
        if (!container) return;
        container.replaceChildren();
        if (state.pageSize === 'all' || totalPages <= 1) return;

        const createBtn = (label, target, { disabled = false, active = false } = {}) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = active ? 'bp-page-btn is-active' : 'bp-page-btn';
            btn.textContent = label;
            btn.disabled = disabled;
            if (active) btn.setAttribute('aria-current', 'page');
            if (!disabled && !active) {
                btn.addEventListener('click', () => onNavigate(target));
            }
            return btn;
        };

        container.appendChild(createBtn('‹', state.page - 1, { disabled: state.page <= 1 }));
        buildPageItems(state.page, totalPages).forEach((item) => {
            if (item === '...') {
                const ellipsis = document.createElement('span');
                ellipsis.textContent = '…';
                ellipsis.style.padding = '0 0.25rem';
                ellipsis.style.color = '#8A766F';
                ellipsis.style.fontWeight = '700';
                container.appendChild(ellipsis);
                return;
            }
            container.appendChild(createBtn(String(item), item, { active: item === state.page }));
        });
        container.appendChild(createBtn('›', state.page + 1, { disabled: state.page >= totalPages }));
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
                `${resourcePath}${separator}per_page=${activePerPage}&page=${p}`
            );
            const batch = Array.isArray(payload.data) ? payload.data : [];
            if (batch.length === 0) break;
            appendBatch(batch);
        }

        return collected;
    }

    // ==========================================
    // STATS & DROPDOWN SINKRONISASI
    // ==========================================

    function updateSummaryStats() {
        const activeBrands = allBrands.filter((b) => Boolean(b.is_active)).length;
        const activeProducts = allProducts.filter((p) => Boolean(p.is_active)).length;

        if (statBrandsEl) {
            statBrandsEl.textContent =
                `${activeBrands.toLocaleString('id-ID')} / ${allBrands.length.toLocaleString('id-ID')}`;
        }
        if (statProductsEl) {
            statProductsEl.textContent = allProducts.length.toLocaleString('id-ID');
        }
        if (statActiveProductsEl) {
            statActiveProductsEl.textContent = activeProducts.toLocaleString('id-ID');
        }
    }

    function syncProductBrandFilter() {
        if (!productFilterBrandSelect) return;

        productFilterBrandSelect.replaceChildren();
        const defaultOpt = document.createElement('option');
        defaultOpt.value = '';
        defaultOpt.textContent = 'Semua Brand';
        productFilterBrandSelect.appendChild(defaultOpt);

        allBrands.forEach((brand) => {
            const opt = document.createElement('option');
            opt.value = String(brand.id);
            opt.textContent = brand.is_active ? brand.name : `${brand.name} (Nonaktif)`;
            productFilterBrandSelect.appendChild(opt);
        });

        const exists = allBrands.some((b) => String(b.id) === productState.brandId);
        if (exists) {
            productFilterBrandSelect.value = productState.brandId;
        } else {
            productState.brandId = '';
            productFilterBrandSelect.value = '';
        }
    }

    function syncProductFormBrandOptions(selectedBrandId = null) {
        if (!productBrandSelect) return;
        productBrandSelect.replaceChildren();

        const placeholder = document.createElement('option');
        placeholder.value = '';
        placeholder.textContent = 'Pilih Brand Aktif';
        productBrandSelect.appendChild(placeholder);

        const activeBrands = allBrands.filter((b) => Boolean(b.is_active));
        activeBrands.forEach((brand) => {
            const opt = document.createElement('option');
            opt.value = String(brand.id);
            opt.textContent = brand.name;
            productBrandSelect.appendChild(opt);
        });

        if (selectedBrandId !== null) {
            const idStr = String(selectedBrandId);
            const hasOption = [...productBrandSelect.options].some((o) => o.value === idStr);
            if (!hasOption) {
                const currentBrand = allBrands.find((b) => Number(b.id) === Number(selectedBrandId));
                if (currentBrand) {
                    const opt = document.createElement('option');
                    opt.value = String(currentBrand.id);
                    opt.textContent = `${currentBrand.name} (Nonaktif — pertahankan atau pindah)`;
                    productBrandSelect.appendChild(opt);
                }
            }
            productBrandSelect.value = idStr;
        }
    }

    function getProductCountByBrand() {
        const counts = new Map();
        allProducts.forEach((product) => {
            const key = Number(product.brand_id);
            counts.set(key, (counts.get(key) ?? 0) + 1);
        });
        return counts;
    }

    // ==========================================
    // RENDER TABEL BRAND
    // ==========================================

    function getFilteredBrands() {
        const query = brandState.search.trim().toLowerCase();

        return allBrands.filter((brand) => {
            if (brandState.status === 'active' && !brand.is_active) return false;
            if (brandState.status === 'inactive' && brand.is_active) return false;

            if (query) {
                const haystack = [brand.name, brand.description]
                    .map((v) => String(v ?? '').toLowerCase())
                    .join(' ');
                if (!haystack.includes(query)) return false;
            }
            return true;
        });
    }

    function renderBrands() {
        const filtered = getFilteredBrands();
        const totalAll = allBrands.length;
        const hasFilter = Boolean(brandState.search.trim() || brandState.status);
        const productCounts = getProductCountByBrand();

        if (brandTotalBadge) {
            brandTotalBadge.textContent = hasFilter
                ? `${filtered.length.toLocaleString('id-ID')} dari ${totalAll.toLocaleString('id-ID')} Brand`
                : `${totalAll.toLocaleString('id-ID')} Brand`;
        }

        if (totalAll === 0) {
            renderEmptyRow(brandTableBody, 5, 'Belum ada brand terdaftar.');
            brandTableStatus.textContent = 'Belum ada data brand.';
            renderPagination(brandPaginationEl, brandState, 1, () => {});
            return;
        }

        if (filtered.length === 0) {
            renderEmptyRow(brandTableBody, 5, 'Tidak ada brand yang cocok dengan pencarian atau filter.');
            brandTableStatus.textContent = `0 brand cocok dari ${totalAll.toLocaleString('id-ID')} brand.`;
            renderPagination(brandPaginationEl, brandState, 1, () => {});
            return;
        }

        const isShowAll = brandState.pageSize === 'all';
        const pageSize = isShowAll ? filtered.length : Math.max(1, Number(brandState.pageSize) || 10);
        const totalPages = Math.max(1, Math.ceil(filtered.length / pageSize));

        if (brandState.page > totalPages) brandState.page = totalPages;
        if (brandState.page < 1) brandState.page = 1;

        const startIndex = (brandState.page - 1) * pageSize;
        const visibleRows = filtered.slice(startIndex, startIndex + pageSize);
        const endNumber = startIndex + visibleRows.length;

        brandTableBody.replaceChildren();

        visibleRows.forEach((brand) => {
            const row = brandTableBody.insertRow();

            // Nama Brand
            const nameCell = row.insertCell();
            nameCell.style.fontWeight = '700';
            nameCell.style.color = '#2D120D';
            nameCell.textContent = brand.name ?? '-';
            const idSub = document.createElement('span');
            idSub.className = 'bp-cell-sub ba-mono';
            idSub.textContent = `ID #${brand.id}`;
            nameCell.appendChild(idSub);

            // Deskripsi
            const descCell = row.insertCell();
            descCell.textContent = brand.description || '-';

            // Jumlah Produk
            const countCell = row.insertCell();
            const count = productCounts.get(Number(brand.id)) ?? 0;
            const countPill = document.createElement('span');
            countPill.className = 'bp-count-pill';
            countPill.textContent = `${count.toLocaleString('id-ID')} produk`;
            countCell.appendChild(countPill);

            // Status
            const statusCell = row.insertCell();
            statusCell.appendChild(createActiveBadge(Boolean(brand.is_active)));

            // Aksi
            const actionCell = row.insertCell();
            actionCell.style.whiteSpace = 'nowrap';
            const wrap = document.createElement('div');
            wrap.className = 'bp-row-actions';

            const viewProductsBtn = document.createElement('button');
            viewProductsBtn.type = 'button';
            viewProductsBtn.className = 'button secondary';
            viewProductsBtn.dataset.filterBrandProducts = String(brand.id);
            viewProductsBtn.textContent = 'Lihat Produk';
            wrap.appendChild(viewProductsBtn);

            const editBtn = document.createElement('button');
            editBtn.type = 'button';
            editBtn.className = 'button primary';
            editBtn.dataset.editBrand = String(brand.id);
            editBtn.textContent = 'Edit';
            wrap.appendChild(editBtn);

            actionCell.appendChild(wrap);
        });

        const baseNote = isShowAll
            ? `Menampilkan semua ${filtered.length.toLocaleString('id-ID')} brand`
            : `Menampilkan ${(startIndex + 1).toLocaleString('id-ID')}–${endNumber.toLocaleString('id-ID')} dari ${filtered.length.toLocaleString('id-ID')} brand`;

        brandTableStatus.textContent = hasFilter
            ? `${baseNote} (difilter dari ${totalAll.toLocaleString('id-ID')} brand).`
            : `${baseNote}.`;

        renderPagination(brandPaginationEl, brandState, totalPages, (nextPage) => {
            brandState.page = nextPage;
            renderBrands();
        });
    }

    // ==========================================
    // RENDER TABEL PRODUK
    // ==========================================

    function getFilteredProducts() {
        const query = productState.search.trim().toLowerCase();

        return allProducts.filter((product) => {
            if (productState.brandId && String(product.brand_id) !== productState.brandId) {
                return false;
            }
            if (productState.status === 'active' && !product.is_active) return false;
            if (productState.status === 'inactive' && product.is_active) return false;

            if (query) {
                const haystack = [
                    product.name,
                    product.sku,
                    product.description,
                    product.brand?.name,
                ]
                    .map((v) => String(v ?? '').toLowerCase())
                    .join(' ');
                if (!haystack.includes(query)) return false;
            }
            return true;
        });
    }

    function renderProducts() {
        const filtered = getFilteredProducts();
        const totalAll = allProducts.length;
        const hasFilter = Boolean(
            productState.search.trim() || productState.brandId || productState.status
        );

        if (productTotalBadge) {
            productTotalBadge.textContent = hasFilter
                ? `${filtered.length.toLocaleString('id-ID')} dari ${totalAll.toLocaleString('id-ID')} Produk`
                : `${totalAll.toLocaleString('id-ID')} Produk`;
        }

        if (totalAll === 0) {
            renderEmptyRow(productTableBody, 6, 'Belum ada produk terdaftar.');
            productTableStatus.textContent = 'Belum ada data produk.';
            renderPagination(productPaginationEl, productState, 1, () => {});
            return;
        }

        if (filtered.length === 0) {
            renderEmptyRow(productTableBody, 6, 'Tidak ada produk yang cocok dengan pencarian atau filter.');
            productTableStatus.textContent = `0 produk cocok dari ${totalAll.toLocaleString('id-ID')} produk.`;
            renderPagination(productPaginationEl, productState, 1, () => {});
            return;
        }

        const isShowAll = productState.pageSize === 'all';
        const pageSize = isShowAll ? filtered.length : Math.max(1, Number(productState.pageSize) || 10);
        const totalPages = Math.max(1, Math.ceil(filtered.length / pageSize));

        if (productState.page > totalPages) productState.page = totalPages;
        if (productState.page < 1) productState.page = 1;

        const startIndex = (productState.page - 1) * pageSize;
        const visibleRows = filtered.slice(startIndex, startIndex + pageSize);
        const endNumber = startIndex + visibleRows.length;

        productTableBody.replaceChildren();

        visibleRows.forEach((product) => {
            const row = productTableBody.insertRow();

            // Nama & deskripsi singkat
            const nameCell = row.insertCell();
            nameCell.style.fontWeight = '700';
            nameCell.style.color = '#2D120D';
            nameCell.textContent = product.name ?? '-';
            if (product.description) {
                const sub = document.createElement('span');
                sub.className = 'bp-cell-sub';
                sub.textContent = product.description;
                nameCell.appendChild(sub);
            }

            // Brand
            const brandCell = row.insertCell();
            if (product.brand?.name) {
                const badge = document.createElement('span');
                badge.className = 'ba-badge ba-badge-cream';
                badge.textContent = product.brand.name;
                brandCell.appendChild(badge);
            } else {
                brandCell.textContent = '-';
            }

            // SKU
            const skuCell = row.insertCell();
            skuCell.className = 'ba-mono';
            skuCell.style.color = '#6B0B0C';
            skuCell.style.whiteSpace = 'nowrap';
            skuCell.textContent = product.sku || '-';

            // Harga
            const priceCell = row.insertCell();
            priceCell.style.fontWeight = '700';
            priceCell.style.whiteSpace = 'nowrap';
            priceCell.style.fontVariantNumeric = 'tabular-nums';
            priceCell.textContent = formatCurrency(product.price);

            // Status
            const statusCell = row.insertCell();
            statusCell.appendChild(createActiveBadge(Boolean(product.is_active)));

            // Aksi
            const actionCell = row.insertCell();
            actionCell.style.whiteSpace = 'nowrap';
            const editBtn = document.createElement('button');
            editBtn.type = 'button';
            editBtn.className = 'button secondary';
            editBtn.dataset.editProduct = String(product.id);
            editBtn.textContent = 'Edit';
            actionCell.appendChild(editBtn);
        });

        const baseNote = isShowAll
            ? `Menampilkan semua ${filtered.length.toLocaleString('id-ID')} produk`
            : `Menampilkan ${(startIndex + 1).toLocaleString('id-ID')}–${endNumber.toLocaleString('id-ID')} dari ${filtered.length.toLocaleString('id-ID')} produk`;

        productTableStatus.textContent = hasFilter
            ? `${baseNote} (difilter dari ${totalAll.toLocaleString('id-ID')} produk).`
            : `${baseNote}.`;

        renderPagination(productPaginationEl, productState, totalPages, (nextPage) => {
            productState.page = nextPage;
            renderProducts();
        });
    }

    // ==========================================
    // LOAD DATA
    // ==========================================

    async function loadAllData({ statusMessage, statusTone = 'info' } = {}) {
        const [brands, products] = await Promise.all([
            fetchAllPages('brands', (item) => item?.id ?? JSON.stringify(item)),
            fetchAllPages('products', (item) => item?.id ?? JSON.stringify(item)),
        ]);

        allBrands = brands;
        allProducts = products;

        updateSummaryStats();
        syncProductBrandFilter();
        renderBrands();
        renderProducts();

        if (!productFormPanel.hidden) {
            syncProductFormBrandOptions(
                editingProductId
                    ? Number(productBrandSelect.value || editingProductOriginalBrandId)
                    : (productBrandSelect.value ? Number(productBrandSelect.value) : null)
            );
        }

        setPageStatus(
            statusMessage ||
                `Berhasil memuat ${allBrands.length.toLocaleString('id-ID')} brand dan ${allProducts.length.toLocaleString('id-ID')} produk.`,
            statusTone
        );
    }

    // ==========================================
    // FORM BRAND
    // ==========================================

    function openCreateBrandForm() {
        editingBrandId = null;
        brandForm.reset();
        brandActiveSelect.value = '1';
        brandFormTitle.textContent = 'Tambah Brand';
        brandSubmitBtn.textContent = 'Simpan Brand';
        setInlineStatus(brandFormStatus, '');
        brandFormPanel.hidden = false;
        brandFormPanel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function openEditBrandForm(brand) {
        editingBrandId = brand.id;
        brandForm.reset();
        brandNameInput.value = brand.name ?? '';
        brandDescInput.value = brand.description ?? '';
        brandActiveSelect.value = brand.is_active ? '1' : '0';
        brandFormTitle.textContent = `Edit Brand: ${brand.name}`;
        brandSubmitBtn.textContent = 'Simpan Perubahan';
        setInlineStatus(brandFormStatus, '');
        brandFormPanel.hidden = false;
        brandFormPanel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    brandAddBtn.addEventListener('click', openCreateBrandForm);

    brandCancelBtn.addEventListener('click', () => {
        brandFormPanel.hidden = true;
        brandForm.reset();
        editingBrandId = null;
        setInlineStatus(brandFormStatus, '');
    });

    brandTableBody.addEventListener('click', (event) => {
        const filterBtn = event.target.closest('[data-filter-brand-products]');
        if (filterBtn) {
            const brandId = filterBtn.dataset.filterBrandProducts;
            productState.brandId = brandId;
            productState.page = 1;
            if (productFilterBrandSelect) productFilterBrandSelect.value = brandId;
            renderProducts();
            productsSection?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            return;
        }

        const editBtn = event.target.closest('[data-edit-brand]');
        if (editBtn) {
            const brand = allBrands.find((b) => Number(b.id) === Number(editBtn.dataset.editBrand));
            if (brand) openEditBrandForm(brand);
        }
    });

    brandForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        const isEditing = Boolean(editingBrandId);

        const payload = {
            name: brandNameInput.value.trim(),
            description: brandDescInput.value.trim() || null,
            is_active: brandActiveSelect.value === '1',
        };

        brandSubmitBtn.disabled = true;
        brandSubmitBtn.textContent = 'Menyimpan...';
        setInlineStatus(brandFormStatus, 'Menyimpan data brand...', 'info');

        try {
            await apiRequest(
                isEditing ? `brands/${editingBrandId}` : 'brands',
                {
                    method: isEditing ? 'PATCH' : 'POST',
                    body: JSON.stringify(payload),
                }
            );

            brandFormPanel.hidden = true;
            brandForm.reset();
            editingBrandId = null;
            setInlineStatus(brandFormStatus, '');

            await loadAllData({
                statusMessage: isEditing
                    ? `Brand "${payload.name}" berhasil diperbarui.`
                    : `Brand "${payload.name}" berhasil ditambahkan.`,
                statusTone: 'success',
            });
        } catch (error) {
            setInlineStatus(brandFormStatus, `Gagal menyimpan brand: ${error.message}`, 'error');
        } finally {
            brandSubmitBtn.disabled = false;
            brandSubmitBtn.textContent = editingBrandId ? 'Simpan Perubahan' : 'Simpan Brand';
        }
    });

    // ==========================================
    // FORM PRODUK
    // ==========================================

    function openCreateProductForm() {
        editingProductId = null;
        editingProductOriginalBrandId = null;
        productForm.reset();
        productActiveSelect.value = '1';

        const activeBrands = allBrands.filter((b) => Boolean(b.is_active));
        syncProductFormBrandOptions(null);

        if (productState.brandId) {
            const preselectedActive = activeBrands.some(
                (b) => String(b.id) === productState.brandId
            );
            if (preselectedActive) {
                productBrandSelect.value = productState.brandId;
            }
        }

        productFormTitle.textContent = 'Tambah Produk';
        productSubmitBtn.textContent = 'Simpan Produk';
        setInlineStatus(
            productFormStatus,
            activeBrands.length === 0
                ? 'Belum ada Brand aktif. Tambahkan atau aktifkan Brand terlebih dahulu.'
                : '',
            activeBrands.length === 0 ? 'error' : 'info'
        );
        productFormPanel.hidden = false;
        productFormPanel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function openEditProductForm(product) {
        editingProductId = product.id;
        editingProductOriginalBrandId = Number(product.brand_id);
        productForm.reset();

        syncProductFormBrandOptions(editingProductOriginalBrandId);
        productNameInput.value = product.name ?? '';
        productSkuInput.value = product.sku ?? '';
        productPriceInput.value = String(product.price ?? 0);
        productActiveSelect.value = product.is_active ? '1' : '0';
        productDescInput.value = product.description ?? '';

        productFormTitle.textContent = `Edit Produk: ${product.name}`;
        productSubmitBtn.textContent = 'Simpan Perubahan';
        setInlineStatus(productFormStatus, '');
        productFormPanel.hidden = false;
        productFormPanel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    productAddBtn.addEventListener('click', openCreateProductForm);

    productCancelBtn.addEventListener('click', () => {
        productFormPanel.hidden = true;
        productForm.reset();
        editingProductId = null;
        editingProductOriginalBrandId = null;
        setInlineStatus(productFormStatus, '');
    });

    productTableBody.addEventListener('click', (event) => {
        const editBtn = event.target.closest('[data-edit-product]');
        if (!editBtn) return;

        const product = allProducts.find((p) => Number(p.id) === Number(editBtn.dataset.editProduct));
        if (product) openEditProductForm(product);
    });

    productForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        const isEditing = Boolean(editingProductId);

        const price = Number(productPriceInput.value);
        if (!Number.isInteger(price) || price < 0) {
            setInlineStatus(productFormStatus, 'Harga produk harus berupa bilangan bulat 0 atau lebih.', 'error');
            return;
        }

        const selectedBrandId = Number(productBrandSelect.value);
        if (!isEditing && (!selectedBrandId || Number.isNaN(selectedBrandId))) {
            setInlineStatus(productFormStatus, 'Pilih Brand aktif terlebih dahulu.', 'error');
            return;
        }

        const payload = {
            name: productNameInput.value.trim(),
            sku: productSkuInput.value.trim() || null,
            price,
            description: productDescInput.value.trim() || null,
            is_active: productActiveSelect.value === '1',
        };

        // Hindari error validasi 422 bila mengedit produk milik Brand nonaktif tanpa mengganti Brand.
        if (!isEditing || selectedBrandId !== editingProductOriginalBrandId) {
            payload.brand_id = selectedBrandId;
        }

        productSubmitBtn.disabled = true;
        productSubmitBtn.textContent = 'Menyimpan...';
        setInlineStatus(productFormStatus, 'Menyimpan data produk...', 'info');

        try {
            await apiRequest(
                isEditing ? `products/${editingProductId}` : 'products',
                {
                    method: isEditing ? 'PATCH' : 'POST',
                    body: JSON.stringify(payload),
                }
            );

            productFormPanel.hidden = true;
            productForm.reset();
            editingProductId = null;
            editingProductOriginalBrandId = null;
            setInlineStatus(productFormStatus, '');

            await loadAllData({
                statusMessage: isEditing
                    ? `Produk "${payload.name}" berhasil diperbarui.`
                    : `Produk "${payload.name}" berhasil ditambahkan.`,
                statusTone: 'success',
            });
        } catch (error) {
            setInlineStatus(productFormStatus, `Gagal menyimpan produk: ${error.message}`, 'error');
        } finally {
            productSubmitBtn.disabled = false;
            productSubmitBtn.textContent = editingProductId ? 'Simpan Perubahan' : 'Simpan Produk';
        }
    });

    // ==========================================
    // FILTER EVENTS
    // ==========================================

    brandSearchInput?.addEventListener('input', (e) => {
        brandState.search = e.target.value;
        brandState.page = 1;
        renderBrands();
    });

    brandFilterStatusSelect?.addEventListener('change', (e) => {
        brandState.status = e.target.value;
        brandState.page = 1;
        renderBrands();
    });

    brandPageSizeSelect?.addEventListener('change', (e) => {
        brandState.pageSize = e.target.value;
        brandState.page = 1;
        renderBrands();
    });

    brandResetBtn?.addEventListener('click', () => {
        brandState.search = '';
        brandState.status = '';
        brandState.pageSize = '10';
        brandState.page = 1;
        if (brandSearchInput) brandSearchInput.value = '';
        if (brandFilterStatusSelect) brandFilterStatusSelect.value = '';
        if (brandPageSizeSelect) brandPageSizeSelect.value = '10';
        renderBrands();
    });

    productSearchInput?.addEventListener('input', (e) => {
        productState.search = e.target.value;
        productState.page = 1;
        renderProducts();
    });

    productFilterBrandSelect?.addEventListener('change', (e) => {
        productState.brandId = e.target.value;
        productState.page = 1;
        renderProducts();
    });

    productFilterStatusSelect?.addEventListener('change', (e) => {
        productState.status = e.target.value;
        productState.page = 1;
        renderProducts();
    });

    productPageSizeSelect?.addEventListener('change', (e) => {
        productState.pageSize = e.target.value;
        productState.page = 1;
        renderProducts();
    });

    productResetBtn?.addEventListener('click', () => {
        productState.search = '';
        productState.brandId = '';
        productState.status = '';
        productState.pageSize = '10';
        productState.page = 1;
        if (productSearchInput) productSearchInput.value = '';
        if (productFilterBrandSelect) productFilterBrandSelect.value = '';
        if (productFilterStatusSelect) productFilterStatusSelect.value = '';
        if (productPageSizeSelect) productPageSizeSelect.value = '10';
        renderProducts();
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

            await loadAllData();
        } catch (error) {
            setPageStatus(`Gagal membuka Brand & Produk: ${error.message}`, 'error');
            console.error(error);
        }
    }

    start();
}