<?php
// Hapus data HANYA lewat POST + CSRF (bukan lewat URL GET)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    setFlash('gagal', 'Penghapusan harus melalui tombol Hapus.');
    redirect(url('user/list'));
}
if (!csrfValid()) {
    setFlash('gagal', 'Token keamanan tidak valid.');
    redirect(url('user/list'));
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($id) {
    $stmt = $pdo->prepare('DELETE FROM users WHERE id = :id');
    $stmt->execute([':id' => $id]);
    setFlash('sukses', 'Pengguna berhasil dihapus.');
} else {
    setFlash('gagal', 'ID tidak valid.');
}
redirect(url('user/list'));
