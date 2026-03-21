/* ========================
  INIT
======================== */

document.addEventListener("DOMContentLoaded", function () {
  // Small delay to ensure data-menu attributes are set
  setTimeout(function () {
    sognos_force_mega_attributes();
    sognos_scroll_animations();
    sognos_header_scroll();
    sognos_mega_menu();
    sognos_about_menu_dynamic();
    sognos_what_menu_dynamic();
    sognos_knowledge_hub_menu_dynamic();
  }, 50);
});

window.addEventListener("load", sognos_console_intro);
