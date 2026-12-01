/* DAS Panadería · Navegación principal, menú móvil y chip de cuenta */
(function () {
  const header = document.querySelector(".site-header, .p-nav");
  const nav = document.getElementById("main-nav") || document.getElementById("p-links");
  const toggle = document.querySelector(".menu-toggle, #p-menu-btn");
  const chip = document.querySelector(".account-chip");
  const actions = document.querySelector(".account-actions");
  const chipBtn = document.querySelector(".chip-btn");
  const chipMenu = document.querySelector(".chip-menu");

  /* Sombra al hacer scroll */
  if (header) {
    const onScroll = () => header.classList.toggle("scrolled", window.scrollY > 8);
    onScroll();
    window.addEventListener("scroll", onScroll, { passive: true });
  }

  /* Menú hamburguesa en móvil */
  if (toggle && nav) {
    toggle.addEventListener("click", () => {
      const open = nav.classList.toggle("open");
      toggle.setAttribute("aria-expanded", String(open));
    });

    document.addEventListener("click", (e) => {
      if (!nav.classList.contains("open")) return;
      if (nav.contains(e.target) || toggle.contains(e.target)) return;
      nav.classList.remove("open");
      toggle.setAttribute("aria-expanded", "false");
    });
  }

  /* Estado del chip de usuario cuando hay sesión en cliente */
  const session = typeof getSession === "function" ? getSession() : null;
  if (session && chip) {
    chip.hidden = false;
    if (actions) actions.hidden = true;
    const ini = chip.querySelector(".chip-ini");
    const nameEl = chip.querySelector(".chip-name");
    if (ini && typeof initialsOf === "function") {
      ini.textContent = initialsOf(session.name || session.email);
    }
    if (nameEl) {
      nameEl.textContent = (session.name || "Mi cuenta").trim().split(/\s+/)[0];
    }
  }

  /* Desplegable del chip de cuenta */
  if (chipBtn && chipMenu) {
    const closeMenu = () => {
      chipMenu.hidden = true;
      chipBtn.setAttribute("aria-expanded", "false");
    };

    chipBtn.addEventListener("click", (e) => {
      e.stopPropagation();
      const willOpen = chipMenu.hidden;
      chipMenu.hidden = !willOpen;
      chipBtn.setAttribute("aria-expanded", String(willOpen));
    });

    document.addEventListener("click", (e) => {
      if (chipMenu.hidden) return;
      if (!chipMenu.contains(e.target) && !chipBtn.contains(e.target)) {
        closeMenu();
      }
    });

    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape") closeMenu();
    });
  }

  /* Cierre de sesión seguro */
  document.addEventListener("click", (e) => {
    const logoutBtn = e.target.closest("[data-logout]");
    if (!logoutBtn) return;

    if (typeof endSession === "function") endSession();

    const logoutForm = document.getElementById("logout-form");
    if (logoutForm) {
      logoutForm.submit();
      return;
    }

    if (typeof PAGE !== "undefined" && PAGE.inicio) {
      window.location.href = PAGE.inicio;
    } else {
      window.location.href = "/";
    }
  });
})();
