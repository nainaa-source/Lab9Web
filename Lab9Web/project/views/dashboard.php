<?php $total = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn(); ?>
<section>
    <h2>Dashboard</h2>
    <p>Selamat datang! Total pengguna terdaftar: <strong><?= $total ?></strong></p>
    <a class="btn" href="<?= e(url('user/list')) ?>">Lihat Data Pengguna</a>
</section>
