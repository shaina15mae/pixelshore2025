$(document).ready(function () {
  $("#main-navigation").collapse("hide");
});

// animation for gradient section
document.addEventListener("DOMContentLoaded", function () {
  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add("animate-fade-in");
        } else {
          entry.target.classList.remove("animate-fade-in");
        }
      });
    },
    { threshold: 0.2 }
  );

  document.querySelectorAll(".fade-on-scroll").forEach((el) => {
    observer.observe(el);
  });
});

entries.forEach((entry, index) => {
  if (entry.isIntersecting) {
    setTimeout(() => {
      entry.target.classList.add("animate-fade-in");
    }, index * 150);
    observer.unobserve(entry.target);
  }
});
