/* DAS Panadería · Controlador de modales, cierres accesibles y alertas interactivas */
(function (window, document) {
  "use strict";

  let activeModal = null;

  function openModal(target) {
    const modal = typeof target === "string" ? document.querySelector(target) : target;
    if (!modal) return;
    if (activeModal && activeModal !== modal) closeModal(activeModal);
    modal.hidden = false;
    activeModal = modal;
    document.body.style.overflow = "hidden";
    const focusable = modal.querySelector("input, select, textarea, button, [href]");
    if (focusable) focusable.focus();
  }

  function closeModal(target) {
    const modal = target || activeModal;
    if (!modal) return;
    modal.hidden = true;
    if (activeModal === modal) activeModal = null;
    document.body.style.overflow = "";
  }

  /* Apertura de modales mediante [data-modal-open="#id"] */
  document.addEventListener("click", (e) => {
    const trigger = e.target.closest("[data-modal-open]");
    if (trigger) {
      e.preventDefault();
      openModal(trigger.getAttribute("data-modal-open"));
      return;
    }

    const closeBtn = e.target.closest("[data-modal-close], .modal-close");
    if (closeBtn) {
      e.preventDefault();
      closeModal(closeBtn.closest(".modal-backdrop"));
      return;
    }

    if (e.target.classList && e.target.classList.contains("modal-backdrop")) {
      closeModal(e.target);
      return;
    }

    const soon = e.target.closest("[data-soon]");
    if (soon) {
      e.preventDefault();
      if (typeof window.toast === "function") {
        window.toast(soon.getAttribute("data-soon"), { type: "ok" });
      }
    }
  });

  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape" && activeModal) {
      closeModal(activeModal);
    }
  });

  window.dasModal = { open: openModal, close: closeModal };
})(window, document);
