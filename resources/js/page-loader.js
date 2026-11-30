const progress = document.querySelector('[data-page-loader]');
const skeleton = document.querySelector('[data-workspace-skeleton]');
const skeletonContent = skeleton?.querySelector('[data-skeleton-content]');
const main = skeleton && document.querySelector('main');
const layouts = skeleton ? JSON.parse(skeleton.dataset.layouts) : {};

const showDelay = skeleton ? 170 : 120;
const previewDuration = 1000;
let indicatorTimer;
let navigationTimer;

function getLayout(destination) {
    const path = destination.pathname.replace(/\/$/, '');

    if (Object.hasOwn(layouts, path)) {
        return layouts[path];
    }

    for (const [index, layout] of Object.entries(layouts)) {
        if (layout.layout !== 'table' || ! path.startsWith(index + '/')) {
            continue;
        }

        const record = path.slice(index.length + 1);
        if (layout.form && (record === 'create' || /^\d+\/edit$/.test(record))) {
            return {layout: 'form', fields: layout.form, lines: layout.lines};
        }

        if (layout.fields && /^\d+$/.test(record)) {
            return {layout: 'record', fields: layout.fields, lines: layout.lines};
        }
    }

    return null;
}

function cloneTemplate(name) {
    return skeleton.querySelector(`[data-skeleton-template="${name}"]`).content.cloneNode(true);
}

function block(className = '') {
    const placeholder = document.createElement('span');
    placeholder.className = `workspace-placeholder ${className}`.trim();
    return placeholder;
}

function addCell(row, column, tag) {
    const cell = document.createElement(tag);
    cell.dataset.column = column;
    cell.className = 'workspace-skeleton-cell';

    if (tag === 'td' && column === 'actions') {
        const actions = document.createElement('div');
        actions.append(block(), block());
        cell.append(actions);
    } else {
        cell.append(block());
        if (tag === 'td' && column === 'identity') {
            cell.append(block());
        }
    }

    row.append(cell);
}

function fillTable(fragment, layout) {
    const table = fragment.querySelector('table');
    const header = table.tHead.rows[0];
    const toolbar = fragment.querySelector('[data-skeleton-toolbar]');

    for (let button = 0; button < (layout.toolbar ?? 0); button++) {
        toolbar.append(block('workspace-skeleton-toolbar'));
    }

    for (const column of layout.columns) {
        addCell(header, column, 'th');
    }

    for (let index = 0; index < 12; index++) {
        const row = table.tBodies[0].insertRow();
        for (const column of layout.columns) {
            addCell(row, column, 'td');
        }
    }
}

function fillFields(fragment, layout) {
    const fields = fragment.querySelector('[data-skeleton-fields]');
    for (let index = 0; index < layout.fields; index++) {
        const field = cloneTemplate('field');
        if (layout.layout === 'form') {
            field.querySelector('[data-skeleton-value]').setAttribute('data-control', '');
        }
        fields.append(field);
    }

    if (layout.lines) {
        if (layout.layout === 'record') {
            fields.parentElement.after(cloneTemplate('record-lines'));
        } else {
            fields.after(cloneTemplate('lines'));
        }
    }
}

function showSkeleton(layout) {
    const content = cloneTemplate(layout.layout);

    if (layout.layout === 'table') {
        fillTable(content, layout);
    } else if (layout.layout === 'dashboard') {
        const cards = content.querySelector('[data-skeleton-cards]');
        for (let index = 0; index < layout.cards; index++) {
            cards.append(cloneTemplate('card'));
        }
    } else if (layout.fields) {
        fillFields(content, layout);
    }

    skeletonContent.replaceChildren(content);
    skeleton.dataset.layout = layout.layout;
    skeleton.hidden = false;
    main.setAttribute('aria-busy', 'true');
    main.inert = true;
}

function hideSkeleton() {
    if (skeleton && ! skeleton.hidden) {
        skeleton.hidden = true;
        skeletonContent.replaceChildren();
        main.removeAttribute('aria-busy');
        main.inert = false;
    }
}

function clearTimers() {
    window.clearTimeout(indicatorTimer);
    window.clearTimeout(navigationTimer);
}

function showLoading(layout, dialog) {
    progress.classList.remove('hidden');
    if (layout) {
        dialog?.close();
        showSkeleton(layout);
    } else {
        hideSkeleton();
    }
}

function startLoading(layout = null, dialog = null) {
    if (! progress) {
        return;
    }

    clearTimers();
    if (progress.classList.contains('hidden')) {
        indicatorTimer = window.setTimeout(() => showLoading(layout, dialog), showDelay);
    } else {
        showLoading(layout, dialog);
    }
}

function stopLoading() {
    clearTimers();
    progress?.classList.add('hidden');
    hideSkeleton();
}

function staysInTab(target) {
    return ! target || target.toLowerCase() === '_self';
}

document.addEventListener('click', (event) => {
    const anchor = event.target instanceof Element ? event.target.closest('a[href]') : null;

    if (! anchor || event.defaultPrevented || ! staysInTab(anchor.target)
        || anchor.hasAttribute('download') || anchor.hasAttribute('data-no-page-loader')
        || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
        return;
    }

    const destination = new URL(anchor.href);
    if (destination.origin !== window.location.origin
        || (destination.pathname === location.pathname && destination.search === location.search && destination.hash)) {
        return;
    }

    const layout = progress && getLayout(destination);
    if (! layout) {
        startLoading();
        return;
    }

    event.preventDefault();
    clearTimers();
    showLoading(layout, anchor.closest('dialog[open]'));
    navigationTimer = window.setTimeout(() => location.assign(destination.href), previewDuration);
});

document.addEventListener('submit', (event) => {
    const form = event.target;
    const submitter = event.submitter;
    if (! (form instanceof HTMLFormElement) || event.defaultPrevented || form.hasAttribute('data-no-page-loader')
        || ! staysInTab(submitter?.getAttribute('formtarget') ?? form.target)) {
        return;
    }

    const destination = new URL(submitter?.getAttribute('formaction') ?? form.action, location.href);
    const method = (submitter?.getAttribute('formmethod') ?? form.method).toLowerCase();
    if (destination.origin !== location.origin || method === 'dialog') {
        return;
    }

    startLoading(method === 'get' ? getLayout(destination) : null, form.closest('dialog[open]'));
});

window.addEventListener('pagehide', stopLoading);
window.addEventListener('pageshow', stopLoading);
window.addEventListener('popstate', stopLoading);
window.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        stopLoading();
    }
});
