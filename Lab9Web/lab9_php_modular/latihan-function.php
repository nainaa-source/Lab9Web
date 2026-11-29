<?php
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/header.php';
?>
<section class="content">
    <h2>Latihan Function (helpers.php)</h2>
    <table>
        <tr><th>Function</th><th>Hasil</th></tr>
        <tr><td>konversiCelciusKeFahrenheit(37)</td><td><?= konversiCelciusKeFahrenheit(37) ?> &deg;F</td></tr>
        <tr><td>tentukanStatusNilai(78)</td><td><?= e(tentukanStatusNilai(78)) ?></td></tr>
        <tr><td>hitungTotal(15000, 3)</td><td><?= formatRupiah(hitungTotal(15000, 3)) ?></td></tr>
        <tr><td>hitungDiskon(200000) / (200000, 15)</td><td><?= formatRupiah(hitungDiskon(200000)) ?> / <?= formatRupiah(hitungDiskon(200000, 15)) ?></td></tr>
        <tr><td>hitungLuasPersegiPanjang(8, 5)</td><td><?= hitungLuasPersegiPanjang(8, 5) ?></td></tr>
        <tr><td>sapaPengguna("Rina")</td><td><?php sapaPengguna("Rina"); ?></td></tr>
    </table>
</section>
<?php require_once __DIR__ . '/footer.php'; ?>
