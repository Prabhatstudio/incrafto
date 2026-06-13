const navbar = document.getElementById("navbar");
const menuBtn = document.getElementById("menuBtn");
const navLinks = document.getElementById("primaryNav");
const coursesDropdown = document.getElementById("coursesDropdown");
const coursesToggle = document.getElementById("coursesToggle");
const subTriggers = document.querySelectorAll(".sub-trigger");

const closeSubMenus = () => {
  subTriggers.forEach((trigger) => {
    trigger.setAttribute("aria-expanded", "false");
    const parent = trigger.closest(".sub-dropdown");
    if (parent) {
      parent.classList.remove("is-open");
    }
  });
};

const closeMobileNavigation = () => {
  if (!menuBtn || !navLinks) {
    return;
  }

  navLinks.classList.remove("active");
  menuBtn.setAttribute("aria-expanded", "false");
  menuBtn.setAttribute("aria-label", "Open navigation");
  document.body.style.overflow = "";

  if (coursesDropdown && coursesToggle) {
    coursesDropdown.classList.remove("is-open");
    coursesToggle.setAttribute("aria-expanded", "false");
  }

  closeSubMenus();
};

if (navbar) {
  const updateNavbarState = () => {
    navbar.classList.toggle("scrolled", window.scrollY > 50);
  };

  updateNavbarState();
  window.addEventListener("scroll", updateNavbarState);
}

if (menuBtn && navLinks) {
  menuBtn.addEventListener("click", () => {
    const isOpen = navLinks.classList.toggle("active");
    menuBtn.setAttribute("aria-expanded", String(isOpen));
    menuBtn.setAttribute("aria-label", isOpen ? "Close navigation" : "Open navigation");
    document.body.style.overflow = isOpen ? "hidden" : "";

    if (!isOpen && coursesDropdown && coursesToggle) {
      coursesDropdown.classList.remove("is-open");
      coursesToggle.setAttribute("aria-expanded", "false");
    }

    if (!isOpen) {
      closeSubMenus();
    }
  });
}

if (coursesDropdown && coursesToggle) {
  coursesToggle.addEventListener("click", (event) => {
    if (window.innerWidth > 1100) {
      return;
    }

    event.preventDefault();
    const isOpen = coursesDropdown.classList.toggle("is-open");
    coursesToggle.setAttribute("aria-expanded", String(isOpen));

    if (!isOpen) {
      closeSubMenus();
    }
  });
}

subTriggers.forEach((trigger) => {
  trigger.addEventListener("click", (event) => {
    if (window.innerWidth > 1100) {
      return;
    }

    event.preventDefault();
    const parent = trigger.closest(".sub-dropdown");
    if (!parent) {
      return;
    }

    const isOpen = parent.classList.toggle("is-open");
    trigger.setAttribute("aria-expanded", String(isOpen));
  });
});

document.addEventListener("click", (event) => {
  if (!menuBtn || !navLinks || !coursesDropdown) {
    return;
  }

  const clickedInsideMenu = navLinks.contains(event.target) || menuBtn.contains(event.target);
  if (!clickedInsideMenu) {
    closeMobileNavigation();
  }
});

document.addEventListener("keydown", (event) => {
  if (event.key === "Escape") {
    closeMobileNavigation();
  }
});

window.addEventListener("resize", () => {
  if (window.innerWidth > 1100 && menuBtn && navLinks) {
    closeMobileNavigation();
  }

  if (window.innerWidth > 1100 && coursesDropdown && coursesToggle) {
    coursesDropdown.classList.remove("is-open");
    coursesToggle.setAttribute("aria-expanded", "false");
  }

  if (window.innerWidth > 1100) {
    closeSubMenus();
  }
});
