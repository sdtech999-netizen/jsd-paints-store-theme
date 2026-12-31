(function () {
  "use strict";

  document.documentElement.classList.add("js");

  var $ = function (selector, root) { return (root || document).querySelector(selector); };
  var $$ = function (selector, root) { return Array.prototype.slice.call((root || document).querySelectorAll(selector)); };
  var front = window.jsdFront || {};

  function storageGet(key, fallback) {
    try {
      var raw = window.localStorage.getItem(key);
      return raw ? JSON.parse(raw) : fallback;
    } catch (e) {
      return fallback;
    }
  }

  function storageSet(key, value) {
    try {
      window.localStorage.setItem(key, JSON.stringify(value));
    } catch (e) {}
  }

  function showToast(message, type) {
    var toast = $("[data-toast]");
    if (!toast) return;
    toast.textContent = message;
    toast.classList.remove("is-error", "is-visible");
    if (type === "error") toast.classList.add("is-error");
    // force reflow so repeated messages animate
    void toast.offsetWidth;
    toast.classList.add("is-visible");
    window.clearTimeout(window.__jsdToastTimer);
    window.__jsdToastTimer = window.setTimeout(function () {
      toast.classList.remove("is-visible");
    }, 2800);
  }

  /* ------------------------------------------------------------------
   * Mobile menu
   * ------------------------------------------------------------------ */
  var mobileMenu = $("[data-mobile-menu]");
  var menuOpenBtn = $(".menu-btn");

  function setMobileMenu(open) {
    if (!mobileMenu) return;
    mobileMenu.classList.toggle("is-open", open);
    document.body.classList.toggle("menu-open", open);
    if (menuOpenBtn) menuOpenBtn.setAttribute("aria-expanded", open ? "true" : "false");
  }

  if (menuOpenBtn) {
    menuOpenBtn.addEventListener("click", function () {
      setMobileMenu(!mobileMenu.classList.contains("is-open"));
    });
  }
  $$(".mobile-menu__close").forEach(function (btn) {
    btn.addEventListener("click", function () { setMobileMenu(false); });
  });
  $$(".mobile-menu a").forEach(function (link) {
    link.addEventListener("click", function () { setMobileMenu(false); });
  });

  /* ------------------------------------------------------------------
   * Cart drawer
   * ------------------------------------------------------------------ */
  var cartDrawer = $("#jsd-mini-cart");
  var cartOverlay = $("[data-cart-overlay]");

  function setCartDrawer(open) {
    if (!cartDrawer) return;
    cartDrawer.classList.toggle("is-open", open);
    cartDrawer.setAttribute("aria-hidden", open ? "false" : "true");
    document.body.classList.toggle("drawer-open", open);
    if (cartOverlay) cartOverlay.hidden = !open;
    if (open) {
      var closeBtn = $("[data-cart-close]", cartDrawer);
      if (closeBtn) closeBtn.focus({ preventScroll: true });
    }
  }

  function openCartDrawer() { setCartDrawer(true); }
  function closeCartDrawer() { setCartDrawer(false); }

  $$("[data-cart-toggle]").forEach(function (toggle) {
    toggle.addEventListener("click", function (event) {
      event.preventDefault();
      openCartDrawer();
    });
  });
  $$("[data-cart-close]").forEach(function (btn) {
    btn.addEventListener("click", closeCartDrawer);
  });
  if (cartOverlay) {
    cartOverlay.addEventListener("click", closeCartDrawer);
  }

  /* ------------------------------------------------------------------
   * FAQ accordion
   * ------------------------------------------------------------------ */
  $$(".faq-item").forEach(function (item) {
    var trigger = $(".faq-q", item);
    if (!trigger) return;
    trigger.addEventListener("click", function () {
      var isOpen = item.classList.toggle("is-open");
      trigger.setAttribute("aria-expanded", isOpen ? "true" : "false");
    });
  });

  /* ------------------------------------------------------------------
   * Search suggestions
   * ------------------------------------------------------------------ */
  var searchForm = $("[data-search-form]");
  var searchInput = $("[data-search-input]");
  var searchBox = $("[data-search-suggest]");
  var searchTimer = null;
  var searchController = null;

  function hideSuggest() {
    if (searchBox) {
      searchBox.hidden = true;
      searchBox.innerHTML = "";
    }
  }

  function renderSuggest(results, term) {
    if (!searchBox) return;
    searchBox.innerHTML = "";
    if (!results || !results.length) {
      var empty = document.createElement("div");
      empty.className = "search-suggest__empty";
      empty.textContent = "No products found for “" + term + "”.";
      searchBox.appendChild(empty);
    } else {
      var list = document.createElement("div");
      list.className = "search-suggest__list";
      list.setAttribute("role", "listbox");
      results.forEach(function (item) {
        var a = document.createElement("a");
        a.className = "search-suggest__item";
        a.href = item.url;
        a.setAttribute("role", "option");

        var thumb = document.createElement("span");
        thumb.className = "search-suggest__thumb";
        if (item.image) {
          var img = document.createElement("img");
          img.src = item.image;
          img.alt = "";
          img.loading = "lazy";
          thumb.appendChild(img);
        }
        a.appendChild(thumb);

        var info = document.createElement("span");
        info.className = "search-suggest__info";
        var name = document.createElement("strong");
        name.textContent = item.name;
        var price = document.createElement("span");
        price.textContent = item.price;
        info.appendChild(name);
        info.appendChild(price);
        a.appendChild(info);
        list.appendChild(a);
      });
      searchBox.appendChild(list);
    }

    var all = document.createElement("a");
    all.className = "search-suggest__all";
    all.href = (front.homeUrl || "/") + "?s=" + encodeURIComponent(term) + "&post_type=product";
    all.textContent = "View all results for “" + term + "” →";
    searchBox.appendChild(all);
    searchBox.hidden = false;
  }

  function fetchSuggestions(term) {
    if (!searchBox || !front.ajaxUrl) return;
    if (searchController) searchController.abort();
    searchController = ("AbortController" in window) ? new AbortController() : null;
    var url = front.ajaxUrl + "?action=jsd_search_suggest&nonce=" + encodeURIComponent(front.nonce || "") + "&term=" + encodeURIComponent(term);
    fetch(url, { credentials: "same-origin", signal: searchController ? searchController.signal : undefined })
      .then(function (res) { return res.json(); })
      .then(function (json) {
        if (json && json.success && json.data) {
          renderSuggest(json.data.results || [], json.data.term || term);
        }
      })
      .catch(function () {});
  }

  if (searchInput && searchForm && searchBox) {
    searchInput.addEventListener("input", function () {
      var term = searchInput.value.trim();
      window.clearTimeout(searchTimer);
      if (term.length < 2) {
        hideSuggest();
        return;
      }
      searchTimer = window.setTimeout(function () { fetchSuggestions(term); }, 240);
    });
    searchInput.addEventListener("keydown", function (event) {
      if (event.key === "Escape") hideSuggest();
    });
    searchInput.addEventListener("focus", function () {
      if (searchBox.innerHTML && searchInput.value.trim().length >= 2) {
        searchBox.hidden = false;
      }
    });
    document.addEventListener("click", function (event) {
      if (!searchForm.contains(event.target)) hideSuggest();
    });
    searchForm.addEventListener("submit", function (event) {
      if (searchInput.value.trim() === "") {
        event.preventDefault();
        searchInput.focus();
      }
    });
  }

  /* ------------------------------------------------------------------
   * PIN code checker
   * ------------------------------------------------------------------ */
  function pinMessageFor(form) {
    var inside = form.querySelector("[data-pin-message]");
    if (inside) return inside;
    var parent = form.parentElement;
    if (parent) {
      var next = form.nextElementSibling;
      if (next && next.hasAttribute("data-pin-message")) return next;
      var found = parent.querySelector("[data-pin-message]");
      if (found) return found;
    }
    return null;
  }

  function setPinMessage(el, message, state) {
    if (!el) return;
    el.textContent = message;
    el.classList.remove("is-error", "is-ok");
    if (state === "error") el.classList.add("is-error");
    if (state === "ok") el.classList.add("is-ok");
  }

  function checkPin(pin, form, options) {
    options = options || {};
    var messageEl = form ? pinMessageFor(form) : null;
    var valid = /^[1-9][0-9]{5}$/.test(pin);
    if (!valid) {
      setPinMessage(messageEl, "Enter a valid 6-digit Indian PIN code.", "error");
      if (!options.silent) showToast("Enter a valid 6-digit Indian PIN code.", "error");
      return Promise.resolve({ ok: false });
    }
    if (messageEl) setPinMessage(messageEl, "Checking " + pin + "…", "");
    return fetch(front.ajaxUrl || "/wp-admin/admin-ajax.php", {
      method: "POST",
      credentials: "same-origin",
      headers: { "Content-Type": "application/x-www-form-urlencoded; charset=UTF-8" },
      body: new URLSearchParams({ action: "jsd_check_pin", nonce: front.nonce || "", pin: pin })
    })
      .then(function (res) { return res.json(); })
      .then(function (json) {
        var data = json && json.data ? json.data : {};
        if (json && json.success) {
          setPinMessage(messageEl, data.message || "PIN code is valid.", "ok");
          storageSet("jsd_pin", { pin: data.pin || pin, message: data.message || "" });
          $$("[data-pin-form] input[type='text']").forEach(function (input) {
            if (!input.value) input.value = data.pin || pin;
          });
          var postcode = document.getElementById("billing_postcode");
          if (postcode && !postcode.value) {
            postcode.value = data.pin || pin;
            postcode.dispatchEvent(new Event("change", { bubbles: true }));
          }
          if (!options.silent) showToast(data.message || "PIN code is valid.");
          return { ok: true, data: data };
        }
        var msg = data.message || "Enter a valid 6-digit Indian PIN code.";
        setPinMessage(messageEl, msg, "error");
        if (!options.silent) showToast(msg, "error");
        return { ok: false, data: data };
      })
      .catch(function () {
        var msg = "Could not check the PIN code right now. Please try again.";
        setPinMessage(messageEl, msg, "error");
        if (!options.silent) showToast(msg, "error");
        return { ok: false };
      });
  }

  $$("[data-pin-form]").forEach(function (form) {
    form.addEventListener("submit", function (event) {
      event.preventDefault();
      var input = form.querySelector("input[type='text']");
      if (!input) return;
      checkPin(input.value.trim(), form);
    });
  });

  /* prefill saved PIN */
  var savedPin = storageGet("jsd_pin", null);
  if (savedPin && savedPin.pin) {
    $$("[data-pin-form] input[type='text']").forEach(function (input) {
      if (!input.value) input.value = savedPin.pin;
    });
    var cp = document.getElementById("billing_postcode");
    if (cp && !cp.value) {
      cp.value = savedPin.pin;
      cp.dispatchEvent(new Event("change", { bubbles: true }));
    }
  }

  /* ------------------------------------------------------------------
   * Pack selection on product cards and product page
   * ------------------------------------------------------------------ */
  function updateHiddenVariation(form, button) {
    if (!form) return;
    var variationInput = form.querySelector("[data-variation-input]");
    if (variationInput) variationInput.value = button.dataset.variation || "";
    $$("[data-attr-input]", form).forEach(function (el) { el.remove(); });
    var key = button.dataset.attrKey;
    var value = button.dataset.attrValue;
    if (key && value !== undefined && value !== "") {
      var hidden = document.createElement("input");
      hidden.type = "hidden";
      hidden.name = "attribute_" + key;
      hidden.value = value;
      hidden.setAttribute("data-attr-input", "");
      form.appendChild(hidden);
    }
  }

  function setStockUI(stockEl, inStock) {
    if (!stockEl) return;
    stockEl.textContent = inStock ? "In stock" : "Out of stock";
    stockEl.classList.toggle("is-instock", inStock);
    stockEl.classList.toggle("is-out", !inStock);
  }

  function setMediaFit(media, fit) {
    if (!media) return;
    media.classList.remove("pcard__media--contain", "pcard__media--cover");
    media.classList.add("pcard__media--" + (fit === "cover" ? "cover" : "contain"));
  }

  function createCardImage(card) {
    var img = document.createElement("img");
    var title = card.querySelector(".pcard__title");
    img.alt = title ? title.textContent.trim() : "";
    img.loading = "lazy";
    img.decoding = "async";
    img.sizes = "(max-width: 480px) 50vw, (max-width: 960px) 33vw, 320px";
    return img;
  }

  function updateCardMedia(button) {
    var card = button.closest(".pcard");
    if (!card) return;
    var media = card.querySelector("[data-card-media]");
    var link = card.querySelector(".pcard__image-link");
    if (!media || !link) return;
    var img = link.querySelector("img");
    var placeholder = link.querySelector(".product-placeholder");
    var defaultSrc = media.getAttribute("data-default-src") || "";
    var defaultSrcset = media.getAttribute("data-default-srcset") || "";
    var defaultFit = media.getAttribute("data-default-fit") || "contain";
    var src = button.dataset.variationImage || "";
    var srcset = button.dataset.variationSrcset || "";
    var fit = button.dataset.variationFit || defaultFit;

    if (src) {
      if (!img) {
        img = createCardImage(card);
        link.appendChild(img);
      }
      img.src = src;
      if (srcset) {
        img.setAttribute("srcset", srcset);
      } else {
        img.removeAttribute("srcset");
      }
      if (placeholder) placeholder.hidden = true;
      setMediaFit(media, fit);
      return;
    }

    if (defaultSrc) {
      if (!img) {
        img = createCardImage(card);
        link.appendChild(img);
      }
      img.src = defaultSrc;
      if (defaultSrcset) {
        img.setAttribute("srcset", defaultSrcset);
      } else {
        img.removeAttribute("srcset");
      }
      if (placeholder) placeholder.hidden = true;
    } else {
      if (img) img.remove();
      if (placeholder) placeholder.hidden = false;
    }
    setMediaFit(media, defaultFit);
  }

  function applyCardPack(button) {
    var form = button.closest("[data-card-form]");
    if (!form) return;
    $$("[data-pack-btn]", form).forEach(function (btn) {
      var active = btn === button;
      btn.classList.toggle("is-active", active);
      btn.setAttribute("aria-pressed", active ? "true" : "false");
    });
    var inStock = button.dataset.inStock === "1";
    var hasPrice = button.dataset.hasPrice === "1";
    var purchasable = hasPrice && inStock;
    var priceEl = form.querySelector("[data-card-price]");
    if (priceEl) priceEl.innerHTML = button.dataset.priceHtml || "";
    setStockUI(form.querySelector("[data-card-stock]"), inStock);
    var addBtn = form.querySelector("[data-add-btn]");
    if (addBtn) {
      addBtn.disabled = !purchasable;
      var label = addBtn.querySelector("[data-add-label]");
      if (label) {
        label.textContent = !hasPrice ? "Price on request" : (inStock ? "Add to Cart" : "Out of stock");
      }
    }
    updateHiddenVariation(form, button);
    updateCardMedia(button);
  }

  function getPdpGallery(button) {
    var root = button.closest(".jsd-single-product, #product") || document;
    return root.querySelector("[data-gallery]") || document.querySelector("[data-gallery]");
  }

  function restorePdpMainImage(gallery) {
    if (!gallery) return;
    var varSlide = gallery.querySelector("[data-gallery-variation-slide]");
    if (varSlide) {
      varSlide.classList.remove("is-active");
      var vImg = varSlide.querySelector("[data-variation-image]");
      if (vImg) {
        vImg.removeAttribute("src");
        vImg.removeAttribute("srcset");
      }
    }
    var slides = $$("[data-gallery-slide]", gallery);
    var thumbs = $$("[data-gallery-thumb]", gallery);
    slides.forEach(function (slide) {
      slide.classList.toggle("is-active", slide.getAttribute("data-gallery-slide") === "0");
    });
    thumbs.forEach(function (thumb, index) {
      thumb.classList.toggle("is-active", index === 0);
    });
  }

  function showPdpVariationImage(button) {
    var gallery = getPdpGallery(button);
    if (!gallery) return;
    var varSlide = gallery.querySelector("[data-gallery-variation-slide]");
    if (!varSlide) return;
    var vImg = varSlide.querySelector("[data-variation-image]");
    var src = button.dataset.variationImage || "";
    var mainId = gallery.getAttribute("data-gallery-main-id") || "";
    var imageId = button.dataset.variationImageId || "";
    if (!src || (imageId && mainId && imageId === mainId)) {
      restorePdpMainImage(gallery);
      return;
    }
    if (vImg) {
      var title = gallery.parentElement ? gallery.parentElement.querySelector(".pdp-title") : null;
      vImg.src = src;
      if (button.dataset.variationSrcset) {
        vImg.setAttribute("srcset", button.dataset.variationSrcset);
      } else {
        vImg.removeAttribute("srcset");
      }
      vImg.sizes = "(max-width: 960px) 100vw, 620px";
      vImg.alt = title ? title.textContent.trim() : "";
    }
    var fit = button.dataset.variationFit === "cover" ? "cover" : "contain";
    varSlide.classList.remove("pdp-gallery__slide--contain", "pdp-gallery__slide--cover");
    varSlide.classList.add("pdp-gallery__slide--" + fit);
    $$("[data-gallery-slide]", gallery).forEach(function (slide) { slide.classList.remove("is-active"); });
    $$("[data-gallery-thumb]", gallery).forEach(function (thumb) { thumb.classList.remove("is-active"); });
    varSlide.classList.add("is-active");
  }

  function applyPdpPack(button) {
    var scope = button.closest(".pdp-summary") || document;
    var form = scope.querySelector("[data-pdp-form]");
    if (!form) return;
    $$("[data-pdp-pack]", scope).forEach(function (btn) {
      var active = btn === button;
      btn.classList.toggle("is-active", active);
      btn.setAttribute("aria-pressed", active ? "true" : "false");
    });
    var inStock = button.dataset.inStock === "1";
    var hasPrice = button.dataset.hasPrice === "1";
    var purchasable = hasPrice && inStock && button.dataset.purchasable !== "0";
    var priceEl = scope.querySelector("[data-pdp-price]");
    if (priceEl) priceEl.innerHTML = button.dataset.priceHtml || "";
    setStockUI(scope.querySelector("[data-pdp-stock]"), inStock);
    var addBtn = form.querySelector("[data-pdp-add]");
    var buyBtn = form.querySelector("[data-pdp-buy]");
    if (addBtn) {
      addBtn.disabled = !purchasable;
      var label = addBtn.querySelector("[data-add-label]");
      if (label) {
        label.textContent = !hasPrice ? "Price on request" : (inStock ? "Add to Cart" : "Out of stock");
      }
    }
    if (buyBtn) buyBtn.disabled = !purchasable;
    var oos = form.querySelector("[data-pdp-oos]");
    if (oos) oos.hidden = !(hasPrice && !inStock);
    var unavailable = form.querySelector("[data-pdp-unavailable]");
    if (unavailable) unavailable.hidden = hasPrice;
    var resetBtn = scope.querySelector("[data-pdp-pack-reset]");
    if (resetBtn) resetBtn.hidden = false;
    updateHiddenVariation(form, button);
    showPdpVariationImage(button);
  }

  function resetPdpSelection(form) {
    var scope = form.closest(".pdp-summary") || document;
    $$("[data-pdp-pack]", scope).forEach(function (btn) {
      btn.classList.remove("is-active");
      btn.setAttribute("aria-pressed", "false");
    });
    var variationInput = form.querySelector("[data-variation-input]");
    if (variationInput) variationInput.value = "";
    $$("[data-attr-input]", form).forEach(function (el) { el.remove(); });
    var addBtn = form.querySelector("[data-pdp-add]");
    var buyBtn = form.querySelector("[data-pdp-buy]");
    if (addBtn) {
      addBtn.disabled = true;
      var label = addBtn.querySelector("[data-add-label]");
      if (label) label.textContent = "Select a pack";
    }
    if (buyBtn) buyBtn.disabled = true;
    var priceEl = scope.querySelector("[data-pdp-price]");
    if (priceEl) {
      var initialPrice = priceEl.getAttribute("data-initial-price-html");
      if (initialPrice) {
        priceEl.innerHTML = initialPrice;
      } else {
        priceEl.textContent = "";
      }
    }
    var stockEl = scope.querySelector("[data-pdp-stock]");
    if (stockEl) {
      var initialText = stockEl.getAttribute("data-initial-text") || "";
      var initialClass = stockEl.getAttribute("data-initial-class") || "";
      stockEl.textContent = initialText;
      stockEl.classList.remove("is-instock", "is-out");
      if (initialClass) stockEl.classList.add(initialClass);
    }
    var oos = form.querySelector("[data-pdp-oos]");
    if (oos) oos.hidden = true;
    var unavailable = form.querySelector("[data-pdp-unavailable]");
    if (unavailable) unavailable.hidden = true;
    var resetBtn = scope.querySelector("[data-pdp-pack-reset]");
    if (resetBtn) resetBtn.hidden = true;
    var root = form.closest(".jsd-single-product, #product") || document;
    restorePdpMainImage(root.querySelector("[data-gallery]") || document.querySelector("[data-gallery]"));
  }

  $$("[data-pdp-form]").forEach(function (form) {
    var scope = form.closest(".pdp-summary") || document;
    var active = scope.querySelector("[data-pdp-pack].is-active");
    if (active) applyPdpPack(active);
    form.addEventListener("reset", function (event) {
      event.preventDefault();
      resetPdpSelection(form);
    });
  });

  document.addEventListener("click", function (event) {
    var cardBtn = event.target.closest("[data-pack-btn]");
    if (cardBtn) {
      event.preventDefault();
      applyCardPack(cardBtn);
      return;
    }
    var resetBtn = event.target.closest("[data-pdp-pack-reset]");
    if (resetBtn) {
      event.preventDefault();
      var pdpScope = resetBtn.closest(".pdp-summary") || document;
      var form = pdpScope.querySelector("[data-pdp-form]");
      if (form) resetPdpSelection(form);
      return;
    }
    var pdpBtn = event.target.closest("[data-pdp-pack]");
    if (pdpBtn) {
      event.preventDefault();
      applyPdpPack(pdpBtn);
    }
  });

  /* ------------------------------------------------------------------
   * Quantity controls
   * ------------------------------------------------------------------ */
  function clampQty(value) {
    var n = parseInt(value, 10);
    if (isNaN(n) || n < 1) n = 1;
    if (n > 99) n = 99;
    return n;
  }

  document.addEventListener("click", function (event) {
    var minus = event.target.closest("[data-qty-minus]");
    var plus = event.target.closest("[data-qty-plus]");
    if (!minus && !plus) return;
    var wrap = event.target.closest("[data-qty]");
    if (!wrap) return;
    var input = wrap.querySelector("[data-qty-input]");
    if (!input) return;
    event.preventDefault();
    var next = clampQty(parseInt(input.value, 10) || 1) + (plus ? 1 : -1);
    input.value = String(clampQty(next));
    input.dispatchEvent(new Event("change", { bubbles: true }));
  });

  document.addEventListener("change", function (event) {
    var input = event.target.closest("[data-qty-input]");
    if (input) input.value = String(clampQty(input.value));
  });

  /* ------------------------------------------------------------------
   * Add to cart via WooCommerce AJAX
   * ------------------------------------------------------------------ */
  function applyFragments(fragments) {
    Object.keys(fragments).forEach(function (selector) {
      var html = fragments[selector];
      var targets = [];
      try { targets = $$(selector); } catch (e) { targets = []; }
      if (!targets.length) return;
      targets.forEach(function (target) {
        var range = document.createRange();
        range.selectNode(target);
        var frag = range.createContextualFragment(html);
        var replacement = frag.firstElementChild;
        if (replacement) target.replaceWith(replacement.cloneNode(true));
      });
    });
  }

  function parsePriceValue(text) {
    var match = String(text || "").replace(/,/g, "").match(/[0-9]+(?:\.[0-9]+)?/);
    return match ? parseFloat(match[0]) : 0;
  }

  function trackAddToCart(form, priceText) {
    if (typeof window.jsdTrack !== "function") return;
    var product = front.product && form.closest(".jsd-single-product") ? front.product : null;
    var nameEl = form.closest(".pcard") ? form.closest(".pcard").querySelector(".pcard__title") : null;
    var value = parsePriceValue(priceText);
    window.jsdTrack("add_to_cart", {
      currency: front.currency || "INR",
      value: value,
      items: [{
        item_id: product ? String(product.id) : (form.dataset.productId || ""),
        item_name: product ? product.name : (nameEl ? nameEl.textContent.trim() : "JSD Paint"),
        price: value,
        quantity: 1
      }]
    });
  }

  function handleAjaxAdd(form, button, event) {
    if (event && event.submitter && (event.submitter.name === "jsd_buy_now" || event.submitter.classList.contains("jsd-buy-now"))) {
      return false;
    }
    if (button && button.disabled) {
      if (event) event.preventDefault();
      return true;
    }
    if (form.dataset.variable === "1") {
      var selectedVariation = form.querySelector("[data-variation-input]");
      if (!selectedVariation || !selectedVariation.value) {
        if (event) event.preventDefault();
        showToast("Please select a pack size.", "error");
        return true;
      }
    }
    var activePack = form.querySelector("[data-pdp-pack].is-active, [data-pack-btn].is-active");
    if (activePack && activePack.dataset.hasPrice === "0") {
      if (event) event.preventDefault();
      showToast("This pack does not have a price configured.", "error");
      return true;
    }
    if (!front.wcAjaxUrl || !window.fetch || !window.FormData) return false;

    var variationInput = form.querySelector("[data-variation-input]");
    var variationId = variationInput ? variationInput.value : "";
    var parentInput = form.querySelector('input[name="add-to-cart"]');
    var parentId = form.dataset.productId || (parentInput ? parentInput.value : "");
    var addId = variationId || parentId;

    var qtyInput = form.querySelector("[data-qty-input]");
    var qty = qtyInput ? clampQty(qtyInput.value) : 1;

    var priceEl = form.closest(".pdp-summary") ? form.closest(".pdp-summary").querySelector("[data-pdp-price]") : (form.closest("[data-card-form]") ? form.closest("[data-card-form]").querySelector("[data-card-price]") : null);
    var priceText = activePack && activePack.dataset.price ? activePack.dataset.price : (priceEl ? priceEl.textContent : "");

    if (event) event.preventDefault();

    var originalLabel = button ? button.innerHTML : "";
    if (button) {
      button.disabled = true;
      button.classList.add("is-loading");
    }

    var body = new URLSearchParams();
    body.append("product_id", addId);
    body.append("quantity", String(qty));

    fetch(front.wcAjaxUrl, {
      method: "POST",
      credentials: "same-origin",
      headers: { "Content-Type": "application/x-www-form-urlencoded; charset=UTF-8" },
      body: body.toString()
    })
      .then(function (res) { return res.json(); })
      .then(function (json) {
        if (button) {
          button.disabled = false;
          button.classList.remove("is-loading");
          button.innerHTML = originalLabel;
        }
        if (!json || json.error || !json.fragments) {
          showToast("Sorry, this item could not be added. Please try again.", "error");
          return;
        }
        applyFragments(json.fragments);
        trackAddToCart(form, priceText);
        showToast("Added to cart");
        openCartDrawer();
        if (button) {
          var label = button.querySelector("[data-add-label]");
          if (label) {
            var old = label.textContent;
            label.textContent = "Added ✓";
            window.setTimeout(function () {
              if (label.isConnected && label.textContent === "Added ✓") label.textContent = old;
            }, 1600);
          }
        }
      })
      .catch(function () {
        if (button) {
          button.disabled = false;
          button.classList.remove("is-loading");
          button.innerHTML = originalLabel;
        }
        showToast("Sorry, this item could not be added. Please try again.", "error");
      });

    return true;
  }

  document.addEventListener("submit", function (event) {
    var form = event.target.closest("form[data-card-form], form[data-pdp-form]");
    if (!form) return;
    var submitter = event.submitter || null;
    if (submitter && (submitter.name === "jsd_buy_now" || submitter.classList.contains("jsd-buy-now"))) {
      return;
    }
    var button = submitter || form.querySelector("[data-add-btn], [data-pdp-add]");
    handleAjaxAdd(form, button, event);
  });

  /* ------------------------------------------------------------------
   * Product gallery
   * ------------------------------------------------------------------ */
  $$("[data-gallery]").forEach(function (gallery) {
    var slides = $$("[data-gallery-slide]", gallery);
    var thumbs = $$("[data-gallery-thumb]", gallery);
    var varSlide = gallery.querySelector("[data-gallery-variation-slide]");
    if (slides.length < 2) return;
    thumbs.forEach(function (thumb) {
      thumb.addEventListener("click", function () {
        var index = thumb.dataset.galleryThumb;
        if (varSlide) varSlide.classList.remove("is-active");
        slides.forEach(function (slide) {
          slide.classList.toggle("is-active", slide.dataset.gallerySlide === index);
        });
        thumbs.forEach(function (t) {
          t.classList.toggle("is-active", t === thumb);
        });
      });
    });
  });

  /* ------------------------------------------------------------------
   * Mobile shop filters drawer
   * ------------------------------------------------------------------ */
  var shopFilters = $("[data-shop-filters]");
  var filterOverlay = $("[data-filter-overlay]");
  var filterToggle = $("[data-filter-toggle]");

  function setFilters(open) {
    if (!shopFilters) return;
    shopFilters.classList.toggle("is-open", open);
    document.body.classList.toggle("filters-open", open);
    if (filterOverlay) filterOverlay.hidden = !open;
    if (filterToggle) filterToggle.setAttribute("aria-expanded", open ? "true" : "false");
  }

  if (filterToggle) {
    filterToggle.addEventListener("click", function () {
      setFilters(!shopFilters.classList.contains("is-open"));
    });
  }
  $$("[data-filter-close]").forEach(function (btn) {
    btn.addEventListener("click", function () { setFilters(false); });
  });
  if (filterOverlay) filterOverlay.addEventListener("click", function () { setFilters(false); });

  $$("[data-auto-submit]").forEach(function (select) {
    select.addEventListener("change", function () {
      if (select.form) select.form.submit();
    });
  });

  /* ------------------------------------------------------------------
   * Recently viewed
   * ------------------------------------------------------------------ */
  if (front.isProduct && front.product && front.product.id) {
    var recent = storageGet("jsd_recent", []);
    if (!Array.isArray(recent)) recent = [];
    recent = recent.map(function (n) { return parseInt(n, 10); }).filter(Boolean);
    recent = recent.filter(function (id) { return id !== front.product.id; });
    recent.unshift(parseInt(front.product.id, 10));
    recent = recent.slice(0, 8);
    storageSet("jsd_recent", recent);
  }

  var recentSection = $("[data-recent-section]");
  var recentGrid = $("[data-recent-grid]");
  if (recentSection && recentGrid && front.ajaxUrl) {
    var recentIds = storageGet("jsd_recent", []);
    if (Array.isArray(recentIds)) {
      recentIds = recentIds.map(function (n) { return parseInt(n, 10); }).filter(Boolean).slice(0, 4);
    } else {
      recentIds = [];
    }
    if (recentIds.length) {
      var recentUrl = front.ajaxUrl + "?action=jsd_recently_viewed&nonce=" + encodeURIComponent(front.nonce || "") + "&ids=" + encodeURIComponent(recentIds.join(","));
      fetch(recentUrl, { credentials: "same-origin" })
        .then(function (res) { return res.json(); })
        .then(function (json) {
          if (json && json.success && json.data && json.data.html && json.data.html.trim() !== "") {
            recentGrid.innerHTML = json.data.html;
            recentSection.hidden = false;
          }
        })
        .catch(function () {});
    }
  }

  /* ------------------------------------------------------------------
   * Promo panel
   * ------------------------------------------------------------------ */
  var promoPanel = $("[data-promo-panel]");
  var dismissPromo = null;

  if (promoPanel) {
    var promoKey = promoPanel.getAttribute("data-promo-key") || "default";
    var promoDays = parseInt(promoPanel.getAttribute("data-promo-dismiss-days"), 10);
    if (!promoDays || promoDays < 1) promoDays = 7;
    var promoStorageKey = "jsd_promo_dismissed_" + promoKey;
    var promoDismissed = parseInt(storageGet(promoStorageKey, 0), 10) || 0;
    var promoIsDismissed = promoDismissed > 0 && (Date.now() - promoDismissed) < promoDays * 86400000;

    if (promoIsDismissed) {
      promoPanel.remove();
      promoPanel = null;
    } else {
      dismissPromo = function () {
        storageSet(promoStorageKey, Date.now());
        promoPanel.classList.remove("is-visible");
        promoPanel.setAttribute("aria-hidden", "true");
      };
      $$("[data-promo-close]", promoPanel).forEach(function (btn) {
        btn.addEventListener("click", dismissPromo);
      });
      window.setTimeout(function () {
        promoPanel.classList.add("is-visible");
        promoPanel.setAttribute("aria-hidden", "false");
      }, 1400);
    }
  }

  /* ------------------------------------------------------------------
   * Global keyboard handling
   * ------------------------------------------------------------------ */
  document.addEventListener("keydown", function (event) {
    if (event.key !== "Escape") return;
    if (promoPanel && promoPanel.classList.contains("is-visible") && typeof dismissPromo === "function") dismissPromo();
    if (cartDrawer && cartDrawer.classList.contains("is-open")) closeCartDrawer();
    if (mobileMenu && mobileMenu.classList.contains("is-open")) setMobileMenu(false);
    if (shopFilters && shopFilters.classList.contains("is-open")) setFilters(false);
    hideSuggest();
  });
})();
