(function () {
  "use strict";

  const timers = new WeakMap();

  function fallbackCopy(text) {
    const input = document.createElement("textarea");
    input.value = text;
    input.setAttribute("readonly", "");
    input.style.position = "fixed";
    input.style.opacity = "0";
    document.body.appendChild(input);
    input.select();
    const copied = document.execCommand("copy");
    input.remove();
    if (!copied) throw new Error("Clipboard copy failed");
  }

  async function copyText(text) {
    if (navigator.clipboard?.writeText) {
      try {
        await navigator.clipboard.writeText(text);
        return;
      } catch {
        fallbackCopy(text);
        return;
      }
    }

    fallbackCopy(text);
  }

  document.addEventListener("click", async (event) => {
    const button = event.target.closest("[data-copy]");
    if (!button) return;

    const code = button.dataset.copy;
    const originalLabel = button.dataset.originalLabel || button.textContent.trim();
    button.dataset.originalLabel = originalLabel;

    try {
      await copyText(code);
      button.textContent = "Copiado";
      button.setAttribute("aria-label", `Código ${code} copiado`);
    } catch {
      button.textContent = "No se pudo copiar";
      button.setAttribute("aria-label", `No se pudo copiar el código ${code}`);
    }

    window.clearTimeout(timers.get(button));
    timers.set(button, window.setTimeout(() => {
      button.textContent = originalLabel;
      button.setAttribute("aria-label", `Copiar código ${code}`);
    }, 1800));
  });
})();
