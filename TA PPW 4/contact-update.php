<?php
include 'session-start.php';

$id = $_POST['id'];

$_SESSION['contacts'][$id] = [
    'nama' => $_POST['nama'],
    'hp'   => $_POST['hp']
];

header("Location: contact-list.php");
exit;
