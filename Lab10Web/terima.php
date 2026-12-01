
<?php
function aman($data) {
    return htmlspecialchars((string)$data, ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = $_POST["nama"] ?? "";
    $email = $_POST["email"] ?? "";
    $tanggal = $_POST["tanggal_lahir"] ?? "";
    $jenis = $_POST["jenis_kelamin"] ?? "";
    $agama = $_POST["agama"] ?? "";
    $hobi = $_POST["hobi"] ?? [];
    $alamat = $_POST["alamat"] ?? "";

    if (!is_array($hobi)) {
        $hobi = [];
    }
} else {
    exit("Tidak ada data yang dikirim.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa</title>
</head>
<body>

<h2>Data Mahasiswa Berhasil Diterima</h2>

<p>Nama: <?= aman($nama) ?></p>
<p>Email: <?= aman($email) ?></p>
<p>Tanggal Lahir: <?= aman($tanggal) ?></p>
<p>Jenis Kelamin: <?= aman($jenis) ?></p>
<p>Agama: <?= aman($agama) ?></p>
<p>Hobi: <?= aman(implode(", ", $hobi)) ?></p>
<p>Alamat: <?= nl2br(aman($alamat)) ?></p>

<a href="form_input.php">Kembali ke Form</a>

</body>
</html>
