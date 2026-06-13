const prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
const canHover = window.matchMedia("(hover: hover) and (pointer: fine)").matches;

const floatingCards = document.querySelectorAll(".floating-card");
if (floatingCards.length && canHover && !prefersReducedMotion) {
  let rafId = null;
  let pointerX = window.innerWidth / 2;
  let pointerY = window.innerHeight / 2;

  const updateCards = () => {
    floatingCards.forEach((card, index) => {
      const speed = (index + 1) * 0.01;
      const x = (window.innerWidth / 2 - pointerX) * speed;
      const y = (window.innerHeight / 2 - pointerY) * speed;
      card.style.transform = `translate3d(${x}px, ${y}px, 0)`;
    });
  };

  window.addEventListener(
    "mousemove",
    (event) => {
      pointerX = event.clientX;
      pointerY = event.clientY;

      if (rafId !== null) {
        return;
      }

      rafId = window.requestAnimationFrame(() => {
        updateCards();
        rafId = null;
      });
    },
    { passive: true }
  );

  window.addEventListener("mouseleave", () => {
    floatingCards.forEach((card) => {
      card.style.transform = "";
    });
  });
}

const statCards = document.querySelectorAll(".stat-card");
if (statCards.length && canHover && !prefersReducedMotion) {
  statCards.forEach((card) => {
    card.addEventListener("mouseenter", () => {
      card.style.transform = "translateY(-6px) scale(1.01)";
    });

    card.addEventListener("mouseleave", () => {
      card.style.transform = "";
    });
  });
}

const reviewCards = document.querySelectorAll(".review-card");
if (reviewCards.length) {
  if (prefersReducedMotion || !("IntersectionObserver" in window)) {
    reviewCards.forEach((card) => {
      card.classList.add("show-card");
    });
  } else {
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add("show-card");
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.2 }
    );

    reviewCards.forEach((card) => {
      observer.observe(card);
    });
  }
}

document.querySelectorAll(".faq-item").forEach((item) => {
  const question = item.querySelector(".faq-question");

  if (!question) {
    return;
  }

  question.setAttribute("aria-expanded", item.classList.contains("active") ? "true" : "false");

  question.addEventListener("click", () => {
    const isActive = item.classList.contains("active");

    document.querySelectorAll(".faq-item.active").forEach((activeItem) => {
      if (activeItem !== item) {
        activeItem.classList.remove("active");

        const activeQuestion = activeItem.querySelector(".faq-question");
        if (activeQuestion) {
          activeQuestion.setAttribute("aria-expanded", "false");
        }
      }
    });

    item.classList.toggle("active", !isActive);
    question.setAttribute("aria-expanded", String(!isActive));
  });
});
