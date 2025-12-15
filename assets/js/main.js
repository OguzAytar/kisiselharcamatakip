/**
 * Ana JavaScript dosyası - Genel ayarlar ve event listener'lar
 */

// Sayfa yüklendiğinde
document.addEventListener('DOMContentLoaded', function() {
    // Bootstrap tooltip'leri aktif et
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Bootstrap popover'ları aktif et
    const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });
});

// Global error handler
window.addEventListener('error', function(e) {
    console.error('Global error:', e.error);
});

// Unhandled promise rejection handler
window.addEventListener('unhandledrejection', function(e) {
    console.error('Unhandled rejection:', e.reason);
});

// Sayfa kapatılmadan önce onay isteme (form doluysa)
window.addEventListener('beforeunload', function(e) {
    const forms = document.querySelectorAll('form');
    let hasUnsavedData = false;
    
    forms.forEach(form => {
        if (form.classList.contains('dirty')) {
            hasUnsavedData = true;
        }
    });
    
    if (hasUnsavedData) {
        e.preventDefault();
        e.returnValue = '';
    }
});

// Form değişikliklerini izle
document.addEventListener('input', function(e) {
    if (e.target.form) {
        e.target.form.classList.add('dirty');
    }
});

// Form submit edildiğinde dirty class'ını kaldır
document.addEventListener('submit', function(e) {
    if (e.target.tagName === 'FORM') {
        e.target.classList.remove('dirty');
    }
});
