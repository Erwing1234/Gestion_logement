<?php $title='Chambres'; require 'includes/head.php'; ?>
<?php require 'includes/sidebar.php'; ?>

<!-- Add Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<div id="main">
  <div class="topbar">
    <span class="topbar-title">Chambres</span>
    <span class="topbar-breadcrumb">/ Logement <span id="topbar-log-id"></span></span>
    <div class="topbar-actions">
      <a href="logements.php" class="btn-icon btn-icon-gray"
         style="width:auto;padding:0 12px;height:34px;font-size:13px;text-decoration:none;display:inline-flex;align-items:center;"><i class="fas fa-arrow-left"></i> Logements</a>
      <button class="btn-primary-custom" id="btn-add-ch" onclick="openModal('modal-add-chambre')" style="display:none;"><i class="fas fa-plus"></i> Ajouter chambre</button>
    </div>
  </div>

  <div class="content-area">

    <!-- Sélecteur si pas de logement dans l'URL -->
    <div id="selector-card" class="card mb-4" style="display:none;">
      <div class="card-body-custom">
        <div class="d-flex gap-3 align-items-end">
          <div style="flex:1;">
            <label class="form-label-custom">Sélectionner un logement</label>
            <select id="sel-logement" class="form-control-custom form-select-custom" onchange="changeLogement(this.value)">
              <option value="">— Choisir —</option>
            </select>
          </div>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-header-custom">
        <h6 id="table-title"><i class="fas fa-door-open"></i> Toutes les chambres</h6>
      </div>
      <div class="table-wrapper">
        <table class="table-custom">
          <thead>
            <tr><th>N° Chambre</th><th>Logement</th><th>Places dispo</th><th>Places totales</th><th>Occupation</th><th>État</th><th>Action</th></tr>
          </thead>
          <tbody id="chambres-tbody">
            <tr class="loading-row"><td colspan="7"><div class="spinner"></div></td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Modal Ajouter Chambre -->
<div class="modal-overlay" id="modal-add-chambre" style="display:none;" onclick="closeOnOverlay(event)">
  <div class="modal-box">
    <div class="modal-header">
      <h6><i class="fas fa-plus"></i> Ajouter une chambre</h6>
      <button class="modal-close" onclick="closeModal('modal-add-chambre')"><i class="fas fa-times"></i></button>
    </div>
    <div class="modal-body">
      <input type="hidden" id="add-ch-log">
      <div class="mb-3">
        <label class="form-label-custom">Logement</label>
        <input type="text" id="add-ch-log-display" class="form-control-custom" readonly>
      </div>
      <div class="mb-3">
        <label class="form-label-custom">Place totale *</label>
        <input type="number" id="add-ch-place" class="form-control-custom" min="1" placeholder="ex: 4">
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn-icon btn-icon-gray" onclick="closeModal('modal-add-chambre')"
              style="width:auto;padding:0 16px;height:34px;font-size:13px;">Annuler</button>
      <button class="btn-primary-custom" onclick="addChambre()"><i class="fas fa-plus"></i> Ajouter</button>
    </div>
  </div>
</div>

<div id="toast-container"></div>
<script src="js/app.js"></script>
<script>
requireAuth();

const params = new URLSearchParams(window.location.search);
let currentLog = params.get('logement');

async function init() {
  if (currentLog) {
    document.getElementById('topbar-log-id').textContent = `— LOG-${currentLog}`;
    document.getElementById('table-title').textContent   = `<i class="fas fa-door-open"></i> Chambres du logement ${currentLog}`;
    document.getElementById('add-ch-log').value          = currentLog;
    document.getElementById('add-ch-log-display').value  = `Logement ${currentLog}`;
    document.getElementById('btn-add-ch').style.display  = 'inline-flex';
    loadChambres(currentLog);
  } else {
    document.getElementById('selector-card').style.display = 'block';
    const res = await apiFetch('/logements');
    if (res.success && res.data) {
      const sel = document.getElementById('sel-logement');
      res.data.forEach(l => {
        const nl = l.numLogement ?? l.numlogement;
        sel.innerHTML += `<option value="${nl}">Logement ${nl}</option>`;
      });
    }
    loadAllChambres();
  }
}

async function loadAllChambres() {
  const tbody = document.getElementById('chambres-tbody');
  tbody.innerHTML = loadingRow(7);
  const res = await apiFetch('/chambres');
  renderChambres(res.data ?? []);
}

async function loadChambres(logId) {
  const tbody = document.getElementById('chambres-tbody');
  tbody.innerHTML = loadingRow(7);
  const res = await apiFetch(`/logements/${logId}/chambres`);
  renderChambres(res.data ?? []);
}

function renderChambres(list) {
  const tbody = document.getElementById('chambres-tbody');
  if (!list.length) { tbody.innerHTML = emptyRow(7,'Aucune chambre'); return; }
  tbody.innerHTML = list.map(c => {
    const nc  = c.numChambre             ?? c.numchambre;
    const nl  = c.numLogement            ?? c.numlogement;
    const pd  = c.placeDisponibleChambre ?? c.placedisponiblechambre ?? 0;
    const pt  = c.placeTotalChambre      ?? c.placetotalchambre      ?? 0;
    const eta = c.etatChambre            ?? c.etatchambre            ?? 'actif';
    const occ = pt > 0 ? Math.round(((pt - pd) / pt) * 100) : 0;
    const bar = occ >= 90 ? '#ef4444' : occ >= 60 ? '#f59e0b' : '#22c55e';
    return `<tr>
      <td class="text-mono"><strong>CH-${nc}</strong></td>
      <td class="text-mono">LOG-${nl}</td>
      <td><span style="font-weight:700;color:${pd>0?'var(--success)':'var(--danger)'}">${pd}</span></td>
      <td>${pt}</td>
      <td>
        <div style="display:flex;align-items:center;gap:8px;">
          <div style="flex:1;background:#f1f5f9;border-radius:20px;height:6px;overflow:hidden;">
            <div style="width:${occ}%;background:${bar};height:100%;border-radius:20px;"></div>
          </div>
          <span style="font-size:12px;color:var(--text-secondary);width:34px;text-align:right;">${occ}%</span>
        </div>
      </td>
      <td>${badgeEtat(eta)}</td>
      <td>
        <button class="btn-icon btn-icon-red" title="Hors service" onclick="horsService(${nc})"><i class="fas fa-ban"></i></button>
      </td>
    </tr>`;
  }).join('');
}

function changeLogement(id) {
  currentLog = id;
  if (id) {
    document.getElementById('add-ch-log').value         = id;
    document.getElementById('add-ch-log-display').value = `Logement ${id}`;
    document.getElementById('btn-add-ch').style.display = 'inline-flex';
    document.getElementById('table-title').textContent  = `<i class="fas fa-door-open"></i> Chambres du logement ${id}`;
    loadChambres(id);
  } else {
    document.getElementById('btn-add-ch').style.display = 'none';
    document.getElementById('table-title').textContent  = '<i class="fas fa-door-open"></i> Toutes les chambres';
    loadAllChambres();
  }
}

async function addChambre() {
  const nl    = document.getElementById('add-ch-log').value;
  const place = document.getElementById('add-ch-place').value;
  if (!nl || !place) { showToast('Remplissez tous les champs.','error'); return; }
  const res = await apiFetch('/chambres', {
    method: 'POST',
    body: JSON.stringify({ placeTotalChambre: parseInt(place), numLogement: parseInt(nl) })
  });
  if (res.success) {
    showToast('Chambre ajoutée.','success');
    document.getElementById('add-ch-place').value = '';
    closeModal('modal-add-chambre');
    loadChambres(nl);
  } else showToast(res.message || 'Erreur','error');
}

async function horsService(id) {
  if (!confirm(`Mettre la chambre ${id} hors service ?`)) return;
  const res = await apiFetch(`/chambres/${id}`, { method:'DELETE' });
  if (res.success) {
    showToast('Chambre hors service.','success');
    currentLog ? loadChambres(currentLog) : loadAllChambres();
  } else showToast(res.message || 'Erreur','error');
}

init();
</script>
</body>
</html>