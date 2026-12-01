<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Koneksi ke database MySQL (phpMyAdmin / XAMPP / Laragon).
 * Default host: localhost, user: root, password: "" (kosong), database: buku_resep
 */
$host     = "localhost";
$database = "buku_resep";
$user     = "root";
$password = "";

try {
    $db = new PDO(
        "mysql:host=$host;dbname=$database;charset=utf8mb4",
        $user,
        $password,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    // Coba fallback dengan socket Unix lokal bila di Linux / sandboxed environment
    try {
        $db = new PDO(
            "mysql:unix_socket=/var/run/mysqld/mysqld.sock;dbname=$database;charset=utf8mb4",
            $user,
            $password,
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]
        );
    } catch (PDOException $e2) {
        http_response_code(500);
        exit("Koneksi database gagal: " . $e->getMessage() . ". Pastikan MySQL aktif dan database 'buku_resep' sudah diimpor.");
    }
}

// Generate CSRF token bila belum ada
if (empty($_SESSION["csrf"])) {
    $_SESSION["csrf"] = bin2hex(random_bytes(32));
}

/** Escape output HTML untuk keamanan XSS */
function e($v) {
    return htmlspecialchars((string) $v, ENT_QUOTES, "UTF-8");
}

/** Input hidden untuk token CSRF form */
function csrf() {
    return '<input type="hidden" name="csrf" value="' . e($_SESSION["csrf"] ?? '') . '">';
}

/** Simpan flash message */
function flash($message, $type = "success") {
    $_SESSION["flash"] = ["msg" => $message, "type" => $type];
}

/** Ambil flash message sekali tampil */
function get_flash() {
    if (!empty($_SESSION["flash"])) {
        $f = $_SESSION["flash"];
        unset($_SESSION["flash"]);
        return $f;
    }
    return null;
}

/** Redirect helper */
function go($url) {
    header("Location: " . $url);
    exit();
}

/** Ambil daftar kategori beserta jumlah resep */
function categories($db) {
    $stmt = $db->query(
        "SELECT k.id, k.nama, COUNT(r.id) AS jumlah 
         FROM kategori k 
         LEFT JOIN resep r ON r.kategori_id = k.id 
         GROUP BY k.id, k.nama 
         ORDER BY k.id ASC"
    );
    return $stmt->fetchAll();
}
