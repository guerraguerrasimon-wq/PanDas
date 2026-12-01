/* DAS Panadería · Notificaciones, alertas, toggle de contraseña y validaciones de formularios */
(function (window, document) {
  "use strict";

  const EMAIL_GMAIL_HOTMAIL_COM = /^[^\s@]+@(gmail|hotmail)[^\s@]*\.com(\.[a-z]{2,})?$/i;
  const HAS_DIGIT = /[0-9]/;

  const PHONE = {
    CO: { prefix: "+57", min: 10, max: 10, placeholder: "300 123 4567" },
    US: { prefix: "+1", min: 10, max: 10, placeholder: "555 234 5678" }
  };

  function digits(value) {
    return String(value || "").replace(/\D+/g, "");
  }

  function formatPhone(country, value) {
    const clean = digits(value).slice(0, 10);
    if (!clean) return "";
    if (clean.length <= 3) return clean;
    if (clean.length <= 6) return clean.slice(0, 3) + " " + clean.slice(3);
    return clean.slice(0, 3) + " " + clean.slice(3, 6) + " " + clean.slice(6);
  }

  /* ---------- Alertas y Toast sin errores de consola ---------- */
  function ensureToastStack() {
    let stack = document.querySelector(".toast-stack");
    if (!stack) {
      stack = document.createElement("div");
      stack.className = "toast-stack";
      stack.setAttribute("aria-live", "polite");
      document.body.appendChild(stack);
    }
    return stack;
  }

  function toast(message, options) {
    if (!message) return;
    const opts = options || {};
    const stack = ensureToastStack();
    const item = document.createElement("div");
    item.className = "toast" + (opts.type === "error" ? " is-error" : " is-ok");
    item.setAttribute("role", "status");

    const text = document.createElement("span");
    text.textContent = String(message);
    item.appendChild(text);

    if (opts.label && opts.href) {
      const link = document.createElement("a");
      link.href = opts.href;
      link.textContent = " " + opts.label;
      link.style.color = "#fff";
      link.style.fontWeight = "700";
      link.style.marginLeft = "8px";
      item.appendChild(link);
    }

    const closeBtn = document.createElement("button");
    closeBtn.type = "button";
    closeBtn.className = "alerta-cerrar";
    closeBtn.setAttribute("aria-label", "Cerrar notificación");
    closeBtn.textContent = "×";
    closeBtn.style.marginLeft = "10px";
    closeBtn.addEventListener("click", () => item.remove());
    item.appendChild(closeBtn);

    stack.appendChild(item);
    window.setTimeout(() => {
      if (item.parentNode) item.remove();
    }, opts.duration || 4500);
  }

  function showAlert(container, message, type) {
    if (!container) return;
    container.textContent = message || "";
    container.classList.remove("is-success", "ok", "is-error");
    if (!message) return;
    if (type === "success") {
      container.classList.add("is-success", "ok");
    } else {
      container.classList.add("is-error");
    }
  }

  document.addEventListener("click", (e) => {
    const closeBtn = e.target.closest(".alerta-cerrar, [data-alert-close]");
    if (!closeBtn) return;
    const alertBox = closeBtn.closest(".alerta, .alert, .flash-msg, .toast");
    if (alertBox) alertBox.remove();
  });

  /* ---------- Estado visual de campos y animación ---------- */
  function setState(fieldEl, errorMsg, isValid) {
    if (!fieldEl) return;
    const errEl = fieldEl.querySelector(".field-error");
    fieldEl.classList.toggle("is-invalid", Boolean(errorMsg));
    fieldEl.classList.toggle("is-valid", !errorMsg && Boolean(isValid));
    if (errEl) {
      errEl.textContent = errorMsg || "";
    }
  }

  function shake(el) {
    if (!el) return;
    el.classList.remove("shake");
    void el.offsetWidth;
    el.classList.add("shake");
  }

  /* ---------- Reglas de validación ---------- */
  function validateName(value, label) {
    const text = String(value || "").trim();
    const fieldName = label || "nombre";
    if (!text) return `Ingresa tu ${fieldName}.`;
    if (HAS_DIGIT.test(text)) return `El ${fieldName} no puede contener números (0-9).`;
    if (text.length < 2) return `Ingresa un ${fieldName} válido.`;
    return "";
  }

  function validateEmail(value) {
    const mail = String(value || "").trim();
    if (!mail) return "Ingresa tu correo.";
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(mail)) return "Ingresa un correo válido.";
    if (!EMAIL_GMAIL_HOTMAIL_COM.test(mail)) {
      return "El correo debe contener @gmail o @hotmail y terminar en .com.";
    }
    return "";
  }

  function validateNewPassword(value) {
    const pw = String(value || "");
    if (!pw) return "Crea una contraseña.";
    if (pw.length < 8) return "La contraseña debe tener mínimo 8 caracteres.";
    return "";
  }

  function validatePhone(country, value) {
    const info = PHONE[country];
    if (!info) return "Selecciona el país de tu teléfono.";
    const clean = digits(value);
    if (clean.length < info.min) return `Ingresa un número válido (${info.min} dígitos).`;
    return "";
  }

  /* ---------- Indicador de fortaleza y longitud mínima (8 caracteres) ---------- */
  function passwordLevel(value) {
    const pw = String(value || "");
    if (!pw) return { level: "", text: "Mínimo 8 caracteres." };
    if (pw.length < 8) {
      return { level: "Baja", text: `Faltan ${8 - pw.length} caracteres (mínimo 8).` };
    }
    const hasUpperOrNum = /[A-Z0-9]/.test(pw);
    const hasSymbol = /[^A-Za-z0-9]/.test(pw);
    if (pw.length >= 10 && hasUpperOrNum && hasSymbol) {
      return { level: "Alta", text: "Contraseña segura (8+ caracteres)." };
    }
    return { level: "Media", text: "Cumple el mínimo de 8 caracteres." };
  }

  function bindMeter(input, meterEl, labelEl, emptyText) {
    if (!input || !meterEl || !labelEl) return;
    const update = () => {
      const info = passwordLevel(input.value);
      meterEl.dataset.level = info.level;
      labelEl.textContent = input.value ? info.text : (emptyText || "Mínimo 8 caracteres.");
    };
    input.addEventListener("input", update);
    update();
  }

  /* ---------- Botón mostrar / ocultar contraseña (icono de ojo) ---------- */
  document.addEventListener("click", (e) => {
    const btn = e.target.closest("[data-toggle-password]");
    if (!btn) return;
    const control = btn.closest(".control");
    const input = control ? control.querySelector("input") : null;
    if (!input) return;

    const show = input.type === "password";
    input.type = show ? "text" : "password";
    btn.classList.toggle("on", show);
    btn.setAttribute("aria-pressed", String(show));
    btn.setAttribute("aria-label", show ? "Ocultar contraseña" : "Mostrar contraseña");
  });

  /* ---------- Inicialización de formularios de Login y Registro ---------- */
  function initLoginForm() {
    const form = document.getElementById("login-form");
    if (!form) return;

    const nameInput = form.querySelector("#nombre, #name, input[name='nombre'], input[name='name']");
    const emailInput = form.querySelector("#email");
    const passwordInput = form.querySelector("#password");
    const formMsg = document.getElementById("form-msg");
    const submitBtn = document.getElementById("submit");

    const checkName = () => {
      if (!nameInput || !nameInput.value.trim()) {
        if (nameInput) setState(nameInput.closest(".field"), "", false);
        return "";
      }
      const err = validateName(nameInput.value, "nombre");
      setState(nameInput.closest(".field"), err, !err);
      return err;
    };

    const checkEmail = () => {
      if (!emailInput) return "";
      const err = validateEmail(emailInput.value);
      setState(emailInput.closest(".field"), err, !err);
      return err;
    };

    const checkPassword = () => {
      if (!passwordInput) return "";
      const err = passwordInput.value ? "" : "Ingresa tu contraseña.";
      setState(passwordInput.closest(".field"), err, !err);
      return err;
    };

    if (nameInput) nameInput.addEventListener("input", checkName);
    if (emailInput) emailInput.addEventListener("blur", checkEmail);
    if (passwordInput) passwordInput.addEventListener("blur", checkPassword);

    form.addEventListener("submit", (e) => {
      const errName = checkName();
      const errMail = checkEmail();
      const errPass = checkPassword();

      if (errName || errMail || errPass) {
        e.preventDefault();
        showAlert(formMsg, errName || errMail || errPass, "error");
        shake(form);
        return;
      }

      showAlert(formMsg, "", "");
      if (submitBtn) submitBtn.classList.add("is-loading");
    });
  }

  function initRegisterForm() {
    const form = document.getElementById("register-form");
    if (!form) return;

    const first = document.getElementById("first");
    const last = document.getElementById("last");
    const email = document.getElementById("email");
    const phoneCountry = document.getElementById("phone-country");
    const phoneReveal = document.getElementById("phone-reveal");
    const phonePrefix = document.getElementById("phone-prefix");
    const phoneNumber = document.getElementById("phone-number");
    const password = document.getElementById("password");
    const meter = document.getElementById("meter");
    const meterLabel = document.getElementById("meter-label");
    const terms = document.getElementById("terms");
    const formMsg = document.getElementById("form-msg");
    const submitBtn = document.getElementById("submit");

    bindMeter(password, meter, meterLabel, "Mínimo 8 caracteres.");

    if (phoneCountry && phoneReveal) {
      const syncCountry = () => {
        const info = PHONE[phoneCountry.value];
        phoneReveal.classList.toggle("open", Boolean(info));
        phoneReveal.toggleAttribute("inert", !info);
        if (info && phonePrefix) phonePrefix.textContent = info.prefix;
        if (info && phoneNumber) phoneNumber.placeholder = info.placeholder;
      };
      syncCountry();
      phoneCountry.addEventListener("change", syncCountry);
    }

    if (phoneNumber && phoneCountry) {
      phoneNumber.addEventListener("input", () => {
        phoneNumber.value = formatPhone(phoneCountry.value, phoneNumber.value);
      });
    }

    const validators = {
      first: () => validateName(first ? first.value : "", "nombre"),
      last: () => validateName(last ? last.value : "", "apellido"),
      email: () => validateEmail(email ? email.value : ""),
      password: () => validateNewPassword(password ? password.value : ""),
      terms: () => (terms && terms.checked ? "" : "Debes aceptar los términos para continuar.")
    };

    const runField = (key, el) => {
      if (!el) return "";
      const err = validators[key]();
      setState(el.closest(".field"), err, !err);
      return err;
    };

    if (first) first.addEventListener("input", () => runField("first", first));
    if (last) last.addEventListener("input", () => runField("last", last));
    if (email) email.addEventListener("blur", () => runField("email", email));
    if (password) password.addEventListener("input", () => runField("password", password));

    form.addEventListener("submit", (e) => {
      const eFirst = runField("first", first);
      const eLast = runField("last", last);
      const eMail = runField("email", email);
      const ePass = runField("password", password);
      const eTerms = runField("terms", terms);
      const firstError = eFirst || eLast || eMail || ePass || eTerms;

      if (firstError) {
        e.preventDefault();
        showAlert(formMsg, firstError, "error");
        shake(form);
        return;
      }

      showAlert(formMsg, "", "");
      if (submitBtn) submitBtn.classList.add("is-loading");
    });
  }

  /* Exportar utilidades globales compatibles con el resto del proyecto */
  window.PHONE = PHONE;
  window.digits = digits;
  window.formatPhone = formatPhone;
  window.toast = toast;
  window.showAlert = showAlert;
  window.setState = setState;
  window.shake = shake;
  window.validateName = validateName;
  window.validateEmail = validateEmail;
  window.validateNewPassword = validateNewPassword;
  window.validatePhone = validatePhone;
  window.bindMeter = bindMeter;

  initLoginForm();
  initRegisterForm();
})(window, document);
