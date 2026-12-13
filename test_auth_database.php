
<?php

require_once __DIR__ . "/class/Database.php";

try {
    $db = new Database();

    // 1. Menguji pencarian email
    echo "<h3>Pengujian findUserByEmail()</h3>";

    $user = $db->findUserByEmail("anggun@gmail.com");

    if ($user) {
        echo "Berhasil menemukan pengguna!<br>";
        echo "Nama: " . htmlspecialchars($user["nama"]) . "<br>";
        echo "Email: " . htmlspecialchars($user["email"]) . "<br>";
        echo "Role: " . htmlspecialchars($user["role"]) . "<br>";
    } else {
        echo "Pengguna tidak ditemukan.<br>";
    }

    // 2. Menguji registrasi pengguna
    echo "<h3>Pengujian registerUser()</h3>";

    $emailTes = "tespraktikum11@example.com";
    $passwordTes = "password123";

    if ($db->findUserByEmail($emailTes)) {
        echo "Email pengujian sudah ada. Gunakan email tes lain.";
    } else {
        $hash = password_hash($passwordTes, PASSWORD_DEFAULT);

        if ($db->registerUser("Pengguna Tes", $emailTes, $hash)) {
            echo "Registrasi berhasil!<br>";

            $hasil = $db->findUserByEmail($emailTes);

            if ($hasil && password_verify($passwordTes, $hasil["password_hash"])) {
                echo "Password hash berhasil diverifikasi.<br>";
            }

            // Menghapus akun tes agar database tetap bersih
            $db->deleteUser($hasil["id"]);
            echo "Data pengujian berhasil dibersihkan.";
        } else {
            echo "Registrasi gagal.";
        }
    }

    $db->close();

} catch (Throwable $e) {
    echo "Terjadi kesalahan: " . htmlspecialchars($e->getMessage());
}

?>
