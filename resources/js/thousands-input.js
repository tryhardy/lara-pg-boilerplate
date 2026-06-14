// Поля с классом js-thousands-input: видимый ввод с разбивкой тысяч пробелами;
// сырое число (только цифры) дублируется в скрытый input по data-hidden-target.
(function initThousandsInputs() {
    /**
     * Возвращает строку, содержащую только цифры из исходной строки.
     * Удаляет любые нецифровые символы (пробелы, разделители, знаки и т.п.).
     * @param {string} s
     * @returns {string}
     */
    function digitsOnly(s) {
        return s.replace(/\D/g, '');
    }

    /**
     * Форматирует строку цифр, вставляя пробелы как разделители тысяч.
     * Ожидает на вход только цифры; если строка пуста/ложная — возвращает пустую строку.
     * @param {string} digits
     * @returns {string}
     */
    function formatThousands(digits) {
        if (!digits) return '';
        return digits.replace(/\B(?=(\d{3})+(?!\d))/g, ' ');
    }

    /**
     * Считает количество цифр слева от указанного индекса в строке.
     * Используется для восстановления позиции каретки после форматирования.
     * @param {string} str
     * @param {number} index
     * @returns {number}
     */
    function countDigitsLeftOfIndex(str, index) {
        return digitsOnly(str.slice(0, index)).length;
    }

    /**
     * Возвращает позицию каретки (индекс в строке), которая должна стоять сразу
     * после n-й цифры в уже отформатированной строке.
     * Если n <= 0 — возвращает 0; если цифр меньше n — возвращает конец строки.
     * @param {string} formatted
     * @param {number} n
     * @returns {number}
     */
    function caretAfterNthDigit(formatted, n) {
        if (n <= 0) return 0;
        let c = 0;
        for (let i = 0; i < formatted.length; i++) {
            if (/\d/.test(formatted[i])) {
                c++;
                if (c === n) return i + 1;
            }
        }
        return formatted.length;
    }

    /**
     * Синхронизирует значение со скрытым input, чей id указан в data-hidden-target.
     * В hidden пишется "сырое" значение — только цифры, без форматирования.
     * @param {HTMLInputElement} input
     * @param {string} rawDigits
     * @returns {void}
     */
    function syncHidden(input, rawDigits) {
        const id = input.dataset.hiddenTarget;
        if (!id) return;
        const h = document.getElementById(id);
        if (h) h.value = rawDigits;
    }

    /**
     * Добавляет/убирает класс filled в зависимости от того, есть ли в поле цифры.
     * Используется для стилизации (например, label/обёртки) при непустом значении.
     * @param {HTMLInputElement} input
     * @returns {void}
     */
    function updateFilledClass(input) {
        if (digitsOnly(input.value) !== '') {
            input.classList.add('filled');
        } else {
            input.classList.remove('filled');
        }
    }

    /**
     * Применяет форматирование "разделение тысяч пробелами" к текущему значению input.
     * Сохраняет логическую позицию каретки относительно количества введённых цифр,
     * синхронизирует hidden (сырые цифры) и обновляет класс filled.
     * @param {HTMLInputElement} input
     * @returns {void}
     */
    function applyFormat(input) {
        const raw = digitsOnly(input.value);
        const newVal = formatThousands(raw);
        const pos = input.selectionStart ?? newVal.length;
        const digitsBefore = countDigitsLeftOfIndex(input.value, pos);
        input.value = newVal;
        const newPos = caretAfterNthDigit(newVal, digitsBefore);
        input.setSelectionRange(newPos, newPos);
        syncHidden(input, raw);
        updateFilledClass(input);
    }

    /**
     * На blur ограничивает значение по data-min / data-max (если заданы).
     * Работает с "сырым" числом (только цифры), затем снова форматирует и синхронизирует hidden.
     * Пустое значение оставляет пустым (и снимает filled).
     * @param {HTMLInputElement} input
     * @returns {void}
     */
    function clampOnBlur(input) {
        const min = input.dataset.min !== undefined ? Number(input.dataset.min) : NaN;
        const max = input.dataset.max !== undefined ? Number(input.dataset.max) : NaN;
        let raw = digitsOnly(input.value);
        if (raw === '') {
            syncHidden(input, '');
            updateFilledClass(input);
            return;
        }
        let n = Number(raw);
        if (!Number.isFinite(n)) n = 0;
        if (Number.isFinite(min) && n < min) n = min;
        if (Number.isFinite(max) && n > max) n = max;
        raw = String(n);
        input.value = formatThousands(raw);
        syncHidden(input, raw);
        updateFilledClass(input);
    }

    /**
     * Навешивает обработчики на input:
     * - input: форматирование тысяч + синхронизация hidden + сохранение каретки
     * - blur: приведение к диапазону data-min/data-max
     * Также при инициализации подтягивает значение из hidden (если оно задано).
     * @param {HTMLInputElement} input
     * @returns {void}
     */
    function bind(input) {
        input.addEventListener('input', () => applyFormat(input));
        input.addEventListener('blur', () => clampOnBlur(input));
        // data-hidden-target — id скрытого input (сырые цифры для формы)
        const id = input.dataset.hiddenTarget;
        if (id) {
            const h = document.getElementById(id);
            if (h?.value) {
                const raw = digitsOnly(h.value);
                input.value = formatThousands(raw);
            }
        }
        updateFilledClass(input);
    }

    document.querySelectorAll('input.js-thousands-input').forEach(bind); // маркер полей тысяч
})();
