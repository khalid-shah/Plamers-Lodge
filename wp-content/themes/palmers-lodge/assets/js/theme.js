document.addEventListener('DOMContentLoaded', function () {
  var toggle = document.querySelector('.pl-menu-toggle');
  var nav = document.querySelector('.pl-header__nav');
  var header = document.querySelector('.pl-header');

  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var open = nav.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  if (header && header.classList.contains('pl-header--home')) {
    var onScroll = function () {
      header.classList.toggle('is-stuck', window.scrollY > 24);
    };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  document.querySelectorAll('.pl-filters [data-filter]').forEach(function (button) {
    button.addEventListener('click', function () {
      var value = button.getAttribute('data-filter');
      var group = button.parentElement;
      group.querySelectorAll('[data-filter]').forEach(function (item) {
        item.classList.toggle('is-active', item === button);
      });
      document.querySelectorAll('[data-filter]').forEach(function (card) {
        if (card.matches('button, a')) return;
        card.hidden = !(value === 'all' || card.getAttribute('data-filter') === value);
      });
    });
  });

  document.querySelectorAll('[data-faq]').forEach(function (button) {
    button.addEventListener('click', function () {
      var value = button.getAttribute('data-faq');
      document.querySelectorAll('[data-faq]').forEach(function (item) {
        item.classList.toggle('is-active', item === button);
      });
      document.querySelectorAll('[data-faq-panel]').forEach(function (panel) {
        panel.classList.toggle('is-active', panel.getAttribute('data-faq-panel') === value);
      });
    });
  });

  var search = document.getElementById('pl-faq-search');
  if (search) {
    search.addEventListener('input', function () {
      var q = search.value.trim().toLowerCase();
      document.querySelectorAll('[data-faq-text]').forEach(function (item) {
        item.hidden = q !== '' && item.getAttribute('data-faq-text').indexOf(q) === -1;
        if (q !== '') item.closest('[data-faq-panel]').classList.add('is-active');
      });
    });
  }

  var message = document.querySelector('.pl-contact__form textarea');
  var count = document.querySelector('.pl-contact__count');
  if (message && count) {
    message.addEventListener('input', function () {
      count.textContent = message.value.length + '/1000';
    });
  }
});
