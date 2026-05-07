document.addEventListener("DOMContentLoaded", function () {
  const sections = document.querySelectorAll("section[id]");
  const navLinks = document.querySelectorAll(".navbar-nav .nav-link");

  function removeActiveClasses() {
    navLinks.forEach((link) => link.classList.remove("active"));
  }

  function onScroll() {
    let current = "";

    sections.forEach((section) => {
      const sectionTop = section.offsetTop - 80;
      if (window.scrollY >= sectionTop) {
        current = section.getAttribute("id");
      }
    });

    removeActiveClasses();

    navLinks.forEach((link) => {
      const href = link.getAttribute("href");
      if (href && href.includes("#" + current)) {
        link.classList.add("active");
      }
    });
  }

  window.addEventListener("scroll", onScroll);
});
