<?php
include "includes/db.php";

$content = $_POST['content'];
$user = $_SESSION['user'];

$conn->query("INSERT INTO history (user, content) VALUES ('$user', '$content')");
