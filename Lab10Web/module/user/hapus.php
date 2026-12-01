
<?php
$id = (int) ($_GET["id"] ?? 0);

if ($id > 0) {
    $db = new Database();

    $berhasil = $db->deleteUser($id);

    $db->close();

    if (!$berhasil) {
        echo "Gagal menghapus pengguna.";
        return;
    }
} else {
    echo "ID pengguna tidak valid.";
    return;
}

header("Location: /Lab10Web/user/index");
exit;
