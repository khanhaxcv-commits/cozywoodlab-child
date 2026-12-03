(() => {
  const widgets = document.querySelectorAll(
    '.wpcf7 .wpcf7-turnstile.cf-turnstile:not([data-size="compact"])',
  );

  if (!widgets.length || !window.ResizeObserver) return;

  const observer = new ResizeObserver((entries) => {
    for (const { target: widget, contentRect } of entries) {
      if (contentRect.width === 0) continue;

      // Flexible vẫn có chiều rộng tối thiểu 300 px.
      const size = contentRect.width >= 300 ? 'flexible' : 'normal';
      if ((widget.dataset.size || 'normal') === size) continue;

      if (!widget.firstElementChild) {
        widget.dataset.size = size;
        continue;
      }

      const api = window.turnstile;
      if (!api) continue;

      const options = {
        sitekey: widget.dataset.sitekey,
        size,
        'response-field-name': widget.dataset.responseFieldName,
      };

      for (const attribute of ['action', 'appearance', 'theme', 'language']) {
        if (widget.dataset[attribute]) options[attribute] = widget.dataset[attribute];
      }

      if (widget.dataset.tabindex !== undefined) options.tabindex = Number(widget.dataset.tabindex);

      api.remove(widget);
      widget.dataset.size = size;
      api.render(widget, options);
    }
  });

  widgets.forEach((widget) => observer.observe(widget));
})();
