// --- DOM Элементы ---
const authContainer = document.getElementById('auth-container');
const appContainer = document.getElementById('app-container');
const loginView = document.getElementById('login-view');
const registerView = document.getElementById('register-view');

const state = { currentChecklistId: null };

// --- Функции управления отображением ---
function showView(viewName) {
    const isAuth = viewName === 'login' || viewName === 'register';
    authContainer.style.display = isAuth ? 'flex' : 'none';
    appContainer.style.display = isAuth ? 'none' : 'block';
    loginView.style.display = viewName === 'login' ? 'block' : 'none';
    registerView.style.display = viewName === 'register' ? 'block' : 'none';
}

function initializeApp(user) {
    document.getElementById('user-info').textContent = `Привет, ${user.name}!`;
    showView('app');
    showChecklistListView();
}

// --- Функции загрузки данных ---
async function showChecklistListView() {
    state.currentChecklistId = null;
    document.getElementById('add-item-form')?.remove();
    document.querySelector('.add-checklist-section').style.display = 'block';
    try {
        const data = await api.getChecklists();
        ui.renderChecklists(data);
    } catch (error) {
        handleError(error);
        showView('login');
    }
}

async function showChecklistDetailView(checklistId) {
    state.currentChecklistId = checklistId;
    try {
        const data = await api.getChecklistDetails(checklistId);
        ui.renderChecklistDetail(data);
    } catch (error) {
        handleError(error);
    }
}

// --- Обработчики событий ---
document.getElementById('login-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    try {
        const email = e.target.elements['login-email'].value;
        const password = e.target.elements['login-password'].value;
        const data = await api.login(email, password);
        initializeApp(data.user);
    } catch (error) {
        alert(`Ошибка входа: ${error.message}`);
    }
});

document.getElementById('register-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    try {
        const name = e.target.elements['register-name'].value;
        const email = e.target.elements['register-email'].value;
        const password = e.target.elements['register-password'].value;
        await api.register(name, email, password);
        alert('Регистрация успешна! Теперь вы можете войти.');
        e.target.reset();
        showView('login');
    } catch (error) {
        alert(`Ошибка регистрации: ${error.message}`);
    }
});

document.getElementById('logout-btn').addEventListener('click', async () => {
    try {
        await api.logout();
        showView('login');
    } catch (error) {
        handleError(error);
    }
});

document.getElementById('show-register').addEventListener('click', (e) => { e.preventDefault(); showView('register'); });
document.getElementById('show-login').addEventListener('click', (e) => { e.preventDefault(); showView('login'); });

appContainer.addEventListener('click', async (e) => {
    const target = e.target;
    if (target.matches('.back-btn')) showChecklistListView();
    if (target.matches('#checklist-list .title')) showChecklistDetailView(target.closest('li').dataset.id);
    if (target.matches('.delete-btn')) {
        const checklistItem = target.closest('li');
        if (confirm('Удалить этот чек-лист?')) {
            await api.deleteChecklist(checklistItem.dataset.id);
            showChecklistListView();
        }
    }
    if (target.matches('#item-list input[type="checkbox"]')) {
        const item = target.closest('li');
        const isCompleted = target.checked;
        item.querySelector('span').classList.toggle('completed', isCompleted);
        api.updateItemStatus(item.dataset.id, isCompleted).catch(handleError);
    }
});

appContainer.addEventListener('submit', async (e) => {
    e.preventDefault();
    if (e.target.matches('#add-checklist-form')) {
        const input = e.target.elements['new-checklist-title'];
        const title = input.value.trim();
        if (title) {
            await api.createChecklist(title);
            input.value = '';
            showChecklistListView();
        }
    }
    if (e.target.matches('#add-item-form')) {
    const inputContent = e.target.elements['new-item-content'];
    const inputDescription = e.target.elements['new-item-description'];
    
    const content = inputContent.value.trim();
    const description = inputDescription.value.trim();

    if (content) {
        await api.createItem(state.currentChecklistId, content, description);
        inputContent.value = '';
        inputDescription.value = '';
        showChecklistDetailView(state.currentChecklistId);
    }
}
});

function handleError(error) {
    console.error('Произошла ошибка:', error);
    alert(error.message);
}

document.addEventListener('DOMContentLoaded', () => {
    showView('login');
});