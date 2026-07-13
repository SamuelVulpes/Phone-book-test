// Загрузка контактов
async function loadContacts() {
    try {
        const response = await fetch('http://localhost:8000/api/?action=GetWithGroup&entity=Students');
        const data = await response.json();
        
        if (response.ok) {
            displayContacts(data);
        } else {
            showError('Не удалось загрузить контакты');
        }
    } catch (error) {
        console.error('Error:', error);
        showError('Ошибка загрузки данных');
    }
}

// Отображение контактов
function displayContacts(contacts) {
    const grid = document.getElementById('contactsGrid');
    
    if (!contacts || contacts.length === 0) {
        grid.innerHTML = '<div class="no-contacts">Контакты не найдены</div>';
        return;
    }
    
    grid.innerHTML = contacts.map(contact => `
        <div class="contact-card">
            <div class="contact-header">
                <h3>${escapeHtml(contact.name)} ${escapeHtml(contact.surname)}</h3>
                ${contact.group_name ? `<span class="department">${escapeHtml(contact.group_name)}</span>` : ''}
            </div>
            <div class="contact-body">
                <p><strong>Телефон:</strong> <a href="tel:${escapeHtml(contact.phone_number)}">${escapeHtml(contact.phone_number)}</a></p>
            </div>
        </div>
    `).join('');
}

// Поиск контактов
async function searchContacts() {
    const query = document.getElementById('searchInput').value.trim();
    
    if (!query) {
        loadContacts();
        return;
    }
    
    try {
        const response = await fetch(`http://localhost:8000/api/?action=SearchBy&entity=Students&search=${encodeURIComponent(query)}`);
        const data = await response.json();
        
        if (response.ok) {
            displayContacts(data);
        }
    } catch (error) {
        console.error('Error:', error);
    }
}

// Отображение ошибки
function showError(message) {
    const grid = document.getElementById('contactsGrid');
    grid.innerHTML = `<div class="error">❌ ${escapeHtml(message)}</div>`;
}

// Экранирование HTML
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Загрузка при открытии страницы
document.addEventListener('DOMContentLoaded', loadContacts);

// Поиск при нажатии Enter
document.getElementById('searchInput').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        searchContacts();
    }
});