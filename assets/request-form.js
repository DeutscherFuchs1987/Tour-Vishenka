(function () {
  'use strict';

  var dialog = document.getElementById('requestModal');
  if (!dialog) return;

  var form = document.getElementById('requestForm');
  var successBlock = document.getElementById('requestSuccess');
  var alertBox = document.getElementById('requestFormAlert');
  var submitBtn = document.getElementById('requestSubmit');
  var nameInput = document.getElementById('reqName');
  var typeSelect = document.getElementById('reqType');
  var phoneField = document.getElementById('reqPhoneField');
  var phoneInput = document.getElementById('reqPhone');
  var telegramField = document.getElementById('reqTelegramField');
  var telegramInput = document.getElementById('reqTelegram');
  var directionSelect = document.getElementById('reqDirection');
  var questionInput = document.getElementById('reqQuestion');
  var agreementInput = document.getElementById('reqAgreement');

  var REMOTE_ENDPOINT = 'https://www.omsktour.ru/local/components/app/form/data.php';
  var SAME_ORIGIN_ENDPOINT = '/local/components/app/form/data.php';
  var FORM_KEY = 'e0432da499cf962e93645cf8cc0f58e6';
  var METRIKA_ID = 10094590;
  var sameOrigin = /(^|\.)omsktour\.ru$/i.test(window.location.hostname);

  var lastTrigger = null;
  var submitted = false;
  var loading = false;
  var submitLabel = submitBtn ? submitBtn.textContent : 'Отправить заявку';
  var phoneMask = '+7 (###) ###-##-##';

  function errorFor(code) {
    return dialog.querySelector('[data-error-for="' + code + '"]');
  }

  function setError(code, message) {
    var node = errorFor(code);
    if (node) node.textContent = message;
  }

  function clearErrors() {
    dialog.querySelectorAll('[data-error-for]').forEach(function (node) {
      node.textContent = '';
    });
    dialog.querySelectorAll('.request-field.has-error').forEach(function (field) {
      field.classList.remove('has-error');
    });
  }

  function markField(input) {
    if (!input) return;
    var field = input.closest('.request-field');
    if (field) field.classList.add('has-error');
  }

  function digitsOnly(value) {
    return String(value || '').replace(/\D/g, '');
  }

  function normalizePhone(value) {
    var digits = digitsOnly(value);
    if (digits.charAt(0) === '8') digits = '7' + digits.slice(1);
    if (digits.length === 10) digits = '7' + digits;
    return digits;
  }

  function formatPhone(value) {
    var digits = digitsOnly(value);
    if (!digits) return '';
    if (digits.charAt(0) === '8') digits = '7' + digits.slice(1);
    if (digits.charAt(0) !== '7') digits = '7' + digits;
    digits = digits.slice(0, 11);

    var out = '+7';
    if (digits.length > 1) out += ' (' + digits.slice(1, 4);
    if (digits.length >= 5) out += ') ' + digits.slice(4, 7);
    if (digits.length >= 8) out += '-' + digits.slice(7, 9);
    if (digits.length >= 10) out += '-' + digits.slice(9, 11);
    return out;
  }

  function updateContactFields() {
    var isTelegram = typeSelect.value === '257';
    if (phoneField) phoneField.hidden = isTelegram;
    if (telegramField) telegramField.hidden = !isTelegram;
    if (phoneInput) phoneInput.required = !isTelegram;
    if (telegramInput) telegramInput.required = isTelegram;
    setError('PHONE', '');
    setError('TELEGRAM', '');
    if (phoneField) phoneField.classList.remove('has-error');
    if (telegramField) telegramField.classList.remove('has-error');
  }

  function buildQuestion() {
    var direction = directionSelect ? directionSelect.value.trim() : '';
    var wishes = questionInput ? questionInput.value.trim() : '';
    var parts = [];

    if (direction) {
      parts.push('Направление: ' + direction + ' с кэшбэком 10%.');
    }
    if (wishes) {
      parts.push('Пожелания: ' + wishes);
    }

    return parts.join(' ') || 'Заявка с лендинга «ТурВишенка».';
  }

  function getUtmParams() {
    var params = {};
    var search = new URLSearchParams(window.location.search);
    ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content'].forEach(function (key) {
      var value = search.get(key);
      if (value) params[key] = value;
    });
    return params;
  }

  function validate() {
    clearErrors();
    var valid = true;
    var name = nameInput ? nameInput.value.trim() : '';

    if (name.length < 2) {
      setError('NAME', 'Укажите имя — минимум 2 символа');
      markField(nameInput);
      valid = false;
    } else if (!/^[А-Яа-яЁёA-Za-z\s-]+$/.test(name)) {
      setError('NAME', 'Имя может содержать буквы, пробел и дефис');
      markField(nameInput);
      valid = false;
    }

    if (typeSelect && typeSelect.value === '257') {
      var telegram = telegramInput ? telegramInput.value.trim() : '';
      if (telegram.length < 2) {
        setError('TELEGRAM', 'Укажите никнейм в Telegram');
        markField(telegramInput);
        valid = false;
      }
    } else {
      var phone = normalizePhone(phoneInput ? phoneInput.value : '');
      if (!/^7\d{10}$/.test(phone)) {
        setError('PHONE', 'Введите телефон в формате +7 (___) ___-__-__');
        markField(phoneInput);
        valid = false;
      }
    }

    if (agreementInput && !agreementInput.checked) {
      setError('AGREEMENT', 'Нужно согласие на обработку персональных данных');
      valid = false;
    }

    if (!valid) {
      var firstInvalid = dialog.querySelector('.request-field.has-error input, .request-field.has-error select, .request-field.has-error textarea');
      if (firstInvalid) {
        firstInvalid.focus();
      } else if (agreementInput) {
        agreementInput.focus();
      }
    }

    return valid;
  }

  function trackRequest() {
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push({
      event: 'turvishenka_request',
      page: 'turvishenka',
      direction: directionSelect ? directionSelect.value : ''
    });
    if (window.ym) {
      try { window.ym(METRIKA_ID, 'reachGoal', 'turvishenka_request'); } catch (e) {}
    }
  }

  function resetForm() {
    if (!form) return;
    form.reset();
    form.hidden = false;
    if (successBlock) successBlock.hidden = true;
    if (alertBox) {
      alertBox.hidden = true;
      alertBox.textContent = '';
    }
    clearErrors();
    updateContactFields();
    submitted = false;
  }

  function openModal(trigger) {
    lastTrigger = trigger || null;
    if (submitted) resetForm();
    if (typeof dialog.showModal === 'function') {
      dialog.showModal();
    } else {
      dialog.setAttribute('open', '');
    }
    document.body.classList.add('modal-open');
    window.setTimeout(function () {
      if (nameInput) nameInput.focus();
    }, 50);
  }

  function handleClosed() {
    document.body.classList.remove('modal-open');
    if (submitted) resetForm();
    if (lastTrigger && typeof lastTrigger.focus === 'function') {
      lastTrigger.focus();
    }
    lastTrigger = null;
  }

  function closeModal() {
    if (typeof dialog.close === 'function' && dialog.open) {
      dialog.close();
    } else {
      dialog.removeAttribute('open');
      handleClosed();
    }
  }

  document.querySelectorAll('[data-open-request]').forEach(function (trigger) {
    trigger.addEventListener('click', function (event) {
      event.preventDefault();
      openModal(trigger);
    });
  });

  dialog.querySelectorAll('[data-close-request]').forEach(function (button) {
    button.addEventListener('click', closeModal);
  });

  dialog.addEventListener('click', function (event) {
    if (event.target === dialog) closeModal();
  });

  dialog.addEventListener('close', handleClosed);

  if (typeSelect) {
    typeSelect.addEventListener('change', updateContactFields);
  }

  if (phoneInput) {
    phoneInput.setAttribute('placeholder', '+7 (___) ___-__-__');
    phoneInput.addEventListener('input', function () {
      phoneInput.value = formatPhone(phoneInput.value);
    });
  }

  if (telegramInput) {
    telegramInput.addEventListener('input', function () {
      if (telegramInput.value.trim()) setError('TELEGRAM', '');
    });
  }

  if (agreementInput) {
    agreementInput.addEventListener('change', function () {
      if (agreementInput.checked) setError('AGREEMENT', '');
    });
  }

  if (form) {
    form.addEventListener('submit', function (event) {
      event.preventDefault();
      if (loading || !validate()) return;

      var type = typeSelect ? typeSelect.value : '256';
      var name = nameInput ? nameInput.value.trim() : '';
      var phone = type === '257' ? '' : '+' + normalizePhone(phoneInput ? phoneInput.value : '');
      var telegram = type === '257' && telegramInput ? telegramInput.value.trim() : '';
      var formData = new FormData();

      formData.append('TYPE', type);
      formData.append('NAME', name);
      formData.append('PHONE', phone);
      formData.append('TELEGRAM', telegram);
      formData.append('QUESTION', buildQuestion());
      formData.append('AGREEMENT', 'true');
      formData.append('PAGE', 'ТурВишенка');
      formData.append('PAGE_URL', window.location.href);

      var utm = getUtmParams();
      Object.keys(utm).forEach(function (key) {
        formData.append(key, utm[key]);
      });

      formData.append('formId', '12');
      formData.append('formType', 'request-order');
      formData.append('action', 'submitForm');
      formData.append('key', FORM_KEY);

      loading = true;
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Отправляем…';
      }
      if (alertBox) alertBox.hidden = true;

      var request = sameOrigin
        ? fetch(SAME_ORIGIN_ENDPOINT, { method: 'POST', body: formData, credentials: 'same-origin' })
        : fetch(REMOTE_ENDPOINT, { method: 'POST', mode: 'no-cors', body: formData });

      request.then(function (response) {
        if (!sameOrigin) return null;
        return response.json();
      }).then(function (data) {
        if (sameOrigin && (!data || data.status !== 'success')) {
          throw new Error((data && data.message) || 'Не удалось отправить заявку');
        }

        submitted = true;
        if (form) form.hidden = true;
        if (successBlock) successBlock.hidden = false;
        dialog.scrollTop = 0;
        trackRequest();
      }).catch(function () {
        if (alertBox) {
          alertBox.textContent = 'Не удалось отправить заявку. Попробуйте ещё раз или позвоните нам: +7 (3812) 43-38-38.';
          alertBox.hidden = false;
        }
      }).finally(function () {
        loading = false;
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.textContent = submitLabel;
        }
      });
    });
  }

  updateContactFields();
})();
