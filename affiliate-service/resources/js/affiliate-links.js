import keycloak, { initKeycloak } from './keycloak';

const page = document.getElementById(
    'affiliate-link-management-page'
);

if (page) {

    const API = '/api/v1';

    const pageStatus = document.getElementById(
        'affiliate-link-page-status'
    );

    const content = document.getElementById(
        'affiliate-link-content'
    );

    const campaignSelect = document.getElementById(
        'affiliate-campaign'
    );

    const creatorSelect = document.getElementById(
        'affiliate-creator'
    );

    const form = document.getElementById(
        'affiliate-link-form'
    );

    const submitButton = document.getElementById(
        'affiliate-submit'
    );

    const formStatus = document.getElementById(
        'affiliate-link-form-status'
    );

    const tableBody = document.getElementById(
        'affiliate-link-table-body'
    );

    const tableStatus = document.getElementById(
        'affiliate-link-table-status'
    );

    function setPageStatus(message) {
        pageStatus.textContent = message;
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

    // MEMUAT CAMPAIGN

    async function loadCampaigns() {

        const result = await apiRequest(
            'campaigns?per_page=100'
        );

        const campaigns = (result.data ?? []).filter(
            campaign => campaign.destination_url
        );

        campaignSelect.innerHTML = `
            <option value="">Pilih Campaign</option>

            ${campaigns.map(campaign => `
                <option value="${escapeHtml(campaign.campaign_id)}">
                    ${escapeHtml(campaign.name)}
                    (${escapeHtml(campaign.campaign_id)})
                </option>
            `).join('')}
        `;

        if (campaigns.length === 0) {

            campaignSelect.innerHTML = `
                <option value="">
                    Belum ada Campaign dengan Destination URL
                </option>
            `;
        }
    }

    // MEMUAT CREATOR BERDASARKAN CAMPAIGN

    async function loadCreators() {

        const campaignId = campaignSelect.value;

        creatorSelect.disabled = true;

        creatorSelect.innerHTML = `
            <option value="">Memuat Creator...</option>
        `;

        if (!campaignId) {

            creatorSelect.innerHTML = `
                <option value="">
                    Pilih Campaign terlebih dahulu
                </option>
            `;

            return;
        }

        try {

            const result = await apiRequest(
                `campaigns/${encodeURIComponent(campaignId)}/creators?per_page=100`
            );

            const creators = (result.data ?? []).filter(
                item => item.status === 'active'
            );

            creatorSelect.innerHTML = `
                <option value="">Pilih Creator</option>

                ${creators.map(item => `
                    <option value="${escapeHtml(item.creator_id)}">
                        ${escapeHtml(item.creator?.name ?? item.creator_id)}
                        (${escapeHtml(item.creator_id)})
                    </option>
                `).join('')}
            `;

            if (creators.length === 0) {

                creatorSelect.innerHTML = `
                    <option value="">
                        Belum ada Creator aktif pada Campaign ini
                    </option>
                `;

                return;
            }

            creatorSelect.disabled = false;

        } catch (error) {

            creatorSelect.innerHTML = `
                <option value="">
                    Gagal memuat Creator
                </option>
            `;

            formStatus.textContent = error.message;

            console.error(error);
        }
    }

    // MEMUAT DAFTAR AFFILIATE LINK

    async function loadAffiliateLinks() {

        const result = await apiRequest(
            'affiliate-links?per_page=100'
        );

        const links = result.data ?? [];

        tableBody.replaceChildren();

        if (links.length === 0) {

            const row = tableBody.insertRow();

            const cell = row.insertCell();

            cell.colSpan = 6;

            cell.textContent =
                'Belum ada affiliate link.';

            tableStatus.textContent =
                'Belum ada data untuk ditampilkan.';

            return;
        }

        links.forEach(link => {

            const row = tableBody.insertRow();

            row.insertCell().textContent =
                link.creator_id ?? '-';

            row.insertCell().textContent =
                link.campaign_id ?? '-';

            row.insertCell().textContent =
                link.affiliate_code ?? '-';

            const urlCell = row.insertCell();

            const anchor = document.createElement('a');

            anchor.href = link.affiliate_url;

            anchor.textContent = link.affiliate_url;

            anchor.target = '_blank';

            anchor.rel = 'noopener noreferrer';

            urlCell.appendChild(anchor);

            const statusCell = row.insertCell();

            statusCell.textContent =
                link.status ?? '-';

            const actionCell = row.insertCell();

            const copyButton = document.createElement(
                'button'
            );

            copyButton.type = 'button';

            copyButton.className =
                'button secondary';

            copyButton.textContent = 'Salin Link';

            copyButton.addEventListener(
                'click',
                async () => {

                    try {

                        await navigator.clipboard.writeText(
                            link.affiliate_url
                        );

                        copyButton.textContent =
                            'Tersalin!';

                    } catch (error) {

                        window.prompt(
                            'Salin affiliate link berikut:',
                            link.affiliate_url
                        );
                    }
                }
            );

            actionCell.appendChild(copyButton);

        });

        tableStatus.textContent =
            `Menampilkan ${links.length} affiliate link.`;
    }

    // MEMBUAT AFFILIATE LINK

    form.addEventListener(
        'submit',
        async event => {

            event.preventDefault();

            const payload = {
                campaign_id: campaignSelect.value,

                creator_id: creatorSelect.value,
            };

            if (
                !payload.campaign_id ||
                !payload.creator_id
            ) {

                formStatus.textContent =
                    'Pilih Campaign dan Creator terlebih dahulu.';

                return;
            }

            submitButton.disabled = true;

            submitButton.textContent =
                'Membuat Link...';

            formStatus.textContent =
                'Sedang membuat affiliate link...';

            try {

                const result = await apiRequest(
                    'affiliate-links',
                    {
                        method: 'POST',

                        body: JSON.stringify(payload),
                    }
                );

                const link = result.data ?? result;

                formStatus.textContent =
                    `Affiliate link berhasil dibuat! Kode: ${
                        link.affiliate_code
                    }. URL: ${link.affiliate_url}`;

                form.reset();

                creatorSelect.disabled = true;

                creatorSelect.innerHTML = `
                    <option value="">
                        Pilih Campaign terlebih dahulu
                    </option>
                `;

                await loadAffiliateLinks();

            } catch (error) {

                formStatus.textContent =
                    `Gagal membuat affiliate link: ${error.message}`;

                console.error(error);

            } finally {

                submitButton.disabled = false;

                submitButton.textContent =
                    'Buat Affiliate Link';
            }
        }
    );

    campaignSelect.addEventListener(
        'change',
        loadCreators
    );

    // INISIALISASI

    async function startAffiliateLinkPage() {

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

                setPageStatus(
                    'Akses ditolak. Halaman ini hanya untuk Admin.'
                );

                content.hidden = true;

                return;
            }

            setPageStatus(
                'Menghubungkan Affiliate Link Management...'
            );

            await loadCampaigns();

            await loadAffiliateLinks();

            setPageStatus(
                'Affiliate Link Management berhasil dimuat.'
            );

        } catch (error) {

            setPageStatus(
                `Gagal menginisialisasi halaman: ${error.message}`
            );

            console.error(error);
        }
    }

    startAffiliateLinkPage();

}
