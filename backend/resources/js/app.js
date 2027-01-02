import './echo';

import Editor from '@toast-ui/editor';
import '@toast-ui/editor/dist/toastui-editor.css';

const authUserId = document.querySelector('meta[name="auth-user-id"]')?.content;

if (authUserId && window.Echo) {
    window.Echo.private(`App.Models.User.${authUserId}`)
        .notification((notification) => {
            window.Livewire.dispatch('notification-received', { notification });
        });
}

/*
 |--------------------------------------------------------------------------
 | Éditeur Markdown du bilan d'activité
 |--------------------------------------------------------------------------
 | On utilise Toast UI Editor pour avoir une barre d'outils simple
 | (gras, italique, titres, listes, tableaux, liens, images...).
 | Le contenu Markdown est synchronisé avec le textarea Livewire caché.
 */
const bilanEditors = new WeakMap();

function initBilanEditors(root = document) {
    if (!root || typeof root.querySelectorAll !== 'function') {
        return;
    }

    root.querySelectorAll('[data-bilan-editor]').forEach((host) => {
        if (bilanEditors.has(host)) {
            return;
        }

        const inputId = host.dataset.input;
        const input = inputId ? document.getElementById(inputId) : null;
        const initialValue = host.dataset.initial ?? input?.value ?? '';

        const editor = new Editor({
            el: host,
            initialEditType: 'markdown',
            previewStyle: 'tab',
            height: '320px',
            initialValue,
            usageStatistics: false,
            hideModeSwitch: true,
            toolbarItems: [
                ['heading', 'bold', 'italic', 'strike'],
                ['quote', 'code', 'codeblock'],
                ['ul', 'ol', 'task'],
                ['table', 'image', 'link'],
                ['hr'],
            ],
        });

        bilanEditors.set(host, editor);

        editor.on('change', () => {
            const target = inputId ? document.getElementById(inputId) : null;

            if (!target) {
                return;
            }

            const value = editor.getMarkdown();

            if (target.value !== value) {
                target.value = value;
                target.dispatchEvent(new Event('input', { bubbles: true }));
            }
        });
    });
}

function destroyBilanEditors(root) {
    if (!root || root.nodeType !== 1) {
        return;
    }

    const hosts = [];

    if (root.matches('[data-bilan-editor]')) {
        hosts.push(root);
    }

    root.querySelectorAll?.('[data-bilan-editor]').forEach((host) => hosts.push(host));

    hosts.forEach((host) => {
        const editor = bilanEditors.get(host);

        if (editor) {
            editor.destroy();
            bilanEditors.delete(host);
        }
    });
}

function bootBilanEditors() {
    initBilanEditors();

    const observer = new MutationObserver((mutations) => {
        mutations.forEach((mutation) => {
            mutation.removedNodes.forEach((node) => destroyBilanEditors(node));
            mutation.addedNodes.forEach((node) => {
                if (node.nodeType !== 1) {
                    return;
                }

                if (node.matches('[data-bilan-editor]')) {
                    initBilanEditors(node.parentElement ?? document);
                } else {
                    initBilanEditors(node);
                }
            });
        });
    });

    observer.observe(document.body, { childList: true, subtree: true });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bootBilanEditors);
} else {
    bootBilanEditors();
}

document.addEventListener('livewire:navigated', () => initBilanEditors());
