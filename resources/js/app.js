function formatNominalDigits(value) {
    const raw = String(value ?? '').replace(/\D/g, '');
    if (!raw) {
        return '';
    }

    const normalized = raw.replace(/^0+(?=\d)/, '');

    return normalized.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

function parseNominalValue(value) {
    const raw = String(value ?? '').replace(/\D/g, '');

    return raw ? parseInt(raw, 10) : 0;
}

function formatNominalInput(input) {
    if (!input) {
        return;
    }

    const oldValue = input.value;
    const selectionStart = typeof input.selectionStart === 'number' ? input.selectionStart : oldValue.length;
    const digitsBeforeCursor = oldValue.slice(0, selectionStart).replace(/\D/g, '').length;
    const formatted = formatNominalDigits(oldValue);

    input.value = formatted;

    if (document.activeElement === input && typeof input.setSelectionRange === 'function') {
        let passedDigits = 0;
        let nextCursor = 0;

        while (nextCursor < formatted.length && passedDigits < digitsBeforeCursor) {
            if (/\d/.test(formatted[nextCursor])) {
                passedDigits++;
            }
            nextCursor++;
        }

        input.setSelectionRange(nextCursor, nextCursor);
    }
}

window.formatNominalDigits = formatNominalDigits;
window.parseNominalValue = parseNominalValue;
window.formatNominalInput = formatNominalInput;

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-nominal-input]').forEach((input) => {
        if (input.value) {
            input.value = formatNominalDigits(input.value);
        }
    });
});

document.addEventListener('input', (event) => {
    const target = event.target;
    if (target instanceof HTMLInputElement && target.hasAttribute('data-nominal-input')) {
        formatNominalInput(target);
    }
});

document.addEventListener('submit', (event) => {
    if (event.defaultPrevented) {
        return;
    }

    const form = event.target;
    if (!(form instanceof HTMLFormElement)) {
        return;
    }

    form.querySelectorAll('[data-nominal-input]').forEach((input) => {
        if (input instanceof HTMLInputElement && !input.disabled) {
            input.value = input.value.replace(/\D/g, '');
        }
    });
});
