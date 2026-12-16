// Sawa Rent Car — booking wizard: step navigation + live summary + WhatsApp prefill
(function () {
  'use strict';

  var isRTL = document.documentElement.dir === 'rtl';
  var PRICES = window.SAWA_PRICES || { day1: 150, day2: 290, day3: 390, day10: 900, day15: 1200, day20: 1600, day30: 2400 };

  function words(ar, en) { return isRTL ? ar : en; }

  function priceFor(days) {
    var tiers = [[1, PRICES.day1], [2, PRICES.day2], [3, PRICES.day3], [10, PRICES.day10], [15, PRICES.day15], [20, PRICES.day20], [30, PRICES.day30]];
    if (!days || days < 1) return 0;
    if (days >= 30) return PRICES.day30;
    var prev = tiers[0];
    for (var i = 0; i < tiers.length; i++) {
      var tier = tiers[i];
      if (days === tier[0]) return tier[1];
      if (days < tier[0]) {
        var ratio = (tier[1] - prev[1]) / (tier[0] - prev[0]);
        return Math.round(prev[1] + ratio * (days - prev[0]));
      }
      prev = tier;
    }
    return PRICES.day1 * days;
  }

  function steps(form) { return Array.prototype.slice.call(form.querySelectorAll('.wiz-step')); }

  function setStep(form, target) {
    var list = steps(form);
    if (!list.length) return;
    var total = list.length;
    var index = Math.max(1, Math.min(total, target));
    list.forEach(function (step, i) {
      var active = i + 1 === index;
      step.classList.toggle('is-active', active);
      step.classList.remove('has-error');
    });
    Array.prototype.forEach.call(form.querySelectorAll('[data-progress]'), function (item) {
      var n = parseInt(item.getAttribute('data-progress'), 10);
      item.classList.toggle('is-active', n === index);
      item.classList.toggle('is-done', n < index);
      if (n === index) { item.setAttribute('aria-current', 'step'); } else { item.removeAttribute('aria-current'); }
    });
    if (form.offsetParent !== null) {
      form.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
  }

  function validateStep(step) {
    var required = Array.prototype.slice.call(step.querySelectorAll('input[required], select[required], textarea[required]'));
    for (var i = 0; i < required.length; i++) {
      if (!required[i].checkValidity()) {
        step.classList.add('has-error');
        required[i].focus();
        required[i].reportValidity();
        return false;
      }
    }
    return true;
  }

  function daysBetween(start, end) {
    if (!start || !end) return 0;
    var a = new Date(start), b = new Date(end);
    var diff = Math.round((b - a) / 86400000);
    return diff > 0 ? diff : 0;
  }

  function refreshSummary(form) {
    var summary = form.querySelector('#wizSummary');
    if (!summary) return;
    var carSelect = form.querySelector('#carSelect');
    var car = carSelect && carSelect.value ? carSelect.options[carSelect.selectedIndex].text.split('—')[0].trim() : '—';
    var start = form.querySelector('[name="start_date"]');
    var end = form.querySelector('[name="end_date"]');
    var days = daysBetween(start && start.value, end && end.value);
    var total = days ? priceFor(days) : 0;

    var carEl = form.querySelector('#wizCar');
    var datesEl = form.querySelector('#wizDates');
    var totalEl = form.querySelector('#wizTotal');
    if (carEl) carEl.textContent = car;
    if (datesEl) datesEl.textContent = days ? days + ' ' + words('يوم', 'days') : '—';
    if (totalEl) totalEl.textContent = '₪' + total.toLocaleString();

    // Keep the WhatsApp CTA pre-filled with the current selection
    var wa = form.querySelector('.btn-whatsapp');
    if (wa && wa.dataset.baseHref === undefined) wa.dataset.baseHref = wa.href;
    if (wa && wa.dataset.baseHref) {
      var message = isRTL
        ? 'مرحباً، أرغب في حجز سيارة من سوى.\nالسيارة: ' + car + '\nالمدة: ' + (days ? days + ' يوم' : 'تحديد لاحقاً') + '\nالسعر التقديري: ₪' + total.toLocaleString()
        : 'Hello, I would like to book a car from Sawa.\nCar: ' + car + '\nDuration: ' + (days ? days + ' days' : 'to be confirmed') + '\nEstimated price: ₪' + total.toLocaleString();
      wa.href = wa.dataset.baseHref.split('?')[0] + '?text=' + encodeURIComponent(message);
    }
  }

  document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-next], [data-back]');
    if (!btn) return;
    var form = btn.closest('form.pro-wizard');
    if (!form) return;
    e.preventDefault();
    if (btn.hasAttribute('data-next')) {
      var current = btn.closest('.wiz-step');
      if (current && !validateStep(current)) return;
      setStep(form, parseInt(btn.getAttribute('data-next'), 10));
    } else {
      setStep(form, parseInt(btn.getAttribute('data-back'), 10));
    }
  });

  document.addEventListener('DOMContentLoaded', function () {
    Array.prototype.forEach.call(document.querySelectorAll('form.pro-wizard'), function (form) {
      refreshSummary(form);
      Array.prototype.forEach.call(form.querySelectorAll('input, select, textarea'), function (field) {
        field.addEventListener('change', function () { refreshSummary(form); });
        field.addEventListener('input', function () { refreshSummary(form); });
      });
      // Validate every step before sending because hidden steps are not checked natively
      form.addEventListener('submit', function (e) {
        var list = steps(form);
        for (var i = 0; i < list.length; i++) {
          setStep(form, i + 1);
          if (!validateStep(list[i])) {
            e.preventDefault();
            return;
          }
        }
      });
    });

    // Reset the modal wizard every time a deal opens it
    var modalForm = document.getElementById('dealBookingForm');
    var originalOpen = window.openBookingModal;
    if (modalForm && typeof originalOpen === 'function') {
      window.openBookingModal = function () {
        setStep(modalForm, 1);
        return originalOpen.apply(this, arguments);
      };
    }
  });
})();
