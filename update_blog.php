<?php
include "includes/db.php";

if (!isset($_POST['content'], $_POST['id'])) {
    die("Invalid request");
}

$content = $_POST['content'];
$id = (int) $_POST['id'];

$sql = "UPDATE blogs SET content=? WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $content, $id);
$stmt->execute();

header("Location: history.php");
exit();
?>
