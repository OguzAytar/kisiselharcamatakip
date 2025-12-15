/**
 * Yardımcı Fonksiyonlar ve Componentler
 */

/**
 * Alert göster
 */
function showAlert(message, type = 'info') {
    const container = document.getElementById('alert-container');
    if (!container) return;
    
    const alert = document.createElement('div');
    alert.className = `alert alert-${type} alert-dismissible fade show`;
    alert.role = 'alert';
    alert.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    container.innerHTML = '';
    container.appendChild(alert);
    
    // 5 saniye sonra otomatik kapat
    setTimeout(() => {
        alert.classList.remove('show');
        setTimeout(() => alert.remove(), 150);
    }, 5000);
}

/**
 * Para formatı
 */
function formatCurrency(amount) {
    return new Intl.NumberFormat('tr-TR', {
        style: 'currency',
        currency: 'TRY'
    }).format(amount);
}

/**
 * Tarih formatı
 */
function formatDate(dateString) {
    const date = new Date(dateString);
    return new Intl.DateTimeFormat('tr-TR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    }).format(date);
}

/**
 * Kısa tarih formatı
 */
function formatDateShort(dateString) {
    const date = new Date(dateString);
    return new Intl.DateTimeFormat('tr-TR').format(date);
}

/**
 * Bugünün tarihi (YYYY-MM-DD)
 */
function getTodayDate() {
    const today = new Date();
    return today.toISOString().split('T')[0];
}

/**
 * Form verilerini temizle
 */
function clearForm(formId) {
    const form = document.getElementById(formId);
    if (form) {
        form.reset();
    }
}

/**
 * Loading spinner göster/gizle
 */
function toggleLoading(show, containerId = 'loading-container') {
    const container = document.getElementById(containerId);
    if (!container) return;
    
    if (show) {
        container.innerHTML = `
            <div class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Yükleniyor...</span>
                </div>
            </div>
        `;
    } else {
        container.innerHTML = '';
    }
}

/**
 * Modal göster
 */
function showModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        const bsModal = new bootstrap.Modal(modal);
        bsModal.show();
    }
}

/**
 * Modal gizle
 */
function hideModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        const bsModal = bootstrap.Modal.getInstance(modal);
        if (bsModal) {
            bsModal.hide();
        }
    }
}

/**
 * Onay dialog'u
 */
function confirmAction(message) {
    return confirm(message);
}

/**
 * Boş veri mesajı
 */
function showEmptyMessage(container, message = 'Henüz veri yok') {
    const element = typeof container === 'string' ? document.getElementById(container) : container;
    if (element) {
        element.innerHTML = `<p class="text-center text-muted py-4">${message}</p>`;
    }
}

/**
 * Hata mesajı
 */
function showErrorMessage(container, message = 'Bir hata oluştu') {
    const element = typeof container === 'string' ? document.getElementById(container) : container;
    if (element) {
        element.innerHTML = `
            <div class="alert alert-danger" role="alert">
                <i class="bi bi-exclamation-triangle"></i> ${message}
            </div>
        `;
    }
}

/**
 * Form validasyonu
 */
function validateForm(formId) {
    const form = document.getElementById(formId);
    if (!form) return false;
    
    if (!form.checkValidity()) {
        form.classList.add('was-validated');
        return false;
    }
    
    return true;
}

/**
 * Debounce fonksiyonu
 */
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}
