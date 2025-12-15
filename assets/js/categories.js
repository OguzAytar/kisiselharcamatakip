/**
 * Kategoriler Sayfası
 */

document.addEventListener('DOMContentLoaded', async function() {
    await loadCategories();
    
    document.getElementById('addCategoryForm').addEventListener('submit', handleAddCategory);
});

async function loadCategories() {
    try {
        const data = await API.get('/categories/list.php');
        
        if (data.success) {
            const categories = data.data.categories;
            displayCategories(categories);
        }
    } catch (error) {
        showAlert('Kategoriler yüklenirken hata oluştu', 'danger');
    }
}

function displayCategories(categories) {
    const income = categories.filter(c => c.tur === 'gelir');
    const expense = categories.filter(c => c.tur === 'gider');
    
    displayCategoryGroup(income, 'incomeCategories');
    displayCategoryGroup(expense, 'expenseCategories');
}

function displayCategoryGroup(categories, containerId) {
    const container = document.getElementById(containerId);
    
    if (categories.length === 0) {
        container.innerHTML = '<p class="text-muted text-center">Henüz kategori yok</p>';
        return;
    }
    
    let html = '<div class="list-group">';
    
    categories.forEach(cat => {
        html += `
            <div class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <span class="badge" style="background-color: ${cat.renk}; width: 20px; height: 20px; display: inline-block; border-radius: 3px;"></span>
                    <strong class="ms-2">${cat.kategori_adi}</strong>
                </div>
                <button class="btn btn-sm btn-danger" onclick="deleteCategory(${cat.id})">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        `;
    });
    
    html += '</div>';
    container.innerHTML = html;
}

async function handleAddCategory(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const data = Object.fromEntries(formData);
    
    try {
        const response = await API.post('/categories/create.php', data);
        
        if (response.success) {
            showAlert('Kategori başarıyla eklendi!', 'success');
            hideModal('addCategoryModal');
            clearForm('addCategoryForm');
            await loadCategories();
        } else {
            showAlert(response.message, 'danger');
        }
    } catch (error) {
        showAlert('Kategori eklenirken hata oluştu', 'danger');
    }
}

async function deleteCategory(id) {
    if (!confirmAction('Bu kategoriyi silmek istediğinize emin misiniz?')) {
        return;
    }
    
    try {
        const response = await API.delete('/categories/delete.php', { id });
        
        if (response.success) {
            showAlert('Kategori silindi', 'success');
            await loadCategories();
        } else {
            showAlert(response.message, 'danger');
        }
    } catch (error) {
        showAlert('Kategori silinirken hata oluştu', 'danger');
    }
}
