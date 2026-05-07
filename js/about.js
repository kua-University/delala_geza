import { API, apiGet, bindFooter, loadSession, renderUserSlot } from "./common.js";

async function init() {
  bindFooter();
  const user = await loadSession().catch(() => null);
  renderUserSlot(document.getElementById("user-profile-container"), user);

  const data = await apiGet(API.status).catch(() => ({ services: {}, metrics: {} }));
  document.getElementById("service-grid").innerHTML = Object.entries(data.services || {}).map(([name, status]) => `
    <article class="metric-card">
      <p class="eyebrow">${name.replaceAll("_", " ")}</p>
      <h3>${status}</h3>
    </article>
  `).join("");
}

init();
