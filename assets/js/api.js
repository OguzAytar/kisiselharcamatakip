/**
 * API İstemcisi - Tüm API çağrılarını yöneten sınıf
 */
class APIClient {
    constructor(baseURL = '../api') {
        this.baseURL = baseURL;
    }

    /**
     * Token'ı localStorage'dan al
     */
    getToken() {
        return localStorage.getItem('authToken');
    }

    /**
     * Token'ı kaydet
     */
    saveToken(token) {
        localStorage.setItem('authToken', token);
    }

    /**
     * Token'ı sil
     */
    removeToken() {
        localStorage.removeItem('authToken');
        localStorage.removeItem('user');
    }

    /**
     * HTTP isteği gönder
     */
    async request(endpoint, options = {}) {
        const url = `${this.baseURL}${endpoint}`;
        const token = this.getToken();

        const config = {
            method: options.method || 'GET',
            headers: {
                'Content-Type': 'application/json',
                ...(token && { 'Authorization': `Bearer ${token}` }),
                ...options.headers
            }
        };

        if (options.body) {
            config.body = JSON.stringify(options.body);
        }

        try {
            const response = await fetch(url, config);
            const data = await response.json();

            // 401 durumunda oturumu sonlandır
            if (response.status === 401) {
                this.removeToken();
                window.location.href = 'login.html';
                throw new Error('Oturum süresi doldu');
            }

            return data;
        } catch (error) {
            console.error('API Hatası:', error);
            throw error;
        }
    }

    /**
     * GET isteği
     */
    async get(endpoint, params = {}) {
        const queryString = new URLSearchParams(params).toString();
        const url = queryString ? `${endpoint}?${queryString}` : endpoint;
        return this.request(url, { method: 'GET' });
    }

    /**
     * POST isteği
     */
    async post(endpoint, body) {
        return this.request(endpoint, { method: 'POST', body });
    }

    /**
     * DELETE isteği
     */
    async delete(endpoint, params = {}) {
        const queryString = new URLSearchParams(params).toString();
        const url = queryString ? `${endpoint}?${queryString}` : endpoint;
        return this.request(url, { method: 'DELETE' });
    }
}

// Global API instance
const API = new APIClient();
