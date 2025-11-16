<?php
include 'session-start.php';

$id = $_GET['id'];

unset($_SESSION['contacts'][$id]);
$_SESSION['contacts'] = array_values($_SESSION['contacts']); // rapikan index

header("Location: contact-list.php");
exit;
