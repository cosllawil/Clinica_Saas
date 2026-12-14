document.addEventListener("DOMContentLoaded", function () {
  if (typeof lucide !== "undefined") {
    lucide.createIcons();
  }

  const searchForm = document.getElementById("search-pagos-form");
  const searchInput = document.getElementById("search-pagos-input");

  if (searchInput && searchForm) {
    let typingTimer;
    const doneTypingInterval = 120;
    let abortController = null;

    const performSearch = () => {
      const val = searchInput.value.trim();
      const url =
        "/Clinica_Saas/historial-pagos?search=" + encodeURIComponent(val);

      if (abortController) abortController.abort();
      abortController = new AbortController();

      const tbody = document.getElementById("pagos-list");
      if (tbody) tbody.style.opacity = "0.5";

      fetch(url, {
        signal: abortController.signal,
      })
        .then((res) => res.text())
        .then((html) => {
          const parser = new DOMParser();
          const doc = parser.parseFromString(html, "text/html");

          const newTbody = doc.getElementById("pagos-list");
          if (newTbody && tbody) {
            tbody.innerHTML = newTbody.innerHTML;
            tbody.style.opacity = "1";
          }

          const currentPagination = document.querySelector(
            ".table-footer-pagination",
          );
          const newPagination = doc.querySelector(".table-footer-pagination");
          if (currentPagination && newPagination) {
            currentPagination.innerHTML = newPagination.innerHTML;
          }

          if (typeof lucide !== "undefined") {
            lucide.createIcons();
          }
        })
        .catch((err) => {
          if (err.name !== "AbortError" && tbody) {
            tbody.style.opacity = "1";
          }
        });
    };

    searchForm.addEventListener("submit", (e) => {
      e.preventDefault();
      performSearch();
    });

    searchInput.addEventListener("input", () => {
      clearTimeout(typingTimer);
      typingTimer = setTimeout(performSearch, doneTypingInterval);
    });

    const val = searchInput.value;
    if (val) {
      searchInput.focus();
      searchInput.setSelectionRange(val.length, val.length);
    }
  }

  document.addEventListener("click", function (e) {
    const link = e.target.closest(".table-footer-pagination .btn-page-link");
    if (link && link.href) {
      e.preventDefault();
      const url = link.href;
      const tbody = document.getElementById("pagos-list");
      if (tbody) tbody.style.opacity = "0.5";

      fetch(url)
        .then((res) => res.text())
        .then((html) => {
          const parser = new DOMParser();
          const doc = parser.parseFromString(html, "text/html");
          const newTbody = doc.getElementById("pagos-list");
          if (newTbody && tbody) {
            tbody.innerHTML = newTbody.innerHTML;
            tbody.style.opacity = "1";
          }
          const currentPagination = document.querySelector(
            ".table-footer-pagination",
          );
          const newPagination = doc.querySelector(".table-footer-pagination");
          if (currentPagination && newPagination) {
            currentPagination.innerHTML = newPagination.innerHTML;
          }
          if (typeof lucide !== "undefined") {
            lucide.createIcons();
          }
        })
        .catch(() => {
          if (tbody) tbody.style.opacity = "1";
          window.location.href = url;
        });
    }
  });
});
