<?php $title='Tableau de bord'; require 'includes/head.php'; ?>
<?php require 'includes/sidebar.php'; ?>

<!-- Add Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<div id="main">
  <div class="topbar">
    <span class="topbar-title">Tableau de bord</span>
    <span class="topbar-breadcrumb">/ Accueil</span>
    <div class="topbar-actions">
      <span id="topbar-date" style="font-size:12px;color:var(--text-muted);"></span>
    </div>
  </div>
  <div class="content-area">
    <div class="row g-3 mb-4">
      <div class="col-sm-6 col-xl-3">
        <div class="stat-card"><div class="stat-icon blue"><i class="fas fa-user-graduate"></i></div><div>
          <div class="stat-label">Étudiants logés</div><div class="stat-value" id="stat-etudiants">—</div>
          <div class="stat-sub">Dans les logements actifs</div></div></div>
      </div>
      <div class="col-sm-6 col-xl-3">
        <div class="stat-card"><div class="stat-icon amber"><i class="fas fa-clipboard-list"></i></div><div>
          <div class="stat-label">Demandes en attente</div><div class="stat-value" id="stat-demandes">—</div>
          <div class="stat-sub">En cours de traitement</div></div></div>
      </div>
      <div class="col-sm-6 col-xl-3">
        <div class="stat-card"><div class="stat-icon green"><i class="fas fa-building"></i></div><div>
          <div class="stat-label">Logements actifs</div><div class="stat-value" id="stat-logements">—</div>
          <div class="stat-sub">En service</div></div></div>
      </div>
      <div class="col-sm-6 col-xl-3">
        <div class="stat-card"><div class="stat-icon red"><i class="fas fa-ban"></i></div><div>
          <div class="stat-label">Étudiants exclus</div><div class="stat-value" id="stat-exclus">—</div>
          <div class="stat-sub">Total cumulé</div></div></div>
      </div>
    </div>
    <div class="row g-3">
      <div class="col-lg-7">
        <div class="card">
          <div class="card-header-custom">
            <h6><i class="fas fa-clipboard-list"></i> Dernières demandes (7 jours)</h6>
            <a href="demandes.php" class="btn-primary-custom ms-auto" style="text-decoration:none;padding:6px 12px;font-size:12px;">Voir tout</a>
          </div>
          <div class="table-wrapper">
            <table class="table-custom">
              <thead><tr><th>#</th><th>Étudiant</th><th>Date</th><th>État</th></tr></thead>
              <tbody id="recent-demandes"><tr class="loading-row"><td colspan="4"><div class="spinner"></div></td></tr></tbody>
            </table>
          </div>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="card">
          <div class="card-header-custom">
            <h6><i class="fas fa-building"></i> Aperçu des logements</h6>
            <a href="logements.php" class="btn-primary-custom ms-auto" style="text-decoration:none;padding:6px 12px;font-size:12px;">Gérer</a>
          </div>
          <div class="table-wrapper">
            <table class="table-custom">
              <thead><tr><th>N°</th><th>Dispo</th><th>Total</th><th>Remplissage</th></tr></thead>
              <tbody id="logements-overview"><tr class="loading-row"><td colspan="4"><div class="spinner"></div></td></tr></tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<script src="js/app.js"></script>
<script>
requireAuth();
document.getElementById('topbar-date').textContent=new Date().toLocaleDateString('fr-FR',{weekday:'long',year:'numeric',month:'long',day:'numeric'});
async function loadDashboard() {
  const [dr,lr,er]=await Promise.all([
    apiFetch('/demandes',{method:'GET',body:JSON.stringify({nbJour:7})}),
    apiFetch('/logements'),apiFetch('/etudiants')
  ]);
  if(er.success&&er.data){
    const all=er.data;
    document.getElementById('stat-etudiants').textContent=all.filter(e=>!(e.estExclus??e.estexclus)&&(e.numLogement??e.numlogement)).length;
    document.getElementById('stat-exclus').textContent=all.filter(e=>(e.estExclus??e.estexclus)).length;
  }
  if(lr.success&&lr.data) document.getElementById('stat-logements').textContent=lr.data.length;
  if(dr.success&&dr.data){
    document.getElementById('stat-demandes').textContent=dr.data.filter(d=>(d.etatDemande??d.etatdemande??'').toLowerCase().includes('attente')).length;
  }
  const dtbody=document.getElementById('recent-demandes');
  if(dr.success&&dr.data&&dr.data.length){
    dtbody.innerHTML=dr.data.slice(0,8).map(d=>`<tr>
      <td class="text-mono">#${d.numDemande??d.numdemande}</td>
      <td>${escHtml(d.nometudiant??'')} ${escHtml(d.prenoms??'')}</td>
      <td>${formatDate(d.dateDemande??d.datedemande)}</td>
      <td>${badgeEtat(d.etatDemande??d.etatdemande)}</td></tr>`).join('');
  } else dtbody.innerHTML=emptyRow(4,'Aucune demande récente');
  const ltbody=document.getElementById('logements-overview');
  if(lr.success&&lr.data&&lr.data.length){
    ltbody.innerHTML=lr.data.slice(0,8).map(l=>{
      const pd=l.placeDisponible??l.placedisponible??0;
      const pt=l.placeTotal??l.placetotal??0;
      const occ=pt>0?Math.round(((pt-pd)/pt)*100):0;
      const bar=occ>=90?'#ef4444':occ>=60?'#f59e0b':'#22c55e';
      return`<tr>
        <td class="text-mono">LOG-${l.numLogement??l.numlogement}</td>
        <td><span style="font-weight:700;color:${pd>0?'var(--success)':'var(--danger)'}">${pd}</span></td>
        <td>${pt}</td>
        <td><div style="display:flex;align-items:center;gap:6px;">
          <div style="width:60px;background:#f1f5f9;border-radius:20px;height:5px;overflow:hidden;">
            <div style="width:${occ}%;background:${bar};height:100%;border-radius:20px;"></div>
          </div>
          <span style="font-size:11px;color:var(--text-muted);">${occ}%</span>
        </div></td></tr>`;
    }).join('');
  } else ltbody.innerHTML=emptyRow(4,'Aucun logement');
}
loadDashboard();
</script>
</body></html>