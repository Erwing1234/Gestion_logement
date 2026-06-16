<?php $title='Logements'; require 'includes/head.php'; ?>
<?php require 'includes/sidebar.php'; ?>

<!-- Add Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<div id="main">
  <div class="topbar">
    <span class="topbar-title">Logements</span>
    <span class="topbar-breadcrumb">/ Gestion</span>
    <div class="topbar-actions">
      <a href="logement_add.php" class="btn-primary-custom" style="text-decoration:none;"><i class="fas fa-plus"></i> Nouveau logement</a>
    </div>
  </div>
  <div class="content-area">
    <div class="card">
      <div class="card-header-custom" style="flex-wrap:wrap;gap:14px;">
        <h6><i class="fas fa-building"></i> Liste des logements</h6>
        <div class="d-flex gap-3 align-items-center ms-auto flex-wrap">
          <label class="d-flex align-items-center gap-2" style="cursor:pointer;font-size:13px;color:var(--text-secondary);">
            <input type="checkbox" id="chk-libre" checked onchange="loadLogements()" style="accent-color:var(--accent);width:15px;height:15px;"> Libres
          </label>
          <label class="d-flex align-items-center gap-2" style="cursor:pointer;font-size:13px;color:var(--text-secondary);">
            <input type="checkbox" id="chk-occupe" checked onchange="loadLogements()" style="accent-color:var(--accent);width:15px;height:15px;"> Occupés
          </label>
          <select id="sort-select" class="form-control-custom form-select-custom" style="width:200px;" onchange="applySortFilter()">
            <option value="">Trier par…</option>
            <option value="dispo-asc">Places dispo ↑</option>
            <option value="dispo-desc">Places dispo ↓</option>
            <option value="total-desc">Capacité totale ↓</option>
          </select>
        </div>
      </div>
      <div class="table-wrapper">
        <table class="table-custom">
          <thead><tr><th>N° Logement</th><th>Places disponibles</th><th>Places totales</th><th>Taux d'occupation</th><th>État</th><th>Actions</th></tr></thead>
          <tbody id="logements-tbody"><tr class="loading-row"><td colspan="6"><div class="spinner"></div></td></tr></tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<div id="toast-container"></div>
<script src="js/app.js"></script>
<script>
requireAuth();
let allLogements = [];

async function loadLogements() {
  const libre  = document.getElementById('chk-libre').checked;
  const occupe = document.getElementById('chk-occupe').checked;
  document.getElementById('logements-tbody').innerHTML = loadingRow(6);
  let type = null;
  if (libre && !occupe) type = 'libre';
  else if (!libre && occupe) type = 'occupé';
  const body = type ? JSON.stringify({type}) : undefined;
  const res = await apiFetch('/logements', {method:'GET', body});
  if (!res.success || !res.data) { document.getElementById('logements-tbody').innerHTML = emptyRow(6,'Aucun logement'); return; }
  allLogements = res.data;
  applySortFilter();
}

function applySortFilter() {
  const sort = document.getElementById('sort-select').value;
  let list = [...allLogements];
  const dispo = l => l.placeDisponible ?? l.placedisponible ?? 0;
  const total = l => l.placeTotal     ?? l.placetotal     ?? 0;
  if (sort==='dispo-asc')  list.sort((a,b)=>dispo(a)-dispo(b));
  else if (sort==='dispo-desc') list.sort((a,b)=>dispo(b)-dispo(a));
  else if (sort==='total-desc') list.sort((a,b)=>total(b)-total(a));
  renderLogements(list);
}

function renderLogements(list) {
  const tbody = document.getElementById('logements-tbody');
  if (!list.length) { tbody.innerHTML = emptyRow(6,'Aucun logement correspondant'); return; }
  tbody.innerHTML = list.map(l => {
    const nl   = l.numLogement ?? l.numlogement;
    const pd   = l.placeDisponible ?? l.placedisponible ?? 0;
    const pt   = l.placeTotal     ?? l.placetotal     ?? 0;
    const etat = l.etatLogement   ?? l.etatlogement   ?? 'actif';
    const occ  = pt > 0 ? Math.round(((pt-pd)/pt)*100) : 0;
    const bar  = occ>=90?'#ef4444':occ>=60?'#f59e0b':'#22c55e';
    return `<tr>
      <td class="text-mono"><strong>LOG-${nl}</strong></td>
      <td><span style="font-size:15px;font-weight:700;color:${pd>0?'var(--success)':'var(--danger)'}">${pd}</span></td>
      <td>${pt}</td>
      <td>
        <div style="display:flex;align-items:center;gap:8px;">
          <div style="flex:1;background:#f1f5f9;border-radius:20px;height:6px;overflow:hidden;">
            <div style="width:${occ}%;background:${bar};height:100%;border-radius:20px;"></div>
          </div>
          <span style="font-size:12px;color:var(--text-secondary);width:34px;text-align:right;">${occ}%</span>
        </div>
      </td>
      <td>${badgeEtat(etat)}</td>
      <td><div class="d-flex gap-1">
        <a href="chambres.php?logement=${nl}" class="btn-icon btn-icon-blue" title="Voir chambres"><i class="fas fa-door-open"></i></a>
        <a href="logement_edit.php?id=${nl}" class="btn-icon btn-icon-amber" title="Modifier"><i class="fas fa-edit"></i></a>
        <button class="btn-icon btn-icon-red" title="Hors service" onclick="horsService(${nl})"><i class="fas fa-ban"></i></button>
      </div></td>
    </tr>`;
  }).join('');
}

async function horsService(id) {
  if (!confirm(`Mettre le logement ${id} hors service ?`)) return;
  const res = await apiFetch(`/logements/${id}`, {method:'DELETE'});
  if (res.success) { showToast('Logement mis hors service.','success'); loadLogements(); }
  else showToast(res.message||'Erreur : vérifiez qu\'il ne contient plus d\'étudiants','error');
}

loadLogements();
</script>
</body>
</html>