import keycloak, { initKeycloak } from './keycloak';

const loginPage = document.getElementById('affiliate-login');

if (loginPage) {
    const loginButton = document.getElementById('login-button');
    const logoutButton = document.getElementById('logout-button');
    const loginStatus = document.getElementById('login-status');
    const userInfo = document.getElementById('user-info');
    const usernameElement = document.getElementById('username');
    const roleElement = document.getElementById('user-role');
    const userAvatar = document.getElementById('user-avatar');

    function setStatus(message, tone = 'info') {
        if (!loginStatus) return;
        loginStatus.textContent = message;

        const tones = {
            info: { bg: '#EAF4F6', border: '#C8DFE4', color: '#1F4E59' },
            success: { bg: '#DDF2E5', border: '#B3DFC4', color: '#1B5A38' },
            error: { bg: '#F8E2E2', border: '#E4B7B7', color: '#6B0B0C' },
        };

        const style = tones[tone] ?? tones.info;
        loginStatus.style.background = style.bg;
        loginStatus.style.borderColor = style.border;
        loginStatus.style.color = style.color;
    }

    function renderRoleBadge(roles) {
        let label = 'Tidak memiliki role aplikasi';
        let variant = 'ba-badge-draft';

        if (roles.includes('admin')) {
            label = 'Admin Bintang Agency';
            variant = 'ba-badge-active';
        } else if (roles.includes('creator')) {
            label = 'Affiliate Creator';
            variant = 'ba-badge-info';
        }

        roleElement.className = `ba-badge ${variant}`;
        roleElement.replaceChildren();

        const dot = document.createElement('span');
        dot.className = 'ba-badge-dot';
        dot.setAttribute('aria-hidden', 'true');

        roleElement.appendChild(dot);
        roleElement.appendChild(document.createTextNode(label));
    }

    async function startLogin() {
        try {
            const authenticated = await initKeycloak();

            if (authenticated) {
                const username =
                    keycloak.tokenParsed?.preferred_username ?? 'Pengguna';
                const roles =
                    keycloak.tokenParsed?.realm_access?.roles ?? [];

                usernameElement.textContent = username;
                if (userAvatar) {
                    userAvatar.textContent = username.trim().charAt(0) || 'B';
                }

                renderRoleBadge(roles);

                userInfo.hidden = false;
                loginButton.hidden = true;

                setStatus(
                    'Login berhasil. Identitas pengguna telah diverifikasi Keycloak.',
                    'success'
                );
            } else {
                loginButton.hidden = false;
                userInfo.hidden = true;

                setStatus(
                    'Silakan login menggunakan akun Bintang Agency.',
                    'info'
                );
            }
        } catch (error) {
            setStatus(
                'Gagal menghubungkan ke Keycloak. Periksa koneksi layanan.',
                'error'
            );
            console.error('Keycloak error:', error);
        }
    }

    loginButton.addEventListener('click', async () => {
        loginButton.disabled = true;

        try {
            await keycloak.login({
                redirectUri: window.location.origin + '/login',
            });
        } catch (error) {
            setStatus('Login gagal. Silakan coba kembali.', 'error');
            loginButton.disabled = false;
            console.error(error);
        }
    });

    logoutButton.addEventListener('click', async () => {
        logoutButton.disabled = true;

        try {
            await keycloak.logout({
                redirectUri: window.location.origin + '/login',
            });
        } catch (error) {
            setStatus('Logout gagal. Silakan coba kembali.', 'error');
            logoutButton.disabled = false;
            console.error(error);
        }
    });

    startLogin();
}