<?php $title='Ajouter un logement'; require 'includes/head.php'; ?>
<?php require 'includes/sidebar.php'; ?>

<!-- Add Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<div id="main">
  <div class="topbar">
    <span class="topbar-title">Ajouter un logement</span>
    <span class="topbar-breadcrumb">/ Nouveau</span>
    <div class="topbar-actions">
      <a href="logements.php" class="btn-icon btn-icon-gray" style="width:auto;padding:0 12px;height:34px;font-size:13px;text-decoration:none;display:inline-flex;align-items:center;"><i class="fas fa-arrow-left"></i> Retour</a>
    </div>
  </div>
  <div class="content-area">
    <div class="row g-3 justify-content-center">
      <div class="col-lg-8">
        <div class="card">
          <div class="card-header-custom"><h6><i class="fas fa-building"></i> Nouveau logement</h6></div>
          <div class="card-body-custom">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <label class="form-label-custom mb-0"><i class="fas fa-door-open"></i> Chambres du logement</label>
              <button class="btn-primary-custom" onclick="addRow()" style="padding:6px 12px;font-size:12px;"><i class="fas fa-plus"></i> Ajouter chambre</button>
            </div>
            <div id="chambres-list"></div>
            <div id="no-ch-msg" style="font-size:13px;color:var(--text-muted);padding:24px;text-align:center;background:#f8fafc;border-radius:8px;border:1.5px dashed var(--border);">
              Cliquez sur <strong><i class="fas fa-plus"></i> Ajouter chambre</strong> pour commencer.
            </div>
            <div class="divider mt-4"></div>
            <div class="d-flex justify-content-end gap-2 mt-3">
              <a href="logements.php" class="btn-icon btn-icon-gray" style="width:auto;padding:0 16px;height:36px;font-size:13px;text-decoration:none;display:inline-flex;align-items:center;">Annuler</a>
              <button class="btn-primary-custom" onclick="saveLogement()"><i class="fas fa-save"></i> Enregistrer</button>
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
let count=0,ids=[];

function addRow(){
  count++;const id=count;
  document.getElementById('no-ch-msg').style.display='none';
  const row=document.createElement('div');
  row.id=`row-${id}`;
  row.style.cssText='display:flex;align-items:center;gap:12px;padding:12px;background:#f8fafc;border-radius:8px;border:1px solid var(--border);margin-bottom:8px;';
  row.innerHTML=`
    <div style="flex:0 0 auto;width:36px;height:36px;background:var(--accent);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;">${id}</div>
    <div style="flex:1;">
      <label class="form-label-custom">Places totales *</label>
      <input type="number" id="place-${id}" class="form-control-custom" min="1" placeholder="ex: 4" value="4">
    </div>
    <button onclick="removeRow(${id})" style="width:30px;height:30px;background:#fee2e2;border:none;border-radius:6px;color:#dc2626;cursor:pointer;font-size:16px;" title="Retirer"><i class="fas fa-times"></i></button>`;
  document.getElementById('chambres-list').appendChild(row);
  ids.push(id);
}

function removeRow(id){
  document.getElementById(`row-${id}`)?.remove();
  ids=ids.filter(i=>i!==id);
  if(!ids.length) document.getElementById('no-ch-msg').style.display='block';
}

async function saveLogement(){
  if(!ids.length){showToast('Ajoutez au moins une chambre.','error');return;}
  const listeChambre=ids.map(id=>parseInt(document.getElementById(`place-${id}`).value)||0).filter(p=>p>0);
  if(listeChambre.length!==ids.length){showToast('Remplissez les places pour chaque chambre.','error');return;}
  const btn=document.querySelector('[onclick="saveLogement()"]');
  btn.disabled=true;btn.textContent='Enregistrement…';
  const res=await apiFetch('/logements',{method:'POST',body:JSON.stringify({listeChambre})});
  btn.disabled=false;btn.textContent='<i class="fas fa-save"></i> Enregistrer';
  if(res.success){
    showToast(`Logement ajouté (n°${res.data?.numLogement||''}).`,'success');
    setTimeout(()=>window.location.href='logements.php',1200);
  } else showToast(res.message||'Erreur','error');
}

addRow();
</script>
</body></html>