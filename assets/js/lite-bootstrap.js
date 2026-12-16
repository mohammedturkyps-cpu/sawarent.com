// Lightweight replacement for Bootstrap JS (carousel + modal only).
(function () {
  'use strict';

  document.querySelectorAll('.carousel[data-bs-ride="carousel"]').forEach(function (carousel) {
    var items = Array.prototype.slice.call(carousel.querySelectorAll('.carousel-item'));
    var indicators = Array.prototype.slice.call(carousel.querySelectorAll('[data-bs-slide-to]'));
    if (!items.length) return;
    var index = 0;
    var timer = null;
    var interval = parseInt(carousel.getAttribute('data-bs-interval') || '5000', 10);

    function show(next) {
      index = (next + items.length) % items.length;
      items.forEach(function (item, i) { item.classList.toggle('active', i === index); });
      indicators.forEach(function (dot, i) { dot.classList.toggle('active', i === index); });
    }

    indicators.forEach(function (dot, i) {
      dot.addEventListener('click', function () { show(i); });
    });
    var prev = carousel.querySelector('[data-bs-slide="prev"]');
    var next = carousel.querySelector('[data-bs-slide="next"]');
    if (prev) prev.addEventListener('click', function () { show(index - 1); });
    if (next) next.addEventListener('click', function () { show(index + 1); });

    if ('IntersectionObserver' in window) {
      var observer = new IntersectionObserver(function (entries) {
        if (entries[0].isIntersecting) {
          if (!timer) timer = window.setInterval(function () { show(index + 1); }, interval);
        } else if (timer) {
          window.clearInterval(timer);
          timer = null;
        }
      }, { threshold: 0.1 });
      observer.observe(carousel);
    }
  });

  function closeModal(modal) {
    if (!modal) return;
    modal.classList.remove('show');
    modal.style.display = 'none';
    modal.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('modal-open');
    document.body.style.overflow = '';
  }

  function openModal(modal) {
    if (!modal) return;
    modal.classList.add('show');
    modal.style.display = 'block';
    modal.removeAttribute('aria-hidden');
    document.body.classList.add('modal-open');
    document.body.style.overflow = 'hidden';
  }

  document.addEventListener('click', function (event) {
    var dismiss = event.target.closest ? event.target.closest('[data-bs-dismiss="modal"]') : null;
    if (dismiss) closeModal(dismiss.closest('.modal'));
  });
  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') closeModal(document.querySelector('.modal.show'));
  });
})();
