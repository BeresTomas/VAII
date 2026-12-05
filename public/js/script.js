class TopicRow {
    constructor(element) {
        this.element = element;
        this.created = element.getAttribute('data-created');
        this.replies = Number(element.getAttribute('data-replies'));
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

class LiveSearch {
    constructor(form) {
        this.input = form.querySelector('input[name="q"]');
        this.url = form.getAttribute('data-search-url');

        this.results = document.createElement('ul');
        this.results.className = 'search-results';
        this.results.style.display = 'none';
        form.appendChild(this.results);

        this.input.addEventListener('input', () => {
            this.search();
        });
    }

    async search() {
        let text = this.input.value.trim();
        if (text.length < 2) {
            this.results.style.display = 'none';
            return;
        }

        let response = await fetch(this.url + '&q=' + encodeURIComponent(text), {
            headers: {'Accept': 'application/json'}
        });
        if (!response.ok || text !== this.input.value.trim()) {
            return;
        }
        let topics = await response.json();
        this.show(topics);
    }

    show(topics) {
        this.results.textContent = '';
        if (topics.length === 0) {
            let item = document.createElement('li');
            item.className = 'muted';
            item.textContent = 'Nič sa nenašlo';
            this.results.appendChild(item);
        }
        for (let i = 0; i < topics.length; i++) {
            let item = document.createElement('li');
            let link = document.createElement('a');
            link.href = topics[i].url;
            link.textContent = topics[i].title;
            item.appendChild(link);
            this.results.appendChild(item);
        }
        this.results.style.display = '';
    }
}

document.addEventListener('DOMContentLoaded', () => {
    let searchForm = document.querySelector('.header-search');
    if (searchForm !== null) {
        new LiveSearch(searchForm);
    }
});

class CommentForm {
    constructor(form) {
        this.form = form;
        this.list = document.querySelector('.comment-list');
        this.count = document.querySelector('.comment-count');

        this.error = document.createElement('p');
        this.error.className = 'comment-error';
        this.error.style.display = 'none';
        form.querySelector('textarea').after(this.error);

        form.addEventListener('submit', (event) => {
            event.preventDefault();
            this.send();
        });
    }

    async send() {
        let response = await fetch(this.form.getAttribute('action'), {
            method: 'POST',
            headers: {'Accept': 'application/json'},
            body: new FormData(this.form)
        });
        if (!response.ok) {
            this.showError('Reakciu sa nepodarilo odoslať.');
            return;
        }
        let data = await response.json();
        if (data.error !== undefined) {
            this.showError(data.error);
            return;
        }
        this.addComment(data);
        this.form.reset();
        this.error.style.display = 'none';
    }

    showError(message) {
        this.error.textContent = message;
        this.error.style.display = '';
    }

    addComment(data) {
        let empty = this.list.querySelector('.comment-empty');
        if (empty !== null) {
            empty.remove();
        }

        let comment = document.createElement('article');
        comment.className = 'comment';

        let head = document.createElement('p');
        head.className = 'comment-head';
        let author = document.createElement('a');
        author.href = data.profileUrl;
        author.textContent = data.author;
        let date = document.createElement('span');
        date.className = 'muted';
        date.textContent = ' · ' + data.date;
        head.appendChild(author);
        head.appendChild(date);

        let text = document.createElement('p');
        text.textContent = data.text;

        comment.appendChild(head);
        comment.appendChild(text);
        this.list.appendChild(comment);

        this.count.textContent = Number(this.count.textContent) + 1;
    }
}

document.addEventListener('DOMContentLoaded', () => {
    let commentForm = document.querySelector('.comment-form');
    if (commentForm !== null) {
        new CommentForm(commentForm);
    }
});
