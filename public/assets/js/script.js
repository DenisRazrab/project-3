document.addEventListener('DOMContentLoaded', function () {
    // Маска телефона: поле получает единый формат 8(XXX)XXX-XX-XX
    var phoneInputs = document.querySelectorAll('[data-phone-mask]');

    function formatPhone(value) {
        var digits = value.replace(/\D/g, '').slice(0, 11);

        if (digits.length > 0 && digits[0] !== '8') {
            digits = '8' + digits.slice(1);
        }

        var result = '';
        if (digits.length > 0) result += digits[0];
        if (digits.length > 1) result += '(' + digits.slice(1, 4);
        if (digits.length >= 4) result += ')';
        if (digits.length > 4) result += digits.slice(4, 7);
        if (digits.length > 7) result += '-' + digits.slice(7, 9);
        if (digits.length > 9) result += '-' + digits.slice(9, 11);

        return result;
    }

    phoneInputs.forEach(function (input) {
        input.addEventListener('input', function () {
            input.value = formatPhone(input.value);
        });
    });

    // Проверка формы в браузере: помогает пользователю заметить ошибку до отправки
    var forms = document.querySelectorAll('[data-validate]');

    function clearError(field) {
        field.classList.remove('is-invalid');
        var box = field.parentElement.querySelector('.field-error');
        if (box) box.textContent = '';
    }

    function showError(field, message) {
        field.classList.add('is-invalid');
        var box = field.parentElement.querySelector('.field-error');

        if (!box) {
            box = document.createElement('div');
            box.className = 'field-error';
            field.parentElement.appendChild(box);
        }

        box.textContent = message;
    }

    function isRuDate(value) {
        return /^\d{2}\.\d{2}\.\d{4}$/.test(value);
    }

    function validateField(field) {
        var value = field.value.trim();
        var label = field.getAttribute('data-label') || 'Поле';
        clearError(field);

        if (field.hasAttribute('required') && value === '') {
            showError(field, label + ' обязательно для заполнения');
            return false;
        }

        if (field.hasAttribute('data-email') && value !== '' && !/^\S+@\S+\.\S+$/.test(value)) {
            showError(field, 'Введите корректный адрес электронной почты');
            return false;
        }

        if (field.hasAttribute('data-date-ru') && value !== '' && !isRuDate(value)) {
            showError(field, 'Введите дату в формате ДД.ММ.ГГГГ');
            return false;
        }

        var minLength = Number(field.getAttribute('data-min-length'));
        if (minLength && value.length < minLength) {
            showError(field, label + ' должно содержать не менее ' + minLength + ' символов');
            return false;
        }

        var pattern = field.getAttribute('data-pattern');
        if (pattern && value !== '' && !(new RegExp(pattern)).test(value)) {
            showError(field, field.getAttribute('data-pattern-message') || 'Проверьте формат поля');
            return false;
        }

        return true;
    }

    forms.forEach(function (form) {
        var fields = form.querySelectorAll('input, select, textarea');

        fields.forEach(function (field) {
            field.addEventListener('input', function () {
                validateField(field);
            });
        });

        form.addEventListener('submit', function (event) {
            var isValid = true;

            fields.forEach(function (field) {
                if (!validateField(field)) isValid = false;
            });

            if (!isValid) event.preventDefault();
        });
    });

    // Фильтрация HTML-таблицы: подходит для небольших списков в админ-панели
    var filters = document.querySelectorAll('[data-table-filter]');

    function normalize(text) {
        return String(text || '').toLowerCase().replace(/ё/g, 'е').trim();
    }

    filters.forEach(function (input) {
        var table = document.querySelector(input.getAttribute('data-table-filter'));
        if (!table) return;

        input.addEventListener('input', function () {
            var query = normalize(input.value);
            var rows = table.querySelectorAll('tbody tr');

            rows.forEach(function (row) {
                var text = normalize(row.textContent);
                row.hidden = query !== '' && text.indexOf(query) === -1;
            });
        });
    });

    // Поле причины показывается только для статуса, где нужна причина отмены
    var statusSelects = document.querySelectorAll('[data-status-select]');

    statusSelects.forEach(function (select) {
        var form = select.closest('form');
        var reasonBlock = form ? form.querySelector('[data-reason-block]') : null;
        var reasonInput = form ? form.querySelector('[data-reason-input]') : null;

        function updateReasonVisibility() {
            var option = select.options[select.selectedIndex];
            var needReason = option && option.hasAttribute('data-requires-reason');

            if (reasonBlock) reasonBlock.hidden = !needReason;
            if (reasonInput) reasonInput.required = needReason;
        }

        select.addEventListener('change', updateReasonVisibility);
        updateReasonVisibility();
    });

    // Всплывающие сообщения можно скрывать автоматически через data-flash
    var messages = document.querySelectorAll('[data-flash]');

    messages.forEach(function (message) {
        var delay = Number(message.getAttribute('data-flash')) || 4000;

        setTimeout(function () {
            message.classList.add('is-hiding');

            setTimeout(function () {
                message.remove();
            }, 300);
        }, delay);
    });
});