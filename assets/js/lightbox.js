document.addEventListener("DOMContentLoaded", () => {
  const lightbox = document.querySelector(".js-lightbox");
  const image = document.querySelector(".js-lightbox-image");
  const reference = document.querySelector(".js-lightbox-reference");
  const category = document.querySelector(".js-lightbox-category");
  const closeButton = document.querySelector(".js-lightbox-close");
  const prevButton = document.querySelector(".js-lightbox-prev");
  const nextButton = document.querySelector(".js-lightbox-next");

  let photos = [];
  let currentIndex = 0;

  function updatePhotos() {
    photos = Array.from(document.querySelectorAll(".js-lightbox-open"));
  }

  function openLightbox(index) {
    const photo = photos[index];

    if (!photo) {
      return;
    }

    currentIndex = index;

    image.src = photo.dataset.full;
    image.alt = photo.dataset.reference || "Photo en plein écran";

    reference.textContent = photo.dataset.reference || "";
    category.textContent = photo.dataset.category || "";

    lightbox.classList.add("is-open");
    lightbox.setAttribute("aria-hidden", "false");
    document.body.classList.add("lightbox-open");
  }

  function closeLightbox() {
    lightbox.classList.remove("is-open");
    lightbox.setAttribute("aria-hidden", "true");
    document.body.classList.remove("lightbox-open");
    image.src = "";
  }

  function showNextPhoto() {
    currentIndex++;

    if (currentIndex >= photos.length) {
      currentIndex = 0;
    }

    openLightbox(currentIndex);
  }

  function showPrevPhoto() {
    currentIndex--;

    if (currentIndex < 0) {
      currentIndex = photos.length - 1;
    }

    openLightbox(currentIndex);
  }

  document.addEventListener("click", (event) => {
    const trigger = event.target.closest(".js-lightbox-open");

    if (!trigger) {
      return;
    }

    updatePhotos();

    const index = photos.indexOf(trigger);

    openLightbox(index);
  });

  closeButton.addEventListener("click", closeLightbox);
  nextButton.addEventListener("click", showNextPhoto);
  prevButton.addEventListener("click", showPrevPhoto);

  document.addEventListener("keydown", (event) => {
    if (!lightbox.classList.contains("is-open")) {
      return;
    }

    if (event.key === "Escape") {
      closeLightbox();
    }

    if (event.key === "ArrowRight") {
      showNextPhoto();
    }

    if (event.key === "ArrowLeft") {
      showPrevPhoto();
    }
  });
});
