const API_BASE_URL = 'http://localhost/interactive-checklists/api'; // Убедись, что путь правильный

const api = {
    // Приватный метод для унификации всех запросов
    async _fetch(url, options = {}) {
        options.credentials = 'include';
        if (options.body) {
            options.headers = { ...options.headers, 'Content-Type': 'application/json' };
            options.body = JSON.stringify(options.body);
        }
        
        const response = await fetch(url, options);

        const responseData = await response.json().catch(() => ({}));

        if (!response.ok) {
            throw new Error(responseData.message || 'Произошла неизвестная ошибка');
        }
        
        return responseData;
    },
    
    // Auth
    login(email, password) { return this._fetch(`${API_BASE_URL}/login.php`, { method: 'POST', body: { email, password } }); },
    register(name, email, password) { return this._fetch(`${API_BASE_URL}/register.php`, { method: 'POST', body: { name, email, password } }); },
    logout() { return this._fetch(`${API_BASE_URL}/logout.php`, { method: 'POST' }); },
    
    // Checklists
    getChecklists() { return this._fetch(`${API_BASE_URL}/checklists/read.php`); },
    createChecklist(title) { return this._fetch(`${API_BASE_URL}/checklists/create.php`, { method: 'POST', body: { title } }); },
    deleteChecklist(id) { return this._fetch(`${API_BASE_URL}/checklists/delete.php`, { method: 'DELETE', body: { id } }); },
    
    // Items
    getChecklistDetails(id) { return this._fetch(`${API_BASE_URL}/items/read.php?checklist_id=${id}`); },
    createItem(checklistId, content, description) { return this._fetch(`${API_BASE_URL}/items/create.php`, { method: 'POST', body: { checklist_id: checklistId, content, description } }); },
    updateItemStatus(id, isCompleted) { return this._fetch(`${API_BASE_URL}/items/update.php`, { method: 'PUT', body: { id, is_completed: isCompleted } }); }
};