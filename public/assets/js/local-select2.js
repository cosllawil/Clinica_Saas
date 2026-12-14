function initLocalSelect2() {
  if (window.jQuery && $.fn.select2 && document.querySelector(".setup-wizard-layout select.select2-hidden-accessible")) return;
  document.querySelectorAll(".setup-wizard-layout select").forEach((select) => {
    if (select.dataset.localSelectReady === "1") return;
    select.dataset.localSelectReady = "1";
    const wrap = document.createElement("div");
    wrap.className = "local-select2";
    const button = document.createElement("button");
    button.type = "button";
    button.className = "local-select2__button";
    button.setAttribute("aria-expanded", "false");
    const menu = document.createElement("div");
    menu.className = "local-select2__menu";
    [...select.options].forEach((option) => {
      const item = document.createElement("button");
      item.type = "button";
      item.className = "local-select2__option";
      item.textContent = option.textContent;
      item.dataset.value = option.value;
      item.addEventListener("click", () => {
        select.value = option.value;
        select.dispatchEvent(new Event("change", { bubbles: true }));
        button.firstChild.textContent = option.textContent;
        menu.classList.remove("is-open");
        button.setAttribute("aria-expanded", "false");
      });
      menu.appendChild(item);
    });
    const selected = select.options[select.selectedIndex];
    button.append(document.createTextNode(selected?.textContent || "Seleccione..."));
    const arrow = document.createElement("span");
    arrow.textContent = "⌄";
    button.append(arrow);
    button.addEventListener("click", () => {
      const open = menu.classList.toggle("is-open");
      button.setAttribute("aria-expanded", String(open));
    });
    wrap.append(button, menu);
    select.hidden = true;
    select.parentNode.insertBefore(wrap, select);
    document.addEventListener("click", (event) => {
      if (!wrap.contains(event.target)) {
        menu.classList.remove("is-open");
        button.setAttribute("aria-expanded", "false");
      }
    });
  });
}

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", initLocalSelect2);
} else {
  initLocalSelect2();
}
