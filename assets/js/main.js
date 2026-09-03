(function () {
  "use strict";

  var SITE = window.SITE || {};
  var UTM_KEYS = ["utm_source", "utm_medium", "utm_campaign", "utm_content", "utm_term"];

  function track(name, params) {
    try {
      if (window.ym && SITE.metrikaId) {
        window.ym(Number(SITE.metrikaId), "reachGoal", name, params || {});
      }
    } catch (e) {}
  }

  function saveUtm() {
    var params = new URLSearchParams(window.location.search);
    var stored = {};
    try {
      stored = JSON.parse(localStorage.getItem("lead_utm") || "{}") || {};
    } catch (e) {
      stored = {};
    }
    var changed = false;
    UTM_KEYS.forEach(function (k) {
      var v = params.get(k);
      if (v) {
        stored[k] = v;
        changed = true;
      }
    });
    if (changed) {
      localStorage.setItem("lead_utm", JSON.stringify(stored));
      sessionStorage.setItem("lead_utm", JSON.stringify(stored));
    }
    return stored;
  }

  function getUtm() {
    try {
      return JSON.parse(sessionStorage.getItem("lead_utm") || localStorage.getItem("lead_utm") || "{}") || {};
    } catch (e) {
      return {};
    }
  }

  function qs(sel, root) {
    return (root || document).querySelector(sel);
  }
  function qsa(sel, root) {
    return Array.prototype.slice.call((root || document).querySelectorAll(sel));
  }

  document.addEventListener("click", function (e) {
    var phone = e.target.closest(".js-phone");
    if (phone) track("phone_click", { href: phone.getAttribute("href") || "" });
    var cta = e.target.closest(".js-cta-calculate");
    if (cta) {
      track("cta_calculate_click", { href: cta.getAttribute("href") || "" });
      var svc = cta.getAttribute("data-service");
      if (svc) {
        qsa(".js-lead-form select[name='service']").forEach(function (sel) {
          sel.value = svc;
        });
      }
    }
  });

  qsa(".js-video").forEach(function (video) {
    var sent = false;
    video.addEventListener("play", function () {
      if (sent) return;
      sent = true;
      track("video_play", { id: video.id || "video" });
    });
  });

  var burger = qs(".burger");
  var nav = qs("#site-nav");
  if (burger && nav) {
    burger.addEventListener("click", function () {
      var open = nav.classList.toggle("is-open");
      burger.setAttribute("aria-expanded", open ? "true" : "false");
    });
  }
  var dropBtn = qs(".nav__btn");
  var drop = qs(".nav__drop");
  if (dropBtn && drop) {
    dropBtn.addEventListener("click", function () {
      var open = drop.classList.toggle("is-open");
      dropBtn.setAttribute("aria-expanded", open ? "true" : "false");
    });
  }

  var utm = saveUtm();
  qsa(".js-lead-form").forEach(function (form) {
    UTM_KEYS.forEach(function (k) {
      var input = form.querySelector('[name="' + k + '"]');
      if (input) input.value = utm[k] || "";
    });

    var started = false;
    form.addEventListener("focusin", function () {
      if (started) return;
      started = true;
      track("form_start", { path: SITE.path || location.pathname });
    });

    var phoneInput = form.querySelector('[name="phone"]');
    var status = form.querySelector(".form-status");
    var card = form.closest(".form-card");

    form.addEventListener("submit", function (e) {
      e.preventDefault();
      qsa(".is-invalid", form).forEach(function (el) { el.classList.remove("is-invalid"); });
      var phone = (phoneInput && phoneInput.value || "").trim();
      var digits = phone.replace(/\D+/g, "");
      var ok =
        (digits.length === 11 && (digits[0] === "7" || digits[0] === "8")) ||
        digits.length === 10;
      if (!ok) {
        if (phoneInput) phoneInput.closest(".field").classList.add("is-invalid");
        show("Укажите корректный российский телефон", true);
        return;
      }
      var consent = form.querySelector('[name="consent"]');
      if (consent && !consent.checked) {
        show("Нужно согласие на обработку персональных данных", true);
        return;
      }

      var btn = form.querySelector('[type="submit"]');
      if (btn) {
        btn.disabled = true;
        btn.textContent = "Отправка…";
      }
      var data = new FormData(form);
      fetch(form.getAttribute("action") || SITE.api, {
        method: "POST",
        body: data,
        credentials: "same-origin",
      })
        .then(function (r) {
          return r.json().then(function (j) {
            return { ok: r.ok, json: j };
          });
        })
        .then(function (res) {
          if (!res.ok || !res.json || !res.json.ok) {
            throw new Error((res.json && res.json.error) || "send");
          }
          track("lead_success", { path: SITE.path || location.pathname });
          if (card) card.classList.add("is-success");
          show("Спасибо! Заявка отправлена. Свяжемся с вами для уточнения деталей.", false);
        })
        .catch(function () {
          show("Не удалось отправить заявку. Позвоните " + (document.querySelector(".header__phone") || {}).textContent + " или попробуйте ещё раз.", true);
        })
        .finally(function () {
          if (btn) {
            btn.disabled = false;
            btn.textContent = "Получить расчёт";
          }
        });
    });

    function show(text, isError) {
      if (!status) return;
      status.hidden = false;
      status.textContent = text;
      status.classList.toggle("is-error", !!isError);
    }
  });

  var inputs = qsa(".lead-form input, .lead-form textarea, .lead-form select");
  function syncFormFocus() {
    var ae = document.activeElement;
    var onForm = ae && ae.closest && ae.closest(".lead-form");
    document.body.classList.toggle("form-focus", !!onForm);
  }
  inputs.forEach(function (el) {
    el.addEventListener("focus", syncFormFocus);
    el.addEventListener("blur", function () { setTimeout(syncFormFocus, 0); });
  });
})();
