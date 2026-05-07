const API = {
  authStatus: "php/auth_status.php",
  login: "php/login_action.php",
  signup: "php/signup_action.php",
  browse: "php/browse_properties.php",
  listProperty: "php/list_property_action.php",
  userProperties: "php/user_properties.php",
  updateProperty: "php/update_property.php",
  deleteProperty: "php/delete_property.php",
  owner: "php/property_owner.php",
  logout: "php/logout.php",
  reserve: "php/reserve_property.php",
  notifications: "php/notifications.php",
  status: "php/prototype_status.php"
};

export async function apiGet(url) {
  const response = await fetch(url, { credentials: "same-origin" });
  return readJson(response);
}

export async function apiPost(url, payload, options = {}) {
  const init = {
    method: "POST",
    credentials: "same-origin"
  };

  if (payload instanceof FormData) {
    init.body = payload;
  } else {
    init.headers = { "Content-Type": "application/json" };
    init.body = JSON.stringify(payload);
  }

  const response = await fetch(url, { ...init, ...options });
  return readJson(response);
}

async function readJson(response) {
  let data = {};
  try {
    data = await response.json();
  } catch {
    data = {};
  }

  if (!response.ok) {
    const error = new Error(data.message || "Request failed");
    error.payload = data;
    throw error;
  }

  return data;
}

export function formatPrice(value, transactionType) {
  const amount = Number(value || 0).toLocaleString();
  return transactionType === "Rent" ? `${amount} ETB / month` : `${amount} ETB`;
}

export function createAvatar(name = "G") {
  return `<div class="avatar">${escapeHtml(name.charAt(0).toUpperCase())}</div>`;
}

export function escapeHtml(value) {
  return String(value ?? "")
    .replaceAll("&", "&amp;")
    .replaceAll("<", "&lt;")
    .replaceAll(">", "&gt;")
    .replaceAll('"', "&quot;")
    .replaceAll("'", "&#39;");
}

export function showToast(message, tone = "dark") {
  const toast = document.createElement("div");
  toast.className = "toast";
  if (tone === "success") {
    toast.style.background = "rgba(21, 128, 61, 0.94)";
  }
  if (tone === "error") {
    toast.style.background = "rgba(220, 38, 38, 0.94)";
  }
  toast.textContent = message;
  document.body.appendChild(toast);
  window.setTimeout(() => toast.remove(), 3000);
}

export async function loadSession() {
  const data = await apiGet(API.authStatus);
  return data.user || null;
}

export function renderUserSlot(container, user) {
  if (!container) return;

  if (!user) {
    container.innerHTML = `<a href="login.html" class="btn btn-primary">Login</a>`;
    return;
  }

  container.innerHTML = `
    <a href="profile.html" class="user-slot">
      ${createAvatar(user.name)}
      <div class="brand-copy">
        <strong>${escapeHtml(user.name)}</strong>
        <small>${escapeHtml(user.role)}</small>
      </div>
    </a>
  `;
}

export function propertyCard(property, options = {}) {
  const actions = options.actions || "";
  const owner = property.owner_name ? `<span class="tag">Owner: ${escapeHtml(property.owner_name)}</span>` : "";
  const image = property.image ? `images/properties/${property.image}` : "images/background.jpg";

  return `
    <article class="card">
      <div class="card-media">
        <img src="${escapeHtml(image)}" alt="${escapeHtml(property.property_type)} in ${escapeHtml(property.location)}" loading="lazy">
      </div>
      <div class="card-body">
        <div class="card-topline">
          <div>
            <h3>${escapeHtml(property.property_type)} in ${escapeHtml(property.location)}</h3>
            <p class="meta">${escapeHtml(property.location)}</p>
          </div>
          ${owner}
        </div>
        <p class="price">${formatPrice(property.price, property.transaction_type)}</p>
        <div class="meta-list">
          <div class="meta-item"><strong>Type</strong><span>${escapeHtml(property.transaction_type)}</span></div>
          <div class="meta-item"><strong>Rooms</strong><span>${escapeHtml(property.rooms || "N/A")}</span></div>
        </div>
        <div class="action-row">${actions}</div>
      </div>
    </article>
  `;
}

export function bindFooter() {
  const footer = document.querySelector("footer");
  if (!footer) return;
  footer.innerHTML = `
    <div class="footer-shell">
      <div>
        <h3>Delala Geza</h3>
        <p>Fast, role-aware property discovery designed for low-bandwidth users in Ethiopia.</p>
      </div>
      <div>
        <h4>Explore</h4>
        <p>Home<br>Browse<br>About</p>
      </div>
      <div>
        <h4>Roles</h4>
        <p>Guest<br>Buyer<br>Seller</p>
      </div>
      <div>
        <h4>Prototype</h4>
        <p>PHP APIs<br>MySQL storage<br>Event-driven reservation flow</p>
      </div>
    </div>
    <div class="footer-bottom">Copyright 2026 Delala Geza prototype</div>
  `;
}

export { API };
