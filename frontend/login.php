<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Connexion — Cité Universitaire</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <!-- Add Font Awesome CDN -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body style="display:block;background:none;padding:0;">
<div class="login-page">
  <div class="login-card">
    <div class="login-logo">
      <div class="logo-icon"><i class="fas fa-university"></i></div>
      <h4>CITÉ UNIVERSITAIRE</h4>
      <p>Service de gestion du logement</p>
    </div>
    <div class="login-error" id="login-error"></div>
    <div>
      <div class="mb-4">
        <label class="form-label-custom">Adresse e-mail</label>
        <input type="email" id="email" class="form-control-custom" placeholder="votre@email.com" autocomplete="email">
      </div>
      <div class="mb-4">
        <label class="form-label-custom">Mot de passe</label>
        <input type="password" id="password" class="form-control-custom" placeholder="" autocomplete="current-password">
      </div>
      <button class="btn-login" id="btn-login" onclick="doLogin()">Se connecter</button>
    </div>
    
  </div>
</div>
<script src="js/app.js"></script>
<script>
if (getSession()) window.location.href = 'dashboard.php';
document.addEventListener('keydown', e => { if (e.key === 'Enter') doLogin(); });

async function doLogin() {
  const email    = document.getElementById('email').value.trim();
  const password = document.getElementById('password').value;
  const btn      = document.getElementById('btn-login');
  const errEl    = document.getElementById('login-error');
  errEl.style.display = 'none';
  if (!email || !password) { errEl.textContent = 'Veuillez remplir tous les champs.'; errEl.style.display = 'block'; return; }
  btn.disabled = true; btn.textContent = 'Connexion…';
  const res = await apiFetch('/auth/login', { method:'POST', body:JSON.stringify({email,password}) });
  btn.disabled = false; btn.textContent = 'Se connecter';
  if (res.success) { setSession(res.data); window.location.href = 'dashboard.php'; }
  else { errEl.textContent = res.message || 'Email ou mot de passe incorrect.'; errEl.style.display = 'block'; }
}
</script>
</body>
</html>