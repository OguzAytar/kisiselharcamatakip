/**
 * Raporlar Sayfası
 */

let incomeChartInstance = null;
let expenseChartInstance = null;
let trendChartInstance = null;

document.addEventListener('DOMContentLoaded', function() {
    // Yıl seçeneklerini doldur
    const yearSelect = document.getElementById('year');
    const currentYear = new Date().getFullYear();
    
    for (let i = currentYear; i >= currentYear - 5; i--) {
        const option = document.createElement('option');
        option.value = i;
        option.textContent = i;
        if (i === currentYear) option.selected = true;
        yearSelect.appendChild(option);
    }
    
    // Ay seçeneğini ayarla
    document.getElementById('month').value = new Date().getMonth() + 1;
    
    // İlk yükleme
    loadReports();
});

async function loadReports() {
    const year = document.getElementById('year').value;
    const month = document.getElementById('month').value;
    
    try {
        const data = await API.get('/reports/monthly.php', { year, month });
        
        if (data.success) {
            displayReports(data.data);
        }
    } catch (error) {
        showAlert('Rapor verileri yüklenirken hata oluştu', 'danger');
    }
}

function displayReports(data) {
    // Aylık özet
    document.getElementById('monthlyIncome').textContent = formatCurrency(data.monthly_stats.toplam_gelir);
    document.getElementById('monthlyExpense').textContent = formatCurrency(data.monthly_stats.toplam_gider);
    document.getElementById('monthlyNet').textContent = formatCurrency(
        data.monthly_stats.toplam_gelir - data.monthly_stats.toplam_gider
    );
    
    // Gelir grafiği
    createPieChart('incomeChart', data.income_by_category, incomeChartInstance);
    
    // Gider grafiği
    createPieChart('expenseChart', data.expense_by_category, expenseChartInstance);
    
    // Trend grafiği
    createTrendChart(data.monthly_trend);
}

function createPieChart(canvasId, data, existingChart) {
    // Eski grafiği temizle
    if (existingChart) {
        existingChart.destroy();
    }
    
    if (data.length === 0) {
        const ctx = document.getElementById(canvasId);
        ctx.getContext('2d').clearRect(0, 0, ctx.width, ctx.height);
        return;
    }
    
    const ctx = document.getElementById(canvasId);
    const chart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: data.map(d => d.kategori_adi),
            datasets: [{
                data: data.map(d => d.toplam),
                backgroundColor: data.map(d => d.renk),
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'bottom'
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.label + ': ' + formatCurrency(context.parsed);
                        }
                    }
                }
            }
        }
    });
    
    if (canvasId === 'incomeChart') {
        incomeChartInstance = chart;
    } else if (canvasId === 'expenseChart') {
        expenseChartInstance = chart;
    }
}

function createTrendChart(data) {
    // Eski grafiği temizle
    if (trendChartInstance) {
        trendChartInstance.destroy();
    }
    
    if (data.length === 0) {
        return;
    }
    
    const ctx = document.getElementById('trendChart');
    trendChartInstance = new Chart(ctx, {
        type: 'line',
        data: {
            labels: data.map(d => d.ay),
            datasets: [
                {
                    label: 'Gelir',
                    data: data.map(d => d.gelir),
                    borderColor: '#28a745',
                    backgroundColor: 'rgba(40, 167, 69, 0.1)',
                    tension: 0.4,
                    fill: true
                },
                {
                    label: 'Gider',
                    data: data.map(d => d.gider),
                    borderColor: '#dc3545',
                    backgroundColor: 'rgba(220, 53, 69, 0.1)',
                    tension: 0.4,
                    fill: true
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'top'
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': ' + formatCurrency(context.parsed.y);
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return formatCurrency(value);
                        }
                    }
                }
            }
        }
    });
}
