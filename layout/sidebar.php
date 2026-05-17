<?php // Sidebar layout — di-load via fetch dari assets/js/sidebar.js ?>

<!-- Desktop toggle button -->
<button class="sidebar-toggle" id="sidebarToggle" title="Toggle sidebar">
  <i class="fa-solid fa-chevron-left"></i>
</button>

<!-- Mobile overlay -->
<div class="overlay" id="overlay"></div>

<!-- Mobile hamburger -->
<button class="hamburger" id="hamburger">
  <i class="fa-solid fa-bars"></i>
</button>

<!-- Sidebar -->
<aside class="sidebar" id="sidebar">

  <!-- Brand -->
  <div class="sidebar-brand">
    <div class="brand-icon">
      <i class="fa-solid fa-industry"></i>
    </div>
    <span class="brand-text">ProduMax</span>
  </div>

  <hr class="divider" />

  <!-- Navigation -->
  <nav class="sidebar-nav">
    <a href="index.php" class="nav-item" data-menu="Dashboard" data-tooltip="Dashboard">
      <i class="fa-solid fa-gauge-high"></i>
      <span>Dashboard</span>
    </a>
    <a href="views/persiapan-produksi.php" class="nav-item" data-menu="Persiapan Produksi" data-tooltip="Persiapan Produksi">
      <i class="fa-solid fa-clipboard-list"></i>
      <span>Persiapan Produksi</span>
    </a>
    <a href="views/saat-produksi.php" class="nav-item" data-menu="Saat Produksi" data-tooltip="Saat Produksi">
      <i class="fa-solid fa-gears"></i>
      <span>Saat Produksi</span>
    </a>
    <a href="views/downtime.php" class="nav-item" data-menu="Downtime" data-tooltip="Downtime">
      <i class="fa-solid fa-circle-pause"></i>
      <span>Downtime</span>
    </a>
    <a href="views/akhir-produksi.php" class="nav-item" data-menu="Akhir Produksi" data-tooltip="Akhir Produksi">
      <i class="fa-solid fa-flag-checkered"></i>
      <span>Akhir Produksi</span>
    </a>
  </nav>

  <!-- Spacer -->
  <div class="sidebar-spacer"></div>

  <hr class="divider" />

  <!-- Login sebagai -->
  <p class="login-label">Login Sebagai</p>
  <div class="sidebar-user">
    <div class="user-avatar">
      <i class="fa-solid fa-user"></i>
    </div>
    <div class="user-info">
      <p class="user-name">Budi Santoso</p>
      <p class="user-role">Operator</p>
    </div>
    <button class="logout-btn" title="Logout">
      <i class="fa-solid fa-right-from-bracket"></i>
    </button>
  </div>

</aside>
