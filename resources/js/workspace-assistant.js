export default () => ({
    draft: '',
    messages: [],
    pendingMessage: '',
    sending: false,
    error: '',
    launcherPosition: null,
    launcherDrag: null,
    draggingLauncher: false,
    suppressLauncherClick: false,

    get launcherStyle() {
        if (! this.launcherPosition) {
            return {};
        }

        return {
            left: `${this.launcherPosition.x}px`,
            top: `${this.launcherPosition.y}px`,
            right: 'auto',
            bottom: 'auto',
        };
    },

    init() {
        try {
            const history = JSON.parse(sessionStorage.getItem(this.$root.dataset.storageKey) ?? '[]');
            if (Array.isArray(history)) {
                this.messages = history.filter(message =>
                    ['user', 'assistant'].includes(message?.role) && typeof message.content === 'string'
                ).slice(-20);
            }
        } catch {
            this.messages = [];
        }

        try {
            const savedPosition = JSON.parse(localStorage.getItem(this.$root.dataset.positionKey) ?? 'null');
            if (Number.isFinite(savedPosition?.x) && Number.isFinite(savedPosition?.y)) {
                this.launcherPosition = savedPosition;
                this.clampLauncher();
            }
        } catch {
            this.launcherPosition = null;
        }
    },

    startLauncherDrag(event) {
        if (event.button !== 0 && event.pointerType !== 'touch') {
            return;
        }

        const bounds = this.$refs.launcher.getBoundingClientRect();
        this.launcherDrag = {
            pointerId: event.pointerId,
            pointerX: event.clientX,
            pointerY: event.clientY,
            left: bounds.left,
            top: bounds.top,
        };
        this.draggingLauncher = false;
        this.$refs.launcher.setPointerCapture(event.pointerId);
    },

    moveLauncher(event) {
        if (! this.launcherDrag || event.pointerId !== this.launcherDrag.pointerId) {
            return;
        }

        const deltaX = event.clientX - this.launcherDrag.pointerX;
        const deltaY = event.clientY - this.launcherDrag.pointerY;
        if (! this.draggingLauncher && Math.hypot(deltaX, deltaY) < 5) {
            return;
        }

        this.draggingLauncher = true;
        this.launcherPosition = this.clampPosition(
            this.launcherDrag.left + deltaX,
            this.launcherDrag.top + deltaY,
        );
    },

    endLauncherDrag(event) {
        if (! this.launcherDrag || event.pointerId !== this.launcherDrag.pointerId) {
            return;
        }

        if (this.draggingLauncher) {
            this.saveLauncherPosition();
            this.suppressLauncherClick = true;
            window.setTimeout(() => {
                this.suppressLauncherClick = false;
            }, 0);
        }

        this.launcherDrag = null;
        this.draggingLauncher = false;
    },

    handleLauncherKey(event) {
        if (! event.altKey || ! ['ArrowUp', 'ArrowDown', 'ArrowLeft', 'ArrowRight'].includes(event.key)) {
            return;
        }

        event.preventDefault();
        if (! this.launcherPosition) {
            const bounds = this.$refs.launcher.getBoundingClientRect();
            this.launcherPosition = { x: bounds.left, y: bounds.top };
        }

        const offsets = {
            ArrowUp: [0, -24],
            ArrowDown: [0, 24],
            ArrowLeft: [-24, 0],
            ArrowRight: [24, 0],
        };
        const [deltaX, deltaY] = offsets[event.key];
        this.launcherPosition = this.clampPosition(
            this.launcherPosition.x + deltaX,
            this.launcherPosition.y + deltaY,
        );
        this.saveLauncherPosition();
    },

    clampPosition(x, y) {
        const launcher = this.$refs.launcher;
        const margin = 8;

        return {
            x: Math.min(Math.max(margin, x), window.innerWidth - launcher.offsetWidth - margin),
            y: Math.min(Math.max(margin, y), window.innerHeight - launcher.offsetHeight - margin),
        };
    },

    clampLauncher() {
        if (this.launcherPosition) {
            this.launcherPosition = this.clampPosition(this.launcherPosition.x, this.launcherPosition.y);
        }
    },

    saveLauncherPosition() {
        try {
            localStorage.setItem(this.$root.dataset.positionKey, JSON.stringify(this.launcherPosition));
        } catch {
            // The launcher remains movable even when browser storage is unavailable.
        }
    },

    openChat(event) {
        if (this.suppressLauncherClick && event?.detail !== 0) {
            return;
        }

        this.$refs.dialog.showModal();
        this.scrollToLatest();
    },

    closeChat() {
        this.$refs.dialog.close();
    },

    saveHistory() {
        try {
            sessionStorage.setItem(this.$root.dataset.storageKey, JSON.stringify(this.messages.slice(-20)));
        } catch {
            // The current conversation remains available if browser storage is disabled.
        }
    },

    resetChat() {
        this.messages = [];
        this.pendingMessage = '';
        this.error = '';
        this.draft = '';
        this.saveHistory();
    },

    send(question = this.draft) {
        const message = question.trim();
        if (! message || this.sending) {
            return;
        }

        this.pendingMessage = message;
        this.draft = '';
        return this.requestReply();
    },

    async requestReply() {
        if (this.sending || ! this.pendingMessage) {
            return;
        }

        this.sending = true;
        this.error = '';
        this.scrollToLatest();

        try {
            const response = await fetch(this.$root.dataset.endpoint, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({
                    message: this.pendingMessage,
                    history: this.messages.slice(-10).map(({ role, content }) => ({ role, content: content.slice(0, 4000) })),
                }),
            });

            if (response.status === 429) {
                this.error = 'Trop de messages à la fois. Attends un instant avant de réessayer.';
                return;
            }
            if (response.status === 401 || response.status === 419 || response.redirected) {
                this.error = 'Ta session a changé. Recharge la page avant de réessayer.';
                return;
            }

            const result = await response.json();
            if (! response.ok || typeof result.reply !== 'string') {
                this.error = [502, 503].includes(response.status) && typeof result.message === 'string'
                    ? result.message
                    : 'Impossible d’obtenir une réponse pour le moment.';
                return;
            }

            this.messages.push(
                { role: 'user', content: this.pendingMessage },
                { role: 'assistant', content: result.reply },
            );
            this.pendingMessage = '';
            this.saveHistory();
        } catch {
            this.error = 'Connexion interrompue. Réessaie dans un instant.';
        } finally {
            this.sending = false;
            this.scrollToLatest();
        }
    },

    scrollToLatest() {
        this.$nextTick(() => {
            const thread = this.$refs.thread;
            thread.scrollTop = thread.scrollHeight;
        });
    },
});
