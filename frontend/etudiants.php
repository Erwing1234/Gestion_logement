<?php $title='Étudiants'; require 'includes/head.php'; ?>
<!-- Add Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<?php require 'includes/sidebar.php'; ?>
<div id="main">
  <div class="topbar">
    <span class="topbar-title">Étudiants</span>
    <span class="topbar-breadcrumb">/ Gestion</span>
    <div class="topbar-actions">
      <button class="btn-primary-custom" onclick="exclureTous()" style="background:#ef4444;"></button>
    </div>
  </div>
  <div class="content-area">
    <div class="card">
      <div class="card-header-custom" style="flex-wrap:wrap;gap:10px;">
        <h6><i class="fas fa-user-graduate"></i> Liste des étudiants logés</h6>
        <div class="search-wrap ms-auto" style="width:260px;">
          <span class="search-icon"><i class="fas fa-search"></i></span>
          <input type="text" id="search-cin" class="form-control-custom search-input" placeholder="Chercher par CIN ou nom…" oninput="searchEtudiant(this.value)">
        </div>
        <button class="btn-primary-custom" onclick="loadEtudiants()"><i class="fas fa-sync-alt"></i> Actualiser</button>
      </div>
      <div class="table-wrapper">
        <table class="table-custom">
          <thead><tr><th>Nom</th><th>Prénoms</th><th>CIN</th><th>Ville</th><th>École</th><th>Niveau</th><th>Logement</th><th>Sexe</th><th>Actions</th></tr></thead>
          <tbody id="etudiants-tbody"><tr class="loading-row"><td colspan="9"><div class="spinner"></div></td></tr></tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Modal Modifier -->
<div class="modal-overlay" id="modal-modifier" style="display:none;" onclick="closeOnOverlay(event)">
  <div class="modal-box" style="max-width:620px;">
    <div class="modal-header"><h6><i class="fas fa-edit"></i> Modifier l'étudiant</h6><button class="modal-close" onclick="closeModal('modal-modifier')"><i class="fas fa-times"></i></button></div>
    <div class="modal-body">
      <input type="hidden" id="mod-id">
      <div class="row g-3">
        <div class="col-md-6"><label class="form-label-custom">Nom</label><input type="text" id="mod-nom" class="form-control-custom"></div>
        <div class="col-md-6"><label class="form-label-custom">Prénoms</label><input type="text" id="mod-prenoms" class="form-control-custom"></div>
        <div class="col-md-6"><label class="form-label-custom">Date de naissance</label><input type="date" id="mod-naissance" class="form-control-custom"></div>
        <div class="col-md-6"><label class="form-label-custom">CIN</label><input type="text" id="mod-cin" class="form-control-custom" maxlength="12"></div>
        <div class="col-md-6"><label class="form-label-custom">Ville originaire</label><input type="text" id="mod-ville" class="form-control-custom"></div>
        <div class="col-md-6"><label class="form-label-custom">Email</label><input type="email" id="mod-email" class="form-control-custom"></div>
        <div class="col-md-4"><label class="form-label-custom">École</label><select id="mod-ecole" class="form-control-custom form-select-custom"></select></div>
        <div class="col-md-4"><label class="form-label-custom">Niveau</label>
          <select id="mod-niveau" class="form-control-custom form-select-custom"><option>L1</option><option>L2</option><option>L3</option><option>M1</option><option>M2</option></select></div>
        <div class="col-md-4"><label class="form-label-custom">Sexe</label>
          <select id="mod-sexe" class="form-control-custom form-select-custom"><option value="M">Homme</option><option value="F">Femme</option></select></div>
        <div class="col-md-6"><label class="form-label-custom">Situation</label>
          <select id="mod-situation" class="form-control-custom form-select-custom"><option value="passant">Passant</option><option value="redoublant">Redoublant</option></select></div>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn-icon btn-icon-gray" onclick="closeModal('modal-modifier')" style="width:auto;padding:0 16px;height:34px;font-size:13px;">Annuler</button>
      <button class="btn-primary-custom" onclick="saveModifier()"><i class="fas fa-save"></i> Enregistrer</button>
    </div>
  </div>
</div>

<!-- Modal Déplacer -->
<div class="modal-overlay" id="modal-deplacer" style="display:none;" onclick="closeOnOverlay(event)">
  <div class="modal-box">
    <div class="modal-header"><h6><i class="fas fa-truck"></i> Déplacer l'étudiant</h6><button class="modal-close" onclick="closeModal('modal-deplacer')"><i class="fas fa-times"></i></button></div>
    <div class="modal-body">
      <input type="hidden" id="dep-id">
      <p style="font-size:13px;color:var(--text-secondary);margin-bottom:16px;">Étudiant : <strong id="dep-name"></strong></p>
      <div class="mb-3">
        <label class="form-label-custom">Nouveau logement *</label>
        <select id="dep-logement" class="form-control-custom form-select-custom" onchange="loadChambresDeplacer()"><option value="">— Choisir —</option></select>
      </div>
      <div class="mb-3">
        <label class="form-label-custom">Nouvelle chambre *</label>
        <select id="dep-chambre" class="form-control-custom form-select-custom"><option value="">— Choisir un logement d'abord —</option></select>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn-icon btn-icon-gray" onclick="closeModal('modal-deplacer')" style="width:auto;padding:0 16px;height:34px;font-size:13px;">Annuler</button>
      <button class="btn-primary-custom" onclick="saveDeplacer()"><i class="fas fa-truck"></i> Déplacer</button>
    </div>
  </div>
</div>

<!-- Modal Renouveler -->
<div class="modal-overlay" id="modal-renouveler" style="display:none;" onclick="closeOnOverlay(event)">
  <div class="modal-box">
    <div class="modal-header"><h6><i class="fas fa-sync-alt"></i> Renouveler la demande</h6><button class="modal-close" onclick="closeModal('modal-renouveler')"><i class="fas fa-times"></i></button></div>
    <div class="modal-body">
      <input type="hidden" id="ren-id">
      <p style="font-size:13px;color:var(--text-secondary);margin-bottom:16px;">Renouveler le logement de : <strong id="ren-name"></strong></p>
      <div class="mb-3">
        <label class="form-label-custom">Nouveau niveau</label>
        <select id="ren-niveau" class="form-control-custom form-select-custom"><option>L1</option><option>L2</option><option>L3</option><option>M1</option><option>M2</option></select>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn-icon btn-icon-gray" onclick="closeModal('modal-renouveler')" style="width:auto;padding:0 16px;height:34px;font-size:13px;">Annuler</button>
      <button class="btn-primary-custom" onclick="saveRenouveler()"><i class="fas fa-check"></i> Confirmer</button>
    </div>
  </div>
</div>

<div id="toast-container"></div>
<script src="js/app.js"></script>
<script>
requireAuth();
let allEcoles = [];
let searchTimeout;

async function loadEcoles() {
  const res = await apiFetch('/ecoles');
  if (res.success && res.data) {
    allEcoles = res.data;
    const sel = document.getElementById('mod-ecole');
    sel.innerHTML = '';
    // MySQL returns lowercase keys
    res.data.forEach(e => {
      const id  = e.numEcole  ?? e.numecole;
      const nom = e.nomEcole  ?? e.nomecole;
      sel.innerHTML += `<option value="${id}">${escHtml(nom)}</option>`;
    });
  }
}

async function loadEtudiants() {
  const tbody = document.getElementById('etudiants-tbody');
  tbody.innerHTML = loadingRow(9);
  const res = await apiFetch('/etudiants');
  renderEtudiants(res.data ?? [], tbody);
}

function renderEtudiants(list, tbody) {
  const actifs = (list||[]).filter(e => !e.estExclus && !e.estexclus);
  if (!actifs.length) { tbody.innerHTML = emptyRow(9,'Aucun étudiant logé actif'); return; }
  tbody.innerHTML = actifs.map(e => {
    const id   = e.numEtudiant ?? e.numetudiant;
    const nom  = e.nomEtudiant ?? e.nometudiant ?? '';
    const pre  = e.prenoms ?? '';
    const cin  = e.numCin  ?? e.numcin  ?? '—';
    const vil  = e.villeOriginaire ?? e.villeoriginaire ?? '—';
    const esc  = e.nomEcole ?? e.nomecole ?? '—';
    const log  = e.numLogement ?? e.numlogement;
    const ch   = e.numChambre  ?? e.numchambre;
    const niv  = e.niveau ?? '';
    const sexe = e.sexe ?? '';
    const naiss = e.anneeNaissance ?? e.anneenaissance ?? '';
    const email = e.email ?? '';
    const sit   = e.situation ?? '';
    const ecoleId = e.numEcole ?? e.numecole ?? '';
    return `<tr>
      <td><strong>${escHtml(nom)}</strong></td>
      <td>${escHtml(pre)}</td>
      <td class="text-mono">${escHtml(cin)}</td>
      <td>${escHtml(vil)}</td>
      <td style="font-size:12px;">${escHtml(esc)}</td>
      <td>${niveauBadge(niv)}</td>
      <td class="text-mono" style="font-size:12px;">${log ? `LOG-${log}/CH-${ch}` : '—'}</td>
      <td>${sexeLabel(sexe)}</td>
      <td>
        <div class="d-flex gap-1 flex-wrap">
          <button class="btn-icon btn-icon-blue" title="Modifier"
            onclick='openModifier(${JSON.stringify({numetudiant:id,nometudiant:nom,prenoms:pre,anneenaissance:naiss,numcin:cin==="—"?"":cin,villeoriginaire:vil==="—"?"":vil,email,numecole:ecoleId,niveau:niv,sexe,situation:sit})})'><i class="fas fa-edit"></i></button>
          <button class="btn-icon btn-icon-red"   title="Exclure"   onclick="exclure(${id})"><i class="fas fa-ban"></i></button>
          <button class="btn-icon btn-icon-green" title="Renouveler" onclick="openRenouveler(${id},'${escHtml(nom)}','${niv}')"><i class="fas fa-sync-alt"></i></button>
          <button class="btn-icon btn-icon-indigo" title="Déplacer"  onclick="openDeplacer(${id},'${escHtml(nom)}')"><i class="fas fa-truck"></i></button>
        </div>
      </td>
    </tr>`;
  }).join('');
}

function searchEtudiant(val) {
  clearTimeout(searchTimeout);
  if (!val.trim()) { loadEtudiants(); return; }
  searchTimeout = setTimeout(async () => {
    const tbody = document.getElementById('etudiants-tbody');
    tbody.innerHTML = loadingRow(9);
    const res = await apiFetch('/etudiants/search', {method:'GET', body:JSON.stringify({id:val.trim()})});
    renderEtudiants(res.data ?? [], tbody);
  }, 400);
}

function openModifier(e) {
  document.getElementById('mod-id').value       = e.numetudiant;
  document.getElementById('mod-nom').value      = e.nometudiant ?? '';
  document.getElementById('mod-prenoms').value  = e.prenoms ?? '';
  document.getElementById('mod-naissance').value= (e.anneenaissance||'').substring(0,10);
  document.getElementById('mod-cin').value      = e.numcin ?? '';
  document.getElementById('mod-ville').value    = e.villeoriginaire ?? '';
  document.getElementById('mod-email').value    = e.email ?? '';
  document.getElementById('mod-niveau').value   = e.niveau ?? 'L1';
  document.getElementById('mod-sexe').value     = e.sexe ?? 'M';
  document.getElementById('mod-situation').value= e.situation ?? 'passant';
  if (e.numecole) document.getElementById('mod-ecole').value = e.numecole;
  openModal('modal-modifier');
}

async function saveModifier() {
  const id = document.getElementById('mod-id').value;
  const payload = {
    nomEtudiant: document.getElementById('mod-nom').value.trim(),
    prenoms: document.getElementById('mod-prenoms').value.trim(),
    anneeNaissance: document.getElementById('mod-naissance').value,
    numCin: document.getElementById('mod-cin').value.trim(),
    villeOriginaire: document.getElementById('mod-ville').value.trim(),
    email: document.getElementById('mod-email').value.trim(),
    numEcole: document.getElementById('mod-ecole').value,
    niveau: document.getElementById('mod-niveau').value,
    sexe: document.getElementById('mod-sexe').value,
    situation: document.getElementById('mod-situation').value
  };
  const res = await apiFetch(`/etudiants/${id}`, {method:'PUT', body:JSON.stringify(payload)});
  if (res.success) { showToast('Étudiant modifié.','success'); closeModal('modal-modifier'); loadEtudiants(); }
  else showToast(res.message||'Erreur','error');
}

async function exclure(id) {
  if (!confirm('Exclure cet étudiant du logement ?')) return;
  const res = await apiFetch(`/etudiants/${id}`, {method:'DELETE'});
  if (res.success) { showToast('Étudiant exclu.','success'); loadEtudiants(); }
  else showToast(res.message||'Erreur','error');
}

async function exclureTous() {
  if (!confirm('Exclure tous les étudiants n\'ayant pas renouvelé leur hébergement cette année ?')) return;
  const res = await apiFetch('/etudiants', {method:'DELETE'});
  if (res.success) { showToast(res.message||'Exclusion effectuée.','success'); loadEtudiants(); }
  else showToast(res.message||'Erreur','error');
}

function openRenouveler(id, nom, niveau) {
  document.getElementById('ren-id').value    = id;
  document.getElementById('ren-name').textContent = nom;
  document.getElementById('ren-niveau').value = niveau || 'L1';
  openModal('modal-renouveler');
}
async function saveRenouveler() {
  const id     = document.getElementById('ren-id').value;
  const niveau = document.getElementById('ren-niveau').value;
  const res = await apiFetch(`/etudiants/${id}`, {method:'PUT', body:JSON.stringify({type:'renouvellement',niveau})});
  if (res.success) { showToast('Renouvellement effectué.','success'); closeModal('modal-renouveler'); loadEtudiants(); }
  else showToast(res.message||'Erreur','error');
}

async function openDeplacer(id, nom) {
  document.getElementById('dep-id').value          = id;
  document.getElementById('dep-name').textContent  = nom;
  const res = await apiFetch('/logements');
  const sel = document.getElementById('dep-logement');
  sel.innerHTML = '<option value="">— Choisir —</option>';
  if (res.success && res.data)
    res.data.forEach(l => { sel.innerHTML += `<option value="${l.numLogement??l.numlogement}">Logement ${l.numLogement??l.numlogement} (${l.placeDisponible??l.placedisponible} dispo)</option>`; });
  document.getElementById('dep-chambre').innerHTML = '<option value="">— Choisir un logement —</option>';
  openModal('modal-deplacer');
}
async function loadChambresDeplacer() {
  const nl  = document.getElementById('dep-logement').value;
  const sel = document.getElementById('dep-chambre');
  if (!nl) return;
  sel.innerHTML = '<option>Chargement…</option>';
  const res = await apiFetch(`/logements/${nl}/chambres`);
  sel.innerHTML = '<option value="">— Choisir —</option>';
  if (res.success && res.data)
    res.data.filter(c => (c.placeDisponibleChambre??c.placedisponiblechambre) > 0)
      .forEach(c => { sel.innerHTML += `<option value="${c.numChambre??c.numchambre}">Chambre ${c.numChambre??c.numchambre} (${c.placeDisponibleChambre??c.placedisponiblechambre} dispo)</option>`; });
}
async function saveDeplacer() {
  const numEtudiant = document.getElementById('dep-id').value;
  const numLogement = document.getElementById('dep-logement').value;
  const numChambre  = document.getElementById('dep-chambre').value;
  if (!numLogement || !numChambre) { showToast('Choisissez un logement et une chambre.','error'); return; }
  const res = await apiFetch('/etudiants/deplacer', {method:'PATCH', body:JSON.stringify({numEtudiant,numLogement,numChambre})});
  if (res.success) { showToast('Étudiant déplacé.','success'); closeModal('modal-deplacer'); loadEtudiants(); }
  else showToast(res.message||'Erreur','error');
}

loadEcoles();
loadEtudiants();
</script>
</body></html>