import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.data('themeToggle', () => ({
    dark: document.documentElement.classList.contains('dark'),

    toggle() {
        this.dark = ! this.dark;
        document.documentElement.classList.toggle('dark', this.dark);
        localStorage.setItem('phamagest-theme', this.dark ? 'dark' : 'light');
    },
}));

Alpine.start();

const pageLoader = document.querySelector('[data-page-loader]');
let pageLoaderTimer;

function showPageLoader() {
    if (! pageLoader) {
        return;
    }

    window.clearTimeout(pageLoaderTimer);
    pageLoaderTimer = window.setTimeout(() => pageLoader.classList.remove('hidden'), 120);
}

function hidePageLoader() {
    window.clearTimeout(pageLoaderTimer);
    pageLoader?.classList.add('hidden');
}

document.addEventListener('click', (event) => {
    const target = event.target instanceof Element ? event.target : null;
    const anchor = target?.closest('a[href]');

    if (! anchor || event.defaultPrevented || anchor.hasAttribute('download') || anchor.hasAttribute('data-no-page-loader')) {
        return;
    }

    if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || anchor.target === '_blank') {
        return;
    }

    const destination = new URL(anchor.href, window.location.href);

    if (destination.origin !== window.location.origin) {
        return;
    }

    if (destination.pathname === window.location.pathname
        && destination.search === window.location.search
        && destination.hash) {
        return;
    }

    showPageLoader();
});

document.addEventListener('submit', (event) => {
    const form = event.target;

    if (form instanceof HTMLFormElement
        && ! event.defaultPrevented
        && form.method.toLowerCase() !== 'dialog'
        && form.target !== '_blank'
        && ! form.hasAttribute('data-no-page-loader')) {
        showPageLoader();
    }
});

window.addEventListener('pageshow', hidePageLoader);
