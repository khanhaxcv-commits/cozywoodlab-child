(function () {
    'use strict';

    // ID là ID sản phẩm trên host. PHP giữ key và gọi WooCommerce v3.
    // Trình duyệt chỉ nhận { success, data: { id, name, thong_so } } đã lọc HTML.
    const AJAX_URL = window.cvnRentalSpecs?.ajaxUrl || '/wp-admin/admin-ajax.php';
    const REQUEST_TIMEOUT = 15000;

    function initRentalSpecs() {
        const rows = document.querySelectorAll('.rental-table tbody tr[data-product-id]');

        if (!rows.length || document.getElementById('cvn-rental-specs-dialog')) {
            return;
        }

        const dialog = document.createElement('dialog');
        dialog.id = 'cvn-rental-specs-dialog';
        dialog.className = 'cvn-rental-specs';
        dialog.setAttribute('aria-labelledby', 'cvn-rental-specs-title');
        dialog.innerHTML = `
            <div class="cvn-rental-specs__panel">
                <header class="cvn-rental-specs__header">
                    <div>
                        <p class="cvn-rental-specs__eyebrow">Thông số kỹ thuật</p>
                        <h2 id="cvn-rental-specs-title"></h2>
                    </div>
                    <button type="button" class="cvn-rental-specs__close" aria-label="Đóng thông số">×</button>
                </header>
                <div class="cvn-rental-specs__body" aria-live="polite"></div>
            </div>`;
        document.body.appendChild(dialog);

        const title = dialog.querySelector('h2');
        const body = dialog.querySelector('.cvn-rental-specs__body');
        const closeButton = dialog.querySelector('.cvn-rental-specs__close');
        const cache = new Map();
        let controller = null;
        let requestVersion = 0;
        let trigger = null;

        function renderSpecs(data) {
            if (typeof data.name === 'string' && data.name.trim()) {
                title.textContent = data.name;
            }

            body.innerHTML = data.html;
            if (!body.textContent.trim() && !body.querySelector('img, table')) {
                body.textContent = 'Thông số đang được cập nhật.';
            }
        }

        async function loadSpecs(button) {
            const productId = button.dataset.productId;
            const version = ++requestVersion;

            if (controller) {
                controller.abort();
                controller = null;
            }

            trigger = button;
            title.textContent = button.dataset.productName;
            body.removeAttribute('aria-busy');
            if (!dialog.open) {
                dialog.showModal();
            }

            if (cache.has(productId)) {
                renderSpecs(cache.get(productId));
                return;
            }

            body.textContent = 'Đang tải thông số…';
            body.setAttribute('aria-busy', 'true');
            const currentController = new AbortController();
            controller = currentController;
            const timeout = window.setTimeout(() => currentController.abort(), REQUEST_TIMEOUT);

            try {
                const url = new URL(AJAX_URL, window.location.href);
                url.searchParams.set('action', 'cvn_rental_product_specs');
                url.searchParams.set('product_id', productId);
                const response = await fetch(url.toString(), {
                    method: 'GET',
                    mode: 'same-origin',
                    credentials: 'omit',
                    headers: { Accept: 'application/json' },
                    signal: currentController.signal
                });

                if (!response.ok) {
                    throw new Error('HTTP ' + response.status);
                }

                const result = await response.json();
                const data = result?.data;
                if (!result?.success || !data || String(data.id) !== productId) {
                    throw new Error('Invalid product specs response');
                }

                const html = data.thong_so;
                if (typeof html !== 'string') {
                    throw new Error('Missing thong_so in product specs response');
                }

                if (version !== requestVersion || !dialog.open) {
                    return;
                }

                const specs = { name: data.name, html: html };
                cache.set(productId, specs);
                renderSpecs(specs);
            } catch (error) {
                if (version !== requestVersion || !dialog.open) {
                    return;
                }

                body.textContent = 'Không tải được thông số. Vui lòng thử lại.';
                const retry = document.createElement('button');
                retry.type = 'button';
                retry.className = 'cvn-rental-specs__retry';
                retry.textContent = 'Thử lại';
                retry.addEventListener('click', () => loadSpecs(button));
                body.appendChild(retry);
            } finally {
                window.clearTimeout(timeout);
                if (version === requestVersion) {
                    controller = null;
                    body.removeAttribute('aria-busy');
                }
            }
        }

        closeButton.addEventListener('click', () => dialog.close());
        dialog.addEventListener('click', (event) => {
            if (event.target === dialog) {
                const rect = dialog.getBoundingClientRect();
                if (event.clientX < rect.left || event.clientX > rect.right
                    || event.clientY < rect.top || event.clientY > rect.bottom) {
                    dialog.close();
                }
            }
        });
        dialog.addEventListener('close', () => {
            ++requestVersion;
            if (controller) {
                controller.abort();
                controller = null;
            }
            body.removeAttribute('aria-busy');
            if (trigger && trigger.isConnected) {
                trigger.focus();
            }
        });

        rows.forEach((row) => {
            const productId = row.dataset.productId.trim();
            const nameCell = row.cells[1];
            if (!/^[1-9]\d*$/.test(productId) || !nameCell
                || nameCell.querySelector('.cvn-rental-specs-link')) {
                return;
            }

            const productName = nameCell.textContent.trim();
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'cvn-rental-specs-link';
            button.textContent = 'Xem thông số';
            button.dataset.productId = productId;
            button.dataset.productName = productName;
            button.setAttribute('aria-label', 'Xem thông số ' + productName);
            button.setAttribute('aria-haspopup', 'dialog');
            button.setAttribute('aria-controls', dialog.id);
            button.addEventListener('click', () => loadSpecs(button));
            nameCell.appendChild(button);
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initRentalSpecs, { once: true });
    } else {
        initRentalSpecs();
    }
}());
