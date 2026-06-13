const filterButtons = document.querySelectorAll("[data-course-filter]");
const filterCards = document.querySelectorAll("[data-course-category]");

if (filterButtons.length && filterCards.length) {
  filterButtons.forEach((button) => {
    button.addEventListener("click", () => {
      const filterValue = button.dataset.courseFilter;

      filterButtons.forEach((activeButton) => {
        activeButton.classList.toggle("active", activeButton === button);
        activeButton.setAttribute("aria-pressed", String(activeButton === button));
      });

      filterCards.forEach((card) => {
        const shouldShow = filterValue === "all" || card.dataset.courseCategory === filterValue;
        card.hidden = !shouldShow;
      });
    });
  });
}
