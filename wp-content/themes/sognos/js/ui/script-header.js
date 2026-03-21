/* ========================
  HEADER SCROLL BEHAVIOUR
======================== */

function sognos_sync_mega_top() {
  const header = document.querySelector(".elementor-location-header");
  if (!header) return;
  const rect = header.getBoundingClientRect();
  document.documentElement.style.setProperty(
    "--mega-wrapper-top",
    rect.bottom + "px",
  );
}

function sognos_header_scroll() {
  const header = document.querySelector(".elementor-location-header");
  if (!header) return;

  // Set initial position
  sognos_sync_mega_top();

  let lastScroll = 0;
  let ticking = false;

  const shrinkThreshold = 40; // when header shrinks
  const hideThreshold = 120; // when header starts hiding
  const delta = 5; // ignore micro scroll

  function updateHeader() {
    const currentScroll = window.scrollY;

    /* ---- Shrink ---- */
    if (currentScroll > shrinkThreshold) {
      header.classList.add("is-scrolled");
    } else {
      header.classList.remove("is-scrolled");
    }

    /* ---- Hide / Show ---- */
    if (Math.abs(currentScroll - lastScroll) > delta) {
      if (currentScroll > lastScroll && currentScroll > hideThreshold) {
        // scrolling DOWN
        header.classList.add("is-hidden");
      } else {
        // scrolling UP
        header.classList.remove("is-hidden");
      }

      lastScroll = currentScroll;
    }

    sognos_sync_mega_top();
    ticking = false;
  }

  window.addEventListener(
    "scroll",
    () => {
      if (!ticking) {
        window.requestAnimationFrame(updateHeader);
        ticking = true;
      }
    },
    { passive: true },
  );
}
