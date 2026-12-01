/* Conserva un marcador legible cuando falla una imagen del carrito. */
document.querySelectorAll(".list .thumb img").forEach((image) => {
  const fallback = () => {
    image.hidden = true;
    image.closest(".thumb")?.classList.add("image-fallback");
  };

  if (image.complete && image.naturalWidth === 0) fallback();
  else image.addEventListener("error", fallback, { once: true });
});
