<?php include 'session-start.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Kontak</title>
</head>
<body>

<h2>Daftar Kontak</h2>

<a href="contact-form.php">Tambah Kontak</a>
<br><br>

<table border="1" cellpadding="8">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>No HP</th>
        <th>Aksi</th>
    </tr>

    <?php foreach ($_SESSION['contacts'] as $i => $c): ?>
        <tr>
            <td><?= $i+1 ?></td>
            <td><?= $c['nama'] ?></td>
            <td><?= $c['hp'] ?></td>
            <td>
                <a href="contact-edit.php?id=<?= $i ?>">Edit</a> |
                <a href="contact-delete.php?id=<?= $i ?>">Hapus</a>
            </td>
        </tr>
    <?php endforeach; ?>

</table>

</body>
</html>
