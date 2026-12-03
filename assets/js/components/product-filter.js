document.addEventListener("DOMContentLoaded", function () {
  const root = document.querySelector(".product-filter-wrapper");
  const results = document.querySelector("#product-filter-results");

  if (!root || !results) {
    return;
  }

  const resultsContent = results.querySelector(".product-filter-results__content");
  const loading = results.querySelector(".product-filter-loading");
  const drawer = root.querySelector(".filter-drawer");
  const overlay = root.querySelector(".filter-drawer-overlay");
  const openButton = root.querySelector(".open-filter-drawer");
  const closeButton = root.querySelector(".close-filter-drawer");
  const applyMobileButton = root.querySelector(".apply-mobile-filter");
  const clearMobileButton = root.querySelector(".clear-mobile-filter");
  const clearDesktopButton = root.querySelector(".clear-desktop-filter");
  const mobileOrdering = root.querySelector(".mobile-ordering-select");
  const desktopOrdering = root.querySelector(".product-filter-ordering-select");
  const categoryId = results.dataset.categoryId || "";
  const perPage = Math.max(1, parseInt(results.dataset.perPage || "12", 10) || 12);
  const defaultOrderby = root.dataset.defaultOrderby || results.dataset.defaultOrderby || "menu_order";
  const queryPrefix = root.dataset.queryPrefix
    || (window.productFilterAjax && productFilterAjax.queryPrefix)
    || "cs_";
  const printSpeedTaxonomy = "pa_toc-do-in";
  let activeController = null;
  let drawerTrigger = null;

  function syncViewportHeight() {
    const height = window.visualViewport ? window.visualViewport.height : window.innerHeight;

    if (height > 0) {
      document.documentElement.style.setProperty("--filter-viewport-height", Math.round(height) + "px");
    }
  }

  function getFiltersFromURL(url) {
    const filters = {};

    url.searchParams.forEach(function (value, key) {
      if (queryPrefix && key.startsWith(queryPrefix)) {
        filters[key.slice(queryPrefix.length)] = value;
      } else if (key.startsWith("filter_")) {
        filters[key.slice(7)] = value;
      }
    });

    return filters;
  }

  function getOrderbyFromURL(url) {
    return url.searchParams.get("orderby") || defaultOrderby;
  }

  function collectFilters(selector) {
    const filters = {};
    const container = root.querySelector(selector);

    if (!container) {
      return filters;
    }

    const button = container.querySelector(".machine-filter-button.active");

    if (button && button.dataset.filter && button.dataset.value) {
      filters[button.dataset.filter] = button.dataset.value;
    }

    container.querySelectorAll(".product-filter-select[data-filter]").forEach(function (select) {
      if (select.value) {
        filters[select.dataset.filter] = select.value;
      }
    });

    return filters;
  }

  function buildURL(filters, orderby) {
    const url = new URL(window.location.href);
    url.pathname = url.pathname.replace(/\/page\/\d+\/?$/, "/");

    Array.from(url.searchParams.keys()).forEach(function (key) {
      if ((queryPrefix && key.startsWith(queryPrefix)) || key.startsWith("filter_") || key.startsWith("query_type_")) {
        url.searchParams.delete(key);
      }
    });

    Object.keys(filters).forEach(function (key) {
      if (filters[key]) {
        url.searchParams.set(queryPrefix + key, filters[key]);
      }
    });

    url.searchParams.delete("orderby");

    if (orderby && orderby !== defaultOrderby) {
      url.searchParams.set("orderby", orderby);
    }

    url.searchParams.delete("paged");
    url.searchParams.delete("product-page");

    return url;
  }

  function isButtonSelected(button, filters) {
    const selected = String(filters[button.dataset.filter] || "")
      .split(",")
      .map(function (value) { return value.trim(); });

    return selected.includes(String(button.dataset.value || ""))
      || selected.includes(String(button.dataset.termSlug || ""));
  }

  function setActiveButton(group, selectedButton) {
    group.querySelectorAll(".machine-filter-button").forEach(function (button) {
      const isActive = button === selectedButton;
      button.classList.toggle("active", isActive);
      button.setAttribute("aria-pressed", isActive ? "true" : "false");
    });
  }

  function resetPrintSpeed(container) {
    if (!container) {
      return;
    }

    container.querySelectorAll(".product-filter-select[data-taxonomy]").forEach(function (select) {
      if (select.dataset.taxonomy === printSpeedTaxonomy) {
        select.value = "";
      }
    });
  }

  function syncButtonGroup(group, filters) {
    let selectedButton = null;

    group.querySelectorAll(".machine-filter-button").forEach(function (button) {
      if (!selectedButton && isButtonSelected(button, filters)) {
        selectedButton = button;
      }
    });

    setActiveButton(group, selectedButton);
  }

  function hasActiveState(url) {
    const filters = getFiltersFromURL(url);
    return Object.keys(filters).some(function (key) {
      return Boolean(filters[key]);
    }) || getOrderbyFromURL(url) !== defaultOrderby;
  }

  function syncUI(url) {
    const filters = getFiltersFromURL(url);
    const orderby = getOrderbyFromURL(url);

    root.querySelectorAll(".machine-filter-buttons").forEach(function (group) {
      syncButtonGroup(group, filters);
    });

    root.querySelectorAll(".product-filter-select[data-filter]").forEach(function (select) {
      select.value = String(filters[select.dataset.filter] || "");
    });

    if (mobileOrdering) {
      mobileOrdering.value = orderby;
    }

    if (desktopOrdering) {
      Array.from(desktopOrdering.options).forEach(function (option) {
        option.selected = (option.dataset.orderby || defaultOrderby) === orderby;
      });
    }

    if (clearDesktopButton) {
      clearDesktopButton.classList.toggle("!hidden", !hasActiveState(url));
    }
  }

  function setResultsLoading(isLoading) {
    results.setAttribute("aria-busy", isLoading ? "true" : "false");
    results.classList.toggle("is-loading", isLoading);

    if (loading) {
      loading.hidden = !isLoading;
      loading.setAttribute("aria-hidden", isLoading ? "false" : "true");
    }
  }

  function updateDynamicFilters(dynamicFilters, url) {
    if (!Array.isArray(dynamicFilters)) {
      return;
    }

    const selectedFilters = getFiltersFromURL(url);

    dynamicFilters.forEach(function (filter) {
      if (!filter || !filter.key || !Array.isArray(filter.terms)) {
        return;
      }

      root.querySelectorAll(".product-filter-select[data-filter]").forEach(function (select) {
        if (select.dataset.filter !== filter.key) {
          return;
        }

        const filterItem = select.closest(".product-filter-item");

        if (filterItem) {
          filterItem.hidden = filter.terms.length === 0;
        }

        const placeholder = select.dataset.placeholder || ("Tất cả " + (filter.label || ""));
        select.replaceChildren();

        const emptyOption = document.createElement("option");
        emptyOption.value = "";
        emptyOption.textContent = placeholder;
        select.appendChild(emptyOption);

        filter.terms.forEach(function (term) {
          const option = document.createElement("option");
          option.value = String(term.id || "");
          option.textContent = String(term.name || "");
          select.appendChild(option);
        });

        select.value = String(selectedFilters[filter.key] || "");
      });
    });

    root.querySelectorAll(".product-filter-selects").forEach(function (container) {
      container.hidden = !container.querySelector(".product-filter-item:not([hidden])");
    });
  }

  function openDrawer() {
    if (!drawer || !overlay) {
      return;
    }

    drawerTrigger = document.activeElement;
    syncUI(new URL(window.location.href));
    drawer.classList.add("active");
    drawer.setAttribute("aria-hidden", "false");
    overlay.hidden = false;
    overlay.style.display = "block";
    document.body.classList.add("filter-drawer-open");

    if (openButton) {
      openButton.setAttribute("aria-expanded", "true");
    }

    if (closeButton) {
      closeButton.focus();
    }
  }

  function closeDrawer() {
    if (!drawer || !overlay) {
      return;
    }

    drawer.classList.remove("active");
    drawer.setAttribute("aria-hidden", "true");
    overlay.hidden = true;
    overlay.style.display = "none";
    document.body.classList.remove("filter-drawer-open");

    if (openButton) {
      openButton.setAttribute("aria-expanded", "false");
    }

    if (drawerTrigger && typeof drawerTrigger.focus === "function") {
      drawerTrigger.focus();
    }
  }

  function refreshThemeComponents() {
    window.dispatchEvent(new Event("resize"));
    window.dispatchEvent(new Event("scroll"));
  }

  async function requestProducts(settings) {
    const options = Object.assign({
      targetURL: new URL(window.location.href),
      updateHistory: true,
    }, settings || {});

    if (!window.productFilterAjax || !productFilterAjax.ajaxUrl || !productFilterAjax.nonce) {
      window.location.href = options.targetURL.toString();
      return;
    }

    if (activeController) {
      activeController.abort();
    }

    const controller = new AbortController();
    activeController = controller;
    const filters = getFiltersFromURL(options.targetURL);
    const formData = new FormData();
    formData.append("action", "load_filtered_products");
    formData.append("nonce", productFilterAjax.nonce);
    formData.append("category_id", categoryId);
    formData.append("orderby", getOrderbyFromURL(options.targetURL));
    formData.append("paged", "1");
    formData.append("per_page", String(perPage));

    Object.keys(filters).forEach(function (key) {
      formData.append("filters[" + key + "]", filters[key]);
    });

    setResultsLoading(true);

    try {
      const response = await fetch(productFilterAjax.ajaxUrl, {
        method: "POST",
        body: formData,
        credentials: "same-origin",
        signal: controller.signal,
      });
      const payload = response.ok ? await response.json() : null;

      if (!payload || !payload.success || !payload.data || typeof payload.data.html !== "string") {
        throw new Error("Invalid product filter response");
      }

      resultsContent.innerHTML = payload.data.html;
      updateDynamicFilters(payload.data.filters, options.targetURL);
      if (options.updateHistory) {
        window.history.pushState({ productFilter: true }, "", options.targetURL.toString());
      }

      syncUI(options.targetURL);
      refreshThemeComponents();
    } catch (error) {
      if (error.name !== "AbortError") {
        window.location.href = options.targetURL.toString();
      }
    } finally {
      const isCurrent = activeController === controller;

      if (isCurrent) {
        setResultsLoading(false);
        activeController = null;
      }
    }
  }

  root.querySelectorAll(".desktop-machine-filter-buttons .machine-filter-button").forEach(function (button) {
    button.addEventListener("click", function () {
      const group = this.closest(".machine-filter-buttons");

      if (this.classList.contains("active")) {
        return;
      }

      setActiveButton(group, this);
      resetPrintSpeed(root.querySelector(".product-filter-desktop"));
      const filters = collectFilters(".product-filter-desktop");
      const currentURL = new URL(window.location.href);
      requestProducts({ targetURL: buildURL(filters, getOrderbyFromURL(currentURL)) });
    });
  });

  root.querySelectorAll(".desktop-product-filter-select").forEach(function (select) {
    select.addEventListener("change", function () {
      const currentURL = new URL(window.location.href);
      requestProducts({
        targetURL: buildURL(collectFilters(".product-filter-desktop"), getOrderbyFromURL(currentURL)),
      });
    });
  });

  if (desktopOrdering) {
    desktopOrdering.addEventListener("change", function () {
      const option = this.options[this.selectedIndex];
      const orderby = option ? option.dataset.orderby || defaultOrderby : defaultOrderby;
      const filters = collectFilters(".product-filter-desktop");
      requestProducts({ targetURL: buildURL(filters, orderby) });
    });
  }

  if (clearDesktopButton) {
    clearDesktopButton.addEventListener("click", function () {
      requestProducts({ targetURL: buildURL({}, defaultOrderby) });
    });
  }

  if (applyMobileButton) {
    applyMobileButton.addEventListener("click", function () {
      const filters = collectFilters(".filter-drawer");
      const orderby = mobileOrdering ? mobileOrdering.value : defaultOrderby;
      const targetURL = buildURL(filters, orderby);
      closeDrawer();
      requestProducts({ targetURL: targetURL });
    });
  }

  if (clearMobileButton) {
    clearMobileButton.addEventListener("click", function () {
      root.querySelectorAll(".mobile-machine-filter-buttons").forEach(function (group) {
        setActiveButton(group, null);
      });

      root.querySelectorAll(".mobile-product-filter-select").forEach(function (select) {
        select.value = "";
      });

      if (mobileOrdering) {
        mobileOrdering.value = defaultOrderby;
      }
    });
  }

  root.querySelectorAll(".mobile-machine-filter-buttons .machine-filter-button").forEach(function (button) {
    button.addEventListener("click", function () {
      const group = this.closest(".machine-filter-buttons");

      if (!this.classList.contains("active")) {
        setActiveButton(group, this);
        resetPrintSpeed(root.querySelector(".filter-drawer"));
      }
    });
  });

  if (openButton) {
    openButton.addEventListener("click", openDrawer);
  }

  if (closeButton) {
    closeButton.addEventListener("click", closeDrawer);
  }

  if (overlay) {
    overlay.addEventListener("click", closeDrawer);
  }

  document.addEventListener("keydown", function (event) {
    if (event.key === "Escape" && drawer && drawer.classList.contains("active")) {
      closeDrawer();
    }
  });

  window.addEventListener("popstate", function () {
    const currentURL = new URL(window.location.href);

    if (/\/page\/[2-9]\d*\/?$/.test(currentURL.pathname)
      || Number(currentURL.searchParams.get("paged")) > 1
      || Number(currentURL.searchParams.get("product-page")) > 1) {
      window.location.reload();
      return;
    }

    syncUI(currentURL);
    requestProducts({ targetURL: currentURL, updateHistory: false });
  });

  syncViewportHeight();
  window.addEventListener("resize", syncViewportHeight);

  if (window.visualViewport) {
    window.visualViewport.addEventListener("resize", syncViewportHeight);
  }

  syncUI(new URL(window.location.href));
});
