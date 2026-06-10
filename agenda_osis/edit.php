<?php
// ============================================
// edit.php – Edit Agenda yang Ada
// ============================================
require_once 'config/koneksi.php';

// Validasi ID dari URL
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    header("Location: index.php?pesan=ID+agenda+tidak+valid.&status=error");
    exit;
}

$errors = [];

// ── Ambil data lama dari DB ──────────────────
$stmt = $koneksi->prepare("SELECT * FROM agenda WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$data   = $result->fetch_assoc();
$stmt->close();

if (!$data) {
    header("Location: index.php?pesan=Agenda+tidak+ditemukan.&status=error");
    exit;
}

// ── Proses POST (UPDATE) ─────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama_kegiatan    = bersihkan($koneksi, $_POST['nama_kegiatan']    ?? '');
    $tanggal          = trim($_POST['tanggal']          ?? '');
    $tempat           = bersihkan($koneksi, $_POST['tempat']           ?? '');
    $penanggung_jawab = bersihkan($koneksi, $_POST['penanggung_jawab'] ?? '');

    // Perbarui $data untuk re-populate form jika ada error
    $data = array_merge($data, compact('nama_kegiatan', 'tanggal', 'tempat', 'penanggung_jawab'));

    // Validasi
    if (empty($nama_kegiatan))    $errors[] = 'Nama kegiatan wajib diisi.';
    if (empty($tanggal))          $errors[] = 'Tanggal wajib diisi.';
    elseif (!strtotime($tanggal)) $errors[] = 'Format tanggal tidak valid.';
    if (empty($tempat))           $errors[] = 'Tempat wajib diisi.';
    if (empty($penanggung_jawab)) $errors[] = 'Penanggung jawab wajib diisi.';

    if (empty($errors)) {
        $stmt = $koneksi->prepare(
            "UPDATE agenda
             SET nama_kegiatan = ?, tanggal = ?, tempat = ?, penanggung_jawab = ?
             WHERE id = ?"
        );
        $stmt->bind_param('ssssi', $nama_kegiatan, $tanggal, $tempat, $penanggung_jawab, $id);

        if ($stmt->execute()) {
            $stmt->close();
            header("Location: index.php?pesan=Agenda+berhasil+diperbarui!&status=sukses");
            exit;
        } else {
            $errors[] = 'Gagal memperbarui data: ' . $stmt->error;
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Agenda – OSIS</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  :root {
    --biru-tua: #1e3a5f; --biru-mid: #2563eb; --biru-muda: #eff6ff;
    --kuning: #f59e0b; --kuning-bg: #fffbeb;
    --merah: #dc2626; --merah-bg: #fef2f2;
    --abu-100: #f8fafc; --abu-200: #e2e8f0; --abu-500: #64748b; --abu-700: #334155;
    --teks: #0f172a; --putih: #ffffff;
    --radius: 12px; --shadow-md: 0 4px 16px rgba(0,0,0,.10);
  }
  body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--abu-100); color: var(--teks); min-height: 100vh; }

  .header { background: var(--biru-tua); color: var(--putih); }
  .header-inner { max-width: 700px; margin: auto; padding: 1.4rem 2rem; display: flex; align-items: center; gap: .9rem; }
  .header-icon { width: 40px; height: 40px; background: var(--kuning); border-radius: 9px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; color: #1a1a1a; }
  .header h1 { font-size: 1.1rem; font-weight: 800; }
  .header p  { font-size: .72rem; color: #93c5fd; margin-top: 2px; }

  .main { max-width: 700px; margin: 2rem auto; padding: 0 1.5rem 3rem; }
  .breadcrumb { font-size: .8rem; color: var(--abu-500); margin-bottom: 1.25rem; }
  .breadcrumb a { color: var(--biru-mid); text-decoration: none; }
  .breadcrumb a:hover { text-decoration: underline; }
  .breadcrumb span { margin: 0 .4rem; }

  /* INFO BADGE */
  .info-badge {
    background: var(--kuning-bg); border: 1px solid #fde68a;
    border-radius: var(--radius); padding: .75rem 1rem;
    font-size: .82rem; color: #92400e; font-weight: 600;
    margin-bottom: 1.25rem;
    display: flex; align-items: center; gap: .5rem;
  }

  .error-box { background: var(--merah-bg); border: 1px solid #fecaca; border-radius: var(--radius); padding: 1rem 1.2rem; margin-bottom: 1.5rem; }
  .error-box ul { list-style: none; }
  .error-box li { color: var(--merah); font-size: .875rem; font-weight: 600; padding: .2rem 0; }
  .error-box li::before { content: '⚠ '; }

  .card { background: var(--putih); border-radius: var(--radius); box-shadow: var(--shadow-md); padding: 2rem; }
  .card-title { font-size: 1.1rem; font-weight: 800; color: var(--biru-tua); margin-bottom: 1.5rem; display: flex; align-items: center; gap: .5rem; }

  .form-group { margin-bottom: 1.25rem; }
  label { display: block; font-size: .8rem; font-weight: 700; color: var(--abu-700); margin-bottom: .4rem; letter-spacing: .02em; }
  .required { color: var(--merah); margin-left: 2px; }
  input[type="text"], input[type="date"], textarea {
    width: 100%; padding: .7rem 1rem;
    border: 1.5px solid var(--abu-200); border-radius: 8px;
    font-family: inherit; font-size: .9rem; color: var(--teks);
    background: var(--putih); transition: border-color .15s, box-shadow .15s;
    outline: none;
  }
  input[type="text"]:focus, input[type="date"]:focus { border-color: var(--biru-mid); box-shadow: 0 0 0 3px rgba(37,99,235,.12); }
  input.is-invalid { border-color: var(--merah); }

  .form-actions { display: flex; gap: .75rem; margin-top: 1.75rem; flex-wrap: wrap; }
  .btn-update {
    background: var(--kuning); color: #1a1a1a;
    padding: .7rem 1.75rem; border-radius: 8px;
    font-weight: 700; font-size: .9rem; border: none; cursor: pointer;
    display: inline-flex; align-items: center; gap: .4rem;
    transition: opacity .15s, transform .1s;
  }
  .btn-update:hover { opacity: .85; transform: translateY(-1px); }
  .btn-batal {
    background: var(--abu-100); color: var(--abu-700);
    padding: .7rem 1.25rem; border-radius: 8px;
    font-weight: 700; font-size: .9rem; border: 1.5px solid var(--abu-200);
    text-decoration: none; display: inline-flex; align-items: center;
    transition: background .15s;
  }
  .btn-batal:hover { background: var(--abu-200); }
  @media (max-width: 480px) { .main { padding: 0 1rem 3rem; } .card { padding: 1.25rem; } }
</style>
</head>
<body>

<header class="header">
  <div class="header-inner">
    <div class="header-icon">✏️</div>
    <div>
      <h1>Edit Agenda</h1>
      <p>Agenda OSIS – Kelola Jadwal Kegiatan</p>
    </div>
  </div>
</header>

<main class="main">

  <div class="breadcrumb">
    <a href="index.php">🏠 Beranda</a>
    <span>›</span>
    Edit Agenda
  </div>

  <div class="info-badge">
    ✏️ Anda sedang mengedit: <strong><?= htmlspecialchars($data['nama_kegiatan']) ?></strong>
    &nbsp;|&nbsp; ID: #<?= $id ?>
  </div>

  <?php if (!empty($errors)): ?>
  <div class="error-box">
    <ul>
      <?php foreach ($errors as $err): ?>
        <li><?= htmlspecialchars($err) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
  <?php endif; ?>

  <div class="card">
    <div class="card-title">📝 Form Edit Agenda</div>

    <form method="POST" action="edit.php?id=<?= $id ?>" novalidate>

      <div class="form-group">
        <label for="nama_kegiatan">Nama Kegiatan <span class="required">*</span></label>
        <input
          type="text"
          id="nama_kegiatan"
          name="nama_kegiatan"
          value="<?= htmlspecialchars($data['nama_kegiatan']) ?>"
          maxlength="150"
          class="<?= in_array('Nama kegiatan wajib diisi.', $errors) ? 'is-invalid' : '' ?>"
        >
      </div>

      <div class="form-group">
        <label for="tanggal">Tanggal Kegiatan <span class="required">*</span></label>
        <input
          type="date"
          id="tanggal"
          name="tanggal"
          value="<?= htmlspecialchars($data['tanggal']) ?>"
          class="<?= in_array('Tanggal wajib diisi.', $errors) ? 'is-invalid' : '' ?>"
        >
      </div>

      <div class="form-group">
        <label for="tempat">Tempat <span class="required">*</span></label>
        <input
          type="text"
          id="tempat"
          name="tempat"
          value="<?= htmlspecialchars($data['tempat']) ?>"
          maxlength="200"
          class="<?= in_array('Tempat wajib diisi.', $errors) ? 'is-invalid' : '' ?>"
        >
      </div>

      <div class="form-group">
        <label for="penanggung_jawab">Penanggung Jawab <span class="required">*</span></label>
        <input
          type="text"
          id="penanggung_jawab"
          name="penanggung_jawab"
          value="<?= htmlspecialchars($data['penanggung_jawab']) ?>"
          maxlength="100"
          class="<?= in_array('Penanggung jawab wajib diisi.', $errors) ? 'is-invalid' : '' ?>"
        >
      </div>

      <div class="form-actions">
        <button type="submit" class="btn-update">💾 Perbarui Agenda</button>
        <a href="index.php" class="btn-batal">✖ Batal</a>
      </div>

    </form>
  </div>

</main>

</body>
</html>
<?php $koneksi->close(); ?>
