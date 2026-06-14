/**
 * Универсальный toast: можно использовать как модуль (import { showToast }),
 * и как глобальную функцию (window.showToast) для любых скриптов.
 * Выводит красивую плашку с текстом ошибки
 */

export function showToast(message, { type = 'error', timeoutMs = 5000 } = {}) {
    const text = typeof message === 'string' ? message.trim() : String(message ?? '').trim();

    if (!text) {
        return;
    }

    let stack = document.querySelector('.js-app-toast-stack');

    if (!stack) {
        stack = document.createElement('div');
        stack.className = 'app-toast-stack js-app-toast-stack';
        stack.setAttribute('role', 'region');
        stack.setAttribute('aria-live', 'polite');
        stack.setAttribute('aria-label', 'Уведомления');
        document.body.appendChild(stack);
    }

    const toast = document.createElement('div');
    toast.className = `app-toast app-toast--${type}`;
    toast.setAttribute('role', 'status');
    toast.tabIndex = -1;

    const content = document.createElement('div');
    content.className = 'app-toast__content';
    content.textContent = text;

    const close = document.createElement('button');
    close.type = 'button';
    close.className = 'app-toast__close';
    close.setAttribute('aria-label', 'Закрыть');
    close.textContent = '×';

    const remove = () => {
        toast.classList.add('is-hiding');
        window.setTimeout(() => toast.remove(), 200);
    };

    close.addEventListener('click', remove);
    toast.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            event.preventDefault();
            remove();
        }
    });

    toast.appendChild(content);
    toast.appendChild(close);
    stack.appendChild(toast);

    // Ограничим количество одновременно видимых уведомлений
    const toasts = stack.querySelectorAll('.app-toast');
    if (toasts.length > 4) {
        toasts[0].remove();
    }

    if (timeoutMs > 0) {
        window.setTimeout(remove, timeoutMs);
    }
}

// Глобальная регистрация (если уже есть — не перетираем).
if (typeof window !== 'undefined') {
    window.showToast ??= showToast;
}

