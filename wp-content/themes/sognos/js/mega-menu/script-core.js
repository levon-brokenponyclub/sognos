/* ========================
  MEGA MENU
======================== */

function sognos_mega_menu() {
  const triggers = document.querySelectorAll(".has-mega");
  const panels = document.querySelectorAll(".mega-panel");
  const wrapper = document.querySelector(".sognos-mega-wrapper");

  if (!triggers.length || !panels.length || !wrapper) {
    return;
  }

  let activePanel = null;
  let closeTimeout = null;

  function syncWrapperActiveState() {
    const hasActiveTrigger = !!document.querySelector(".has-mega.active-mega");
    const hasActivePanel = !!document.querySelector(".mega-panel.active");
    wrapper.classList.toggle("is-active", hasActiveTrigger || hasActivePanel);
  }

  function openPanel(panel, trigger) {
    if (!panel) return;

    panels.forEach((p) => p.classList.remove("active"));
    triggers.forEach((t) => t.classList.remove("active-mega"));
    panel.classList.add("active");
    if (trigger) trigger.classList.add("active-mega");
    activePanel = panel;
    syncWrapperActiveState();
  }

  function closePanel() {
    if (!activePanel) return;
    panels.forEach((p) => p.classList.remove("active"));
    triggers.forEach((t) => t.classList.remove("active-mega"));
    activePanel = null;
    syncWrapperActiveState();
  }

  triggers.forEach((trigger) => {
    // Get the data-menu key from classes
    let key = null;
    const classList = Array.from(trigger.classList);

    // Find the data-menu type (what, about, etc)
    for (const cls of classList) {
      if (
        cls !== "has-mega" &&
        cls !== "menu-item" &&
        cls !== "elementor-item"
      ) {
        // Check if it might be a data-menu key
        if (["what", "about", "knowledge"].includes(cls)) {
          key = cls;
          break;
        }
      }
    }

    // Fallback: try to extract from link text
    if (!key) {
      const linkText = trigger.textContent.toLowerCase();
      if (linkText.includes("what")) {
        key = "what";
      } else if (linkText.includes("about")) {
        key = "about";
      } else if (linkText.includes("knowledge")) {
        key = "knowledge";
      }
    }

    if (!key) return;

    const panel = sognos_get_mega_panel(key);

    if (!panel) return;

    /* ---- ENTER TRIGGER ---- */
    trigger.addEventListener("mouseenter", () => {
      if (closeTimeout) clearTimeout(closeTimeout);
      openPanel(panel, trigger);
    });

    /* ---- LEAVE TRIGGER ---- */
    trigger.addEventListener("mouseleave", () => {
      closeTimeout = setTimeout(() => {
        if (!panel.matches(":hover")) {
          closePanel();
        }
      }, 150);
    });

    /* ---- PANEL HOVER ---- */
    panel.addEventListener("mouseenter", () => {
      if (closeTimeout) clearTimeout(closeTimeout);
    });

    panel.addEventListener("mouseleave", () => {
      closeTimeout = setTimeout(() => {
        closePanel();
      }, 150);
    });
  });

  /* ---- SAFETY: CLICK OUTSIDE ---- */
  document.addEventListener("click", (e) => {
    if (!wrapper.contains(e.target)) {
      closePanel();
    }
  });

  // Keep wrapper state aligned if markup is pre-activated in dev scenarios.
  syncWrapperActiveState();
}

/* ========================
  MEGA PANEL OPENER
======================== */

function sognos_open_mega_panel(menuKey) {
  const panel = sognos_get_mega_panel(menuKey);
  if (!panel) return;

  // Remove active from all panels
  const allPanels = document.querySelectorAll(".mega-panel");
  allPanels.forEach((p) => p.classList.remove("active"));

  // Add active to target panel
  panel.classList.add("active");

  const wrapper = document.querySelector(".sognos-mega-wrapper");
  if (wrapper) {
    wrapper.classList.add("is-active");
  }
}
