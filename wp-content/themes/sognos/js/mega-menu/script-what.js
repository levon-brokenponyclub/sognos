/* ========================
  WHAT PANEL LEFT CONTENT
======================== */

function sognos_update_what_left_content(panel, data) {
  if (!panel || !data || !data.what_left) return;

  const left = panel.querySelector(".mega-left");
  if (!left) return;

  const leftData = data.what_left;

  if (leftData.background_color) {
    left.style.backgroundColor = leftData.background_color;
  }

  const heading = left.querySelector(
    "h1, h2, h3, h4, .elementor-heading-title",
  );
  if (heading && leftData.heading) {
    heading.textContent = leftData.heading;
  }

  const description = left.querySelector("p");
  if (description && leftData.description) {
    description.textContent = leftData.description;
  }

  const icon = left.querySelector("img");
  if (icon && leftData.icon) {
    icon.src = leftData.icon;
  }

  const emailLink = left.querySelector('a[href^="mailto:"]');
  if (emailLink && leftData.email) {
    emailLink.href = `mailto:${leftData.email}`;
    emailLink.textContent = leftData.email;
  }

  const phoneLink = left.querySelector('a[href^="tel:"]');
  if (phoneLink && leftData.phone) {
    const phoneValue = leftData.phone.replace(/\s+/g, "");
    phoneLink.href = `tel:${phoneValue}`;
    phoneLink.textContent = leftData.phone;
  }
}

/* ========================
  WHAT MENU DYNAMIC
======================== */

function sognos_what_menu_dynamic() {
  const panel = sognos_get_mega_panel("what");
  if (!panel) return;

  // Get menu data from localized script
  if (typeof sognosMegaMenu === "undefined") {
    return;
  }

  const data = sognosMegaMenu;

  // Update all left panel content from Site Options on every run
  sognos_update_what_left_content(panel, data);

  const right = panel.querySelector(".mega-right");
  if (!right) return;

  // Check if already rendered
  if (right.querySelector(".mega-col")) {
    return;
  }

  // Clear existing content
  right.innerHTML = "";

  // Use Site Options JSON columns when present, otherwise use defaults
  const configuredColumns = Array.isArray(data.what_columns_config)
    ? data.what_columns_config
    : [];

  const columns = configuredColumns.length
    ? configuredColumns
    : [
        { title: "Products", source: "product" },
        { title: "Solutions", source: "solution" },
        { title: "Industries", source: "industry" },
      ];

  const sourceMap = {
    product: "products",
    solution: "solutions",
    industry: "industries",
  };

  columns.forEach((col) => {
    const source = (col.source || "").toLowerCase();
    const key = sourceMap[source] || "";
    let items = key ? data[key] || [] : [];

    if ("manual" === source && Array.isArray(col.links)) {
      items = col.links.map((item) => ({
        title: item.label || "",
        url: item.url || "#",
      }));
    }

    if (!items.length) return;

    const colEl = document.createElement("div");
    colEl.classList.add("mega-col");

    // Add title
    const title = document.createElement("h4");
    title.textContent = col.title || "Column";
    colEl.appendChild(title);

    // Add divider
    const divider = document.createElement("div");
    divider.classList.add("mega-divider");
    colEl.appendChild(divider);

    // Add links
    items.forEach((item) => {
      const link = document.createElement("a");
      link.href = item.url;
      link.textContent = item.title;
      colEl.appendChild(link);
    });

    right.appendChild(colEl);
  });
}
