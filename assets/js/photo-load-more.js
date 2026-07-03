document.addEventListener("DOMContentLoaded", () => {
  const button = document.querySelector(".js-load-more-photos");
  const grid = document.querySelector(".js-photo-list-grid");

  if (!button || !grid) {
    return;
  }

  button.addEventListener("click", async () => {
    const currentPage = Number(button.dataset.page);
    const nextPage = currentPage + 1;
    const maxPages = Number(button.dataset.maxPages);

    const formData = new FormData();

    formData.append("action", button.dataset.action);
    formData.append("nonce", button.dataset.nonce);
    formData.append("page", nextPage);

    button.disabled = true;
    button.textContent = "Chargement...";

    try {
      const response = await fetch(button.dataset.ajaxUrl, {
        method: "POST",
        body: formData,
      });

      const result = await response.json();

      if (!result.success) {
        button.remove();
        return;
      }

      grid.insertAdjacentHTML("beforeend", result.data.html);
      button.dataset.page = nextPage;

      if (nextPage >= maxPages) {
        button.remove();
        return;
      }

      button.disabled = false;
      button.textContent = "Charger plus";
    } catch (error) {
      button.disabled = false;
      button.textContent = "Charger plus";
      console.error("Erreur Ajax :", error);
    }
  });
});
