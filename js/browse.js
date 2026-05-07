import { API, apiGet, bindFooter, loadSession, propertyCard, renderUserSlot } from "./common.js";

const grid = document.getElementById("property-grid");
const count = document.getElementById("property-count");
const form = document.getElementById("filterForm");

async function fetchProperties(filters = {}) {
  const params = new URLSearchParams(filters);
  const data = await apiGet(`${API.browse}?${params.toString()}`);
  renderProperties(data.properties || []);
}

function renderProperties(properties) {
  count.textContent = `${properties.length} properties found`;
  grid.innerHTML = properties.length
    ? properties.map((property) => propertyCard(property, {
        actions: `
          <a class="btn btn-primary" href="details.html?id=${property.id}">View details</a>
        `
      })).join("")
    : `<div class="empty-state">No properties matched your filters.</div>`;
}

async function init() {
  bindFooter();
  const user = await loadSession().catch(() => null);
  renderUserSlot(document.getElementById("user-profile-container"), user);
  await fetchProperties();
}

form.addEventListener("submit", async (event) => {
  event.preventDefault();
  const filters = Object.fromEntries(new FormData(form).entries());
  await fetchProperties(filters);
});

document.getElementById("clearFilters").addEventListener("click", async () => {
  form.reset();
  await fetchProperties();
});

init();
