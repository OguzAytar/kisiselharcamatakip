/**
 * İşlemler Sayfası
 */

let allCategories = [];
let allTransactions = [];

document.addEventListener('DOMContentLoaded', async function() {
    // Kategorileri yükle
    await loadCategories();
    
    // İşlemleri yükle
    await loadTransactions();
    
    // Bugünün tarihini ayarla
    document.getElementById('tarih').valueAsDate = new Date();
    
    // Event listeners
    document.getElementById('tur').addEventListener('change', onTurChange);
    document.getElementById('addTransactionForm').addEventListener('submit', handleAddTransaction);
    
    // Filtre event listeners
    document.getElementById('filterTur').addEventListener('change', applyFilters);
    document.getElementById('filterKategori').addEventListener('change', applyFilters);
    document.getElementById('filterBaslangic').addEventListener('change', applyFilters);
    document.getElementById('filterBitis').addEventListener('change', applyFilters);
});

async function loadCategories() {
    try {
        const data = await API.get('/categories/list.php');
        if (data.success) {
            allCategories = data.data.categories;
            updateFilterCategories();
        }
    } catch (error) {
        console.error('Kategoriler yüklenemedi:', error);
    }
}

async function loadTransactions() {
    try {
        const data = await API.get('/transactions/list.php');
        if (data.success) {
            allTransactions = data.data.transactions;
            displayTransactions(allTransactions);
        }
    } catch (error) {
        showAlert('İşlemler yüklenirken hata oluştu', 'danger');
    }
}

function displayTransactions(transactions) {
    const container = document.getElementById('transactionsList');
    
    if (transactions.length === 0) {
        container.innerHTML = '<p class="text-muted text-center">Henüz işlem yok</p>';
        return;
    }
    
    let html = '<div class="table-responsive"><table class="table table-hover">';
    html += '<thead><tr><th>Tarih</th><th>Kategori</th><th>Açıklama</th><th>Tutar</th><th>İşlem</th></tr></thead><tbody>';
    
    transactions.forEach(t => {
        const color = t.tur === 'gelir' ? 'success' : 'danger';
        const icon = t.tur === 'gelir' ? 'arrow-up-circle' : 'arrow-down-circle';
        
        html += `
            <tr>
                <td>${formatDateShort(t.tarih)}</td>
                <td>
                    <span class="badge" style="background-color: ${t.renk}">
                        ${t.kategori_adi}
                    </span>
                </td>
                <td>${t.aciklama || '-'}</td>
                <td>
                    <strong class="text-${color}">
                        <i class="bi bi-${icon}"></i>
                        ${formatCurrency(t.tutar)}
                    </strong>
                </td>
                <td>
                    <button class="btn btn-sm btn-danger" onclick="deleteTransaction(${t.id})">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    });
    
    html += '</tbody></table></div>';
    container.innerHTML = html;
}

function updateFilterCategories() {
    const select = document.getElementById('filterKategori');
    select.innerHTML = '<option value="">Tümü</option>';
    
    allCategories.forEach(cat => {
        select.innerHTML += `<option value="${cat.id}">${cat.kategori_adi}</option>`;
    });
}

function onTurChange(e) {
    const tur = e.target.value;
    const kategoriSelect = document.getElementById('kategori_id');
    
    kategoriSelect.innerHTML = '<option value="">Seçin...</option>';
    
    if (!tur) return;
    
    const filteredCategories = allCategories.filter(c => c.tur === tur);
    filteredCategories.forEach(cat => {
        kategoriSelect.innerHTML += `<option value="${cat.id}">${cat.kategori_adi}</option>`;
    });
}

async function handleAddTransaction(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const data = Object.fromEntries(formData);
    
    try {
        const response = await API.post('/transactions/create.php', data);
        
        if (response.success) {
            showAlert('İşlem başarıyla eklendi!', 'success');
            hideModal('addTransactionModal');
            clearForm('addTransactionForm');
            await loadTransactions();
        } else {
            showAlert(response.message, 'danger');
        }
    } catch (error) {
        showAlert('İşlem eklenirken hata oluştu', 'danger');
    }
}

async function deleteTransaction(id) {
    if (!confirmAction('Bu işlemi silmek istediğinize emin misiniz?')) {
        return;
    }
    
    try {
        const response = await API.delete('/transactions/delete.php', { id });
        
        if (response.success) {
            showAlert('İşlem silindi', 'success');
            await loadTransactions();
        } else {
            showAlert(response.message, 'danger');
        }
    } catch (error) {
        showAlert('İşlem silinirken hata oluştu', 'danger');
    }
}

function applyFilters() {
    const tur = document.getElementById('filterTur').value;
    const kategoriId = document.getElementById('filterKategori').value;
    const baslangic = document.getElementById('filterBaslangic').value;
    const bitis = document.getElementById('filterBitis').value;
    
    let filtered = [...allTransactions];
    
    if (tur) {
        filtered = filtered.filter(t => t.tur === tur);
    }
    
    if (kategoriId) {
        filtered = filtered.filter(t => t.kategori_id == kategoriId);
    }
    
    if (baslangic) {
        filtered = filtered.filter(t => t.tarih >= baslangic);
    }
    
    if (bitis) {
        filtered = filtered.filter(t => t.tarih <= bitis);
    }
    
    displayTransactions(filtered);
}
