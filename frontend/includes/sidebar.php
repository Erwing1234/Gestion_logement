<?php
// includes/sidebar.php
// No session check here — each page does its own check
?>
<nav id="sidebar">
  <div class="sidebar-brand">
    <div class="brand-icon"><i class="fas fa-university"></i></div>
    <h5>CITÉ UNIVERSITAIRE</h5>
    <p>Gestion du logement</p>
  </div>

  <div class="sidebar-section">
    <div class="sidebar-section-label">Navigation</div>
    <ul class="sidebar-nav">
      <li><a href="dashboard.php"><span class="nav-icon"><i class="fas fa-home"></i></span> Tableau de bord</a></li>
      <li><a href="demandes.php"><span class="nav-icon"><i class="fas fa-clipboard-list"></i></span> Demandes</a></li>
      <li><a href="etudiants.php"><span class="nav-icon"><i class="fas fa-user-graduate"></i></span> Étudiants</a></li>
      <li><a href="exclus.php"><span class="nav-icon"><i class="fas fa-ban"></i></span> Exclus</a></li>
      <li><a href="permutation.php"><span class="nav-icon"><i class="fas fa-exchange-alt"></i></span> Permutation</a></li>
    </ul>
  </div>

  <div class="sidebar-section">
    <div class="sidebar-section-label">Logements</div>
    <ul class="sidebar-nav">
      <li><a href="logements.php"><span class="nav-icon"><i class="fas fa-building"></i></span> Logements</a></li>
      <li><a href="logement_add.php"><span class="nav-icon"><i class="fas fa-plus-circle"></i></span> Ajouter logement</a></li>
      <li><a href="chambres.php"><span class="nav-icon"><i class="fas fa-door-open"></i></span> Chambres</a></li>
    </ul>
  </div>

  <div class="sidebar-footer">
    <div class="sidebar-user">
      <div class="avatar" id="sidebar-avatar">U</div>
      <div class="user-info">
        <div class="user-name" id="sidebar-user-name">Utilisateur</div>
        <div class="user-role" id="sidebar-user-role">Admin</div>
      </div>
      <button class="logout-btn" onclick="logout()" title="Déconnexion"><i class="fas fa-power-off"></i></button>
    </div>
  </div>
</nav>