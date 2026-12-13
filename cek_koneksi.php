
<?php

require_once __DIR__ . "/class/Database.php";

try {
    $db = new Database();

    echo "<h3>Koneksi Database Berhasil</h3>";

    $result = $db->findUserByEmail("anggun@gmail.com");

    echo "<h3>Pemeriksaan Kolom Users</h3>";

    if ($result) {
        echo "Kolom password_hash berhasil diakses.<br>";
        echo "Nama: " . htmlspecialchars($result["nama"]) . "<br>";
        echo "Email: " . htmlspecialchars($result["email"]) . "<br>";
        echo "Role: " . htmlspecialchars($result["role"]);
    } else {
        echo "Email tidak ditemukan, tetapi query berhasil dijalankan.";
    }

    $db->close();

} catch (Throwable $e) {
    echo "Terjadi kesalahan: " .
        htmlspecialchars($e->getMessage());
}

?>
