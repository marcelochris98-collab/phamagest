<div x-data="workspaceAssistant"
    data-endpoint="{{ route('assistant.messages.store', absolute: false) }}"
    data-storage-key="phamagest-assistant:{{ $activeEntreprise->id }}:{{ auth()->id() }}"
    data-position-key="phamagest-assistant-position:{{ $activeEntreprise->id }}:{{ auth()->id() }}"
    @resize.window="clampLauncher()">
    <span id="workspace-assistant-launcher-help" class="sr-only">Maintenez le bouton et faites-le glisser pour le déplacer. Utilisez Alt et les flèches du clavier pour le déplacer par étapes.</span>
    <button type="button" x-ref="launcher" @click="openChat($event)" @pointerdown="startLauncherDrag($event)"
        @pointermove="moveLauncher($event)" @pointerup="endLauncherDrag($event)" @pointercancel="endLauncherDrag($event)"
        @keydown="handleLauncherKey($event)" :style="launcherStyle"
        aria-haspopup="dialog" aria-controls="workspace-assistant" aria-describedby="workspace-assistant-launcher-help"
        aria-label="Ouvrir l’assistant PharmaGest" title="Assistant PharmaGest"
        class="fixed right-4 bottom-[calc(4.75rem+env(safe-area-inset-bottom))] z-40 grid h-14 w-14 touch-none select-none place-items-center rounded-full bg-emerald-700 text-white shadow-lg shadow-emerald-950/25 transition-colors hover:bg-emerald-800 active:cursor-grabbing focus-visible:ring-2 focus-visible:ring-emerald-500 focus-visible:ring-offset-2 lg:bottom-6 lg:right-6"
        :class="draggingLauncher ? 'cursor-grabbing' : 'cursor-grab'">
        <x-pharma.action-icon name="assistant" class="h-7 w-7" />
    </button>

    <dialog id="workspace-assistant" x-ref="dialog" @click.self="closeChat()" @close="$refs.launcher.focus({ preventScroll: true })"
        aria-labelledby="workspace-assistant-title"
        class="workspace-assistant fixed inset-0 m-0 h-dvh max-h-none w-full max-w-none overflow-hidden bg-white p-0 text-slate-900 backdrop:bg-slate-950/45 lg:inset-auto lg:bottom-24 lg:right-6 lg:h-[min(35rem,calc(100dvh-7rem))] lg:w-96 lg:rounded-2xl lg:border lg:border-slate-200 lg:shadow-2xl lg:backdrop:bg-slate-950/10">
        <div class="flex h-full flex-col">
            <header class="flex shrink-0 items-center gap-3 border-b border-slate-200 px-4 py-3">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-emerald-50 text-emerald-800">
                    <x-pharma.action-icon name="assistant" />
                </span>
                <h2 id="workspace-assistant-title" class="min-w-0 flex-1 text-base font-bold text-slate-900">Assistant PharmaGest</h2>
                <button type="button" @click="resetChat()" :disabled="sending || (!messages.length && !pendingMessage)"
                    aria-label="Nouvelle conversation" title="Nouvelle conversation"
                    class="grid h-10 w-10 shrink-0 place-items-center rounded-xl text-slate-600 hover:bg-slate-100 disabled:opacity-40">
                    <x-pharma.action-icon name="add" />
                </button>
                <button type="button" autofocus @click="closeChat()" aria-label="Fermer la conversation" title="Fermer"
                    class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <path d="m6 6 12 12M18 6 6 18" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </button>
            </header>

            <div x-ref="thread" class="min-h-0 flex-1 overflow-y-auto overscroll-contain px-4 py-5">
                <div x-show="!messages.length && !pendingMessage" class="mt-2 rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <h3 class="font-semibold text-slate-900">Comment puis-je t’aider ?</h3>
                    <p class="mt-1 text-sm leading-6 text-slate-600">Pose une question sur les commandes, les ventes ou le stock dans PharmaGest.</p>
                    <div class="mt-4 grid gap-2">
                        <button type="button" @click="send('Comment réceptionner une commande ?')"
                            class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-left text-sm text-emerald-800 hover:bg-emerald-50">
                            Comment réceptionner une commande ?
                        </button>
                        <button type="button" @click="send('Où trouver la facture d’une vente ?')"
                            class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-left text-sm text-emerald-800 hover:bg-emerald-50">
                            Où trouver la facture d’une vente ?
                        </button>
                    </div>
                </div>

                <div role="log" aria-label="Conversation" aria-live="polite" class="space-y-3">
                    <template x-for="(message, index) in messages" :key="index">
                        <p x-text="message.content"
                            class="w-fit max-w-[90%] whitespace-pre-wrap break-words px-4 py-2.5 text-sm leading-6"
                            :class="message.role === 'user' ? 'ml-auto rounded-2xl rounded-br-md bg-emerald-700 text-white' : 'rounded-2xl rounded-bl-md bg-slate-100 text-slate-800'"></p>
                    </template>
                    <p x-show="pendingMessage" x-text="pendingMessage" class="ml-auto w-fit max-w-[90%] whitespace-pre-wrap break-words rounded-2xl rounded-br-md bg-emerald-700 px-4 py-2.5 text-sm leading-6 text-white"></p>
                    <p x-show="sending" class="w-fit rounded-2xl rounded-bl-md bg-slate-100 px-4 py-2.5 text-sm text-slate-600 motion-safe:animate-pulse">L’assistant répond…</p>
                </div>

                <div x-show="error" role="alert" class="mt-3 rounded-xl border border-rose-100 bg-rose-50 px-3 py-2 text-sm text-rose-800">
                    <p x-text="error"></p>
                    <button type="button" @click="requestReply()" class="mt-1 font-semibold underline underline-offset-2">Réessayer</button>
                </div>
            </div>

            <form data-no-page-loader @submit.prevent="send()" class="flex shrink-0 items-end gap-2 border-t border-slate-200 px-4 pt-3 pb-[max(0.75rem,env(safe-area-inset-bottom))]">
                <label for="workspace-assistant-message" class="sr-only">Ton message</label>
                <textarea id="workspace-assistant-message" x-model="draft" rows="1" maxlength="1500" placeholder="Ta question…"
                    @keydown.enter="if (!$event.shiftKey && !$event.isComposing) { $event.preventDefault(); send(); }"
                    class="min-h-11 min-w-0 flex-1 resize-none rounded-xl border-slate-200 py-2.5 text-base text-slate-900 focus:border-emerald-500 focus:ring-emerald-500"></textarea>
                <button type="submit" :disabled="sending || !draft.trim()" aria-label="Envoyer" title="Envoyer"
                    class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-emerald-700 text-white hover:bg-emerald-800 disabled:opacity-50">
                    <x-pharma.action-icon name="send" />
                </button>
            </form>
        </div>
    </dialog>
</div>
