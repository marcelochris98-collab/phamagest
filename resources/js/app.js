import './bootstrap';
import './page-loader';
import './landing';

import Alpine from 'alpinejs';
import workspaceAssistant from './workspace-assistant';

window.Alpine = Alpine;
Alpine.data('workspaceAssistant', workspaceAssistant);

Alpine.data('themeToggle', () => ({
    dark: document.documentElement.classList.contains('dark'),

    toggle() {
        this.dark = ! this.dark;
        document.documentElement.classList.toggle('dark', this.dark);
        localStorage.setItem('phamagest-theme', this.dark ? 'dark' : 'light');
    },
}));

Alpine.data('tableView', () => ({
    mode: 'list',

    init() {
        const savedMode = localStorage.getItem('phamagest-table-view');
        if (savedMode === 'grid' || savedMode === 'list') {
            this.mode = savedMode;
        }
    },

    setMode(mode) {
        this.mode = mode;
        localStorage.setItem('phamagest-table-view', mode);
    },
}));

Alpine.start();
