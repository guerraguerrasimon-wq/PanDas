/* PANIA Admin - comportamiento base del panel: menú móvil y cierre de avisos. */
(function () {
  "use strict";

  var body = document.body;
  var toggle = document.querySelector(".admin-menu-btn");
  var overlay = document.querySelector(".side-overlay");

  function setMenu(open) {
    if (!body) return;
    body.classList.toggle("menu-open", open);
    if (toggle) toggle.setAttribute("aria-expanded", String(open));
  }

  if (toggle) {
    toggle.addEventListener("click", function () {
      setMenu(!body.classList.contains("menu-open"));
    });
  }

  if (overlay) {
    overlay.addEventListener("click", function () { setMenu(false); });
  }

  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") setMenu(false);
  });

  window.addEventListener("resize", function () {
    if (window.innerWidth > 900) setMenu(false);
  });

  /* Los avisos flash se pueden cerrar al hacer clic; nunca bloquean la interfaz. */
  document.addEventListener("click", function (e) {
    var toast = e.target.closest && e.target.closest(".toast");
    if (toast) toast.remove();
  });
})();
