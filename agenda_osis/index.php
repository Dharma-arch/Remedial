<?php
// ============================================
// index.php – Halaman Utama: Daftar Agenda OSIS
// ============================================
require_once 'config/koneksi.php';

// Tangkap pesan notifikasi dari redirect
$pesan  = isset($_GET['pesan'])  ? $_GET['pesan']  : '';
$status = isset($_GET['status']) ? $_GET['status'] : '';

// Query: ambil semua agenda, urutkan tanggal terbaru
$query  = "SELECT * FROM agenda ORDER BY tanggal ASC";
$result = $koneksi->query($query);

$total  = $result ? $result->num_rows : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Agenda OSIS – Kelola Jadwal Kegiatan</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  /* ===== RESET & BASE ===== */
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --biru-tua:   #1e3a5f;
    --biru-mid:   #2563eb;
    --biru-muda:  #eff6ff;
    --kuning:     #f59e0b;
    --kuning-bg:  #fffbeb;
    --hijau:      #16a34a;
    --hijau-bg:   #f0fdf4;
    --merah:      #dc2626;
    --merah-bg:   #fef2f2;
    --abu-100:    #f8fafc;
    --abu-200:    #e2e8f0;
    --abu-500:    #64748b;
    --abu-700:    #334155;
    --teks:       #0f172a;
    --putih:      #ffffff;
    --radius:     12px;
    --shadow-sm:  0 1px 3px rgba(0,0,0,.08);
    --shadow-md:  0 4px 16px rgba(0,0,0,.10);
    --shadow-lg:  0 12px 40px rgba(0,0,0,.13);
  }

  body {
    font-family: 'Plus Jakarta Sans', sans-serif;
    background: var(--abu-100);
    color: var(--teks);
    min-height: 100vh;
  }

  /* ===== HEADER ===== */
  .header {
    background: var(--biru-tua);
    color: var(--putih);
    padding: 0;
  }
  .header-inner {
    max-width: 1100px;
    margin: auto;
    padding: 1.5rem 2rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 1rem;
  }
  .header-brand {
    display: flex;
    align-items: center;
    gap: .9rem;
  }
  .header-icon {
    width: 44px; height: 44px;
    background: var(--biru-mid);
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.4rem;
  }
  .header-brand h1 { font-size: 1.2rem; font-weight: 800; line-height: 1.2; }
  .header-brand p  { font-size: .75rem; color: #93c5fd; margin-top: 2px; }
  .btn-tambah {
    background: var(--kuning);
    color: #1a1a1a;
    font-weight: 700;
    padding: .6rem 1.3rem;
    border-radius: 8px;
    text-decoration: none;
    font-size: .875rem;
    display: inline-flex; align-items: center; gap: .4rem;
    transition: opacity .15s;
  }
  .btn-tambah:hover { opacity: .85; }

  /* ===== MAIN ===== */
  .main { max-width: 1100px; margin: auto; padding: 2rem; }

  /* ===== NOTIFIKASI ===== */
  .notif {
    padding: .9rem 1.2rem;
    border-radius: var(--radius);
    margin-bottom: 1.5rem;
    font-weight: 600;
    font-size: .9rem;
    display: flex; align-items: center; gap: .6rem;
    animation: slideIn .3s ease;
  }
  .notif-sukses  { background: var(--hijau-bg);  color: var(--hijau);  border: 1px solid #bbf7d0; }
  .notif-error   { background: var(--merah-bg);  color: var(--merah);  border: 1px solid #fecaca; }
  @keyframes slideIn { from { opacity:0; transform:translateY(-8px); } to { opacity:1; transform:translateY(0); } }

  /* ===== STATS BAR ===== */
  .stats-bar {
    display: flex; align-items: center;
    justify-content: space-between;
    flex-wrap: wrap; gap: .75rem;
    margin-bottom: 1.25rem;
  }
  .stats-bar h2 { font-size: 1rem; font-weight: 700; color: var(--abu-700); }
  .badge {
    background: var(--biru-mid);
    color: #fff; font-size: .75rem; font-weight: 700;
    padding: .2rem .65rem; border-radius: 999px;
    margin-left: .4rem;
  }

  /* ===== TABEL ===== */
  .card {
    background: var(--putih);
    border-radius: var(--radius);
    box-shadow: var(--shadow-md);
    overflow: hidden;
  }
  .tabel-wrap { overflow-x: auto; }
  table {
    width: 100%; border-collapse: collapse;
    font-size: .875rem;
  }
  thead {
    background: var(--biru-tua);
    color: var(--putih);
  }
  thead th {
    padding: .85rem 1rem;
    text-align: left;
    font-weight: 700;
    font-size: .8rem;
    letter-spacing: .04em;
    white-space: nowrap;
  }
  tbody tr { border-bottom: 1px solid var(--abu-200); transition: background .12s; }
  tbody tr:last-child { border-bottom: none; }
  tbody tr:hover { background: var(--biru-muda); }
  tbody td { padding: .85rem 1rem; vertical-align: top; }
  .td-no { color: var(--abu-500); font-size: .8rem; font-weight: 600; width: 50px; }

  .nama-kegiatan { font-weight: 700; color: var(--biru-tua); }

  .tanggal-pill {
    display: inline-flex; align-items: center; gap: .3rem;
    background: var(--kuning-bg); color: #92400e;
    font-size: .78rem; font-weight: 600;
    padding: .25rem .65rem; border-radius: 999px;
    white-space: nowrap;
  }
  .tempat-text { color: var(--abu-700); }
  .pj-pill {
    display: inline-flex; align-items: center; gap: .35rem;
    background: var(--biru-muda); color: var(--biru-mid);
    font-size: .8rem; font-weight: 600;
    padding: .25rem .7rem; border-radius: 999px;
  }

  /* ACTION BUTTONS */
  .aksi { display: flex; gap: .5rem; white-space: nowrap; }
  .btn {
    display: inline-flex; align-items: center; gap: .3rem;
    padding: .4rem .85rem; border-radius: 7px;
    font-size: .8rem; font-weight: 700;
    cursor: pointer; text-decoration: none;
    border: none; transition: opacity .15s, transform .1s;
  }
  .btn:hover { opacity: .84; transform: translateY(-1px); }
  .btn:active { transform: translateY(0); }
  .btn-edit   { background: var(--biru-mid); color: var(--putih); }
  .btn-hapus  { background: var(--merah);    color: var(--putih); }

  /* EMPTY STATE */
  .kosong {
    text-align: center; padding: 3.5rem 1rem;
    color: var(--abu-500);
  }
  .kosong-icon { font-size: 3rem; margin-bottom: .75rem; }
  .kosong p { font-size: .95rem; }

  /* ===== FOOTER ===== */
  footer {
    text-align: center;
    padding: 1.5rem;
    font-size: .78rem;
    color: var(--abu-500);
  }

  @media (max-width: 640px) {
    .main { padding: 1rem; }
    .btn-text { display: none; }
  }
</style>
</head>
<body>

<!-- HEADER -->
<header class="header">
  <div class="header-inner">
    <div class="header-brand">
      <div class="header-icon">📋</div>
      <div>
        <h1>Agenda OSIS</h1>
        <p>Sistem Informasi Jadwal Kegiatan Sekolah</p>
      </div>
    </div>
    <a href="tambah.php" class="btn-tambah">
      ＋ <span>Tambah Agenda</span>
    </a>
  </div>
</header>

<!-- MAIN CONTENT -->
<main class="main">

  <?php if ($pesan): ?>
  <div class="notif <?= $status === 'sukses' ? 'notif-sukses' : 'notif-error' ?>">
    <?= $status === 'sukses' ? '✅' : '❌' ?>
    <?= htmlspecialchars($pesan) ?>
  </div>
  <?php endif; ?>

  <!-- Stats Bar -->
  <div class="stats-bar">
    <h2>
      Daftar Kegiatan
      <span class="badge"><?= $total ?> Agenda</span>
    </h2>
  </div>

  <!-- Table Card -->
  <div class="card">
    <div class="tabel-wrap">
      <table>
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Kegiatan</th>
            <th>Tanggal</th>
            <th>Tempat</th>
            <th>Penanggung Jawab</th>
            <th style="text-align:center">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($total > 0): ?>
            <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td class="td-no"><?= $no++ ?></td>
              <td><span class="nama-kegiatan"><?= htmlspecialchars($row['nama_kegiatan']) ?></span></td>
              <td>
                <span class="tanggal-pill">
                  📅 <?= formatTanggalID($row['tanggal']) ?>
                </span>
              </td>
              <td class="tempat-text">📍 <?= htmlspecialchars($row['tempat']) ?></td>
              <td>
                <span class="pj-pill">
                  👤 <?= htmlspecialchars($row['penanggung_jawab']) ?>
                </span>
              </td>
              <td>
                <div class="aksi" style="justify-content:center">
                  <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-edit">
                    ✏️ <span class="btn-text">Edit</span>
                  </a>
                  <a href="hapus.php?id=<?= $row['id'] ?>"
                     class="btn btn-hapus"
                     onclick="return confirm('Hapus kegiatan \"<?= addslashes(htmlspecialchars($row['nama_kegiatan'])) ?>\"?')">
                    🗑️ <span class="btn-text">Hapus</span>
                  </a>
                </div>
              </td>
            </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="6">
                <div class="kosong">
                  <div class="kosong-icon">📭</div>
                  <p>Belum ada agenda yang ditambahkan.<br>Klik <strong>Tambah Agenda</strong> untuk memulai.</p>
                </div>
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

</main>

<footer>
  &copy; <?= date('Y') ?> Sistem Informasi Agenda OSIS &mdash; Dikelola oleh Pengurus OSIS
</footer>

</body>
</html>
<?php $koneksi->close(); ?>
