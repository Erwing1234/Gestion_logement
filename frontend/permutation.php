<?php $title='Permutation'; require 'includes/head.php'; ?>
<?php require 'includes/sidebar.php'; ?>

<!-- Add Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<div id="main">
  <div class="topbar">
    <span class="topbar-title">Permutation d'étudiants</span>
    <span class="topbar-breadcrumb">/ Échange</span>
  </div>
  <div class="content-area">
    <div class="row g-3 justify-content-center">
      <div class="col-xl-10">
        <div class="card">
          <div class="card-header-custom"><h6><i class="fas fa-exchange-alt"></i> Permuter deux étudiants entre logements</h6></div>
          <div class="card-body-custom">
            <p style="font-size:13px;color:var(--text-secondary);margin-bottom:24px;">
              Entrez les numéros des deux étudiants à permuter. Leurs logements et chambres seront échangés.
            </p>
            <div class="row g-4 align-items-start">
              <div class="col-md-5">
                <div style="background:#f8fafc;border:1.5px solid var(--border);border-radius:10px;padding:20px;">
                  <div style="font-size:12px;font-weight:700;letter-spacing:.8px;text-transform:uppercase;color:var(--accent);margin-bottom:14px;">Étudiant 1</div>
                  <div class="mb-3">
                    <label class="form-label-custom">N° Étudiant *</label>
                    <div class="d-flex gap-2">
                      <input type="number" id="id1" class="form-control-custom" placeholder="Numéro" style="flex:1;">
                      <button class="btn-primary-custom" onclick="fetchEtudiant(1)" style="padding:8px 12px;"><i class="fas fa-search"></i></button>
                    </div>
                  </div>
                  <div id="info-1" style="display:none;"><div class="divider"></div><div id="card-e1"></div></div>
                </div>
              </div>
              <div class="col-md-2 d-flex align-items-center justify-content-center">
                <div style="font-size:36px;color:var(--text-muted);"><i class="fas fa-arrows-alt-h"></i></div>
              </div>
              <div class="col-md-5">
                <div style="background:#f8fafc;border:1.5px solid var(--border);border-radius:10px;padding:20px;">
                  <div style="font-size:12px;font-weight:700;letter-spacing:.8px;text-transform:uppercase;color:#8b5cf6;margin-bottom:14px;">Étudiant 2</div>
                  <div class="mb-3">
                    <label class="form-label-custom">N° Étudiant *</label>
                    <div class="d-flex gap-2">
                      <input type="number" id="id2" class="form-control-custom" placeholder="Numéro" style="flex:1;">
                      <button class="btn-primary-custom" onclick="fetchEtudiant(2)" style="padding:8px 12px;"><i class="fas fa-search"></i></button>
                    </div>
                  </div>
                  <div id="info-2" style="display:none;"><div class="divider"></div><div id="card-e2"></div></div>
                </div>
              </div>
            </div>
            <div class="divider mt-4"></div>
            <div id="permuter-section" style="display:none;">
              <div style="background:#fef3c7;border:1px solid #fde68a;border-radius:8px;padding:14px 16px;margin-bottom:16px;font-size:13px;color:#92400e;">
                <i class="fas fa-exclamation-triangle"></i> Cette action échangera les logements des deux étudiants. L'opération est irréversible.
              </div>
              <div class="d-flex justify-content-end">
                <button class="btn-primary-custom" onclick="doPermuter()" style="background:#8b5cf6;"><i class="fas fa-exchange-alt"></i> Confirmer la permutation</button>
              </div>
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
let e1=null,e2=null;

async function fetchEtudiant(num) {
  const id=document.getElementById(`id${num}`).value.trim();
  if(!id){showToast('Entrez un numéro étudiant.','error');return;}
  const res=await apiFetch(`/etudiants/${id}`);
  const infoDiv=document.getElementById(`info-${num}`);
  const cardDiv=document.getElementById(`card-e${num}`);
  if(!res.success||!res.data){
    showToast(`Étudiant ${id} introuvable.`,'error');
    infoDiv.style.display='none';
    num===1?e1=null:e2=null;checkOk();return;
  }
  const e=Array.isArray(res.data)?res.data[0]:res.data;
  num===1?e1=e:e2=e;
  const accent=num===1?'var(--accent)':'#8b5cf6';
  const nl=e.numLogement??e.numlogement;
  const nc=e.numChambre??e.numchambre;
  const nom=e.nomEtudiant??e.nometudiant??'';
  const pre=e.prenoms??'';
  const esc=e.nomEcole??e.nomecole??'—';
  const vil=e.villeOriginaire??e.villeoriginaire??'—';
  cardDiv.innerHTML=`
    <div style="display:flex;flex-direction:column;gap:8px;">
      <div style="font-size:15px;font-weight:700;">${escHtml(nom)} ${escHtml(pre)}</div>
      <div style="display:flex;flex-wrap:wrap;gap:6px;">${niveauBadge(e.niveau??'')}</div>
      <div style="font-size:12px;color:var(--text-secondary);">
        <div><i class="fas fa-school"></i> ${escHtml(esc)}</div><div><i class="fas fa-map-marker-alt"></i> ${escHtml(vil)}</div>
        <div style="margin-top:6px;padding:8px;background:#fff;border-radius:6px;border:1px solid var(--border);">
          <span style="font-size:11px;font-weight:700;text-transform:uppercase;color:${accent};"><i class="fas fa-home"></i> Logement actuel</span>
          <div style="font-family:'Space Mono',monospace;font-size:13px;margin-top:4px;">
            ${nl?`LOG-${nl} / CH-${nc}`:'<em style="color:#94a3b8;">Non logé</em>'}
          </div>
        </div>
      </div>
    </div>`;
  infoDiv.style.display='block';
  checkOk();
}

function checkOk(){
  const ok=e1&&e2&&(e1.numEtudiant??e1.numetudiant)!==(e2.numEtudiant??e2.numetudiant);
  document.getElementById('permuter-section').style.display=ok?'block':'none';
}

async function doPermuter(){
  if(!e1||!e2)return;
  const btn=document.querySelector('[onclick="doPermuter()"]');
  btn.disabled=true;btn.textContent='Permutation…';
  const res=await apiFetch('/etudiants',{method:'PATCH',body:JSON.stringify({
    idPremier:e1.numEtudiant??e1.numetudiant,
    idDeuxieme:e2.numEtudiant??e2.numetudiant
  })});
  btn.disabled=false;btn.textContent='<i class="fas fa-exchange-alt"></i> Confirmer la permutation';
  if(res.success){
    showToast('Permutation réalisée avec succès !','success');
    e1=null;e2=null;
    ['id1','id2'].forEach(i=>document.getElementById(i).value='');
    ['info-1','info-2'].forEach(i=>document.getElementById(i).style.display='none');
    document.getElementById('permuter-section').style.display='none';
  } else showToast(res.message||'Erreur','error');
}

['id1','id2'].forEach((id,i)=>{
  document.getElementById(id).addEventListener('keydown',e=>{if(e.key==='Enter')fetchEtudiant(i+1);});
});
</script>
</body>
</html>