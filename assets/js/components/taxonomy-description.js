(function () {
  'use strict';

  function initDescriptions() {
    document.querySelectorAll('.term-description').forEach(function (root, index) {
      if (root.hasAttribute('data-taxonomy-description')) {
        return;
      }

      const content = document.createElement('div');
      content.id = 'taxonomy-description-1794978238200-' + index;
      content.setAttribute('data-taxonomy-description-content', '');
      while (root.firstChild) {
        content.appendChild(root.firstChild);
      }
      root.appendChild(content);

      const controls = document.createElement('div');
      controls.className = 'div-1794978238200';
      controls.hidden = true;
      const button = document.createElement('button');
      button.type = 'button';
      button.className = 'button-1794978238200';
      button.setAttribute('aria-controls', content.id);
      controls.appendChild(button);
      root.appendChild(controls);
      root.setAttribute('data-taxonomy-description', '');

      let expanded = false;

      function render() {
        const style = getComputedStyle(root);
        const collapsedHeight = 600;

        const naturalHeight = content.getBoundingClientRect().height
          + parseFloat(style.paddingTop) + Math.max(70, parseFloat(style.paddingBottom))
          + parseFloat(style.borderTopWidth) + parseFloat(style.borderBottomWidth);
        const overflowing = naturalHeight > collapsedHeight;
        controls.hidden = !overflowing;
        root.dataset.taxonomyDescriptionOverflow = String(overflowing);
        root.dataset.taxonomyDescriptionCollapsed = String(overflowing && !expanded);
        button.setAttribute('aria-expanded', String(expanded));
        button.textContent = expanded ? 'Rút gọn' : 'Xem thêm';
      }

      button.addEventListener('click', function () {
        expanded = !expanded;
        render();

        // Khi rút nội dung dài, đưa người đọc về đầu mô tả thay vì nhảy xuống danh sách.
        if (!expanded) {
          const header = document.querySelector('#header');
          const offset = header ? header.getBoundingClientRect().height : 0;
          if (root.getBoundingClientRect().top < offset) {
            window.scrollTo({ top: Math.max(0, root.getBoundingClientRect().top + window.scrollY - offset - 16) });
          }
        }
      });

      // Mở nội dung nếu người dùng Tab tới một liên kết nằm ngoài vùng đang thu gọn.
      content.addEventListener('focusin', function (event) {
        if (!expanded && event.target.getBoundingClientRect().bottom > root.getBoundingClientRect().bottom - controls.offsetHeight) {
          expanded = true;
          render();
        }
      });

      render();
      if ('ResizeObserver' in window) {
        new ResizeObserver(render).observe(content);
      } else {
        window.addEventListener('resize', render);
        window.addEventListener('load', render, { once: true });
      }
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initDescriptions, { once: true });
  } else {
    initDescriptions();
  }
}());
