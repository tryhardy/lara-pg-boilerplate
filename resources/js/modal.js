/**
 * Универсальная модалка: data-modal-root, data-modal-loading, data-modal-close.
 *
 * @param {string} name — имя экземпляра (атрибут data-modal-root / data-modal-loading)
 */
export function getModalController(name) {
    const root = document.querySelector(`[data-modal-root="${name}"]`);
    const loading = document.querySelector(`[data-modal-loading="${name}"]`);

    if (!root) {
        return null;
    }

    const titleEl = root.querySelector('[data-modal-title]');
    const bodyEl = root.querySelector('[data-modal-body]');
    let activeTrigger = null;

    const setOpen = (open) => {
        root.hidden = !open;
        root.classList.toggle('is-active', open);
        document.documentElement.classList.toggle('modal-open', open);

        if (!open && activeTrigger) {
            activeTrigger.focus();
            activeTrigger = null;
        }
    };

    const setLoading = (isLoading) => {
        if (!loading) {
            return;
        }

        loading.hidden = !isLoading;
        loading.classList.toggle('is-active', isLoading);
        document.documentElement.classList.toggle('modal-loading-open', isLoading);

        if (activeTrigger) {
            activeTrigger.disabled = isLoading;
        }
    };

    const belongsToModal = (element) => {
        if (!element) {
            return false;
        }

        return Boolean(
            element.closest(`[data-modal-root="${name}"]`)
            || element.closest(`[data-modal-loading="${name}"]`),
        );
    };

    const bindClose = () => {
        document.addEventListener('click', (event) => {
            const closeTarget = event.target.closest('[data-modal-close]');

            if (!closeTarget || !belongsToModal(closeTarget)) {
                return;
            }

            setLoading(false);
            setOpen(false);
        });

        document.addEventListener('keydown', (event) => {
            if (event.key !== 'Escape') {
                return;
            }

            if (loading?.classList.contains('is-active')) {
                setLoading(false);

                return;
            }

            if (root.classList.contains('is-active')) {
                setOpen(false);
            }
        });
    };

    return {
        root,
        loading,
        titleEl,
        bodyEl,
        setOpen,
        setLoading,
        setActiveTrigger: (trigger) => {
            activeTrigger = trigger;
        },
        setTitle: (text) => {
            if (titleEl) {
                titleEl.textContent = text;
            }
        },
        setBodyHtml: (html) => {
            if (bodyEl) {
                bodyEl.innerHTML = html;
            }
        },
        focusClose: () => {
            root.querySelector('[data-modal-close]')?.focus();
        },
        bindClose,
    };
}
