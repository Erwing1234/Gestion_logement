/* ===== CONFIGURATION ===== */
const API_BASE = 'http://localhost/cite_universite/backend';

/* ===== SESSION ===== */
function getSession() {
  try { return JSON.parse(sessionStorage.getItem('user') || 'null'); } catch { return null; }
}
function setSession(user) { sessionStorage.setItem('user', JSON.stringify(user)); }
function clearSession() { sessionStorage.removeItem('user'); }
function requireAuth() {
  if (!getSession()) { window.location.href = 'login.php'; }
}
function logout() {
  clearSession();
  window.location.href = 'login.php';
}

/* ===== API HELPER ===== */
async function apiFetch(endpoint, options = {}) {
  const url = `${API_BASE}${endpoint}`;
  const defaults = { headers: { 'Content-Type': 'application/json' } };
  const config = Object.assign({}, defaults, options);
  if (options.headers) config.headers = Object.assign({}, defaults.headers, options.headers);
  try {
    const res = await fetch(url, config);
    const data = await res.json();
    return data;
  } catch (err) {
    console.error('API Error:', err);
return { success: false, message: 'Erreur de connexion au serveur.' };
  }
}

/* ===== TOAST ===== */
function showToast(message, type = 'info') {
  let container = document.getElementById('toast-container');
  if (!container) {
    container = document.createElement('div');
    container.id = 'toast-container';
    document.body.appendChild(container);
  }
  const toast = document.createElement('div');
  const icons = { success: '✓', error: '✕', info: 'ℹ' };
  toast.className = `toast-item toast-${type}`;
  toast.innerHTML = `<span>${icons[type] || 'ℹ'}</span><span>${message}</span>`;
  container.appendChild(toast);
  setTimeout(() => { toast.style.opacity = '0'; toast.style.transition = 'opacity .3s'; setTimeout(() => toast.remove(), 300); }, 3500);
}

/* ===== MODALS ===== */
function openModal(id) {
  const el = document.getElementById(id);
  if (el) el.style.display = 'flex';
}
function closeModal(id) {
  const el = document.getElementById(id);
  if (el) el.style.display = 'none';
}
function closeOnOverlay(event) {
  if (event.target.classList.contains('modal-overlay')) {
    event.target.style.display = 'none';
  }
}

/* ===== HELPERS ===== */
function formatDate(d) {
  if (!d) return '—';
  const dt = new Date(d);
  if (isNaN(dt)) return d;
  return dt.toLocaleDateString('fr-FR');
}
function escHtml(str) {
  if (!str) return '';
  return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}
function badgeEtat(etat) {
  if (!etat) return '<span class="badge-custom badge-gray">—</span>';
  const map = {
    'validé':'success','VALIDE':'success','valide':'success',
    'refusé':'danger','REFUSE':'danger','refuse':'danger',
    'en attente':'warning','ATTENTE':'warning','attente':'warning',
    'actif':'success','ACTIF':'success',
    'inactif':'danger','INACTIF':'danger'
  };
  const cls = map[etat.toLowerCase()] || 'gray';
  return `<span class="badge-custom badge-${cls}">${escHtml(etat)}</span>`;
}
function niveauBadge(n) {
  const colors = { L1:'info',L2:'info',L3:'info',M1:'indigo',M2:'indigo' };
  return `<span class="badge-custom badge-${colors[n]||'gray'}">${escHtml(n)}</span>`;
}
function emptyRow(colspan, msg = 'Aucun résultat') {
  return `<tr><td colspan="${colspan}"><div class="empty-state"><div class="empty-icon">📭</div><p>${msg}</p></div></td></tr>`;
}
function loadingRow(colspan) {
  return `<tr class="loading-row"><td colspan="${colspan}"><div class="spinner"></div></td></tr>`;
}
function sexeLabel(s) { return s === 'M' ? '👨 Homme' : s === 'F' ? '👩 Femme' : s || '—'; }

/* ===== SIDEBAR ACTIVE LINK ===== */
document.addEventListener('DOMContentLoaded', () => {
  const path = window.location.pathname.split('/').pop();
  document.querySelectorAll('.sidebar-nav a').forEach(a => {
    if (a.getAttribute('href') === path) a.classList.add('active');
  });
  // render user info in sidebar
  const user = getSession();
  if (user) {
    const nameEl = document.getElementById('sidebar-user-name');
    const roleEl = document.getElementById('sidebar-user-role');
    const avatarEl = document.getElementById('sidebar-avatar');
    if (nameEl) nameEl.textContent = user.nom || user.email || 'Utilisateur';
    if (roleEl) roleEl.textContent = user.role || 'Admin';
    if (avatarEl) avatarEl.textContent = (user.nom || 'U')[0].toUpperCase();
  }
});