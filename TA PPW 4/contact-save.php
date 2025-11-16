<?php
include 'session-start.php';

if (empty($_POST['nama']) || empty($_POST['hp'])) {
    echo "Semua field wajib diisi!";
    exit;
}

$_SESSION['contacts'][] = [
    'nama' => $_POST['nama'],
    'hp'   => $_POST['hp']
];

header("Location: contact-list.php");
exit;
