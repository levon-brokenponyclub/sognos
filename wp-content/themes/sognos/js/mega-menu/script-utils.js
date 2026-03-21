/* ========================
  MEGA PANEL HELPERS
======================== */

function sognos_force_mega_attributes() {
  const wrapper = document.querySelector(".sognos-mega-wrapper");
  if (!wrapper) return;

  const panels = wrapper.querySelectorAll(".mega-panel");
  if (!panels.length) return;

  const expectedKeys = ["what", "about", "knowledge"];

  panels.forEach((panel, index) => {
    if (index >= expectedKeys.length) return;

    const currentValue = panel.getAttribute("data-menu");
    // Only set if missing or empty
    if (!currentValue || currentValue === "") {
      panel.setAttribute("data-menu", expectedKeys[index]);
    }
  });
}

function sognos_get_mega_panel(key) {
  // First try: querySelector by data-menu attribute
  let panel = document.querySelector(`.mega-panel[data-menu="${key}"]`);

  if (panel) {
    return panel;
  }

  // Fallback: use panel order map
  const wrapper = document.querySelector(".sognos-mega-wrapper");
  if (!wrapper) {
    return null;
  }

  const panels = wrapper.querySelectorAll(".mega-panel");
  const orderMap = {
    what: 0,
    about: 1,
    knowledge: 2,
  };

  const index = orderMap[key];
  if (index === undefined || index >= panels.length) {
    return null;
  }

  panel = panels[index];

  // Set the missing attribute
  if (
    !panel.getAttribute("data-menu") ||
    panel.getAttribute("data-menu") === ""
  ) {
    panel.setAttribute("data-menu", key);
  }

  return panel;
}
