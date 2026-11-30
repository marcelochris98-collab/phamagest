export default () => ({
    draft: '',
    messages: [],
    pendingMessage: '',
    sending: false,
    error: '',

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
    },

    openChat() {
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
