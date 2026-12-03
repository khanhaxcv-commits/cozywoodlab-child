(() => {
    'use strict';

    const catalogue = document.querySelector('[data-rental-catalogue]');
    if (catalogue) {
        const products = [...catalogue.querySelectorAll('[data-rental-product]')];
        const buttons = [...catalogue.querySelectorAll('[data-rental-filter]')];
        catalogue.addEventListener('click', (event) => {
            const button = event.target.closest('[data-rental-filter]');
            if (!button || !catalogue.contains(button)) return;
            const filter = button.dataset.rentalFilter;
            let count = 0;
            products.forEach((product) => {
                const visible = filter === 'all' || product.dataset.rentalGroups.split(' ').includes(filter);
                product.hidden = !visible;
                if (visible) count += 1;
            });
            buttons.forEach((item) => item.setAttribute('aria-pressed', String(item === button)));
            catalogue.querySelector('[data-rental-result]').textContent = `Hiển thị ${count} dòng máy.`;
        });
    }

    const consultation = document.querySelector('a[name="tu-van-thue-may"]')?.closest('.col-inner');
    if (!consultation) return;
    document.querySelectorAll('a[href="#tu-van-thue-may"]').forEach((button) => {
        button.addEventListener('click', () => {
            const device = consultation.querySelector('[name="rental-device"]');
            const plan = consultation.querySelector('[name="rental-package"]');
            if (device) {
                device.value = 'Máy photocopy';
                device.dispatchEvent(new Event('change', { bubbles: true }));
            }
            if (plan) plan.value = button.textContent.trim().replace(/^Tư vấn\s+/i, '');
            consultation.querySelector('[name="rental-phone"]')?.focus({ preventScroll: true });
        });
    });
})();
