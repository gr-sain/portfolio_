// Helper: select elements
const $ = (selector, all = false) =>
  all ? document.querySelectorAll(selector) : document.querySelector(selector);

document.addEventListener("DOMContentLoaded", () => {
  // Current year in footer
  const yearEl = $("#currentYear");
  if (yearEl) {
    yearEl.textContent = new Date().getFullYear();
  }

  // Navbar solid background after scroll
  const navbar = $("#mainNavbar");
  const handleNavbarScroll = () => {
    if (!navbar) return;
    if (window.scrollY > 40) {
      navbar.classList.add("navbar-scrolled");
    } else {
      navbar.classList.remove("navbar-scrolled");
    }
  };
  handleNavbarScroll();
  window.addEventListener("scroll", handleNavbarScroll);

  // Back to top button
  const backToTopBtn = $("#backToTop");
  if (backToTopBtn) {
    const toggleBackToTop = () => {
      if (window.scrollY > 250) {
        backToTopBtn.classList.add("show");
      } else {
        backToTopBtn.classList.remove("show");
      }
    };
    toggleBackToTop();
    window.addEventListener("scroll", toggleBackToTop);

    backToTopBtn.addEventListener("click", () => {
      window.scrollTo({ top: 0, behavior: "smooth" });
    });
  }

  // Theme toggle with localStorage
  const rootHtml = document.documentElement;
  const themeToggleBtn = $("#themeToggle");
  const themeIcon = $("#themeIcon");
  const themeLabel = $("#themeLabel");

  const applyTheme = (mode) => {
    rootHtml.setAttribute("data-bs-theme", mode);
    if (mode === "dark") {
      themeIcon.classList.remove("bi-moon-stars");
      themeIcon.classList.add("bi-sun");
      if (themeLabel) themeLabel.textContent = "Light";
    } else {
      themeIcon.classList.remove("bi-sun");
      themeIcon.classList.add("bi-moon-stars");
      if (themeLabel) themeLabel.textContent = "Dark";
    }
  };

  const storedTheme = localStorage.getItem("theme");
  if (storedTheme === "dark" || storedTheme === "light") {
    applyTheme(storedTheme);
  } else {
    // Respect prefers-color-scheme
    const prefersDark = window.matchMedia(
      "(prefers-color-scheme: dark)",
    ).matches;
    applyTheme(prefersDark ? "dark" : "light");
  }

  if (themeToggleBtn) {
    themeToggleBtn.addEventListener("click", () => {
      const current =
        rootHtml.getAttribute("data-bs-theme") === "dark" ? "dark" : "light";
      const next = current === "dark" ? "light" : "dark";
      applyTheme(next);
      localStorage.setItem("theme", next);
    });
  }

  // Simple typing text effect for hero role
  const roles = ["Front-end Developer", "PHP Backend Developer", "JavaScript"];
  const roleEl = $("#typedRole");
  let roleIndex = 0;
  let charIndex = 0;
  let typing = true;

  const typeSpeed = 120;
  const eraseSpeed = 60;
  const holdTime = 1400;

  const typeLoop = () => {
    if (!roleEl) return;
    const currentRole = roles[roleIndex];

    if (typing) {
      roleEl.textContent = currentRole.substring(0, charIndex + 1);
      charIndex++;
      if (charIndex === currentRole.length) {
        typing = false;
        setTimeout(typeLoop, holdTime);
      } else {
        setTimeout(typeLoop, typeSpeed);
      }
    } else {
      roleEl.textContent = currentRole.substring(0, charIndex - 1);
      charIndex--;
      if (charIndex === 0) {
        typing = true;
        roleIndex = (roleIndex + 1) % roles.length;
        setTimeout(typeLoop, typeSpeed);
      } else {
        setTimeout(typeLoop, eraseSpeed);
      }
    }
  };
  setTimeout(typeLoop, 600);

  // Reveal sections on scroll using IntersectionObserver
  const revealEls = $(".reveal", true);
  if (revealEls.length && "IntersectionObserver" in window) {
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add("visible");
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.1, rootMargin: "0px 0px -40px 0px" },
    );

    revealEls.forEach((el) => observer.observe(el));
  }

  // Stats counter animation
  const statNumbers = $(".stat-number", true);
  if (statNumbers.length && "IntersectionObserver" in window) {
    const counterObserver = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;
          const el = entry.target;
          const target = parseInt(el.getAttribute("data-count"), 10) || 0;
          const duration = 1800;
          const step = target / (duration / 16);
          let current = 0;

          const updateCounter = () => {
            current += step;
            if (current < target) {
              el.textContent = Math.floor(current);
              requestAnimationFrame(updateCounter);
            } else {
              el.textContent = target;
            }
          };
          updateCounter();
          counterObserver.unobserve(el);
        });
      },
      { threshold: 0.5 },
    );
    statNumbers.forEach((el) => counterObserver.observe(el));
  }

  // Animate skill progress bars when they come into view
  const skillBars = $(".skill-item .progress-bar", true);
  if (skillBars.length && "IntersectionObserver" in window) {
    const skillObserver = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            const bar = entry.target;
            const targetWidth = bar.getAttribute("data-target-width") || "0";
            bar.style.width = targetWidth + "%";
            skillObserver.unobserve(bar);
          }
        });
      },
      { threshold: 0.4 },
    );

    skillBars.forEach((bar) => skillObserver.observe(bar));
  } else {
    // Fallback: set widths immediately
    skillBars.forEach((bar) => {
      const targetWidth = bar.getAttribute("data-target-width") || "0";
      bar.style.width = targetWidth + "%";
    });
  }

  // Portfolio filter
  const filterButtons = $(".filter-btn-group .btn", true);
  const portfolioItems = $("#portfolioGrid .portfolio-item", true);

  filterButtons.forEach((btn) => {
    btn.addEventListener("click", () => {
      const filterValue = btn.getAttribute("data-filter");

      // Active button
      filterButtons.forEach((b) => b.classList.remove("active"));
      btn.classList.add("active");

      // Filter items
      portfolioItems.forEach((item) => {
        const itemCat = item.getAttribute("data-category");
        if (filterValue === "all" || filterValue === itemCat) {
          item.classList.remove("d-none");
        } else {
          item.classList.add("d-none");
        }
      });
    });
  });

  // Portfolio modal dynamic content
  const projectModal = $("#projectModal");
  if (projectModal) {
    projectModal.addEventListener("show.bs.modal", (event) => {
      const button = event.relatedTarget;
      if (!button) return;
      const title = button.getAttribute("data-title") || "Project";
      const description =
        button.getAttribute("data-description") ||
        "Project description goes here.";

      const titleEl = $("#projectModalLabel");
      const descEl = $("#projectModalDescription");
      if (titleEl) titleEl.textContent = title;
      if (descEl) descEl.textContent = description;
    });
  }

  // Contact form – AJAX submit to PHP/MySQL
  const contactForm = $("#contactForm");
  const formStatus = $("#formStatus");
  const submitBtn = contactForm
    ? contactForm.querySelector('button[type="submit"]')
    : null;

  if (contactForm) {
    contactForm.addEventListener("submit", async (e) => {
      e.preventDefault();
      e.stopPropagation();

      if (!contactForm.checkValidity()) {
        contactForm.classList.add("was-validated");
        if (formStatus) {
          formStatus.textContent =
            "Please fill in all required fields correctly.";
          formStatus.classList.remove("text-success");
          formStatus.classList.add("text-danger");
        }
        return;
      }

      const originalLabel = submitBtn ? submitBtn.innerHTML : "";
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML =
          '<span class="spinner-border spinner-border-sm me-1"></span> Sending...';
      }
      if (formStatus) {
        formStatus.textContent = "";
        formStatus.classList.remove("text-danger", "text-success");
      }

      try {
        const formData = new FormData(contactForm);
        const response = await fetch("api/contact.php", {
          method: "POST",
          body: formData,
        });
        const data = await response.json().catch(() => ({}));

        if (data.success) {
          if (formStatus) {
            formStatus.textContent =
              data.message || "Message sent! I will get back to you soon.";
            formStatus.classList.remove("text-danger");
            formStatus.classList.add("text-success");
          }
          contactForm.reset();
          contactForm.classList.remove("was-validated");
        } else {
          if (formStatus) {
            formStatus.textContent =
              data.message || "Something went wrong. Please try again.";
            formStatus.classList.remove("text-success");
            formStatus.classList.add("text-danger");
          }
        }
      } catch (err) {
        if (formStatus) {
          formStatus.textContent =
            "Network error. Please check your connection and try again.";
          formStatus.classList.remove("text-success");
          formStatus.classList.add("text-danger");
        }
      } finally {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.innerHTML = originalLabel;
        }
      }
    });
  }
});
