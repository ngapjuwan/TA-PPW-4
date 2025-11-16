<?php 
include 'session-start.php';

$id = $_GET['id'];
$data = $_SESSION['contacts'][$id];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Kontak</title>
</head>
<body>

<h2>Edit Kontak</h2>

<form action="contact-update.php" method="post">
    <input type="hidden" name="id" value="<?= $id ?>">

    Nama: <br>
    <input type="text" name="nama" value="<?= $data['nama'] ?>" required><br><br>

    No HP: <br>
    <input type="text" name="hp" value="<?= $data['hp'] ?>" required><br><br>

    <button type="submit">Update</button>
</form>

<br>
<a href="contact-list.php">Kembali</a>

</body>
</html>
