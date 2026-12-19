(function () {
  "use strict";

  const form = document.querySelector(".reserva-form[data-availability-url]");
  if (!form) return;

  const date = form.querySelector("#r-fecha");
  const people = form.querySelector("#r-personas");
  const time = form.querySelector("[data-reservation-time]");
  const status = form.querySelector("[data-reservation-status]");
  let pendingRequest;

  async function loadAvailability() {
    pendingRequest?.abort();
    pendingRequest = new AbortController();
    const request = pendingRequest;
    const previousSelection = time.dataset.selectedTime || time.value;

    time.disabled = true;
    time.replaceChildren(new Option("Consultando disponibilidad…", ""));
    status.textContent = "Consultando horarios disponibles…";

    const url = new URL(form.dataset.availabilityUrl, window.location.origin);
    url.searchParams.set("fecha", date.value);
    url.searchParams.set("personas", people.value);

    try {
      const response = await fetch(url, {
        headers: { Accept: "application/json", "X-Requested-With": "XMLHttpRequest" },
        credentials: "same-origin",
        cache: "no-store",
        signal: request.signal,
      });
      const result = await response.json();

      if (!response.ok) {
        const validationMessage = Object.values(result.errors || {}).flat()[0];
        throw new Error(validationMessage || result.message || "No fue posible consultar los horarios.");
      }

      const slots = Array.isArray(result.slots) ? result.slots : [];
      time.replaceChildren(new Option("Selecciona un horario", ""));
      let availableCount = 0;

      slots.forEach((slot) => {
        const option = new Option(
          `${slot.time} · ${slot.available ? "Disponible" : "Ocupado"}`,
          slot.time
        );
        option.disabled = !slot.available;
        time.add(option);
        if (slot.available) availableCount += 1;
      });

      time.disabled = availableCount === 0;
      if (availableCount > 0) {
        const previousOption = Array.from(time.options).find(
          (option) => option.value === previousSelection && !option.disabled
        );
        if (previousOption) time.value = previousSelection;
      }

      status.textContent = availableCount
        ? `${availableCount} horarios disponibles · duración ${result.duration_minutes} min`
        : "No hay horarios disponibles para esa fecha y cantidad de personas.";
      time.dataset.selectedTime = "";
    } catch (error) {
      if (error.name === "AbortError") return;
      time.replaceChildren(new Option("Disponibilidad no disponible", ""));
      time.disabled = true;
      status.textContent = error.message || "No se pudo consultar la disponibilidad.";
    }
  }

  date.addEventListener("change", loadAvailability);
  people.addEventListener("change", loadAvailability);
  loadAvailability();
})();