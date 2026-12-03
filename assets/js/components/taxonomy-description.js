(function () {
  'use strict';

  function initDescriptions() {
    document.querySelectorAll('.term-description, .cvn-single-post .entry-content.single-page').forEach(function (root, index) {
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
      const isArticle = root.matches('.cvn-single-post .entry-content.single-page');

      function render() {
        const style = getComputedStyle(root);
        let collapsedHeight = 600;
        const toc = isArticle ? content.querySelector('#ez-toc-container') : null;

        // Giữ trọn mục lục và một phần nội dung đầu tiên ở trạng thái thu gọn.
        if (toc && toc.getBoundingClientRect().height > 0) {
          collapsedHeight = Math.max(collapsedHeight, toc.getBoundingClientRect().bottom - root.getBoundingClientRect().top + 240 + 70);
        }
        if (isArticle) {
          root.style.setProperty('--taxonomy-description-collapsed-height', collapsedHeight + 'px');
        }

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

      if (isArticle) {
        function getHashTarget(hash) {
          if (!hash || hash === '#') {
            return null;
          }
          let id = hash.slice(1);
          try {
            id = decodeURIComponent(id);
          } catch (error) {
            // Giữ ID gốc nếu liên kết chứa dấu phần trăm không hợp lệ.
          }
          const target = document.getElementById(id);
          return target && content.contains(target) ? target : null;
        }

        function openAndScroll(target, smooth) {
          expanded = true;
          render();
          requestAnimationFrame(function () {
            const header = document.querySelector('#header');
            const adminBar = document.querySelector('#wpadminbar');
            const adminOffset = adminBar && getComputedStyle(adminBar).position === 'fixed' ? adminBar.getBoundingClientRect().height : 0;
            const offset = (header ? header.getBoundingClientRect().height : 0) + adminOffset + 16;
            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            window.scrollTo({
              top: Math.max(0, target.getBoundingClientRect().top + window.scrollY - offset),
              behavior: smooth && !reduceMotion ? 'smooth' : 'instant'
            });
          });
        }

        // Chạy trước trình cuộn của TOC để mở bài và đo vị trí trên toàn bộ nội dung.
        document.addEventListener('click', function (event) {
          if (event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey || !(event.target instanceof Element)) {
            return;
          }
          const link = event.target.closest('a[href*="#"], a.ez-toc-link[data-href]');
          if (!link || (!content.contains(link) && !link.classList.contains('ez-toc-link'))) {
            return;
          }
          const url = new URL(link.getAttribute('data-href') || link.getAttribute('href'), window.location.href);
          if (url.origin !== location.origin || url.pathname !== location.pathname || url.search !== location.search) {
            return;
          }
          const target = getHashTarget(url.hash);
          if (!target) {
            return;
          }
          event.preventDefault();
          event.stopImmediatePropagation();
          if (location.hash !== url.hash) {
            history.pushState(history.state, '', url.hash);
          }
          openAndScroll(target, true);
        }, true);

        function openHashTarget() {
          const target = getHashTarget(location.hash);
          if (target) {
            openAndScroll(target, false);
          }
        }

        window.addEventListener('hashchange', openHashTarget);
        window.addEventListener('load', openHashTarget, { once: true });
        openHashTarget();
      }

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
