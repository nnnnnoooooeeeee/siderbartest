<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Persiapan Produksi — ProduMax</title>
  <link rel="stylesheet" href="../assets/css/style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>
<body>

  <div id="sidebar-container" data-active="Persiapan Produksi" data-base="../"></div>

  <main class="main-content">
    <div class="content-header">
      <h1>Persiapan Produksi</h1>
      <p>Kelola dan pantau semua tahap persiapan sebelum produksi dimulai.</p>
    </div>

    <div class="card-grid">
      <div class="card">
        <div class="card-icon green"><i class="fa-solid fa-box-open"></i></div>
        <div>
          <p class="card-label">Bahan Baku</p>
          <p class="card-value">Siap</p>
        </div>
      </div>
      <div class="card">
        <div class="card-icon blue"><i class="fa-solid fa-screwdriver-wrench"></i></div>
        <div>
          <p class="card-label">Mesin Diperiksa</p>
          <p class="card-value">14 / 15</p>
        </div>
      </div>
      <div class="card">
        <div class="card-icon orange"><i class="fa-solid fa-people-group"></i></div>
        <div>
          <p class="card-label">Operator Hadir</p>
          <p class="card-value">18 / 20</p>
        </div>
      </div>
      <div class="card">
        <div class="card-icon red"><i class="fa-solid fa-triangle-exclamation"></i></div>
        <div>
          <p class="card-label">Masalah Pending</p>
          <p class="card-value">2 item</p>
        </div>
      </div>
    </div>

    <div class="dummy-section">
      <h2>Checklist Persiapan</h2>
      <table>
        <thead>
          <tr><th>No</th><th>Item</th><th>Penanggung Jawab</th><th>Waktu</th><th>Status</th></tr>
        </thead>
        <tbody>
          <tr>
            <td>1</td>
            <td>Pengecekan bahan baku Line A</td>
            <td>Andi</td>
            <td>06:00</td>
            <td><span class="badge green">Selesai</span></td>
          </tr>
          <tr>
            <td>2</td>
            <td>Kalibrasi mesin press #3</td>
            <td>Sari</td>
            <td>06:15</td>
            <td><span class="badge green">Selesai</span></td>
          </tr>
          <tr>
            <td>3</td>
            <td>Briefing shift pagi</td>
            <td>Supervisor</td>
            <td>06:30</td>
            <td><span class="badge green">Selesai</span></td>
          </tr>
          <tr>
            <td>4</td>
            <td>Pengecekan APD operator</td>
            <td>K3</td>
            <td>06:45</td>
            <td><span class="badge orange">Proses</span></td>
          </tr>
          <tr>
            <td>5</td>
            <td>Setting ulang mesin conveyor #2</td>
            <td>Teknisi</td>
            <td>07:00</td>
            <td><span class="badge red">Belum</span></td>
          </tr>
          <tr>
            <td>6</td>
            <td>Verifikasi target produksi hari ini</td>
            <td>Manager</td>
            <td>07:15</td>
            <td><span class="badge orange">Proses</span></td>
          </tr>
        </tbody>
      </table>
    </div>
  </main>

  <script src="../assets/js/sidebar.js"></script>
</body>
</html>
