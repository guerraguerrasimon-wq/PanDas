(() => {
  let activeModal = null;
  let previousFocus = null;

  const focusableIn = (modal) => [...modal.querySelectorAll(
    'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
  )].filter((element) => !element.hidden && element.getAttribute('aria-hidden') !== 'true');

  function closeModal(modal = activeModal) {
    if (!modal) return;
    modal.classList.remove('is-open');
    modal.hidden = true;
    modal.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('account-modal-open');
    if (activeModal === modal) activeModal = null;
    if (previousFocus?.isConnected) previousFocus.focus();
    previousFocus = null;
  }

  function openModal(id, trigger) {
    const modal = document.getElementById(id);
    if (!modal || !modal.classList.contains('modal')) return;
    if (activeModal) closeModal(activeModal);
    previousFocus = trigger || document.activeElement;
    activeModal = modal;
    modal.hidden = false;
    modal.setAttribute('aria-hidden', 'false');
    document.body.classList.add('account-modal-open');
    requestAnimationFrame(() => {
      modal.classList.add('is-open');
      (focusableIn(modal)[0] || modal).focus();
    });
  }

  document.addEventListener('click', (event) => {
    const trigger = event.target.closest('[data-open]');
    if (trigger) {
      event.preventDefault();
      openModal(trigger.dataset.open, trigger);
      return;
    }

    const closeButton = event.target.closest('[data-close]');
    if (closeButton) {
      closeModal(closeButton.closest('.modal'));
      return;
    }

    if (activeModal && event.target === activeModal) closeModal(activeModal);
  });

  document.addEventListener('keydown', (event) => {
    if (!activeModal) return;
    if (event.key === 'Escape') {
      event.preventDefault();
      closeModal();
      return;
    }
    if (event.key !== 'Tab') return;

    const focusable = focusableIn(activeModal);
    if (!focusable.length) {
      event.preventDefault();
      activeModal.focus();
      return;
    }
    const first = focusable[0];
    const last = focusable[focusable.length - 1];
    if (event.shiftKey && document.activeElement === first) {
      event.preventDefault();
      last.focus();
    } else if (!event.shiftKey && document.activeElement === last) {
      event.preventDefault();
      first.focus();
    }
  });
})();