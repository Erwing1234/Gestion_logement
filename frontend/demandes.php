<?php $title='Demandes'; require 'includes/head.php'; ?>
<?php require 'includes/sidebar.php'; ?>

<!-- Add Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<div id="main">
  <div class="topbar">
    <span class="topbar-title">Demandes de logement</span>
    <span class="topbar-breadcrumb">/ Gestion</span>
    <div class="topbar-actions">
      <button class="btn-primary-custom" onclick="openModal('modal-add-demande')"><i class="fas fa-plus"></i> Nouvelle demande</button>
    </div>
  </div>
  <div class="content-area">
    <div class="card">
      <div class="card-header-custom" style="flex-wrap:wrap;gap:10px;">
        <h6><i class="fas fa-clipboard-list"></i> Liste des demandes</h6>
        <div class="d-flex gap-2 align-items-center ms-auto flex-wrap">
          <label class="form-label-custom mb-0" style="white-space:nowrap;">Derniers</label>
          <input type="number" id="nb-jours" class="form-control-custom" style="width:80px;" placeholder="Tous" min="1">
          <label class="form-label-custom mb-0">jours</label>
          <button class="btn-primary-custom" onclick="loadDemandes()"><i class="fas fa-search"></i> Filtrer</button>
        </div>
      </div>
      <div class="table-wrapper">
        <table class="table-custom">
          <thead><tr><th>#</th><th>Nom</th><th>Prénoms</th><th>Niveau</th><th>Date</th><th>État</th><th>Actions</th></tr></thead>
          <tbody id="demandes-tbody"><tr class="loading-row"><td colspan="7"><div class="spinner"></div></td></tr></tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Modal Valider -->
<div class="modal-overlay" id="modal-valider" style="display:none;" onclick="closeOnOverlay(event)">
  <div class="modal-box">
    <div class="modal-header"><h6><i class="fas fa-check-circle"></i> Valider la demande</h6><button class="modal-close" onclick="closeModal('modal-valider')"><i class="fas fa-times"></i></button></div>
    <div class="modal-body">
      <p style="font-size:13px;color:var(--text-secondary);margin-bottom:16px;">Étudiant : <strong id="val-name"></strong></p>
      <input type="hidden" id="val-id">
      <div class="mb-3">
        <label class="form-label-custom">Logement *</label>
        <select id="val-logement" class="form-control-custom form-select-custom" onchange="loadChambresValider()"><option value="">— Sélectionner —</option></select>
      </div>
      <div class="mb-3">
        <label class="form-label-custom">Chambre *</label>
        <select id="val-chambre" class="form-control-custom form-select-custom"><option value="">— Sélectionner —</option></select>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn-icon btn-icon-gray" onclick="closeModal('modal-valider')" style="width:auto;padding:0 16px;height:34px;font-size:13px;">Annuler</button>
      <button class="btn-primary-custom" onclick="validerDemande()"><i class="fas fa-check-circle"></i> Valider</button>
    </div>
  </div>
</div>

<!-- Modal Nouvelle Demande -->
<div class="modal-overlay" id="modal-add-demande" style="display:none;" onclick="closeOnOverlay(event)">
  <div class="modal-box" style="max-width:640px;">
    <div class="modal-header"><h6><i class="fas fa-plus"></i> Nouvelle demande de logement</h6><button class="modal-close" onclick="closeModal('modal-add-demande')"><i class="fas fa-times"></i></button></div>
    <div class="modal-body">
      <div class="row g-3">
        <div class="col-md-6"><label class="form-label-custom">Nom *</label><input type="text" id="add-nom" class="form-control-custom" placeholder="Nom de famille"></div>
        <div class="col-md-6"><label class="form-label-custom">Prénoms *</label><input type="text" id="add-prenoms" class="form-control-custom"></div>
        <div class="col-md-6"><label class="form-label-custom">Date de naissance *</label><input type="date" id="add-naissance" class="form-control-custom"></div>
        <div class="col-md-6"><label class="form-label-custom">CIN</label><input type="text" id="add-cin" class="form-control-custom" maxlength="12"></div>
        <div class="col-md-6"><label class="form-label-custom">Ville originaire</label><input type="text" id="add-ville" class="form-control-custom"></div>
        <div class="col-md-6"><label class="form-label-custom">Email *</label><input type="email" id="add-email" class="form-control-custom"></div>
        <div class="col-md-4"><label class="form-label-custom">École *</label>
          <select id="add-ecole" class="form-control-custom form-select-custom"><option value="">— Choisir —</option></select></div>
        <div class="col-md-4"><label class="form-label-custom">Niveau *</label>
          <select id="add-niveau" class="form-control-custom form-select-custom">
            <option value="">— Niveau —</option><option>L1</option><option>L2</option><option>L3</option><option>M1</option><option>M2</option></select></div>
        <div class="col-md-4"><label class="form-label-custom">Sexe *</label>
          <select id="add-sexe" class="form-control-custom form-select-custom"><option value="">— Sexe —</option><option value="M">Homme</option><option value="F">Femme</option></select></div>
        <div class="col-md-6"><label class="form-label-custom">Situation *</label>
          <select id="add-situation" class="form-control-custom form-select-custom">
            <option value="">— Situation —</option><option value="passant">Passant</option><option value="redoublant">Redoublant</option></select></div>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn-icon btn-icon-gray" onclick="closeModal('modal-add-demande')" style="width:auto;padding:0 16px;height:34px;font-size:13px;">Annuler</button>
      <button class="btn-primary-custom" onclick="addDemande()"><i class="fas fa-save"></i> Enregistrer</button>
    </div>
  </div>
</div>

<div id="toast-container"></div>
<script src="js/app.js"></script>
<script>
requireAuth();

async function loadDemandes() {
  const nb   = document.getElementById('nb-jours').value;
  const body = nb ? JSON.stringify({nbJour:parseInt(nb)}) : undefined;
  const tbody = document.getElementById('demandes-tbody');
  tbody.innerHTML = loadingRow(7);
  const res = await apiFetch('/demandes', {method:'GET', body});
  if (!res.success || !res.data || !res.data.length) { tbody.innerHTML = emptyRow(7,'Aucune demande'); return; }
  tbody.innerHTML = res.data.map(d => {
    const nd  = d.numDemande  ?? d.numdemande;
    const nom = d.nometudiant ?? d.nomEtudiant ?? '';
    const pre = d.prenoms ?? '';
    const niv = d.niveau ?? '—';
    const dat = d.dateDemande ?? d.datedemande;
    const eta = d.etatDemande ?? d.etatdemande ?? '';
    const isAttente = eta.toLowerCase().includes('attente');
    return `<tr>
      <td class="text-mono">#${nd}</td>
      <td><strong>${escHtml(nom)}</strong></td>
      <td>${escHtml(pre)}</td>
      <td>${niveauBadge(niv)}</td>
      <td>${formatDate(dat)}</td>
      <td>${badgeEtat(eta)}</td>
      <td><div class="d-flex gap-1">
        ${isAttente ? `
          <button class="btn-icon btn-icon-green" title="Valider" onclick="openValider(${nd},'${escHtml(nom)} ${escHtml(pre)}')"><i class="fas fa-check"></i></button>
          <button class="btn-icon btn-icon-red"   title="Refuser" onclick="refuserDemande(${nd})"><i class="fas fa-times"></i></button>` : ''}
      </div></td>
    </tr>`;
  }).join('');
}

async function openValider(id, name) {
  document.getElementById('val-id').value = id;
  document.getElementById('val-name').textContent = name;
  const res = await apiFetch('/logements');
  const sel = document.getElementById('val-logement');
  sel.innerHTML = '<option value="">— Sélectionner —</option>';
  if (res.success && res.data)
    res.data.filter(l => (l.placeDisponible??l.placedisponible) > 0)
      .forEach(l => { sel.innerHTML += `<option value="${l.numLogement??l.numlogement}">Logement ${l.numLogement??l.numlogement} (${l.placeDisponible??l.placedisponible} places)</option>`; });
  document.getElementById('val-chambre').innerHTML = '<option value="">— Sélectionner un logement d\'abord —</option>';
  openModal('modal-valider');
}
async function loadChambresValider() {
  const nl  = document.getElementById('val-logement').value;
  const sel = document.getElementById('val-chambre');
  sel.innerHTML = '<option>Chargement…</option>';
  if (!nl) { sel.innerHTML = '<option value="">— Sélectionner —</option>'; return; }
  const res = await apiFetch(`/logements/${nl}/chambres`);
  sel.innerHTML = '<option value="">— Choisir —</option>';
  if (res.success && res.data)
    res.data.filter(c => (c.placeDisponibleChambre??c.placedisponiblechambre) > 0)
      .forEach(c => { sel.innerHTML += `<option value="${c.numChambre??c.numchambre}">Chambre ${c.numChambre??c.numchambre} (${c.placeDisponibleChambre??c.placedisponiblechambre}/${c.placeTotalChambre??c.placetotalchambre})</option>`; });
}
async function validerDemande() {
  const id = document.getElementById('val-id').value;
  const nl = document.getElementById('val-logement').value;
  const nc = document.getElementById('val-chambre').value;
  if (!nl||!nc) { showToast('Choisissez un logement et une chambre.','error'); return; }
  const res = await apiFetch(`/demandes/${id}`, {method:'PUT', body:JSON.stringify({numLogement:nl,numChambre:nc})});
  if (res.success) { showToast('Demande validée !','success'); closeModal('modal-valider'); loadDemandes(); }
  else showToast(res.message||'Erreur','error');
}
async function refuserDemande(id) {
  if (!confirm('Refuser cette demande ?')) return;
  const res = await apiFetch(`/demandes/${id}`, {method:'DELETE'});
  if (res.success) { showToast('Demande refusée.','success'); loadDemandes(); }
  else showToast(res.message||'Erreur','error');
}

async function loadEcoles() {
  const res = await apiFetch('/ecoles');
  if (res.success && res.data) {
    const sel = document.getElementById('add-ecole');
    res.data.forEach(e => { sel.innerHTML += `<option value="${e.numEcole??e.numecole}">${escHtml(e.nomEcole??e.nomecole)}</option>`; });
  }
}
async function addDemande() {
  const payload = {
    nomEtudiant:   document.getElementById('add-nom').value.trim(),
    prenoms:       document.getElementById('add-prenoms').value.trim(),
    anneeNaissance:document.getElementById('add-naissance').value,
    numCin:        document.getElementById('add-cin').value.trim(),
    villeOriginaire:document.getElementById('add-ville').value.trim(),
    email:         document.getElementById('add-email').value.trim(),
    numEcole:      document.getElementById('add-ecole').value,
    niveau:        document.getElementById('add-niveau').value,
    sexe:          document.getElementById('add-sexe').value,
    situation:     document.getElementById('add-situation').value,
  };
  const req = ['nomEtudiant','prenoms','anneeNaissance','email','numEcole','niveau','sexe','situation'];
  for (const k of req) if (!payload[k]) { showToast('Remplissez tous les champs obligatoires (*)','error'); return; }
  const res = await apiFetch('/demandes', {method:'POST', body:JSON.stringify(payload)});
  if (res.success) { showToast('Demande enregistrée.','success'); closeModal('modal-add-demande'); loadDemandes(); }
  else showToast(res.message||'Erreur','error');
}

loadEcoles();
loadDemandes();
</script>
</body></html>