import keycloak, { initKeycloak } from './keycloak';

const loginPage = document.getElementById('affiliate-login');

if (loginPage) {

    const loginButton = document.getElementById('login-button');
    const loginStatus = document.getElementById('login-status');

    async function startLogin() {
        try {
            const authenticated = await initKeycloak();

            if (authenticated) {

                loginStatus.textContent =
                    'Login berhasil. Mengarahkan ke dashboard...';

                window.location.replace('/dashboard');
                return;
            }

            loginButton.hidden = false;

            loginStatus.textContent =
                'Silakan login menggunakan akun Bintang Agency.';

        } catch (error) {

            loginButton.hidden = false;

            loginStatus.textContent =
                'Gagal menghubungkan ke sistem autentikasi.';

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

            loginStatus.textContent =
                'Login gagal. Silakan coba kembali.';

            loginButton.disabled = false;

            console.error(error);
        }
    });

    startLogin();
}
