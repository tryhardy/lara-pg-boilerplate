/**
 * Dropdown ".select" в панели фильтров (checkbox list): открытие/закрытие,
 * active на лейблах, заголовок по выбранным значениям.
 *
 * Скрипт безопасен для подключения на любых страницах: слушатели на document,
 * внутри коллбеков есть проверки на наличие нужной разметки.
 */

/** Отступ между триггером и выпадающим списком (совпадает с margin-top в select.css). */
const SELECT_DROPDOWN_GAP_PX = 8;

const clearSelectContentPosition = (contentEl) => {
    if (!(contentEl instanceof HTMLElement)) return;
    contentEl.style.top = '';
    contentEl.style.left = '';
    contentEl.style.marginTop = '';
};

/**
 * У `position: fixed` координаты top/left считаются от «контекста фиксации».
 * Если у предка есть transform/filter/perspective — это не окно, а тот предок
 * (например `.search__filters-modal-content`). Тогда нельзя подставлять сырые
 * значения из getBoundingClientRect() окна — смещение получается неверным.
 * Снимаем проблему: узнаём, куда в viewport попадает CSS top:0; left:0, и переводим желаемую точку в локальные px.
 */
const measureFixedPositioningViewportOrigin = (contentEl) => {
    const prevTop = contentEl.style.top;
    const prevLeft = contentEl.style.left;
    const prevMarginTop = contentEl.style.marginTop;

    contentEl.style.marginTop = '0';
    contentEl.style.top = '0px';
    contentEl.style.left = '0px';
    void contentEl.offsetHeight;
    const br = contentEl.getBoundingClientRect();

    contentEl.style.top = prevTop;
    contentEl.style.left = prevLeft;
    contentEl.style.marginTop = prevMarginTop;

    return { top: br.top, left: br.left };
};

/**
 * Фиксирует `.select__content` у нижнего края `.select__title`.
 * Если снизу не хватает места под список — показывает его сверху.
 */
const positionSelectContent = (contentEl, titleEl) => {
    if (!(contentEl instanceof HTMLElement) || !(titleEl instanceof HTMLElement)) return;
    if (!contentEl.classList.contains('active')) return;

    const titleRect = titleEl.getBoundingClientRect();
    const maxHeightRaw = parseFloat(getComputedStyle(contentEl).maxHeight);
    const maxHeightPx =
        Number.isFinite(maxHeightRaw) && maxHeightRaw > 0 ? maxHeightRaw : 175;

    const height = Math.min(contentEl.scrollHeight, maxHeightPx);
    const viewportH = window.innerHeight;
    const fitsBelow = titleRect.bottom + SELECT_DROPDOWN_GAP_PX + height <= viewportH;
    const fitsAbove = titleRect.top - SELECT_DROPDOWN_GAP_PX - height >= 0;

    let topVp;
    if (fitsBelow) {
        topVp = titleRect.bottom + SELECT_DROPDOWN_GAP_PX;
    } else if (fitsAbove) {
        topVp = titleRect.top - SELECT_DROPDOWN_GAP_PX - height;
    } else {
        const spaceBelow = viewportH - titleRect.bottom - SELECT_DROPDOWN_GAP_PX;
        const spaceAbove = titleRect.top - SELECT_DROPDOWN_GAP_PX;
        if (spaceBelow >= spaceAbove) {
            topVp = Math.min(
                titleRect.bottom + SELECT_DROPDOWN_GAP_PX,
                viewportH - SELECT_DROPDOWN_GAP_PX - height,
            );
            topVp = Math.max(SELECT_DROPDOWN_GAP_PX, topVp);
        } else {
            topVp = Math.max(SELECT_DROPDOWN_GAP_PX, titleRect.top - SELECT_DROPDOWN_GAP_PX - height);
            topVp = Math.min(topVp, viewportH - SELECT_DROPDOWN_GAP_PX - height);
        }
    }

    let leftVp = titleRect.left;
    const width = contentEl.getBoundingClientRect().width;
    const viewportW = window.innerWidth;
    if (leftVp + width > viewportW - SELECT_DROPDOWN_GAP_PX) {
        leftVp = Math.max(SELECT_DROPDOWN_GAP_PX, viewportW - SELECT_DROPDOWN_GAP_PX - width);
    }

    const fixedOrigin = measureFixedPositioningViewportOrigin(contentEl);

    contentEl.style.marginTop = '0';
    contentEl.style.top = `${Math.round(topVp - fixedOrigin.top)}px`;
    contentEl.style.left = `${Math.round(leftVp - fixedOrigin.left)}px`;
};

let repositionOpenSelectsRaf = 0;
const scheduleRepositionOpenSelects = () => {
    if (repositionOpenSelectsRaf) return;
    repositionOpenSelectsRaf = requestAnimationFrame(() => {
        repositionOpenSelectsRaf = 0;
        document.querySelectorAll('.select__content.active').forEach((openEl) => {
            if (!(openEl instanceof HTMLElement)) return;
            const root = openEl.closest('.select');
            const title = root?.querySelector('.select__title');
            if (title instanceof HTMLElement) {
                positionSelectContent(openEl, title);
            }
        });
    });
};

/** Синхронизация активного состояния лейбла checkbox */
const syncCheckboxLabelActive = (checkbox) => {
    if (!(checkbox instanceof HTMLInputElement)) return;
    if (checkbox.type !== 'checkbox') return;

    const label = checkbox.closest('label');
    if (!label) return;

    label.classList.toggle('active', checkbox.checked);
};

/** Текст для заголовка селекта: только подпись, без счётчика и прочего в label */
const getCheckboxLabelText = (labelEl) => {
    if (!(labelEl instanceof HTMLLabelElement)) return '';
    const titleEl = labelEl.querySelector('.select__option-title');
    const raw = titleEl ? titleEl.textContent : labelEl.textContent;
    return String(raw ?? '').replace(/\s+/g, ' ').trim();
};

/** Синхронизация заголовка одиночного селекта (.select--single) */
const syncSingleSelectTitle = (itemEl) => {
    if (!(itemEl instanceof Element) || !itemEl.classList.contains('select--single')) {
        return;
    }

    const titleEl = itemEl.querySelector('.select__title');
    const hidden = itemEl.querySelector('input[type="hidden"]');

    if (!(titleEl instanceof HTMLElement) || !(hidden instanceof HTMLInputElement)) {
        return;
    }

    const placeholder = String(titleEl.dataset.selectTitle ?? '').trim();
    const activeOption = itemEl.querySelector('[data-select-value].active');
    const label = activeOption?.querySelector('.select__option-title')?.textContent?.trim()
        ?? activeOption?.textContent?.trim()
        ?? '';

    titleEl.textContent = hidden.value !== '' && label !== '' ? label : placeholder;
};

const closeSingleSelect = (itemEl) => {
    if (!(itemEl instanceof Element)) {
        return;
    }

    const content = itemEl.querySelector('.select__content');

    if (content instanceof HTMLElement) {
        clearSelectContentPosition(content);
        content.classList.remove('active');
    }

    itemEl.classList.remove('active');
};

/** Синхронизация заголовка списка checkbox */
const syncCheckboxListTitle = (itemEl) => {
    if (!(itemEl instanceof Element)) return;

    const titleEl = itemEl.querySelector('.select__title');
    if (!(titleEl instanceof HTMLElement)) return;

    const base = String(titleEl.dataset.filterTitle ?? titleEl.textContent ?? '').trim();

    const values = Array.from(itemEl.querySelectorAll('input[type="checkbox"]:checked'))
        .map((cb) => cb.closest('label'))
        .filter((label) => label instanceof HTMLLabelElement)
        .map((label) => getCheckboxLabelText(label))
        .filter(Boolean);

    titleEl.textContent = values.length > 0 ? values.join(', ') : base;
};

const selectUiGlobalKey = '__laraClearSelectUi';

/**
 * Dropdown для "checkbox list" в панели фильтров.
 * При клике по заголовку `.select__title` разворачивает/сворачивает `.select__content`.
 */
const bindSelectUi = () => {
    window.addEventListener('resize', scheduleRepositionOpenSelects);
    document.addEventListener('scroll', scheduleRepositionOpenSelects, true);

    document.addEventListener('click', (e) => {
        const target = e.target;
        if (!(target instanceof Element)) return;

        document.querySelectorAll('.select__content.active').forEach((openEl) => {
            const parentItem = openEl.closest('.select');
            if (parentItem && parentItem.contains(target)) return;
            clearSelectContentPosition(openEl);
            openEl.classList.remove('active');
            if (parentItem) parentItem.classList.remove('active');
        });

        if (target.closest('.select__content')) {
            const singleRoot = target.closest('.select--single');

            if (singleRoot) {
                const option = target.closest('[data-select-value]');

                if (option instanceof HTMLElement) {
                    const value = option.dataset.selectValue ?? '';
                    const hidden = singleRoot.querySelector('input[type="hidden"]');

                    if (hidden instanceof HTMLInputElement && value !== '') {
                        hidden.value = value;
                        singleRoot.querySelectorAll('[data-select-value]').forEach((el) => {
                            el.classList.toggle('active', el === option);
                        });
                        syncSingleSelectTitle(singleRoot);
                        hidden.dispatchEvent(new Event('input', { bubbles: true }));
                    }

                    closeSingleSelect(singleRoot);
                }
            }

            return;
        }

        const title = target.closest('.select__title');
        if (title) {
            const itemFromTitle = title.closest('.select');
            const checkboxesFromTitle = itemFromTitle?.querySelector('.select__content');
            if (itemFromTitle && checkboxesFromTitle instanceof HTMLElement) {
                const willOpen = !checkboxesFromTitle.classList.contains('active');
                if (!willOpen) {
                    clearSelectContentPosition(checkboxesFromTitle);
                }
                itemFromTitle.classList.toggle('active', willOpen);
                checkboxesFromTitle.classList.toggle('active', willOpen);
                if (willOpen && title instanceof HTMLElement) {
                    requestAnimationFrame(() => {
                        positionSelectContent(checkboxesFromTitle, title);
                    });
                }
            }
            return;
        }

        const item = target.closest('.select');
        if (!item) return;

        const checkboxes = item.querySelector('.select__content');
        if (!(checkboxes instanceof HTMLElement)) return;

        const titleForPos = item.querySelector('.select__title');
        const willOpen = !item.classList.contains('active');
        if (!willOpen) {
            clearSelectContentPosition(checkboxes);
        }
        item.classList.toggle('active', willOpen);
        checkboxes.classList.toggle('active', willOpen);
        if (willOpen && titleForPos instanceof HTMLElement) {
            requestAnimationFrame(() => {
                positionSelectContent(checkboxes, titleForPos);
            });
        }
    });

    /** Синхронизация активного состояния лейбла checkbox */
    document.querySelectorAll('input[type="checkbox"]').forEach((el) => syncCheckboxLabelActive(el));

    /** Синхронизация активного состояния лейбла checkbox при изменении */
    document.addEventListener('change', (e) => {
        const target = e.target;
        if (!(target instanceof HTMLInputElement)) return;
        if (target.type !== 'checkbox') return;

        syncCheckboxLabelActive(target);

        const item = target.closest('.select');
        if (item) syncCheckboxListTitle(item);
    });

    document.querySelectorAll('.select').forEach((item) => {
        if (item.classList.contains('select--single')) {
            syncSingleSelectTitle(item);
        } else {
            syncCheckboxListTitle(item);
        }
    });
};

const g = typeof globalThis !== 'undefined' ? globalThis : window;
if (!g[selectUiGlobalKey]) {
    g[selectUiGlobalKey] = true;
    bindSelectUi();
}
