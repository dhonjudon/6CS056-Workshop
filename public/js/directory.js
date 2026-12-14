const directory = document.querySelector('#directory');
const students = directory.dataset.kind === 'student';
const search = directory.querySelector('input[type=search]');
const body = directory.querySelector('tbody');
const statusLine = directory.querySelector('[role=status]');
const previous = directory.querySelector('#student-previous');
const next = directory.querySelector('#student-next');
let currentPage = 1;
let lastPage = 1;
let pending;
let timer;

function pagination(busy) {
    if (!students) return;
    previous.disabled = busy || currentPage <= 1;
    next.disabled = busy || currentPage >= lastPage;
    directory.querySelector('#student-page').textContent = 'Page ' + currentPage + ' of ' + lastPage;
}

function buildTableRow(record) {
    const row = directory.querySelector('template').content.firstElementChild.cloneNode(true);
    const values = students
        ? [record.id, record.name, record.email, record.phone]
        : [record.id, record.name, record.duration, 'Rs. ' + Number(record.fee).toFixed(2), record.difficulty];
    values.forEach((value, index) => { row.cells[index].textContent = value; });
    row.querySelectorAll('a').forEach(link => { link.href = link.href.replace('__id__', record.id); });
    const form = row.querySelector('form');
    form.action = form.action.replace('__id__', record.id);
    return row;
}

async function loadPage(page = 1) {
    pending?.abort();
    const request = new AbortController();
    pending = request;
    const params = new URLSearchParams({search: search.value.trim()});
    if (students) params.set('page', page);
    pagination(true);
    statusLine.textContent = 'Loading…';
    try {
        const response = await fetch(directory.dataset.url + '?' + params, {
            signal: request.signal,
            headers: {Accept: 'application/json'}
        });
        if (!response.ok) throw new Error('Request failed');
        const data = await response.json();
        if (request.signal.aborted) return;
        const records = students ? data.students : data;
        body.replaceChildren(...records.map(buildTableRow));
        if (!records.length) {
            const cell = body.insertRow().insertCell();
            cell.colSpan = students ? 5 : 6;
            cell.textContent = students ? 'No students found.' : 'No courses found.';
        }
        if (students) {
            currentPage = data.current_page;
            lastPage = data.last_page;
        }
        pagination(false);
        statusLine.textContent = '';
    } catch (error) {
        if (request.signal.aborted) return;
        body.replaceChildren();
        pagination(true);
        statusLine.textContent = 'Could not load results. Change the search or reload the page to retry.';
    }
}

search.addEventListener('input', () => {
    pending?.abort();
    clearTimeout(timer);
    pagination(true);
    timer = setTimeout(() => loadPage(1), 300);
});
if (students) {
    previous.addEventListener('click', () => loadPage(currentPage - 1));
    next.addEventListener('click', () => loadPage(currentPage + 1));
    loadPage(1);
}
