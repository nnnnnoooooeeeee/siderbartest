<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard — ProduMax</title>
  <link rel="stylesheet" href="assets/css/style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>
<body>

  <div id="sidebar-container" data-active="Dashboard" data-base=""></div>

  <main class="main-content">
    <div class="content-header">
      <h1>Dashboard</h1>
      <p>Selamat datang di sistem monitoring produksi.</p>
    </div>

    <div class="card-grid">
      <div class="card">
        <div class="card-icon blue"><i class="fa-solid fa-gauge-high"></i></div>
        <div>
          <p class="card-label">Total Produksi</p>
          <p class="card-value">1.240 unit</p>
        </div>
      </div>
      <div class="card">
        <div class="card-icon green"><i class="fa-solid fa-gears"></i></div>
        <div>
          <p class="card-label">Mesin Aktif</p>
          <p class="card-value">12 / 15</p>
        </div>
      </div>
      <div class="card">
        <div class="card-icon orange"><i class="fa-solid fa-circle-pause"></i></div>
        <div>
          <p class="card-label">Downtime Hari Ini</p>
          <p class="card-value">45 menit</p>
        </div>
      </div>
      <div class="card">
        <div class="card-icon red"><i class="fa-solid fa-flag-checkered"></i></div>
        <div>
          <p class="card-label">Target Selesai</p>
          <p class="card-value">87%</p>
        </div>
      </div>
    </div>

    <div class="dummy-section">
      <h2>Riwayat Produksi</h2>
      <table>
        <thead>
          <tr><th>No</th><th>Tanggal</th><th>Shift</th><th>Output</th><th>Status</th></tr>
        </thead>
        <tbody>
          <tr><td>1</td><td>2026-05-17</td><td>Pagi</td><td>420 unit</td><td><span class="badge green">Selesai</span></td></tr>
          <tr><td>2</td><td>2026-05-16</td><td>Siang</td><td>390 unit</td><td><span class="badge green">Selesai</span></td></tr>
          <tr><td>3</td><td>2026-05-16</td><td>Malam</td><td>380 unit</td><td><span class="badge green">Selesai</span></td></tr>
          <tr><td>4</td><td>2026-05-15</td><td>Pagi</td><td>50 unit</td><td><span class="badge orange">Downtime</span></td></tr>
          <tr><td>5</td><td>2026-05-15</td><td>Siang</td><td>410 unit</td><td><span class="badge green">Selesai</span></td></tr>
          <tr><td>6</td><td>2026-05-14</td><td>Pagi</td><td>400 unit</td><td><span class="badge green">Selesai</span></td></tr>
          <tr><td>7</td><td>2026-05-14</td><td>Malam</td><td>360 unit</td><td><span class="badge green">Selesai</span></td></tr>
          <tr><td>8</td><td>2026-05-13</td><td>Pagi</td><td>0 unit</td><td><span class="badge red">Berhenti</span></td></tr>
        </tbody>
      </table>
    </div>
  </main>

  <script src="assets/js/sidebar.js"></script>
</body>
</html>
