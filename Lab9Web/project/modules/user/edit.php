<?php
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$user = false;
if ($id) {
    $stmt = $pdo->prepare('SELECT id, nama, email FROM users WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $user = $stmt->fetch();
}

if (!$user) {
    http_response_code(404);
    echo '<section><h2>Data tidak ditemukan</h2><a href="' . e(url('user/list')) . '">Kembali</a></section>';
    return;
}

$errors = [];
$nama  = $user['nama'];
$email = $user['email'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = trim((string) ($_POST['nama'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));

    if (!csrfValid()) {
        $errors[] = 'Token keamanan tidak valid. Muat ulang halaman.';
    }
    if ($nama === '' || mb_strlen($nama) > 100) {
        $errors[] = 'Nama wajib diisi (maksimal 100 karakter).';
    }
    if (!validasiEmail($email)) {
        $errors[] = 'Format email tidak valid.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('UPDATE users SET nama = :nama, email = :email WHERE id = :id');
        $stmt->execute([':nama' => $nama, ':email' => $email, ':id' => $id]);
        setFlash('sukses', 'Data pengguna berhasil diubah.');
        redirect(url('user/list'));
    }
}
?>
<section>
    <h2>Edit Pengguna</h2>
    <?php foreach ($errors as $err): ?>
        <div class="alert alert-gagal"><?= e($err) ?></div>
    <?php endforeach; ?>
    <form method="post" action="<?= e(url('user/edit', ['id' => $id])) ?>">
        <?= csrfField() ?>
        <label>Nama</label>
        <input type="text" name="nama" value="<?= e($nama) ?>" required>
        <label>Email</label>
        <input type="email" name="email" value="<?= e($email) ?>" required>
        <button type="submit">Perbarui</button>
        <a href="<?= e(url('user/list')) ?>">Batal</a>
    </form>
</section>
