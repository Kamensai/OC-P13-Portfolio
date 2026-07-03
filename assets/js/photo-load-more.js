document.addEventListener("DOMContentLoaded", () => {
  const photoList = document.querySelector(".js-photo-list");
  const grid = document.querySelector(".js-photo-list-grid");
  const filtersForm = document.querySelector(".js-photo-filters");
  const button = document.querySelector(".js-load-more-photos");

  if (!photoList || !grid || !filtersForm || !button) {
    return;
  }

  button.addEventListener("click", async () => {
    const currentPage = Number(button.dataset.page);
    const nextPage = currentPage + 1;
    const maxPages = Number(button.dataset.maxPages);

    if (nextPage > maxPages) {
      button.style.display = "none";
      return;
    }

    const formData = new FormData(filtersForm);

    formData.append("action", photoList.dataset.action);
    formData.append("nonce", photoList.dataset.nonce);
    formData.append("page", nextPage);

    button.disabled = true;
    button.textContent = "Chargement...";

    try {
      const response = await fetch(photoList.dataset.ajaxUrl, {
        method: "POST",
        body: formData,
      });

      const result = await response.json();

      if (!result.success) {
        button.style.display = "none";
        return;
      }

      grid.insertAdjacentHTML("beforeend", result.data.html);

      button.dataset.page = nextPage;
      button.dataset.maxPages = result.data.maxNumPages;

      if (nextPage >= Number(result.data.maxNumPages)) {
        button.style.display = "none";
        return;
      }

      button.disabled = false;
      button.textContent = "Charger plus";
    } catch (error) {
      button.disabled = false;
      button.textContent = "Charger plus";
      console.error("Erreur Ajax charger plus :", error);
    }
  });
});
