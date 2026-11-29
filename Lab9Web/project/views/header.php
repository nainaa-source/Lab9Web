<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
<body>
<div class="container">
    <header>
        <h1><?= e(APP_NAME) ?></h1>
        <p>Praktikum 9 - PHP Modular, Template, dan Routing</p>
    </header>
    <nav>
        <a class="<?= isActive('dashboard') ?>" href="<?= e(url('dashboard')) ?>">Dashboard</a>
        <a class="<?= isActive('user/') ?>" href="<?= e(url('user/list')) ?>">Data Pengguna</a>
    </nav>
    <main>
        <?= renderFlash() ?>
