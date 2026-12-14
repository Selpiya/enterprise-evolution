import keycloak, { initKeycloak } from './keycloak';

const page = document.getElementById(
    'creator-management-page'
);

if (page) {

    const API = '/api/v1';

    const statusBox = document.getElementById(
        'creator-page-status'
    );

    const formPanel = document.getElementById(
        'creator-form-panel'
    );

    const form = document.getElementById(
        'creator-form'
    );

    const tableBody = document.getElementById(
        'creator-table-body'
    );

    const formStatus = document.getElementById(
        'creator-form-status'
    );

    const submitButton = document.getElementById(
        'creator-submit'
    );

    const createIdField = document.getElementById(
        'creator-id-field'
    );

    const createKeycloakField = document.getElementById(
        'creator-keycloak-field'
    );

    let creators = [];
    let editingId = null;

    const input = id => document.getElementById(id);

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
                            'Content-Type': 'application/json'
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

    function renderCreators() {

        if (creators.length === 0) {

            tableBody.innerHTML = `
                <tr>
                    <td colspan="7">
                        Belum ada Creator terdaftar.
                    </td>
                </tr>
            `;

            return;
        }

        tableBody.innerHTML = creators.map(creator => {

            const statusClass = {
                active: 'creator-active',
                inactive: 'creator-inactive',
                suspended: 'creator-suspended',
            }[creator.status] ?? 'creator-inactive';

            return `
                <tr>

                    <td>${escapeHtml(creator.creator_id)}</td>

                    <td>${escapeHtml(creator.name)}</td>

                    <td>${escapeHtml(creator.email)}</td>

                    <td>${escapeHtml(creator.phone || '-')}</td>

                    <td>
                        <span class="creator-badge ${statusClass}">
                            ${escapeHtml(creator.status)}
                        </span>
                    </td>

                    <td>
                        ${creator.identity_linked
                            ? 'Terhubung'
                            : 'Belum terhubung'}
                    </td>

                    <td>
                        <button
                            type="button"
                            class="creator-button creator-primary"
                            data-edit="${creator.id}"
                        >
                            Edit
                        </button>
                    </td>

                </tr>
            `;

        }).join('');
    }

    async function loadCreators() {

        setStatus('Memuat daftar Creator...');

        const result = await apiRequest(
            'creators?per_page=100'
        );

        creators = result.data ?? [];

        renderCreators();

        setStatus(
            `Berhasil memuat ${creators.length} Creator.`
        );
    }

    function openCreateForm() {

        editingId = null;

        form.reset();

        formPanel.hidden = false;

        createIdField.hidden = false;
        createKeycloakField.hidden = false;

        input('creator-id-input').required = true;
        input('creator-keycloak-input').required = true;

        input('creator-status').value = 'active';

        input('creator-form-title').textContent =
            'Tambah Creator';

        submitButton.textContent = 'Simpan Creator';

        formStatus.textContent = '';

        formPanel.scrollIntoView({
            behavior: 'smooth'
        });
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
        input('creator-status').value = creator.status ?? 'active';

        input('creator-form-title').textContent =
            `Edit Creator: ${creator.creator_id}`;

        submitButton.textContent = 'Simpan Perubahan';

        formStatus.textContent = '';

        formPanel.scrollIntoView({
            behavior: 'smooth'
        });
    }

    input('creator-add').addEventListener(
        'click',
        openCreateForm
    );

    input('creator-cancel').addEventListener(
        'click',
        () => {
            formPanel.hidden = true;
            form.reset();
            editingId = null;
        }
    );

    tableBody.addEventListener(
        'click',
        event => {

            const button = event.target.closest('[data-edit]');

            if (!button) {
                return;
            }

            const creator = creators.find(
                item => Number(item.id) ===
                    Number(button.dataset.edit)
            );

            if (creator) {
                openEditForm(creator);
            }
        }
    );

    form.addEventListener(
        'submit',
        async event => {

            event.preventDefault();

            const payload = {
                name: input('creator-name').value.trim(),

                email: input('creator-email').value.trim(),

                phone: input('creator-phone').value.trim() || null,

                status: input('creator-status').value,
            };

            if (!editingId) {

                payload.creator_id = input(
                    'creator-id-input'
                ).value.trim();

                payload.keycloak_sub = input(
                    'creator-keycloak-input'
                ).value.trim();
            }

            submitButton.disabled = true;

            submitButton.textContent = 'Menyimpan...';

            formStatus.textContent =
                'Sedang menyimpan data Creator...';

            try {

                const result = editingId

                    ? await apiRequest(
                        `creators/${editingId}`,
                        {
                            method: 'PUT',
                            body: JSON.stringify(payload),
                        }
                    )

                    : await apiRequest(
                        'creators',
                        {
                            method: 'POST',
                            body: JSON.stringify(payload),
                        }
                    );

                formStatus.textContent = editingId
                    ? 'Data Creator berhasil diperbarui.'
                    : 'Creator berhasil didaftarkan.';

                form.reset();

                formPanel.hidden = true;

                editingId = null;

                await loadCreators();

            } catch (error) {

                formStatus.textContent =
                    `Gagal menyimpan Creator: ${error.message}`;

                console.error(
                    'Creator save error:',
                    error
                );

                // Muat ulang daftar untuk menghindari
                // pendaftaran ganda jika respons gagal
                // setelah data sempat tersimpan.
                try {
                    await loadCreators();
                } catch (loadError) {
                    console.error(loadError);
                }

            } finally {

                submitButton.disabled = false;

                submitButton.textContent = editingId
                    ? 'Simpan Perubahan'
                    : 'Simpan Creator';
            }
        }
    );

    input('creator-logout').addEventListener(
        'click',
        async () => {
            await keycloak.logout({
                redirectUri:
                    window.location.origin + '/login'
            });
        }
    );

    async function start() {

        const authenticated = await initKeycloak();

        if (!authenticated) {

            setStatus(
                'Mengalihkan ke halaman login...'
            );

            await keycloak.login({
                redirectUri: window.location.href
            });

            return;
        }

        const roles = keycloak.tokenParsed?.realm_access?.roles ?? [];

        if (!roles.includes('admin')) {

            setStatus(
                'Akses ditolak. Halaman ini hanya dapat diakses Admin.'
            );

            formPanel.hidden = true;

            return;
        }

        await loadCreators();
    }

    start().catch(error => {

        setStatus(
            `Gagal membuka Creator Management: ${error.message}`
        );

        console.error(error);

    });
}
