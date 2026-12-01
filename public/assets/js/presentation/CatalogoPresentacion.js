/* Mejora progresiva para controles reales de CatalogoPresentacion.blade.php. */
document.addEventListener("DOMContentLoaded", () => {
  const price = document.querySelector('.p-layout input[name="precio_max"]');
  const output = price?.nextElementSibling;

  if (!price || !output) return;

  const updatePrice = () => {
    output.textContent = `$${Number(price.value).toLocaleString("es-CO")}`;
  };

  price.addEventListener("input", updatePrice);
  updatePrice();
});
