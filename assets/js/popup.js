const enquiryModal = document.getElementById("enquiryModal");

if (enquiryModal) {
  const modalPanel = enquiryModal.querySelector(".enquiry-modal__panel");
  const modalForm = enquiryModal.querySelector("[data-enquiry-form]");
  const feedback = enquiryModal.querySelector("[data-enquiry-feedback]");
  const courseField = enquiryModal.querySelector("#enquiryCourse");
  const messageField = enquiryModal.querySelector("#enquiryMessage");
  const closeButtons = enquiryModal.querySelectorAll("[data-modal-close]");
  const focusableSelector = [
    "a[href]",
    "button:not([disabled])",
    "textarea:not([disabled])",
    "input:not([disabled])",
    "select:not([disabled])",
    "[tabindex]:not([tabindex='-1'])"
  ].join(",");

  let triggerElement = null;

  const getFocusableElements = () => Array.from(enquiryModal.querySelectorAll(focusableSelector))
    .filter((element) => element.offsetParent !== null);

  const lockScroll = () => {
    document.body.classList.add("modal-open");
  };

  const unlockScroll = () => {
    document.body.classList.remove("modal-open");
  };

  const openModal = (source) => {
    triggerElement = source || document.activeElement;
    enquiryModal.classList.add("is-open");
    enquiryModal.setAttribute("aria-hidden", "false");
    lockScroll();

    if (courseField) {
      const requestedCourse = source?.dataset?.course || source?.dataset?.enquiryCourse || "";
      if (requestedCourse) {
        const matchingOption = Array.from(courseField.options).find((option) => option.value.toLowerCase() === requestedCourse.toLowerCase());
        if (matchingOption) {
          courseField.value = matchingOption.value;
        } else {
          courseField.value = requestedCourse;
        }
      } else {
        courseField.value = "General Enquiry";
      }
    }

    if (messageField && source?.dataset?.enquiryMessage) {
      messageField.value = source.dataset.enquiryMessage;
    }

    if (feedback) {
      feedback.hidden = true;
      feedback.textContent = "";
    }

    window.setTimeout(() => {
      const focusable = getFocusableElements();
      (focusable[0] || modalPanel || enquiryModal).focus?.();
    }, 0);
  };

  const closeModal = () => {
    enquiryModal.classList.remove("is-open");
    enquiryModal.setAttribute("aria-hidden", "true");
    unlockScroll();

    if (triggerElement && typeof triggerElement.focus === "function") {
      triggerElement.focus();
    }

    triggerElement = null;
  };

  document.addEventListener("click", (event) => {
    const trigger = event.target.closest("[data-enquiry-trigger]");
    if (trigger) {
      event.preventDefault();
      openModal(trigger);
      return;
    }

    if (event.target.closest("[data-modal-close]")) {
      event.preventDefault();
      closeModal();
    }
  });

  document.addEventListener("keydown", (event) => {
    if (!enquiryModal.classList.contains("is-open")) {
      return;
    }

    if (event.key === "Escape") {
      event.preventDefault();
      closeModal();
      return;
    }

    if (event.key !== "Tab") {
      return;
    }

    const focusableElements = getFocusableElements();
    if (!focusableElements.length) {
      event.preventDefault();
      return;
    }

    const firstElement = focusableElements[0];
    const lastElement = focusableElements[focusableElements.length - 1];
    const activeElement = document.activeElement;

    if (event.shiftKey && activeElement === firstElement) {
      event.preventDefault();
      lastElement.focus();
    } else if (!event.shiftKey && activeElement === lastElement) {
      event.preventDefault();
      firstElement.focus();
    }
  });

  closeButtons.forEach((button) => {
    button.addEventListener("click", closeModal);
  });

  if (modalForm) {
    modalForm.addEventListener("submit", (event) => {
      event.preventDefault();

      if (!modalForm.checkValidity()) {
        modalForm.reportValidity();
        return;
      }

      if (feedback) {
        feedback.hidden = false;
        feedback.textContent = "Thanks. Our team will contact you shortly with the details you requested.";
      }

      modalForm.reset();
      if (courseField) {
        courseField.value = "General Enquiry";
      }
    });
  }
}
