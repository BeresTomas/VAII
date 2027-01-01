// Vytvorene s pomocou AI (Claude).

/**
 * One row of the table with topics.
 */
class TopicRow {
    /**
     * @param {HTMLTableRowElement} element The <tr> of one topic.
     */
    constructor(element) {
        this.element = element;
        this.created = element.getAttribute('data-created');
        this.replies = Number(element.getAttribute('data-replies'));
    }
}

/**
 * The table with topics, it can sort its rows.
 */
class TopicTable {
    /**
     * @param {HTMLTableSectionElement} tableBody The <tbody> of the table with topics.
     */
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

    /**
     * Sorts the rows. The second click on the same button reverses the order.
     *
     * @param {string} key "created" or "replies"
     */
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

    /**
     * Compares two rows. A negative number means that row a goes first.
     *
     * @param {TopicRow} a
     * @param {TopicRow} b
     * @returns {number}
     */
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

/**
 * Highlights the clicked sort button and shows the arrow in it.
 *
 * @param {NodeList} buttons All sort buttons.
 * @param {HTMLButtonElement} activeButton The clicked button.
 * @param {boolean} descending
 */
function markSortButton(buttons, activeButton, descending) {
    for (let i = 0; i < buttons.length; i++) {
        buttons[i].classList.remove('btn-primary');
        buttons[i].querySelector('.sort-arrow').textContent = '';
    }

    let arrow = '↑';
    if (descending) {
        arrow = '↓';
    }
    activeButton.classList.add('btn-primary');
    activeButton.querySelector('.sort-arrow').textContent = arrow;
}

/**
 * Turns on the sort buttons, if there is a table with topics on the page.
 */
function startSorting() {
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
}

/**
 * The buttons above the text field (bold, italic, ...) and the preview of the text.
 */
class TextEditor {
    /**
     * @param {HTMLFormElement} form The form with the text field.
     */
    constructor(form) {
        this.form = form;
        this.textarea = form.querySelector('textarea');
        this.createToolbar();
        this.createPreviewBox();
        this.createPreviewButton();
    }

    /**
     * Creates the row of buttons above the text field.
     */
    createToolbar() {
        this.toolbar = document.createElement('div');
        this.toolbar.className = 'editor-toolbar';
        this.textarea.before(this.toolbar);

        this.addToolbarButton('<strong>B</strong>', 'b');
        this.addToolbarButton('<em>i</em>', 'i');
        this.addToolbarButton('<u>u</u>', 'u');
        this.addToolbarButton('Citát', 'quote');
        this.addToolbarButton('Kód', 'code');
        this.addToolbarButton('Zoznam', 'list');
        this.addToolbarButton('Odkaz', 'url');
    }

    /**
     * @param {string} label HTML shown on the button.
     * @param {string} tag Name of the BBCode tag, for example "b".
     */
    addToolbarButton(label, tag) {
        let button = document.createElement('button');
        button.type = 'button';
        button.className = 'btn';
        button.innerHTML = label;
        button.addEventListener('click', () => {
            this.insertTag(tag);
        });
        this.toolbar.appendChild(button);
    }

    /**
     * Creates the hidden box for the preview under the text field.
     */
    createPreviewBox() {
        let title = document.createElement('h3');
        title.textContent = 'Náhľad';

        this.previewText = document.createElement('div');
        this.previewText.className = 'post-text';

        this.preview = document.createElement('div');
        this.preview.className = 'text-preview';
        this.preview.style.display = 'none';
        this.preview.appendChild(title);
        this.preview.appendChild(this.previewText);
        this.textarea.after(this.preview);
    }

    /**
     * Creates the preview button next to the submit button.
     */
    createPreviewButton() {
        let button = document.createElement('button');
        button.type = 'button';
        button.className = 'btn preview-button';
        button.textContent = 'Náhľad';
        button.addEventListener('click', () => {
            this.showPreview();
        });
        this.form.querySelector('button[type="submit"]').before(button);
    }

    /**
     * AJAX: sends the form to the server and shows the returned HTML in the preview box.
     */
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

    /**
     * Puts the BBCode tag around the selected text.
     *
     * @param {string} tag Name of the tag, for example "b".
     */
    insertTag(tag) {
        let text = this.textarea.value;
        let start = this.textarea.selectionStart;
        let end = this.textarea.selectionEnd;
        let textBefore = text.substring(0, start);
        let selected = text.substring(start, end);
        let textAfter = text.substring(end);

        let opening = '[' + tag + ']';
        let closing = '[/' + tag + ']';
        if (tag === 'list') {
            selected = this.createListItems(selected);
            closing = '\n' + closing;
        }

        this.textarea.value = textBefore + opening + selected + closing + textAfter;
        let cursor = start + opening.length + selected.length;
        this.textarea.focus();
        this.textarea.setSelectionRange(cursor, cursor);
    }

    /**
     * Adds [*] to the beginning of every line.
     *
     * @param {string} text
     * @returns {string}
     */
    createListItems(text) {
        let lines = text.split('\n');
        let items = '';
        for (let i = 0; i < lines.length; i++) {
            items = items + '\n[*]' + lines[i];
        }
        return items;
    }
}

/**
 * Shows the found topics under the search field while the user is typing.
 */
class LiveSearch {
    /**
     * @param {HTMLFormElement} form The search form in the header.
     */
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
        document.addEventListener('click', (event) => {
            if (!form.contains(event.target)) {
                this.hide();
            }
        });
    }

    /**
     * AJAX: asks the server for the topics that match the typed text.
     */
    async search() {
        let text = this.input.value.trim();
        if (text.length < 2) {
            this.hide();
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

    /**
     * Shows the list of the found topics.
     *
     * @param {{title: string, url: string}[]} topics
     */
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

    /**
     * Hides the list of the found topics.
     */
    hide() {
        this.results.style.display = 'none';
    }
}

/**
 * Asks the user before a form with data-confirm is sent (deleting).
 */
function startDeleteQuestions() {
    let deleteForms = document.querySelectorAll('form[data-confirm]');
    for (let i = 0; i < deleteForms.length; i++) {
        deleteForms[i].addEventListener('submit', (event) => {
            let question = deleteForms[i].getAttribute('data-confirm');
            if (!confirm(question)) {
                event.preventDefault();
            }
        });
    }
}

document.addEventListener('DOMContentLoaded', () => {
    startSorting();
    startDeleteQuestions();

    let editorForms = document.querySelectorAll('.editor-form');
    for (let i = 0; i < editorForms.length; i++) {
        new TextEditor(editorForms[i]);
    }

    new LiveSearch(document.querySelector('.header-search'));
});
