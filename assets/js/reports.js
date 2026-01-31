// ====================================
// صفحة التقارير - مزرعة الأمل
// ====================================

let consumptionChart = null;

document.addEventListener('DOMContentLoaded', function() {
    // التحقق من المصادقة
    checkAuthenticationStatus();
    
    // تحميل التقارير
    generateReports();
    
    // زر تسجيل الخروج
    const logoutBtn = document.getElementById('logoutBtn');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', handleLogout);
    }
});

// ==== دالة إنشاء التقارير ====
function generateReports() {
    const records = loadFertilizerRecords();
    
    // حساب البيانات للشهر الحالي والسابق
    const currentDate = new Date();
    const currentYear = currentDate.getFullYear();
    const currentMonth = currentDate.getMonth();
    
    const currentMonthData = getMonthData(records, currentYear, currentMonth);
    const previousMonthData = getMonthData(records, currentYear, currentMonth - 1);
    
    // تحديث ملخص الاستهلاك
    updateSummaryCards(currentMonthData, previousMonthData, currentMonth, currentYear);
    
    // تحديث الجداول
    updateFertilizerTypesTable(records, currentYear, currentMonth);
    updatePlotsTable(records, currentYear, currentMonth);
    updateLast12MonthsTable(records, currentYear);
    
    // رسم المخطط البياني
    generateConsumptionChart(records, currentYear, currentMonth);
}

// ==== دالة الحصول على بيانات الشهر ====
function getMonthData(records, year, month) {
    const data = {
        totalQuantity: 0,
        byType: {},
        byPlot: {},
        count: 0
    };
    
    const monthRecords = records.filter(record => {
        const recordDate = new Date(record.date);
        const recordYear = recordDate.getFullYear();
        const recordMonth = recordDate.getMonth();
        
        // التأكد من أنها بيانات الشهر وأقل من أو تساوي اليوم الحالي (للشهر الحالي فقط)
        if (recordYear === year && recordMonth === month) {
            if (month === new Date().getMonth() && year === new Date().getFullYear()) {
                const today = new Date();
                today.setHours(0, 0, 0, 0);
                return recordDate <= today;
            }
            return true;
        }
        return false;
    });
    
    monthRecords.forEach(record => {
        const qty = parseFloat(record.quantity || 0);
        
        data.totalQuantity += qty;
        data.count++;
        
        // حسب نوع السماد
        if (!data.byType[record.type]) {
            data.byType[record.type] = 0;
        }
        data.byType[record.type] += qty;
        
        // حسب المنطقة
        if (!data.byPlot[record.plot]) {
            data.byPlot[record.plot] = 0;
        }
        data.byPlot[record.plot] += qty;
    });
    
    return data;
}

// ==== دالة تحديث بطاقات الملخص ====
function updateSummaryCards(currentMonth, previousMonth, currentMonthNum, currentYear) {
    const monthNames = [
        'يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو',
        'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'
    ];
    
    // الشهر الحالي
    document.getElementById('currentMonthTotal').textContent = `${currentMonth.totalQuantity.toFixed(1)} كغ`;
    document.getElementById('currentMonthLabel').textContent = `${monthNames[currentMonthNum]} ${currentYear}`;
    
    // الشهر السابق
    document.getElementById('previousMonthTotal').textContent = `${previousMonth.totalQuantity.toFixed(1)} كغ`;
    const prevMonth = currentMonthNum === 0 ? 11 : currentMonthNum - 1;
    const prevYear = currentMonthNum === 0 ? currentYear - 1 : currentYear;
    document.getElementById('previousMonthLabel').textContent = `${monthNames[prevMonth]} ${prevYear}`;
    
    // المقارنة
    const comparisonValue = document.getElementById('comparisonValue');
    const comparisonText = document.getElementById('comparisonText');
    
    if (previousMonth.totalQuantity === 0) {
        comparisonValue.textContent = '--';
        comparisonText.textContent = 'لا يوجد بيانات الشهر السابق';
    } else {
        const difference = currentMonth.totalQuantity - previousMonth.totalQuantity;
        const percentage = ((difference / previousMonth.totalQuantity) * 100).toFixed(1);
        
        if (difference > 0) {
            comparisonValue.textContent = `↑ ${percentage}%`;
            comparisonValue.style.color = '#FF9800';
        } else if (difference < 0) {
            comparisonValue.textContent = `↓ ${Math.abs(percentage)}%`;
            comparisonValue.style.color = '#4CAF50';
        } else {
            comparisonValue.textContent = '=';
            comparisonValue.style.color = '#666';
        }
        
        comparisonText.textContent = `الفرق: ${Math.abs(difference).toFixed(1)} كغ`;
    }
}

// ==== دالة تحديث جدول نوع السماد ====
function updateFertilizerTypesTable(records, currentYear, currentMonth) {
    const tableBody = document.getElementById('fertilizerTypesTable');
    tableBody.innerHTML = '';
    
    const currentMonthData = getMonthData(records, currentYear, currentMonth);
    const previousMonthData = getMonthData(records, currentYear, currentMonth - 1);
    
    // جميع أنواع الأسمدة
    const allTypes = new Set();
    records.forEach(r => allTypes.add(r.type));
    
    allTypes.forEach(type => {
        const currentQty = currentMonthData.byType[type] || 0;
        const previousQty = previousMonthData.byType[type] || 0;
        const totalQty = currentQty + previousQty;
        
        const row = document.createElement('tr');
        
        let comparisonHtml = '--';
        if (previousQty > 0) {
            const diff = ((currentQty - previousQty) / previousQty * 100).toFixed(1);
            const icon = currentQty > previousQty ? '↑' : currentQty < previousQty ? '↓' : '=';
            comparisonHtml = `<span style="color: ${currentQty > previousQty ? '#FF9800' : '#4CAF50'}">${icon} ${Math.abs(diff)}%</span>`;
        }
        
        row.innerHTML = `
            <td><strong>${type}</strong></td>
            <td>${currentQty.toFixed(1)}</td>
            <td>${previousQty.toFixed(1)}</td>
            <td>${comparisonHtml}</td>
            <td><strong>${totalQty.toFixed(1)}</strong></td>
        `;
        
        tableBody.appendChild(row);
    });
}

// ==== دالة تحديث جدول المنطقة ====
function updatePlotsTable(records, currentYear, currentMonth) {
    const tableBody = document.getElementById('plotsTable');
    tableBody.innerHTML = '';
    
    const currentMonthData = getMonthData(records, currentYear, currentMonth);
    const previousMonthData = getMonthData(records, currentYear, currentMonth - 1);
    
    // جميع المناطق
    const allPlots = new Set();
    records.forEach(r => allPlots.add(r.plot));
    
    allPlots.forEach(plot => {
        const currentQty = currentMonthData.byPlot[plot] || 0;
        const previousQty = previousMonthData.byPlot[plot] || 0;
        const totalQty = currentQty + previousQty;
        
        const row = document.createElement('tr');
        
        let comparisonHtml = '--';
        if (previousQty > 0) {
            const diff = ((currentQty - previousQty) / previousQty * 100).toFixed(1);
            const icon = currentQty > previousQty ? '↑' : currentQty < previousQty ? '↓' : '=';
            comparisonHtml = `<span style="color: ${currentQty > previousQty ? '#FF9800' : '#4CAF50'}">${icon} ${Math.abs(diff)}%</span>`;
        }
        
        row.innerHTML = `
            <td><strong>${plot}</strong></td>
            <td>${currentQty.toFixed(1)}</td>
            <td>${previousQty.toFixed(1)}</td>
            <td>${comparisonHtml}</td>
            <td><strong>${totalQty.toFixed(1)}</strong></td>
        `;
        
        tableBody.appendChild(row);
    });
}

// ==== دالة تحديث جدول آخر 12 شهر ====
function updateLast12MonthsTable(records, currentYear) {
    const tableBody = document.getElementById('last12MonthsTable');
    tableBody.innerHTML = '';
    
    const monthNames = [
        'يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو',
        'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'
    ];
    
    for (let i = 11; i >= 0; i--) {
        const month = (new Date().getMonth() - i + 12) % 12;
        const year = currentYear - (new Date().getMonth() - i < 0 ? 1 : 0);
        
        const monthData = getMonthData(records, year, month);
        
        if (monthData.count === 0) continue;
        
        const row = document.createElement('tr');
        const avgQty = monthData.count > 0 ? (monthData.totalQuantity / monthData.count).toFixed(1) : 0;
        
        row.innerHTML = `
            <td><strong>${monthNames[month]} ${year}</strong></td>
            <td>${monthData.totalQuantity.toFixed(1)}</td>
            <td>${monthData.count}</td>
            <td>${avgQty}</td>
        `;
        
        tableBody.appendChild(row);
    }
}

// ==== دالة رسم المخطط البياني ====
function generateConsumptionChart(records, currentYear, currentMonth) {
    const monthNames = [
        'يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو',
        'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'
    ];
    
    const labels = [];
    const currentData = [];
    const previousData = [];
    
    for (let i = 5; i >= 0; i--) {
        const month = (currentMonth - i + 12) % 12;
        const year = currentYear - (currentMonth - i < 0 ? 1 : 0);
        
        labels.push(monthNames[month]);
        
        const monthData = getMonthData(records, year, month);
        currentData.push(monthData.totalQuantity);
        
        const prevData = getMonthData(records, year, month - 1);
        previousData.push(prevData.totalQuantity);
    }
    
    const ctx = document.getElementById('consumptionChart').getContext('2d');
    
    if (consumptionChart) {
        consumptionChart.destroy();
    }
    
    consumptionChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'الشهر الحالي والسابق',
                    data: currentData,
                    borderColor: '#4CAF50',
                    backgroundColor: 'rgba(76, 175, 80, 0.1)',
                    tension: 0.4,
                    fill: true,
                    pointRadius: 5,
                    pointBackgroundColor: '#4CAF50',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: true,
                    labels: {
                        font: { family: "'Cairo', sans-serif", size: 14 },
                        color: '#2C3E50'
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        font: { family: "'Cairo', sans-serif" }
                    },
                    title: {
                        display: true,
                        text: 'الكمية (كغ)',
                        font: { family: "'Cairo', sans-serif" }
                    }
                },
                x: {
                    ticks: {
                        font: { family: "'Cairo', sans-serif" }
                    }
                }
            }
        }
    });
}
