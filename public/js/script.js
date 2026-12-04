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
        this.sortKey = 'created';
        this.descending = true;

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

    sort(key) {
        if (this.sortKey === key) {
            this.descending = !this.descending;
        } else {
            this.sortKey = key;
            this.descending = true;
        }
        this.rows.sort((a, b) => this.compare(a, b));
        for (let i = 0; i < this.rows.length; i++) {
            this.tableBody.appendChild(this.rows[i].element);
        }
    }

    compare(a, b) {
        let result = 0;
        if (this.sortKey === 'replies') {
            result = a.replies - b.replies;
        } else if (a.created < b.created) {
            result = -1;
        } else if (a.created > b.created) {
            result = 1;
        }
        if (this.descending) {
            result = -result;
        }
        return result;
    }
}

function markSortButton(buttons, activeButton, descending) {
    for (let i = 0; i < buttons.length; i++) {
        buttons[i].classList.remove('btn-primary');
        buttons[i].querySelector('.sort-arrow').textContent = '';
    }
    activeButton.classList.add('btn-primary');
    activeButton.querySelector('.sort-arrow').textContent = descending ? '↓' : '↑';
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

    let sortButtons = document.querySelectorAll('.sort button');
    for (let i = 0; i < sortButtons.length; i++) {
        sortButtons[i].addEventListener('click', () => {
            table.sort(sortButtons[i].getAttribute('data-sort'));
            markSortButton(sortButtons, sortButtons[i], table.descending);
        });
    }
});

class TextEditor {
    constructor(form) {
        this.form = form;
        this.textarea = form.querySelector('textarea');

        let tags = ['b', 'i', 'u', 'quote', 'code', 'list', 'url'];
        let labels = ['<strong>B</strong>', '<em>i</em>', '<u>u</u>', 'Citát', 'Kód', 'Zoznam', 'Odkaz'];
        let toolbar = document.createElement('div');
        toolbar.className = 'editor-toolbar';
        for (let i = 0; i < tags.length; i++) {
            let button = document.createElement('button');
            button.type = 'button';
            button.className = 'btn';
            button.innerHTML = labels[i];
            button.addEventListener('click', () => {
                this.insertTag(tags[i]);
            });
            toolbar.appendChild(button);
        }
        this.textarea.before(toolbar);

        this.preview = document.createElement('div');
        this.preview.className = 'text-preview';
        this.preview.style.display = 'none';
        let title = document.createElement('h3');
        title.textContent = 'Náhľad';
        this.previewText = document.createElement('div');
        this.previewText.className = 'post-text';
        this.preview.appendChild(title);
        this.preview.appendChild(this.previewText);
        this.textarea.after(this.preview);

        let previewButton = document.createElement('button');
        previewButton.type = 'button';
        previewButton.className = 'btn preview-button';
        previewButton.textContent = 'Náhľad';
        previewButton.addEventListener('click', () => {
            this.showPreview();
        });
        form.querySelector('button[type="submit"]').before(previewButton);
    }

    async showPreview() {
        let response = await fetch(this.form.getAttribute('data-preview-url'), {
            method: 'POST',
            headers: {'Accept': 'application/json'},
            body: new FormData(this.form)
        });
        if (response.ok) {
            let data = await response.json();
            this.previewText.innerHTML = data.html;
        } else {
            this.previewText.textContent = 'Náhľad sa nepodarilo načítať.';
        }
        this.preview.style.display = '';
    }

    insertTag(tag) {
        let start = this.textarea.selectionStart;
        let end = this.textarea.selectionEnd;
        let text = this.textarea.value;
        let selected = text.substring(start, end);
        let opening = '[' + tag + ']';
        let closing = '[/' + tag + ']';

        if (tag === 'list') {
            let lines = selected.split('\n');
            selected = '';
            for (let i = 0; i < lines.length; i++) {
                selected = selected + '\n[*]' + lines[i];
            }
            closing = '\n' + closing;
        }

        this.textarea.value = text.substring(0, start) + opening + selected + closing + text.substring(end);
        let cursor = start + opening.length + selected.length;
        this.textarea.focus();
        this.textarea.setSelectionRange(cursor, cursor);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    let forms = document.querySelectorAll('.editor-form');
    for (let i = 0; i < forms.length; i++) {
        new TextEditor(forms[i]);
    }
});
