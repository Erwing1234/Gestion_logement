<?php $title='Modifier un logement'; require 'includes/head.php'; ?>
<?php require 'includes/sidebar.php'; ?>
<div id="main">
  <div class="topbar">
    <span class="topbar-title">Modifier le logement</span>
    <span class="topbar-breadcrumb">/ <span id="topbar-lid">—</span></span>
    <div class="topbar-actions">
      <a href="logements.php" class="btn-icon btn-icon-gray" style="width:auto;padding:0 12px;height:34px;font-size:13px;text-decoration:none;display:inline-flex;align-items:center;">← Retour</a>
    </div>
  </div>
  <div class="content-area">
    <div class="row g-3 justify-content-center">
      <div class="col-lg-9">
        <div class="card">
          <div class="card-header-custom"><h6 id="card-title"> Modification du logement</h6></div>
          <div class="card-body-custom">
            <div id="loading-state" style="text-align:center;padding:40px;">
              <div class="spinner"></div>
              <p style="margin-top:12px;color:var(--text-muted);font-size:13px;">Chargement…</p>
            </div>
            <div id="edit-content" style="display:none;">
              <p style="font-size:13px;color:var(--text-secondary);margin-bottom:16px;">
                Modifiez les places de chaque chambre. Les modifications mettront à jour les totaux du logement automatiquement.
              </p>
              <div class="table-wrapper mb-4">
                <table class="table-custom">
                  <thead><tr><th>N° Chambre</th><th>Places disponibles</th><th>Places totales</th><th>Occupation</th></tr></thead>
                  <tbody id="ch-tbody"></tbody>
                </table>
              </div>
              <div class="d-flex justify-content-end gap-2">
                <a href="logements.php" class="btn-icon btn-icon-gray" style="width:auto;padding:0 16px;height:36px;font-size:13px;text-decoration:none;display:inline-flex;align-items:center;">Annuler</a>
                <button class="btn-primary-custom" onclick="save()"> Enregistrer</button>
              </div>
            </div>
            <div id="err-state" style="display:none;text-align:center;padding:40px;">
              <div style="font-size:40px;"></div>
              <p style="color:var(--danger);font-size:14px;" id="err-msg">Logement introuvable.</p>
              <a href="logements.php" style="color:var(--accent);font-size:13px;">← Retour</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<div id="toast-container"></div>
<script src="js/app.js"></script>
<script>
requireAuth();
const logId=new URLSearchParams(window.location.search).get('id');
let chambresIds=[];

async function init(){
  if(!logId){showErr('Aucun logement sélectionné.');return;}
  document.getElementById('topbar-lid').textContent=`LOG-${logId}`;
  document.getElementById('card-title').textContent=` Modifier logement ${logId}`;
  const res=await apiFetch(`/logements/${logId}/chambres`);
  document.getElementById('loading-state').style.display='none';
  if(!res.success||!res.data||!res.data.length){showErr(res.message||'Aucune chambre trouvée.');return;}
  document.getElementById('edit-content').style.display='block';
  const list=Array.isArray(res.data)?res.data:[res.data];
  chambresIds=list.map(c=>c.numChambre??c.numchambre);
  document.getElementById('ch-tbody').innerHTML=list.map(c=>{
    const nc=c.numChambre??c.numchambre;
    const pd=c.placeDisponibleChambre??c.placedisponiblechambre??0;
    const pt=c.placeTotalChambre??c.placetotalchambre??0;
    const occ=pt>0?Math.round(((pt-pd)/pt)*100):0;
    const bar=occ>=90?'#ef4444':occ>=60?'#f59e0b':'#22c55e';
    return`<tr>
      <td class="text-mono"><strong>CH-${nc}</strong></td>
      <td><input type="number" id="dispo-${nc}" class="form-control-custom" style="width:100px;" value="${pd}" min="0" max="${pt}"></td>
      <td><input type="number" id="total-${nc}" class="form-control-custom" style="width:100px;" value="${pt}" min="1"></td>
      <td><div style="display:flex;align-items:center;gap:8px;">
        <div style="width:100px;background:#f1f5f9;border-radius:20px;height:6px;overflow:hidden;">
          <div style="width:${occ}%;background:${bar};height:100%;border-radius:20px;"></div>
        </div>
        <span style="font-size:12px;color:var(--text-secondary);">${occ}%</span>
      </div></td>
    </tr>`;
  }).join('');
}

async function save(){
  const listeChambre=chambresIds.map(nc=>({
    numChambre:nc,
    placeDisponibleChambre:parseInt(document.getElementById(`dispo-${nc}`).value)||0,
    placeTotaleChambre:parseInt(document.getElementById(`total-${nc}`).value)||1
  }));
  const btn=document.querySelector('[onclick="save()"]');
  btn.disabled=true;btn.textContent='Enregistrement…';
  const res=await apiFetch(`/logements/${logId}`,{method:'PUT',body:JSON.stringify({listeChambre})});
  btn.disabled=false;btn.textContent=' Enregistrer';
  if(res.success){showToast('Logement modifié.','success');setTimeout(()=>window.location.href='logements.php',1200);}
  else showToast(res.message||'Erreur','error');
}

function showErr(msg){
  document.getElementById('loading-state').style.display='none';
  document.getElementById('err-state').style.display='block';
  document.getElementById('err-msg').textContent=msg;
}

init();
</script>
</body></html>
