// comboEffect.js
document.addEventListener("DOMContentLoaded", () => {
  const combos = document.querySelectorAll(".combo-card");

  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add("show");
        observer.unobserve(entry.target); // chỉ animate 1 lần
      }
    });
  }, { threshold: 0.2 });

  combos.forEach(combo => observer.observe(combo));
});
