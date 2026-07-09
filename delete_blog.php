<?php

declare(strict_types=1);

require_once __DIR__ . "/includes/db.php";

/*
|--------------------------------------------------------------------------
| Auth Check
|--------------------------------------------------------------------------
| Only a logged-in user may delete a blog, and only their own blog.
*/

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];

/*
|--------------------------------------------------------------------------
| Input Validation
|--------------------------------------------------------------------------
*/

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    die("Invalid blog ID");
}

/*
|--------------------------------------------------------------------------
| Delete (scoped to the owning user)
|--------------------------------------------------------------------------
*/

$sql = "DELETE FROM blogs WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Database error: " . $conn->error);
}

$stmt->bind_param("ii", $id, $user_id);

if (!$stmt->execute()) {
    die("Database error: " . $stmt->error);
}

$stmt->close();

header("Location: history.php");
exit;
