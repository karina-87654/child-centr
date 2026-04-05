// ========================================
// SIDEBAR TOGGLE (mobile)
// ========================================
function toggleSidebar() {
    document.getElementById('adminSidebar').classList.toggle('open');
}

// Закрытие по клику вне сайдбара
document.addEventListener('click', (e) => {
    const sidebar = document.getElementById('adminSidebar');
    const burger = document.getElementById('adminBurger');
    if (sidebar && burger && window.innerWidth <= 768) {
        if (!sidebar.contains(e.target) && !burger.contains(e.target)) {
            sidebar.classList.remove('open');
        }
    }
});

// ========================================
// МОДАЛКИ
// ========================================
function openAdminModal(id) {
    const modal = document.getElementById(id);
    if (modal) {
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
}

function closeAdminModal(id) {
    const modal = document.getElementById(id);
    if (modal) {
        modal.classList.remove('active');
        document.body.style.overflow = '';
    }
}

// Закрытие по overlay
document.addEventListener('click', (e) => {
    if (e.target.classList.contains('admin-modal-overlay')) {
        e.target.classList.remove('active');
        document.body.style.overflow = '';
    }
});

// Escape
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        document.querySelectorAll('.admin-modal-overlay.active').forEach(m => {
            m.classList.remove('active');
        });
        document.body.style.overflow = '';
    }
});

// ========================================
// ФИЛЬТРАЦИЯ ТАБЛИЦ
// ========================================
function filterTable(btn, status) {
    // Активная кнопка
    btn.closest('.toolbar-filters').querySelectorAll('.toolbar-filter').forEach(b => {
        b.classList.remove('active');
    });
    btn.classList.add('active');

    // Фильтрация строк
    const table = document.getElementById('ordersTable');
    if (!table) return;

    table.querySelectorAll('tbody tr').forEach(row => {
        if (status === 'all' || row.dataset.status === status) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

function filterMessages(btn, status) {
    filterTable(btn, status);
}

// ========================================
// ПОИСК
// ========================================
function searchTable() {
    const query = document.getElementById('searchInput').value.toLowerCase();
    const table = document.getElementById('ordersTable');
    if (!table) return;

    table.querySelectorAll('tbody tr').forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(query) ? '' : 'none';
    });
}

// ========================================
// СМЕНА СТАТУСА
// ========================================
function changeStatus(btn, newStatus) {
    const row = btn.closest('tr');
    const statusCell = row.querySelector('.status-badge');

    const statusMap = {
        'new':       { class: 'status-new',       text: '● Новая' },
        'confirmed': { class: 'status-confirmed', text: '● Подтверждена' },
        'completed': { class: 'status-completed', text: '● Завершена' },
        'cancelled': { class: 'status-cancelled', text: '● Отменена' }
    };

    if (statusMap[newStatus]) {
        row.dataset.status = newStatus;
        statusCell.className = 'status-badge ' + statusMap[newStatus].class;
        statusCell.textContent = statusMap[newStatus].text;

        // Анимация
        row.style.background = 'rgba(255, 215, 0, 0.08)';
        setTimeout(() => { row.style.background = ''; }, 1000);
    }
}

// ========================================
// УДАЛЕНИЕ СТРОКИ
// ========================================
function deleteRow(btn) {
    if (!confirm('Вы уверены, что хотите удалить?')) return;

    const row = btn.closest('tr');
    row.style.opacity = '0';
    row.style.transform = 'translateX(20px)';
    row.style.transition = 'all 0.3s ease';

    setTimeout(() => {
        row.remove();
    }, 300);
}

// ========================================
// ПРОСМОТР ЗАКАЗА
// ========================================
function openOrderDetail(index) {
    openAdminModal('orderDetailModal');
}

// ========================================
// ОТПРАВКА ФОРМЫ (заглушка)
// ========================================
function submitAdminForm(e, modalId) {
    e.preventDefault();

    const btn = e.target.querySelector('button[type="submit"]');
    const originalText = btn.innerHTML;

    btn.innerHTML = '✅ Сохранено!';
    btn.style.background = 'linear-gradient(135deg, #00E676, #00C853)';

    setTimeout(() => {
        btn.innerHTML = originalText;
        btn.style.background = '';
        closeAdminModal(modalId);
    }, 1500);
}