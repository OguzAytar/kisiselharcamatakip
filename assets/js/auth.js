/**
 * Kimlik Doğrulama İşlemleri
 */

// Sayfa yüklendiğinde kullanıcı kontrolü
document.addEventListener('DOMContentLoaded', function() {
    const publicPages = ['login.html', 'register.html', 'index.html'];
    const currentPage = window.location.pathname.split('/').pop();
    
    // Public sayfalar için kontrol yapma
    if (publicPages.includes(currentPage)) {
        // Login ve register formları
        setupAuthForms();
    } else {
        // Korumalı sayfalar için token kontrolü
        checkAuth();
    }
});

/**
 * Kimlik doğrulama kontrolü
 */
async function checkAuth() {
    const token = localStorage.getItem('authToken');
    
    if (!token) {
        window.location.href = 'login.html';
        return;
    }
    
    try {
        const response = await API.get('/auth/me.php');
        
        if (response.success) {
            // Kullanıcı bilgilerini kaydet
            localStorage.setItem('user', JSON.stringify(response.data.user));
            
            // Navbar'da kullanıcı adını göster
            const userName = document.getElementById('userName');
            if (userName) {
                const user = response.data.user;
                userName.textContent = `${user.ad} ${user.soyad}`;
            }
            
            // Logout butonunu ayarla
            const logoutBtn = document.getElementById('logoutBtn');
            if (logoutBtn) {
                logoutBtn.addEventListener('click', handleLogout);
            }
        } else {
            // Token geçersiz
            API.removeToken();
            window.location.href = 'login.html';
        }
    } catch (error) {
        console.error('Auth check error:', error);
        API.removeToken();
        window.location.href = 'login.html';
    }
}

/**
 * Form event listener'larını ayarla
 */
function setupAuthForms() {
    // Login form
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', handleLogin);
    }
    
    // Register form
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', handleRegister);
    }
}

/**
 * Login işlemi
 */
async function handleLogin(e) {
    e.preventDefault();
    
    const btn = document.getElementById('loginBtn');
    const btnText = btn.querySelector('.btn-text');
    const spinner = btn.querySelector('.spinner-border');
    
    // Loading state
    btn.disabled = true;
    btnText.classList.add('d-none');
    spinner.classList.remove('d-none');
    
    const formData = new FormData(e.target);
    const data = Object.fromEntries(formData);
    
    try {
        const response = await API.post('/auth/login.php', data);
        
        if (response.success) {
            // Token ve kullanıcı bilgilerini kaydet
            API.saveToken(response.data.token);
            localStorage.setItem('user', JSON.stringify(response.data.user));
            
            showAlert('Giriş başarılı! Yönlendiriliyorsunuz...', 'success');
            
            setTimeout(() => {
                window.location.href = 'dashboard.html';
            }, 1000);
        } else {
            showAlert(response.message, 'danger');
        }
    } catch (error) {
        showAlert('Bir hata oluştu. Lütfen tekrar deneyin.', 'danger');
    } finally {
        btn.disabled = false;
        btnText.classList.remove('d-none');
        spinner.classList.add('d-none');
    }
}

/**
 * Register işlemi
 */
async function handleRegister(e) {
    e.preventDefault();
    
    const btn = document.getElementById('registerBtn');
    const btnText = btn.querySelector('.btn-text');
    const spinner = btn.querySelector('.spinner-border');
    
    // Loading state
    btn.disabled = true;
    btnText.classList.add('d-none');
    spinner.classList.remove('d-none');
    
    const formData = new FormData(e.target);
    const data = Object.fromEntries(formData);
    
    try {
        const response = await API.post('/auth/register.php', data);
        
        if (response.success) {
            // Token ve kullanıcı bilgilerini kaydet
            API.saveToken(response.data.token);
            localStorage.setItem('user', JSON.stringify(response.data.user));
            
            showAlert('Kayıt başarılı! Yönlendiriliyorsunuz...', 'success');
            
            setTimeout(() => {
                window.location.href = 'dashboard.html';
            }, 1000);
        } else {
            showAlert(response.message, 'danger');
        }
    } catch (error) {
        showAlert('Bir hata oluştu. Lütfen tekrar deneyin.', 'danger');
    } finally {
        btn.disabled = false;
        btnText.classList.remove('d-none');
        spinner.classList.add('d-none');
    }
}

/**
 * Logout işlemi
 */
async function handleLogout(e) {
    e.preventDefault();
    
    try {
        await API.post('/auth/logout.php');
    } catch (error) {
        console.error('Logout error:', error);
    } finally {
        API.removeToken();
        window.location.href = 'login.html';
    }
}
