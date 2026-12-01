
<?php

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Nama wajib diisi dan email harus valid.";
    } else {
        try {
            $db = new Database();

            $pesan = $db->insertUser($nama, $email)
                ? "Data berhasil disimpan."
                : "Data gagal disimpan.";

            $db->close();

        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan saat menyimpan data.";
        }
    }
}

$form = new Form("", "Simpan Pengguna");

$form->addField("nama", "Nama Lengkap");
$form->addField("email", "Email");

?>

<h2>Form Input User (OOP)</h2>

<p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>

<?php $form->displayForm(); ?>

<br>

<a href="/Lab10Web/user/index">Kembali ke Daftar Pengguna</a>
