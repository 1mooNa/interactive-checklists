const ui = {
    appContainer: document.getElementById('app'),

    clear() { this.appContainer.innerHTML = ''; },

    renderChecklists(checklists) {
        this.clear();
        if (!checklists.records || checklists.records.length === 0) {
            this.appContainer.innerHTML = '<p>У вас пока нет чек-листов. Добавьте первый!</p>';
            return;
        }
        const list = document.createElement('ul');
        list.id = 'checklist-list';
        checklists.records.forEach(checklist => {
            const listItem = document.createElement('li');
            listItem.dataset.id = checklist.id;
            const isCompleted = checklist.completion_percentage === 100;
            listItem.innerHTML = `
                <div class="checklist-info">
                    <span class="title">${checklist.title}</span>
                    <div class="progress-container">
                        <div class="progress-bar-container">
                            <div class="progress-bar ${isCompleted ? 'completed' : ''}" style="width: ${checklist.completion_percentage}%;"></div>
                        </div>
                        <span class="progress-text">${checklist.completion_percentage}%</span>
                    </div>
                </div>
                <div class="actions"><button class="delete-btn" title="Удалить">🗑️</button></div>`;
            list.appendChild(listItem);
        });
        this.appContainer.appendChild(list);
    },

    renderChecklistDetail(data) {
    this.clear();
    const header = document.createElement('div');
    header.className = 'checklist-detail-header';
    header.innerHTML = `<button class="back-btn" title="Назад к списку">←</button><h2>${data.title}</h2>`;
    
    const itemList = document.createElement('ul');
    itemList.id = 'item-list';
    if (data.items && data.items.length > 0) {
        data.items.forEach(item => {
            const li = document.createElement('li');
            li.dataset.id = item.id;
            
            let itemHTML = `
                <div class="item-main">
                    <input type="checkbox" ${item.is_completed ? 'checked' : ''}>
                    <span class="${item.is_completed ? 'completed' : ''}">${item.content}</span>
                </div>
            `;
        
            if (item.description) {
                itemHTML += `<div class="item-description">${item.description}</div>`;
            }
            li.innerHTML = itemHTML;
            itemList.appendChild(li);
        });
    } else {
        itemList.innerHTML = '<p>Задач пока нет. Добавьте первую!</p>';
    }

    const addItemForm = document.createElement('form');
    addItemForm.id = 'add-item-form';
    addItemForm.innerHTML = `
        <input type="text" id="new-item-content" placeholder="Новая задача..." required>
        <textarea id="new-item-description" placeholder="Описание/инструкция (необязательно)"></textarea>
        <button type="submit">Добавить</button>
    `;
    
    this.appContainer.appendChild(header);
    this.appContainer.appendChild(itemList);
    document.querySelector('.add-checklist-section').style.display = 'none';
    
    document.getElementById('add-item-form')?.remove();
    this.appContainer.insertAdjacentElement('afterend', addItemForm);
},
};