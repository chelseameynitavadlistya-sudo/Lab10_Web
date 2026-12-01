
<?php
$db = new Database();
$data = $db->getAllUsers();
?>

<h2>Daftar Pengguna</h2>

<a href="/Lab10Web/user/tambah">Tambah Pengguna</a>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Aksi</th>
    </tr>

    <?php foreach ($data as $user): ?>
    <tr>
        <td><?= $user["id"] ?></td>
        <td><?= htmlspecialchars($user["nama"]) ?></td>
        <td><?= htmlspecialchars($user["email"]) ?></td>
        <td>
            <a href="/Lab10Web/user/ubah?id=<?= $user["id"] ?>">Edit</a>
            |
            <a href="/Lab10Web/user/hapus?id=<?= $user["id"] ?>">Hapus</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<?php $db->close(); ?>
