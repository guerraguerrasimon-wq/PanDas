/* DAS Panadería · Controlador de modales, cierres accesibles y alertas interactivas */
(function (window, document) {
  "use strict";

  let activeModal = null;
  let activeTrigger = null;

  function resolveDialog(target) {
    const modal = typeof target === "string" ? document.querySelector(target) : target;
    return modal instanceof HTMLDialogElement ? modal : null;
  }

  function openModal(target, trigger = null) {
    const modal = resolveDialog(target);
    if (!modal) return;
    if (activeModal && activeModal !== modal && activeModal.open) activeModal.close();
    activeModal = modal;
    activeTrigger = trigger;
    if (!modal.open) modal.showModal();
    document.body.classList.add("modal-open");
  }

  function closeModal(target = activeModal) {
    const modal = resolveDialog(target);
    if (modal?.open) modal.close();
  }

  document.addEventListener("click", (event) => {
    const trigger = event.target.closest("[data-modal-open]");
    if (trigger) {
      event.preventDefault();
      openModal(trigger.getAttribute("data-modal-open"), trigger);
      return;
    }

    const closeButton = event.target.closest("[data-modal-close], .modal-close");
    if (closeButton) {
      const modal = closeButton.closest("dialog");
      if (modal?.open) {
        event.preventDefault();
        modal.close();
      }
      return;
    }

    if (event.target === activeModal && activeModal?.open) {
      activeModal.close();
      return;
    }

    const soon = event.target.closest("[data-soon]");
    if (soon) {
      event.preventDefault();
      if (typeof window.toast === "function") {
        window.toast(soon.getAttribute("data-soon"), { type: "ok" });
      }
    }
  });

  document.addEventListener("close", (event) => {
    if (event.target !== activeModal) return;
    document.body.classList.remove("modal-open");
    const trigger = activeTrigger;
    activeModal = null;
    activeTrigger = null;
    if (trigger?.isConnected) trigger.focus();
  }, true);

  window.dasModal = { open: openModal, close: closeModal };
})(window, document);
