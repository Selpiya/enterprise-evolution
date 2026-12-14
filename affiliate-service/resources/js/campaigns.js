import keycloak, { initKeycloak } from './keycloak';

const page = document.getElementById(
    'campaign-management-page'
);

if (page) {

    const API = '/api/v1';

    const statusBox = document.getElementById(
        'campaign-page-status'
    );

    const formPanel = document.getElementById(
        'campaign-form-panel'
    );

    const campaignForm = document.getElementById(
        'campaign-form'
    );

    const brandSelect = document.getElementById(
        'campaign-brand'
    );

    const productOptions = document.getElementById(
        'campaign-product-options'
    );

    const tableBody = document.getElementById(
        'campaign-table-body'
    );

    const formStatus = document.getElementById(
        'campaign-form-status'
    );

    let brands = [];
    let campaigns = [];

    let editingCampaignId = null;

    function setStatus(message) {
        statusBox.textContent = message;
    }

    function escapeHtml(value) {

        return String(value ?? '').replace(
            /[&<>"']/g,
            character => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;',
            })[character]
        );
    }

    async function apiRequest(path, options = {}) {

        await keycloak.updateToken(30);

        const response = await fetch(
            `${API}/${path}`,
            {
                ...options,

                headers: {
                    'Accept': 'application/json',

                    'Authorization':
                        `Bearer ${keycloak.token}`,

                    ...(options.body
                        ? {
                            'Content-Type':
                                'application/json'
                        }
                        : {}),

                    ...(options.headers ?? {}),
                },
            }
        );

        const result = await response
            .json()
            .catch(() => ({}));

        if (!response.ok) {

            const errors = Object.values(
                result.errors ?? {}
            ).flat();

            throw new Error(
                result.detail ||
                errors.join(' ') ||
                result.message ||
                result.title ||
                `HTTP ${response.status}`
            );
        }

        return result;
    }

    // MEMUAT BRAND

    async function loadBrands() {

        const result = await apiRequest(
            'brands?per_page=100'
        );

        brands = (result.data ?? []).filter(
            brand => brand.is_active
        );

        brandSelect.innerHTML = `
            <option value="">Pilih Brand</option>
            ${brands.map(brand => `
                <option value="${brand.id}">
                    ${escapeHtml(brand.name)}
                </option>
            `).join('')}
        `;
    }

    // MEMUAT PRODUK BERDASARKAN BRAND

    async function loadProducts(
        brandId,
        selectedIds = []
    ) {

        if (!brandId) {

            productOptions.textContent =
                'Pilih brand terlebih dahulu.';

            return;
        }

        productOptions.textContent =
            'Memuat produk...';

        try {

            const result = await apiRequest(
                `products?brand_id=${encodeURIComponent(brandId)}&is_active=1&per_page=100`
            );

            const products = result.data ?? [];

            if (products.length === 0) {

                productOptions.textContent =
                    'Belum ada produk aktif pada brand ini.';

                return;
            }

            productOptions.innerHTML = products.map(
                product => {

                    const checked = selectedIds.includes(
                        Number(product.id)
                    );

                    return `
                        <label class="product-option">

                            <input
                                type="checkbox"
                                name="product_ids"
                                value="${product.id}"
                                ${checked ? 'checked' : ''}
                            >

                            <span>
                                ${escapeHtml(product.name)}
                                — Rp ${Number(
                                    product.price
                                ).toLocaleString('id-ID')}
                            </span>

                        </label>
                    `;
                }
            ).join('');

        } catch (error) {

            productOptions.textContent =
                `Gagal memuat produk: ${error.message}`;

        }
    }

    // MEMUAT DAFTAR CAMPAIGN

    async function loadCampaigns() {

        tableBody.innerHTML = `
            <tr>
                <td colspan="7">Memuat data...</td>
            </tr>
        `;

        try {

            const result = await apiRequest(
                'campaigns?per_page=100'
            );

            campaigns = result.data ?? [];

            renderCampaigns();

            setStatus(
                `Berhasil memuat ${campaigns.length} campaign.`
            );

        } catch (error) {

            tableBody.innerHTML = `
                <tr>
                    <td colspan="7">
                        Gagal memuat campaign.
                    </td>
                </tr>
            `;

            setStatus(
                `Gagal memuat campaign: ${error.message}`
            );
        }
    }

    // MENAMPILKAN CAMPAIGN

    function renderCampaigns() {

        if (campaigns.length === 0) {

            tableBody.innerHTML = `
                <tr>
                    <td colspan="7">
                        Belum ada campaign.
                    </td>
                </tr>
            `;

            return;
        }

        tableBody.innerHTML = campaigns.map(
            campaign => {

                const products = (
                    campaign.products ?? []
                ).map(product => product.name).join(', ');

                return `
                    <tr>

                        <td>
                            ${escapeHtml(
                                campaign.campaign_id
                            )}
                        </td>

                        <td>
                            ${escapeHtml(campaign.name)}
                        </td>

                        <td>
                            ${escapeHtml(
                                campaign.brand?.name ?? '-'
                            )}
                        </td>

                        <td>
                            ${escapeHtml(campaign.start_date)}
                            s.d.
                            ${escapeHtml(campaign.end_date)}
                        </td>

                        <td>
                            ${escapeHtml(products || '-')}
                        </td>

                        <td>
                            <span class="status-badge">
                                ${escapeHtml(campaign.status)}
                            </span>
                        </td>

                        <td>
                            <button
                                type="button"
                                class="button primary"
                                data-edit-id="${escapeHtml(
                                    campaign.campaign_id
                                )}"
                            >
                                Edit
                            </button>
                        </td>

                    </tr>
                `;
            }
        ).join('');
    }

    // MEMBUKA FORM TAMBAH

    async function openCreateForm() {

        editingCampaignId = null;

        campaignForm.reset();

        brandSelect.disabled = false;

        document.getElementById(
            'campaign-form-title'
        ).textContent = 'Tambah Campaign';

        document.getElementById(
            'campaign-submit'
        ).textContent = 'Simpan Campaign';

        formStatus.textContent = '';

        formPanel.hidden = false;

        if (brands.length > 0) {

            brandSelect.value = String(brands[0].id);

            await loadProducts(brands[0].id);

        } else {

            productOptions.textContent =
                'Tambahkan brand aktif terlebih dahulu.';
        }

        formPanel.scrollIntoView({
            behavior: 'smooth'
        });
    }

    // MEMBUKA FORM EDIT

    async function openEditForm(campaign) {

        editingCampaignId = campaign.campaign_id;

        campaignForm.reset();

        brandSelect.value = String(
            campaign.brand_id
        );

        brandSelect.disabled = true;

        document.getElementById(
            'campaign-form-title'
        ).textContent = 'Edit Campaign';

        document.getElementById(
            'campaign-submit'
        ).textContent = 'Simpan Perubahan';

        document.getElementById(
            'campaign-name'
        ).value = campaign.name;

        document.getElementById(
            'campaign-description'
        ).value = campaign.description ?? '';

        document.getElementById(
            'campaign-url'
        ).value = campaign.destination_url;

        document.getElementById(
            'campaign-start'
        ).value = campaign.start_date;

        document.getElementById(
            'campaign-end'
        ).value = campaign.end_date;

        const statusSelect = document.getElementById(
            'campaign-status'
        );

        if (![...statusSelect.options].some(
            option => option.value === campaign.status
        )) {

            statusSelect.add(
                new Option(
                    campaign.status,
                    campaign.status
                )
            );
        }

        statusSelect.value = campaign.status;

        const selectedIds = (
            campaign.products ?? []
        ).map(product => Number(product.id));

        await loadProducts(
            campaign.brand_id,
            selectedIds
        );

        formStatus.textContent = '';

        formPanel.hidden = false;

        formPanel.scrollIntoView({
            behavior: 'smooth'
        });
    }

    // EVENT BRAND BERUBAH

    brandSelect.addEventListener(
        'change',
        async () => {

            await loadProducts(
                brandSelect.value
            );

        }
    );

    // EVENT TAMBAH CAMPAIGN

    document.getElementById(
        'campaign-add'
    ).addEventListener(
        'click',
        openCreateForm
    );

    // EVENT BATAL

    document.getElementById(
        'campaign-cancel'
    ).addEventListener(
        'click',
        () => {

            formPanel.hidden = true;

            campaignForm.reset();

            brandSelect.disabled = false;

            editingCampaignId = null;

        }
    );

    // EVENT EDIT CAMPAIGN

    tableBody.addEventListener(
        'click',
        async event => {

            const button = event.target.closest(
                '[data-edit-id]'
            );

            if (!button) return;

            const campaign = campaigns.find(
                item =>
                    item.campaign_id ===
                    button.dataset.editId
            );

            if (campaign) {

                await openEditForm(campaign);

            }
        }
    );

    // SIMPAN CAMPAIGN

    campaignForm.addEventListener(
        'submit',
        async event => {

            event.preventDefault();

            const selectedProducts = [
                ...productOptions.querySelectorAll(
                    'input[name="product_ids"]:checked'
                )
            ].map(input => Number(input.value));

            if (selectedProducts.length === 0) {

                formStatus.textContent =
                    'Pilih minimal satu produk campaign.';

                return;
            }

            const payload = {

                name: document.getElementById(
                    'campaign-name'
                ).value.trim(),

                description: document.getElementById(
                    'campaign-description'
                ).value.trim() || null,

                destination_url: document.getElementById(
                    'campaign-url'
                ).value.trim(),

                start_date: document.getElementById(
                    'campaign-start'
                ).value,

                end_date: document.getElementById(
                    'campaign-end'
                ).value,

                status: document.getElementById(
                    'campaign-status'
                ).value,

                product_ids: selectedProducts,
            };

            if (!editingCampaignId) {

                payload.brand_id = Number(
                    brandSelect.value
                );

            }

            const button = document.getElementById(
                'campaign-submit'
            );

            button.disabled = true;

            formStatus.textContent =
                'Menyimpan campaign...';

            try {

                const path = editingCampaignId
                    ? `campaigns/${encodeURIComponent(editingCampaignId)}`
                    : 'campaigns';

                const method = editingCampaignId
                    ? 'PATCH'
                    : 'POST';

                await apiRequest(
                    path,
                    {
                        method,
                        body: JSON.stringify(payload),
                    }
                );

                formStatus.textContent =
                    'Campaign berhasil disimpan.';

                formPanel.hidden = true;

                campaignForm.reset();

                brandSelect.disabled = false;

                editingCampaignId = null;

                await loadCampaigns();

            } catch (error) {

                formStatus.textContent =
                    `Gagal menyimpan campaign: ${error.message}`;

            } finally {

                button.disabled = false;

            }

        }
    );

    // LOGOUT

    document.getElementById(
        'campaign-logout'
    ).addEventListener(
        'click',
        async () => {

            await keycloak.logout({
                redirectUri:
                    window.location.origin + '/login'
            });

        }
    );

    // INISIALISASI

    async function startCampaignPage() {

        try {

            const authenticated = await initKeycloak();

            if (!authenticated) {

                window.location.replace('/login');

                return;
            }

            await keycloak.updateToken(30);

            const roles =
                keycloak.tokenParsed?.realm_access?.roles ?? [];

            if (!roles.includes('admin')) {

                setStatus(
                    'Akses ditolak. Halaman ini hanya untuk Admin.'
                );

                return;
            }

            setStatus(
                'Menghubungkan Campaign Management...'
            );

            await loadBrands();

            await loadCampaigns();

        } catch (error) {

            setStatus(
                `Gagal menginisialisasi halaman: ${error.message}`
            );

            console.error(error);

        }
    }

    startCampaignPage();

}
