<?php
/**
 * helpers/functions.php - function umum yang dipakai banyak modul.
 */

/** Escape output ke HTML (cegah XSS). */
function e($nilai): string {
    return htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
}

function formatRupiah(float $angka): string {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function hitungDiskon(float $harga, float $persen = 10): float {
    return $harga * ($persen / 100);
}

function validasiEmail(string $email): bool {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function ringkasTeks(string $teks, int $maks = 50): string {
    if (mb_strlen($teks) <= $maks) {
        return $teks;
    }
    return rtrim(mb_substr($teks, 0, $maks)) . '...';
}

/** Membuat URL ke sebuah rute, contoh: url('user/edit', ['id' => 3]) */
function url(string $page = '', array $params = []): string {
    $query = $page === '' ? [] : ['page' => $page];
    $query = array_merge($query, $params);
    return BASE_PATH . '/index.php' . ($query ? '?' . http_build_query($query) : '');
}

/** URL untuk file statis di folder assets. */
function asset(string $path): string {
    return BASE_PATH . '/assets/' . ltrim($path, '/');
}

function redirect(string $url): void {
    header('Location: ' . $url);
    exit;
}

/** Menu aktif (tantangan mandiri). */
function isActive(string $prefix): string {
    global $page;
    return (isset($page) && strpos($page, $prefix) === 0) ? 'active' : '';
}

/* ---------- Flash message (tantangan mandiri) ---------- */
function setFlash(string $tipe, string $pesan): void {
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
}

function renderFlash(): string {
    if (empty($_SESSION['flash'])) {
        return '';
    }
    $f = $_SESSION['flash'];
    unset($_SESSION['flash']);
    $kelas = $f['tipe'] === 'sukses' ? 'alert-sukses' : 'alert-gagal';
    return '<div class="alert ' . $kelas . '">' . e($f['pesan']) . '</div>';
}

/* ---------- CSRF ---------- */
function csrfToken(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrfField(): string {
    return '<input type="hidden" name="csrf" value="' . e(csrfToken()) . '">';
}

function csrfValid(): bool {
    return isset($_POST['csrf'], $_SESSION['csrf'])
        && is_string($_POST['csrf'])
        && hash_equals($_SESSION['csrf'], $_POST['csrf']);
}
