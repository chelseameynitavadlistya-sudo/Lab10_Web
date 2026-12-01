
<?php
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Nama dan email harus diisi dengan benar.";
    } else {
        $db = new Database();
        $pesan = $db->insertUser($nama, $email)
            ? "Data berhasil disimpan."
            : "Data gagal disimpan.";
        $db->close();
    }
}

$form = new Form("", "Simpan Pengguna");
$form->addField("nama", "Nama Lengkap");
$form->addField("email", "Email");
?>

<h2>Tambah Pengguna</h2>

<p><?= htmlspecialchars($pesan) ?></p>

<?php $form->displayForm(); ?>

<a href="/Lab10Web/user/index">Kembali</a>
