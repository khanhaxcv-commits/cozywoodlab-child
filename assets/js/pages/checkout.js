(function () {
  'use strict';

  // Sao chép mã đơn để khách dán vào nội dung chuyển tiền.
  document.addEventListener('click', function (event) {
    const button = event.target instanceof Element ? event.target.closest('.button-1796531000003') : null;
    if (!button || !navigator.clipboard) {
      return;
    }

    navigator.clipboard.writeText(button.getAttribute('data-copy') || '').then(function () {
      button.classList.add('is-copied');
      setTimeout(function () {
        button.classList.remove('is-copied');
      }, 1500);
    });
  });
}());
