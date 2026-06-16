<?php $title='Étudiants exclus'; require 'includes/head.php'; ?>
<?php require 'includes/sidebar.php'; ?>

<!-- Add Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<div id="main">
  <div class="topbar">
    <span class="topbar-title">Étudiants exclus</span>
    <span class="topbar-breadcrumb">/ Liste</span>
  </div>

  <div class="content-area">
    <div class="card">
      <div class="card-header-custom" style="flex-wrap:wrap;gap:10px;">
        <h6><i class="fas fa-ban"></i> Étudiants exclus du logement</h6>
        <div class="search-wrap ms-auto" style="width:260px;">
          <span class="search-icon"><i class="fas fa-search"></i></span>
          <input type="text" id="search-input" class="form-control-custom search-input"
                 placeholder="Chercher par CIN ou nom…" oninput="searchExclus(this.value)">
        </div>
        <button class="btn-primary-custom" onclick="loadExclus()"><i class="fas fa-sync-alt"></i> Actualiser</button>
      </div>
      <div class="table-wrapper">
        <table class="table-custom">
          <thead>
            <tr><th>#</th><th>Nom</th><th>Prénoms</th><th>Naissance</th>
            <th>CIN</th><th>Ville</th><th>École</th><th>Niveau</th><th>Sexe</th><th>Action</th></tr>
          </thead>
          <tbody id="exclus-tbody">
            <tr class="loading-row"><td colspan="10"><div class="spinner"></div></td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<div id="toast-container"></div>
<script src="js/app.js"></script>
<script>
requireAuth();
let allExclus   = [];
let searchTimer;

async function loadExclus() {
  const tbody = document.getElementById('exclus-tbody');
  tbody.innerHTML = loadingRow(10);
  const res = await apiFetch('/etudiants');
  if (!res.success || !res.data) { tbody.innerHTML = emptyRow(10,'Erreur de chargement'); return; }
  allExclus = res.data.filter(e => e.estExclus || e.estexclus);
  renderExclus(allExclus);
}

function renderExclus(list) {
  const tbody = document.getElementById('exclus-tbody');
  if (!list.length) { tbody.innerHTML = emptyRow(10,'Aucun étudiant exclu'); return; }
  tbody.innerHTML = list.map(e => {
    const id   = e.numEtudiant  ?? e.numetudiant;
    const nom  = e.nomEtudiant  ?? e.nometudiant  ?? '';
    const pre  = e.prenoms      ?? '';
    const naiss= e.anneeNaissance ?? e.anneenaissance ?? '';
    const cin  = e.numCin       ?? e.numcin       ?? '—';
    const vil  = e.villeOriginaire ?? e.villeoriginaire ?? '—';
    const esc  = e.nomEcole     ?? e.nomecole     ?? '—';
    const niv  = e.niveau       ?? '';
    const sexe = e.sexe         ?? '';
    return `<tr>
      <td class="text-mono">${id}</td>
      <td><strong>${escHtml(nom)}</strong></td>
      <td>${escHtml(pre)}</td>
      <td>${formatDate(naiss)}</td>
      <td class="text-mono">${escHtml(cin)}</td>
      <td>${escHtml(vil)}</td>
      <td style="font-size:12px;">${escHtml(esc)}</td>
      <td>${niveauBadge(niv)}</td>
      <td>${sexeLabel(sexe)}</td>
      <td>
        <button class="btn-icon btn-icon-green" title="Réintégrer"
                onclick="reintegrer(${id},'${escHtml(nom)}')"><i class="fas fa-recycle"></i></button>
      </td>
    </tr>`;
  }).join('');
}

function searchExclus(val) {
  clearTimeout(searchTimer);
  searchTimer = setTimeout(() => {
    if (!val.trim()) { renderExclus(allExclus); return; }
    const v = val.toLowerCase();
    const filtered = allExclus.filter(e => {
      const cin = (e.numCin ?? e.numcin ?? '').toLowerCase();
      const nom = (e.nomEtudiant ?? e.nometudiant ?? '').toLowerCase();
      return cin.includes(v) || nom.includes(v);
    });
    renderExclus(filtered);
  }, 300);
}

async function reintegrer(id, nom) {
  if (!confirm(`Réintégrer ${nom} dans la liste active ?`)) return;
  const res = await apiFetch(`/etudiants/${id}`, { method:'PATCH' });
  if (res.success) { showToast('Étudiant réintégré.','success'); loadExclus(); }
  else showToast(res.message || 'Erreur','error');
}

loadExclus();
</script>
</body>
</html>