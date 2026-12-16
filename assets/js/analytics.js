// Sawa Rent Car — lightweight conversion tracking (GA4 / dataLayer)
(function () {
  'use strict';

  function track(event, params) {
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push(Object.assign({ event: event }, params || {}));
  }

  document.addEventListener('click', function (e) {
    var el = e.target.closest('a, button');
    if (!el) return;

    var href = el.getAttribute('href') || '';
    if (href.indexOf('wa.me') !== -1 || el.classList.contains('btn-whatsapp') || el.classList.contains('pro-btn-wa') || el.classList.contains('seo-btn-wa')) {
      track('whatsapp_click', { place: el.closest('section, footer, header') ? (el.closest('section, footer, header').id || el.closest('section, footer, header').tagName.toLowerCase()) : 'other' });
      return;
    }
    if (href.indexOf('tel:') === 0) {
      track('phone_click', { place: el.closest('footer, header, section') ? 'contact' : 'other' });
      return;
    }
    if (el.id === 'navToggle' || el.classList.contains('deal-slide-btn') || el.classList.contains('wiz-next') || el.classList.contains('wiz-submit')) {
      track('booking_intent', { source: el.id || el.className });
    }
  }, true);

  document.addEventListener('submit', function (e) {
    var form = e.target;
    if (!form || !form.id) return;
    if (form.id === 'bookingForm' || form.id === 'dealBookingForm') {
      track('booking_submit', { form: form.id });
    }
  }, true);
})();
