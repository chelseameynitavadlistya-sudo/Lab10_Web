
<?php
$db = new Database();

$id = (int) ($_GET["id"] ?? 0);
$pesan = "";

if ($id <= 0) {
    echo "ID pengguna tidak valid.";
    $db->close();
    return;
}

// Ambil data pengguna berdasarkan ID
$user = $db->getUserById($id);

if (!$user) {
    echo "Pengguna tidak ditemukan.";
    $db->close();
    return;
}

// Proses ketika tombol Update ditekan
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Nama dan email harus diisi dengan benar.";
    } else {
        if ($db->updateUser($id, $nama, $email)) {
            $pesan = "Data pengguna berhasil diperbarui.";

            // Ambil kembali data terbaru
            $user = $db->getUserById($id);
        } else {
            $pesan = "Data pengguna gagal diperbarui.";
        }
    }
}
?>

<h2>Ubah Pengguna</h2>

<?php if ($pesan !== ""): ?>
    <p><?= htmlspecialchars($pesan) ?></p>
<?php endif; ?>

<form method="POST">
    <label>Nama Lengkap</label><br>
    <input
        type="text"
        name="nama"
        value="<?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?>"
        required
    >
    <br><br>

    <label>Email</label><br>
    <input
        type="email"
        name="email"
        value="<?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?>"
        required
    >
    <br><br>

    <button type="submit">Update</button>
</form>

<br>
<a href="/Lab10Web/user/index">Kembali</a>

<?php $db->close(); ?>
