/* ========================
  KNOWLEDGE HUB MENU DYNAMIC
======================== */

function sognos_knowledge_hub_menu_dynamic() {
  const menu =
    document.querySelector(".menu") ||
    document.querySelector(".elementor-nav-menu") ||
    document.querySelector(".elementor-nav-menu--main .elementor-nav-menu");
  if (!menu) return;

  const knowledgeItem = menu.querySelector(".has-mega.knowledge");
  if (!knowledgeItem) return;

  const panel = sognos_get_mega_panel("knowledge");
  if (!panel) return;

  const right = panel.querySelector(".mega-right");
  if (!right) return;

  const subMenu = knowledgeItem.querySelector(":scope > ul");
  if (!subMenu) return;

  const links = subMenu.querySelectorAll(":scope > li > a");
  if (!links.length) return;

  right.innerHTML = "";

  const col = document.createElement("div");
  col.classList.add("mega-col");

  links.forEach((link) => {
    const a = document.createElement("a");
    a.href = link.href;
    a.textContent = link.textContent.trim();
    col.appendChild(a);
  });

  right.appendChild(col);
}
