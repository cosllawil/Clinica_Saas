document.addEventListener("DOMContentLoaded", () => {
  const banner = document.querySelector(".branch-selector-stage__heading");
  if (banner && !banner.querySelector(".branch-particles-layer")) {
    const layer = document.createElement("div");
    layer.className = "branch-particles-layer";
    for (let i = 0; i < 28; i += 1) {
      const particle = document.createElement("span");
      particle.style.left = `${3 + ((i * 37) % 94)}%`;
      particle.style.top = `${8 + ((i * 53) % 82)}%`;
      particle.style.animationDelay = `${(i % 8) * -0.45}s`;
      particle.style.animationDuration = `${3.5 + (i % 5) * 0.6}s`;
      layer.appendChild(particle);
    }
    banner.appendChild(layer);
  }
  document.addEventListener("contextmenu", (event) => event.preventDefault());
  const benefitIcons = ["users-round", "shield-check", "clock-3", "chart-no-axes-column-increasing"];
  document.querySelectorAll(".benefits span").forEach((item, index) => {
    item.textContent = "";
    item.innerHTML = `<i data-lucide="${benefitIcons[index] || "circle"}"></i>`;
  });
  document.querySelectorAll(".branch-title h3").forEach((item) => {
    item.textContent = item.textContent.trim();
  });
  document.querySelectorAll(".branch-title span").forEach((item) => {
    item.innerHTML = `<i data-lucide="circle-check"></i>${item.textContent.trim()}`;
  });
  document.querySelectorAll(".branch-address").forEach((item) => {
    item.innerHTML = `<i data-lucide="map-pin"></i>${item.textContent.trim()}`;
  });
  document.querySelectorAll(".branch-card-body p:not(.branch-address)").forEach((item, index) => {
    const icons = ["users-round", "stethoscope", "accessibility"];
    item.insertAdjacentHTML("afterbegin", `<i data-lucide="${icons[index % icons.length]}"></i>`);
  });
  if (typeof lucide !== "undefined") lucide.createIcons();
  const token = document.querySelector('meta[name="csrf-token"]')?.content || "";
  const menuButton = document.querySelector("#user-menu-button");
  const menu = document.querySelector("#user-menu");
  const logoutModal = document.querySelector("[data-logout-modal]");
  document.querySelector("[data-logout-trigger]")?.addEventListener("click", (event) => {
    event.preventDefault();
    if (logoutModal) {
      logoutModal.hidden = false;
      logoutModal.classList.remove("hidden", "opacity-0");
      logoutModal.classList.add("flex", "opacity-100");
      document.querySelector("#logout-modal-content")?.classList.remove("scale-95", "opacity-0");
      document.querySelector("#logout-modal-content")?.classList.add("scale-100", "opacity-100");
    }
    document.body.classList.add("modal-open");
  });
  document.querySelectorAll("[data-logout-cancel]").forEach((item) => item.addEventListener("click", () => {
    if (logoutModal) {
      logoutModal.hidden = true;
      logoutModal.classList.add("hidden", "opacity-0");
      logoutModal.classList.remove("flex", "opacity-100");
      document.querySelector("#logout-modal-content")?.classList.add("scale-95", "opacity-0");
      document.querySelector("#logout-modal-content")?.classList.remove("scale-100", "opacity-100");
    }
    document.body.classList.remove("modal-open");
  }));

  menuButton?.addEventListener("click", () => {
    const open = menu?.hidden === false;
    if (menu) menu.hidden = open;
    menuButton.setAttribute("aria-expanded", String(!open));
  });

  document.querySelectorAll(".branch-selector-card__enter[data-branch-id]").forEach((button) => {
    button?.addEventListener("click", async () => {
      if (button.disabled) return;
      button.disabled = true;
      button.textContent = "Ingresando...";
      try {
        const body = new URLSearchParams({ sede_id: button.dataset.branchId, _csrf: token });
        const response = await fetch("/Clinica_Saas/api/seleccionar-sede", {
          method: "POST",
          headers: { "Content-Type": "application/x-www-form-urlencoded", "X-CSRF-Token": token },
          body,
        });
        const result = await response.json();
        if (!response.ok || !result.success) throw new Error(result.error || "No se pudo seleccionar la sede.");
        window.location.href = result.redirect || "/Clinica_Saas/dashboard";
      } catch (error) {
        button.disabled = false;
        button.textContent = "Ingresar →";
        window.alert(error.message || "No se pudo seleccionar la sede.");
      }
    });
  });
  const cards = [...document.querySelectorAll(".branch-selector-card")];
  const detail = document.querySelector(".branch-selection-detail");
  const paintDetail = (card) => {
    if (!detail || !card) return;
    detail.querySelector(".branch-selection-detail__image").src = card.dataset.branchImage;
    detail.querySelector(".branch-selection-detail__image").alt = card.dataset.branchName;
    detail.querySelector("h2").textContent = card.dataset.branchName;
    detail.querySelector(".branch-selection-detail__address span").textContent = card.dataset.branchAddress;
    detail.querySelectorAll(".branch-selection-detail__stats b").forEach((el, i) => el.textContent = [card.dataset.branchUsers, card.dataset.branchMedics, card.dataset.branchPatients][i]);
    detail.querySelectorAll(".branch-selection-detail__stats div").forEach((item, i) => {
      item.style.setProperty("--stat-icon", `url('data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2228%22 height=%2228%22 viewBox=%220 0 24 24%22 fill=%22none%22 stroke=%22%231765c0%22 stroke-width=%221.8%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22%3E%3Cpath d=%22M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2%22/%3E%3Ccircle cx=%229%22 cy=%227%22 r=%224%22/%3E%3Cpath d=%22M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75%22/%3E%3C/svg%3E')`);
    });
    detail.querySelector(".branch-selection-detail__enter").onclick = () => card.querySelector(".branch-selector-card__enter")?.click();
    cards.forEach((item) => item.classList.toggle("is-selected", item === card));
    if (typeof lucide !== "undefined") lucide.createIcons();
  };
  cards.forEach((card) => card.addEventListener("click", (event) => {
    if (!event.target.closest("button")) paintDetail(card);
  }));
  paintDetail(cards[0]);
});
