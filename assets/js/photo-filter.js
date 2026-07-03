document.addEventListener("DOMContentLoaded", () => {
  const photoList = document.querySelector(".js-photo-list");
  const grid = document.querySelector(".js-photo-list-grid");
  const filtersForm = document.querySelector(".js-photo-filters");
  const loadMoreButton = document.querySelector(".js-load-more-photos");

  if (!photoList || !grid || !filtersForm) {
    return;
  }

  async function fetchFilteredPhotos() {
    const formData = new FormData(filtersForm);

    formData.append("action", photoList.dataset.action);
    formData.append("nonce", photoList.dataset.nonce);
    formData.append("page", 1);

    grid.innerHTML = '<p class="photo-list__loading">Chargement...</p>';

    try {
      const response = await fetch(photoList.dataset.ajaxUrl, {
        method: "POST",
        body: formData,
      });

      const result = await response.json();

      if (!result.success) {
        grid.innerHTML =
          '<p class="photo-list__empty">Erreur de chargement.</p>';
        return;
      }

      grid.innerHTML = result.data.html;

      if (loadMoreButton) {
        loadMoreButton.dataset.page = "1";
        loadMoreButton.dataset.maxPages = result.data.maxNumPages;

        if (Number(result.data.maxNumPages) > 1) {
          loadMoreButton.style.display = "block";
          loadMoreButton.disabled = false;
          loadMoreButton.textContent = "Charger plus";
        } else {
          loadMoreButton.style.display = "none";
        }
      }
    } catch (error) {
      grid.innerHTML = '<p class="photo-list__empty">Erreur de chargement.</p>';
      console.error("Erreur Ajax filtres :", error);
    }
  }

  filtersForm.addEventListener("change", fetchFilteredPhotos);
});
