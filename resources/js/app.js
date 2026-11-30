import './bootstrap';
import './page-loader';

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
