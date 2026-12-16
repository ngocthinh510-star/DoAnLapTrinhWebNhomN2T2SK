/**
 * Client-side Form Validation (NH-02)
 * Hỗ trợ kiểm tra:
 * - Trường bắt buộc: thuộc tính `required` hoặc `data-required="true"` (chặn cả chuỗi toàn dấu cách)
 * - Định dạng ngày & khoảng ngày: `type="date"`, `data-date="true"`, `data-min-date`, `data-max-date`, `data-after="#start_date"`
 * - Kiểu số & khoảng giá trị: `type="number"`, `data-number="true"`, `min`, `max`
 * - Bật kiểm tra cho form bằng cách thêm class `needs-validation` hoặc thuộc tính `data-validate="true"`
 */
(function () {
    'use strict';

    const ISO_DATE_REGEX = /^\d{4}-\d{2}-\d{2}$/;

    function isValidISODate(value) {
        if (!ISO_DATE_REGEX.test(value)) {
            return false;
        }
        const parts = value.split('-').map(Number);
        const year = parts[0];
        const month = parts[1];
        const day = parts[2];
        const dateObj = new Date(year, month - 1, day);
        return (
            dateObj.getFullYear() === year &&
            dateObj.getMonth() === month - 1 &&
            dateObj.getDate() === day
        );
    }

    function getFieldLabel(field) {
        if (field.dataset.label) {
            return field.dataset.label.trim();
        }
        if (field.id) {
            const label = document.querySelector('label[for="' + CSS.escape(field.id) + '"]');
            if (label) {
                return label.textContent.replace('*', '').trim();
            }
        }
        const wrapper = field.closest('.mb-3, .col, .col-md-3, .col-md-4, .col-md-6, td');
        if (wrapper) {
            const label = wrapper.querySelector('label');
            if (label) {
                return label.textContent.replace('*', '').trim();
            }
        }
        return 'Trường này';
    }

    function getOrCreateFeedback(field) {
        const parent = field.parentElement;
        if (!parent) {
            return null;
        }
        let feedback = parent.querySelector('.invalid-feedback');
        if (!feedback) {
            feedback = document.createElement('div');
            feedback.className = 'invalid-feedback';
            parent.appendChild(feedback);
        }
        return feedback;
    }

    function setFieldError(field, message) {
        field.classList.add('is-invalid');
        field.classList.remove('is-valid');
        const feedback = getOrCreateFeedback(field);
        if (feedback) {
            feedback.textContent = message;
        }
    }

    function clearFieldError(field) {
        field.classList.remove('is-invalid');
        const feedback = field.parentElement
            ? field.parentElement.querySelector('.invalid-feedback')
            : null;
        if (feedback) {
            feedback.textContent = '';
        }
    }

    function validateField(field) {
        if (field.disabled || field.type === 'hidden' || field.type === 'submit' || field.type === 'button') {
            return true;
        }

        const rawValue = field.value ?? '';
        const value = rawValue.trim();
        const label = getFieldLabel(field);
        const isRequired = field.hasAttribute('required') || field.dataset.required === 'true';

        // 1. Kiểm tra trường bắt buộc (không chấp nhận chuỗi rỗng hoặc toàn dấu cách)
        if (isRequired && value === '') {
            setFieldError(field, field.dataset.msgRequired || (label + ' không được để trống.'));
            return false;
        }

        // Nếu không bắt buộc và đang để trống thì hợp lệ
        if (value === '') {
            clearFieldError(field);
            return true;
        }

        // 2. Kiểm tra kiểu ngày (YYYY-MM-DD) và mốc so sánh ngày
        if (field.type === 'date' || field.dataset.date === 'true') {
            if (!isValidISODate(value)) {
                setFieldError(field, field.dataset.msgDate || (label + ' phải đúng định dạng ngày hợp lệ (YYYY-MM-DD).'));
                return false;
            }
            if (field.dataset.minDate && isValidISODate(field.dataset.minDate) && value < field.dataset.minDate) {
                setFieldError(field, label + ' không được sớm hơn ngày ' + field.dataset.minDate + '.');
                return false;
            }
            if (field.dataset.maxDate && isValidISODate(field.dataset.maxDate) && value > field.dataset.maxDate) {
                setFieldError(field, label + ' không được muộn hơn ngày ' + field.dataset.maxDate + '.');
                return false;
            }
            if (field.dataset.after) {
                const startField = document.querySelector(field.dataset.after);
                if (startField && isValidISODate(startField.value.trim()) && value < startField.value.trim()) {
                    setFieldError(field, field.dataset.msgAfter || (label + ' phải lớn hơn hoặc bằng ngày bắt đầu.'));
                    return false;
                }
            }
        }

        // 3. Kiểm tra kiểu số và khoảng min / max (ví dụ điểm 0 - 10)
        if (field.type === 'number' || field.dataset.number === 'true') {
            const num = Number(value);
            if (Number.isNaN(num)) {
                setFieldError(field, field.dataset.msgNumber || (label + ' phải là một số hợp lệ.'));
                return false;
            }
            if (field.min !== '' && num < Number(field.min)) {
                setFieldError(field, label + ' phải lớn hơn hoặc bằng ' + field.min + '.');
                return false;
            }
            if (field.max !== '' && num > Number(field.max)) {
                setFieldError(field, label + ' không được vượt quá ' + field.max + '.');
                return false;
            }
        }

        clearFieldError(field);
        return true;
    }

    function bindFormValidation(form) {
        if (form.dataset.validationBound === 'true') {
            return;
        }
        form.dataset.validationBound = 'true';
        form.setAttribute('novalidate', 'novalidate');

        const fields = form.querySelectorAll('input, select, textarea');
        fields.forEach(function (field) {
            field.addEventListener('blur', function () {
                validateField(field);
            });
            field.addEventListener('input', function () {
                if (field.classList.contains('is-invalid')) {
                    validateField(field);
                }
            });
            field.addEventListener('change', function () {
                validateField(field);
            });
        });

        form.addEventListener('submit', function (event) {
            let isFormValid = true;
            let firstInvalidField = null;

            const currentFields = form.querySelectorAll('input, select, textarea');
            currentFields.forEach(function (field) {
                if (!validateField(field)) {
                    isFormValid = false;
                    if (!firstInvalidField) {
                        firstInvalidField = field;
                    }
                }
            });

            if (!isFormValid) {
                event.preventDefault();
                event.stopPropagation();
                if (firstInvalidField) {
                    firstInvalidField.focus();
                }
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        const forms = document.querySelectorAll('form.needs-validation, form[data-validate="true"]');
        forms.forEach(bindFormValidation);
    });

    window.AppValidation = {
        validateField: validateField,
        bindFormValidation: bindFormValidation
    };
})();