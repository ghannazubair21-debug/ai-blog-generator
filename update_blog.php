<?php

declare(strict_types=1);

require_once __DIR__ . "/includes/db.php";

/*
|--------------------------------------------------------------------------
| Auth Check
|--------------------------------------------------------------------------
| Only a logged-in user may update a blog, and only their own blog.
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

if (!isset($_POST['content'], $_POST['id'])) {
    die("Invalid request");
}

$id = (int) $_POST['id'];
$content = trim($_POST['content']);

if ($id <= 0) {
    die("Invalid blog ID");
}

if ($content === '') {
    die("Content cannot be empty");
}

/*
|--------------------------------------------------------------------------
| Update (scoped to the owning user)
|--------------------------------------------------------------------------
*/

$sql = "UPDATE blogs SET content = ? WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Database error: " . $conn->error);
}

$stmt->bind_param("sii", $content, $id, $user_id);

if (!$stmt->execute()) {
    die("Database error: " . $stmt->error);
}

$stmt->close();

header("Location: history.php");
exit;
