
<?php
require_once __DIR__ . '/class/Database.php';

try {
    $db = new Database();

    echo "<h2>Koneksi Database Berhasil!</h2>";

    // Menambahkan data
    $nama = "Chelsea";
    $email = "chelsea447@example.com";

    if ($db->insertUser($nama, $email)) {
        echo "Data berhasil ditambahkan.<br>";
    } else {
        echo "Data gagal ditambahkan.<br>";
    }

    // Menampilkan seluruh data
    echo "<h3>Daftar Pengguna</h3>";

    $users = $db->getAllUsers();

    foreach ($users as $user) {
        echo "ID: " . htmlspecialchars((string)$user["id"]) . "<br>";
        echo "Nama: " . htmlspecialchars($user["nama"]) . "<br>";
        echo "Email: " . htmlspecialchars($user["email"]) . "<br><br>";
    }

    $db->close();

} catch (Throwable $e) {
    echo "Terjadi kesalahan: " . htmlspecialchars($e->getMessage());
}
?>
