import keycloak, { initKeycloak } from './keycloak';

const loginPage = document.getElementById('affiliate-login');

if (loginPage) {

    const loginButton = document.getElementById('login-button');
    const logoutButton = document.getElementById('logout-button');

    const loginStatus = document.getElementById('login-status');
    const userInfo = document.getElementById('user-info');

    const usernameElement = document.getElementById('username');
    const roleElement = document.getElementById('user-role');

    async function startLogin() {

        try {

            const authenticated = await initKeycloak();

            if (authenticated) {

                const username =
                    keycloak.tokenParsed?.preferred_username ?? 'Pengguna';

                const roles =
                    keycloak.tokenParsed?.realm_access?.roles ?? [];

                let role = 'Tidak memiliki role aplikasi';

                if (roles.includes('admin')) {
                    role = 'Admin Bintang Agency';
                } else if (roles.includes('creator')) {
                    role = 'Affiliate Creator';
                }

                usernameElement.textContent = `Username: ${username}`;
                roleElement.textContent = `Role: ${role}`;

                userInfo.hidden = false;
                loginButton.hidden = true;

                loginStatus.textContent =
                    'Login berhasil. Identitas pengguna telah diverifikasi Keycloak.';

            } else {

                loginButton.hidden = false;
                userInfo.hidden = true;

                loginStatus.textContent =
                    'Silakan login menggunakan akun Bintang Agency.';

            }

        } catch (error) {

            loginStatus.textContent =
                'Gagal menghubungkan ke Keycloak. Periksa koneksi layanan.';

            console.error('Keycloak error:', error);

        }
    }

    loginButton.addEventListener('click', async () => {

        loginButton.disabled = true;

        try {

            await keycloak.login({
                redirectUri: window.location.origin + '/login'
            });

        } catch (error) {

            loginStatus.textContent = 'Login gagal. Silakan coba kembali.';
            loginButton.disabled = false;

            console.error(error);

        }

    });

    logoutButton.addEventListener('click', async () => {

        await keycloak.logout({
            redirectUri: window.location.origin + '/login'
        });

    });

    startLogin();
}