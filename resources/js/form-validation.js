const EMAIL_PATTERN = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
const INN_PATTERN = /^\d{10}(\d{2})?$/;

/** @typedef {{ wrapAttr: string, inputAttr: string, errorAttr: string, configAttr: string }} FormValidationSelectors */

/** @typedef {{ name: string, label?: string, rules?: string[], registerOnly?: boolean }} FormValidationField */

/** @typedef {{
 *   requirePassword?: boolean,
 *   messages?: Record<string, string>,
 *   fields?: FormValidationField[],
 * }} FormValidationConfig */

/** @typedef {{
 *   selectors?: Partial<FormValidationSelectors>,
 *   beforeValidate?: (form: HTMLElement, config: FormValidationConfig) => boolean,
 *   skipField?: (field: FormValidationField, form: HTMLElement, config: FormValidationConfig) => boolean,
 * }} FormValidationOptions */

export const DEFAULT_SELECTORS = {
    wrapAttr: 'data-field-wrap',
    inputAttr: 'data-field-input',
    errorAttr: 'data-field-error',
    configAttr: 'formValidation',
};

/**
 * @param {FormValidationSelectors} selectors
 */
const wrapSelector = (selectors) => `[${selectors.wrapAttr}]`;

/**
 * @param {FormValidationSelectors} selectors
 * @param {string} name
 */
const wrapByNameSelector = (selectors, name) => `[${selectors.wrapAttr}="${name}"]`;

/**
 * @param {string} template
 * @param {string} fieldLabel
 */
const formatMessage = (template, fieldLabel) => template.replace(':field', fieldLabel);

/**
 * @param {FormValidationSelectors} selectors
 * @param {HTMLElement} wrap
 */
const clearFieldError = (selectors, wrap) => {
    const input = wrap.querySelector(`[${selectors.inputAttr}]`);
    const error = wrap.querySelector(`[${selectors.errorAttr}]`);

    wrap.classList.remove('is-invalid');
    input?.classList.remove('is-invalid');
    input?.removeAttribute('aria-invalid');

    if (error) {
        error.textContent = '';
        error.hidden = true;
    }
};

/**
 * @param {FormValidationSelectors} selectors
 * @param {HTMLElement} wrap
 * @param {string} message
 */
const setFieldError = (selectors, wrap, message) => {
    const input = wrap.querySelector(`[${selectors.inputAttr}]`);
    const error = wrap.querySelector(`[${selectors.errorAttr}]`);

    wrap.classList.add('is-invalid');
    input?.classList.add('is-invalid');
    input?.setAttribute('aria-invalid', 'true');

    if (error) {
        error.textContent = message;
        error.hidden = false;
    }
};

/**
 * @param {Element} element
 * @returns {element is HTMLInputElement|HTMLTextAreaElement|HTMLSelectElement}
 */
const isFormField = (element) => element instanceof HTMLInputElement
    || element instanceof HTMLTextAreaElement
    || element instanceof HTMLSelectElement;

/**
 * @param {HTMLInputElement|HTMLTextAreaElement|HTMLSelectElement} input
 */
const getInputValue = (input) => input.value.trim();

/**
 * @param {HTMLElement} form
 * @param {FormValidationField} field
 * @param {HTMLInputElement|HTMLTextAreaElement|HTMLSelectElement} input
 * @param {Record<string, string>} messages
 * @param {HTMLInputElement|null} passwordInput
 */
const validateField = (form, field, input, messages, passwordInput) => {
    const value = getInputValue(input);
    const label = field.label ?? '';

    for (const rule of field.rules ?? []) {
        if (rule === 'required' && value === '') {
            return formatMessage(messages.required ?? '', label);
        }

        if (rule.startsWith('required_with:')) {
            const dependentName = rule.slice('required_with:'.length);
            const dependent = form.querySelector(`[name="${dependentName}"]`);

            if (isFormField(dependent) && getInputValue(dependent) !== '' && value === '') {
                return formatMessage(messages.required ?? '', label);
            }
        }

        if (rule.startsWith('required_if:')) {
            const [dependentName, expectedValue] = rule.slice('required_if:'.length).split(',');
            const dependent = form.querySelector(`[name="${dependentName}"]`);

            if (
                isFormField(dependent)
                && getInputValue(dependent) === (expectedValue ?? '')
                && value === ''
            ) {
                return formatMessage(messages.required ?? '', label);
            }
        }

        if (rule === 'email' && value !== '' && !EMAIL_PATTERN.test(value)) {
            return messages.email ?? '';
        }

        if (rule === 'inn' && value !== '' && !INN_PATTERN.test(value)) {
            return messages.inn ?? '';
        }

        if (rule === 'password_min' && value !== '' && value.length < 8) {
            return messages.password_min ?? '';
        }

        if (rule === 'password_confirmed') {
            const passwordValue = passwordInput ? getInputValue(passwordInput) : '';

            if (value !== '' && value !== passwordValue) {
                return messages.password_confirmed ?? '';
            }
        }
    }

    return null;
};

/**
 * @param {HTMLElement} form
 * @param {FormValidationSelectors} selectors
 */
const parseConfig = (form, selectors) => {
    try {
        return /** @type {FormValidationConfig} */ (JSON.parse(form.dataset[selectors.configAttr] ?? '{}'));
    } catch {
        return {};
    }
};

/**
 * @param {HTMLElement} form
 * @param {FormValidationOptions} [options]
 */
export const createFormValidator = (form, options = {}) => {
    const selectors = { ...DEFAULT_SELECTORS, ...options.selectors };

    const clearAllErrors = () => {
        form.querySelectorAll(wrapSelector(selectors)).forEach((wrap) => {
            clearFieldError(selectors, wrap);
        });
    };

    const validate = () => {
        const config = parseConfig(form, selectors);
        const messages = config.messages ?? {};
        const fields = config.fields ?? [];
        const requirePassword = Boolean(config.requirePassword);

        clearAllErrors();

        if (options.beforeValidate && !options.beforeValidate(form, config)) {
            return false;
        }

        let firstInvalidWrap = null;
        let isValid = true;
        const passwordInput = form.querySelector('[name="password"]');

        for (const field of fields) {
            if (options.skipField?.(field, form, config)) {
                continue;
            }

            if (field.registerOnly && !requirePassword) {
                continue;
            }

            if (field.registerOnly) {
                const registerWrap = form.querySelector(wrapByNameSelector(selectors, field.name));

                if (!registerWrap || registerWrap.hidden) {
                    continue;
                }
            }

            const input = form.querySelector(`[name="${field.name}"]`);

            if (!isFormField(input)) {
                continue;
            }

            const wrap = input.closest(wrapSelector(selectors));

            if (!wrap || wrap.hidden) {
                continue;
            }

            const errorMessage = validateField(
                form,
                field,
                input,
                messages,
                passwordInput instanceof HTMLInputElement ? passwordInput : null,
            );

            if (errorMessage) {
                setFieldError(selectors, wrap, errorMessage);
                isValid = false;

                if (!firstInvalidWrap) {
                    firstInvalidWrap = wrap;
                }
            }
        }

        if (firstInvalidWrap) {
            firstInvalidWrap.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        return isValid;
    };

    /**
     * @param {Record<string, string[]|string>|undefined} errors
     */
    const applyServerErrors = (errors) => {
        if (!errors || typeof errors !== 'object') {
            return false;
        }

        clearAllErrors();

        let firstInvalidWrap = null;
        let hasFieldErrors = false;

        for (const [fieldName, rawMessages] of Object.entries(errors)) {
            const messages = Array.isArray(rawMessages) ? rawMessages : [rawMessages];
            const message = messages.find((item) => typeof item === 'string' && item !== '');

            if (!message) {
                continue;
            }

            const wrap = form.querySelector(wrapByNameSelector(selectors, fieldName));

            if (wrap) {
                setFieldError(selectors, wrap, message);
                hasFieldErrors = true;

                if (!firstInvalidWrap) {
                    firstInvalidWrap = wrap;
                }
            }
        }

        if (firstInvalidWrap) {
            firstInvalidWrap.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        return hasFieldErrors;
    };

    const bindInputClearing = (onInput) => {
        form.querySelectorAll(`[${selectors.inputAttr}]`).forEach((input) => {
            const clear = () => {
                const wrap = input.closest(wrapSelector(selectors));

                if (wrap) {
                    clearFieldError(selectors, wrap);
                }

                onInput?.();
            };

            input.addEventListener('input', clear);

            if (input instanceof HTMLSelectElement) {
                input.addEventListener('change', clear);
            }
        });
    };

    return {
        validate,
        clearAllErrors,
        applyServerErrors,
        bindInputClearing,
    };
};

/**
 * Автоинициализация: формы с [data-form-validate] валидируются при submit.
 *
 * @param {ParentNode} [root]
 */
export const initFormValidation = (root = document) => {
    root.querySelectorAll('[data-form-validate]').forEach((element) => {
        if (!(element instanceof HTMLElement)) {
            return;
        }

        const validator = createFormValidator(element);

        validator.bindInputClearing();

        const onSubmit = (event) => {
            if (!validator.validate()) {
                event.preventDefault();
            }
        };

        if (element instanceof HTMLFormElement) {
            element.addEventListener('submit', onSubmit);
        } else {
            element.querySelector('form')?.addEventListener('submit', onSubmit);
        }
    });
};

document.addEventListener('DOMContentLoaded', () => {
    initFormValidation();
});
