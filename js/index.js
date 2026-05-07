import { API, apiGet, bindFooter, loadSession, propertyCard, renderUserSlot } from "./common.js";

async function init() {
  bindFooter();
  const user = await loadSession().catch(() => null);
  renderUserSlot(document.getElementById("nav-user"), user);

  const [propertiesData, statusData] = await Promise.all([
    apiGet(API.browse).catch(() => ({ properties: [] })),
    apiGet(API.status).catch(() => ({ metrics: {}, services: {} }))
  ]);

  document.getElementById("featured-listings").innerHTML = propertiesData.properties.length
    ? propertiesData.properties.slice(0, 3).map((property) => propertyCard(property, {
        actions: `<a class="btn btn-primary" href="details.html?id=${property.id}">View details</a>`
      })).join("")
    : `<div class="empty-state">No featured listings yet.</div>`;

  document.getElementById("property-count").textContent = statusData.metrics?.property_count ?? 0;
  document.getElementById("booking-count").textContent = statusData.metrics?.recent_bookings ?? 0;
  document.getElementById("notify-count").textContent = statusData.metrics?.recent_notifications ?? 0;
}

init();
