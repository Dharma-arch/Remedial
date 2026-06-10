<?php
// ============================================
// hapus.php – Hapus Agenda
// ============================================
require_once 'config/koneksi.php';

// Validasi ID
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    header("Location: index.php?pesan=ID+agenda+tidak+valid.&status=error");
    exit;
}

// Cek apakah agenda ada
$cek = $koneksi->prepare("SELECT id, nama_kegiatan FROM agenda WHERE id = ?");
$cek->bind_param('i', $id);
$cek->execute();
$result = $cek->get_result();
$agenda = $result->fetch_assoc();
$cek->close();

if (!$agenda) {
    header("Location: index.php?pesan=Agenda+tidak+ditemukan.&status=error");
    exit;
}

// Lakukan penghapusan
$stmt = $koneksi->prepare("DELETE FROM agenda WHERE id = ?");
$stmt->bind_param('i', $id);

if ($stmt->execute()) {
    $stmt->close();
    $koneksi->close();
    $pesan = urlencode('Agenda "' . $agenda['nama_kegiatan'] . '" berhasil dihapus.');
    header("Location: index.php?pesan={$pesan}&status=sukses");
} else {
    $err = $stmt->error;
    $stmt->close();
    $koneksi->close();
    header("Location: index.php?pesan=Gagal+menghapus+agenda:+{$err}&status=error");
}
exit;
