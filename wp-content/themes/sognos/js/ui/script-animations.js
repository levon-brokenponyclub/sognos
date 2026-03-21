/* ========================
  SCROLL ANIMATIONS
======================== */

function sognos_scroll_animations() {
  const elements = document.querySelectorAll(".reveal, .stagger");

  if (!elements.length) return;

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add("in-view");
        }
      });
    },
    {
      threshold: 0.15,
    },
  );

  elements.forEach((el) => observer.observe(el));
}
