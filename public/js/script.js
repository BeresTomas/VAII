class TopicRow {
    constructor(element) {
        this.element = element;
        this.title = element.getAttribute('data-title');
        this.author = element.getAttribute('data-author');
        this.created = element.getAttribute('data-created');
        this.replies = Number(element.getAttribute('data-replies'));
    }

    matches(text) {
        let search = text.toLowerCase();
        return this.title.toLowerCase().includes(search) || this.author.toLowerCase().includes(search);
    }
}

class TopicTable {
    constructor(tableBody) {
        this.tableBody = tableBody;
        this.rows = [];

        let elements = tableBody.querySelectorAll('tr');
        for (let i = 0; i < elements.length; i++) {
            this.rows.push(new TopicRow(elements[i]));
        }

        this.emptyRow = document.createElement('tr');
        let cell = document.createElement('td');
        cell.colSpan = 4;
        cell.className = 'muted';
        cell.textContent = 'Žiadna téma nezodpovedá hľadanému výrazu.';
        this.emptyRow.appendChild(cell);
    }

    filter(text) {
        let shown = 0;
        for (let i = 0; i < this.rows.length; i++) {
            if (this.rows[i].matches(text)) {
                this.rows[i].element.style.display = '';
                shown++;
            } else {
                this.rows[i].element.style.display = 'none';
            }
        }
        if (shown === 0) {
            this.tableBody.appendChild(this.emptyRow);
        } else {
            this.emptyRow.remove();
        }
    }
}

document.addEventListener('DOMContentLoaded', () => {
    let tableBody = document.querySelector('.topics-table tbody');
    if (tableBody === null) {
        return;
    }
    let table = new TopicTable(tableBody);

    let searchForm = document.querySelector('.forum-search');
    let searchInput = searchForm.querySelector('input');
    searchInput.addEventListener('input', () => {
        table.filter(searchInput.value);
    });
    searchForm.addEventListener('submit', (event) => {
        event.preventDefault();
        table.filter(searchInput.value);
    });
});
