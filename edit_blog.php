<?php
include "includes/header.php";
include "includes/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    die("Blog ID missing");
}

$id = (int) $_GET['id'];

$sql = "SELECT topic, content FROM blogs WHERE id=? AND user_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $id, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Blog not found");
}

$row = $result->fetch_assoc();
?>

    <div class="container mt-5 edit-wrapper">
    <h3 class="mb-4">✏️ Edit Blog</h3>

    <form action="update_blog.php" method="POST" class="ai-card">
        <input type="hidden" name="id" value="<?php echo $id; ?>">

        <div class="mb-3">
            <label class="form-label">Topic</label>
            <input type="text" class="form-control readonly-field" value="<?php echo htmlspecialchars($row['topic']); ?>" readonly>
        </div>

        <div class="mb-3">
            <label class="form-label">Content</label>
            <textarea name="content" rows="12" class="form-control" required><?php
                echo htmlspecialchars($row['content']);
            ?></textarea>
        </div>



        <button type="submit" class="btn btn-primary btn-update">
            💾 Update Blog
        </button>

        <button type="submit" class="btn btn-primary">
            💾 Save Changes
            </button>

            <button type="button"
                    class="btn btn-outline-secondary ms-2"
                    onclick="downloadEditedBlog()">
            📥 Download
            </button>

        <a href="history.php" class="btn btn-cancel ms-2">
            Cancel
        </a>

    </form>
</div>

<?php include "includes/footer.php"; ?>

<script>
function downloadEditedBlog() {
    const text = document.querySelector("textarea[name='content']").value;
    const blob = new Blob([text], { type: "text/plain" });
    const a = document.createElement("a");
    a.href = URL.createObjectURL(blob);
    a.download = "edited-blog.txt";
    a.click();
    URL.revokeObjectURL(a.href);
}
</script>

