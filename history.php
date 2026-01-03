<?php 
include "includes/header.php";
include "includes/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch blogs
$sql = "SELECT id, topic, content, created_at FROM blogs WHERE user_id=? ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="container mt-4">
    <h3 class="mb-4">📚 Generation History</h3>
    
    <?php if ($result->num_rows > 0): ?>
        <div class="accordion" id="historyAccordion">
            <?php while($row = $result->fetch_assoc()): 
                $date = date("F j, Y", strtotime($row['created_at']));
                $time = date("h:i A", strtotime($row['created_at']));
            ?>
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $row['id']; ?>">
                            📝 <?php echo htmlspecialchars($row['topic']); ?>
                            <span class="ms-auto text-muted small"><?php echo $date . " at " . $time; ?></span>
                        </button>
                    </h2>
                    <div id="collapse<?php echo $row['id']; ?>" class="accordion-collapse collapse" data-bs-parent="#historyAccordion">
                        <div class="accordion-body">
                            <div class="d-flex gap-2 mb-3">
                                <a href="edit_blog.php?id=<?php echo $row['id']; ?>" 
                                  class="btn btn-sm btn-outline-primary">✏️ Edit</a>
                                <a href="delete_blog.php?id=<?php echo $row['id']; ?>" 
                                   class="btn btn-sm btn-outline-danger" 
                                   onclick="return confirm('Are you sure you want to delete this blog?')">🗑️ Delete</a>
                                <button onclick="copyBlogContent(<?php echo $row['id']; ?>)" class="btn btn-sm btn-outline-secondary">📋 Copy</button>
                                <button class="btn btn-sm btn-outline-success"
                                        onclick="downloadBlog(<?php echo $row['id']; ?>)">
                                📥 Download
                                </button>

                            </div>
                            <div class="blog-content"
                                id="content-<?php echo $row['id']; ?>"
                                style="white-space: pre-wrap;">
                                <?php echo htmlspecialchars($row['content']); ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

    <?php else: ?>
        <div class="alert alert-info">
            No blogs generated yet. <a href="dashboard.php">Generate your first blog!</a>
        </div>

    <?php endif; ?>
</div>

<script>
function copyBlogContent(blogId) {
    const content = document.getElementById('content-' + blogId).innerText;
    navigator.clipboard.writeText(content)
        .then(() => alert('Blog content copied to clipboard!'))
        .catch(err => alert('Failed to copy: ' + err));
}


function downloadBlog(id) {
    const text = document.getElementById('content-' + id).innerText;
    const blob = new Blob([text], { type: 'text/plain' });
    const a = document.createElement('a');
    a.href = URL.createObjectURL(blob);
    a.download = 'blog-' + id + '.txt';
    a.click();
    URL.revokeObjectURL(a.href);
}
</script>

<?php include "includes/footer.php"; ?>