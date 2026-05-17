async function loadSidebar() {
  const container = document.getElementById('sidebar-container');
  if (!container) return;

  const activeMenu = container.dataset.active || '';
  const basePath   = container.dataset.base   || '';   // '' untuk root, '../' untuk views/

  try {
    const res = await fetch(basePath + 'layout/sidebar.php');
    const html = await res.text();
    container.innerHTML = html;

    // Sesuaikan semua href nav-item dengan basePath halaman saat ini
    document.querySelectorAll('.nav-item[href]').forEach(a => {
      const original = a.getAttribute('href');
      if (!original.startsWith('http') && !original.startsWith('/')) {
        a.setAttribute('href', basePath + original);
      }
    });

    initSidebar(activeMenu);
  } catch (e) {
    console.error('Gagal memuat sidebar:', e);
  }
}

function initSidebar(activeMenu) {
  const sidebar       = document.getElementById('sidebar');
  const sidebarToggle = document.getElementById('sidebarToggle');
  const hamburger     = document.getElementById('hamburger');
  const overlay       = document.getElementById('overlay');

  // Tandai menu aktif
  document.querySelectorAll('.nav-item').forEach(item => {
    if (item.dataset.menu === activeMenu) {
      item.classList.add('active');
    }
  });

  // Desktop: collapse / expand
  sidebarToggle.addEventListener('click', () => {
    sidebar.classList.toggle('collapsed');
    document.body.classList.toggle('sidebar-collapsed');
  });

  // Mobile: buka sidebar
  hamburger.addEventListener('click', () => {
    sidebar.classList.add('mobile-open');
    overlay.classList.add('active');
    hamburger.style.opacity = '0';
    hamburger.style.pointerEvents = 'none';
  });

  // Mobile: tutup sidebar
  function closeMobileSidebar() {
    sidebar.classList.remove('mobile-open');
    overlay.classList.remove('active');
    hamburger.style.opacity = '1';
    hamburger.style.pointerEvents = 'auto';
  }

  overlay.addEventListener('click', closeMobileSidebar);

  document.querySelectorAll('.nav-item').forEach(item => {
    item.addEventListener('click', () => {
      if (window.innerWidth <= 768) closeMobileSidebar();
    });
  });

  // Logout
  document.querySelector('.logout-btn').addEventListener('click', () => {
    if (confirm('Yakin ingin logout?')) {
      alert('Logout berhasil!');
    }
  });
}

loadSidebar();
