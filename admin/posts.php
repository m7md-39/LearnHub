<?php // Admin: list all posts with Edit and Delete
include(__DIR__ . "/../config/database.php");
$base = '../';
$q = $pdo->prepare("SELECT p.id, p.title, p.status, p.created_at, c.name AS cat
    FROM posts p JOIN categories c ON c.id = p.category_id ORDER BY p.id DESC");
$q->execute();
$posts = $q->fetchAll();
$title = "All Posts - Teacher's Desk";
include(__DIR__ . "/../includes/header.php");
?>
<h1 class="h2 mb-3">Teacher's Desk</h1>
<ul class="nav nav-pills mb-4">
  <li class="nav-item"><a class="nav-link" href="index.php">Dashboard</a></li>
  <li class="nav-item"><a class="nav-link" href="categories.php">Categories</a></li>
  <li class="nav-item"><a class="nav-link" href="add_post.php">Add Post</a></li>
  <li class="nav-item"><a class="nav-link active" href="posts.php">All Posts</a></li>
</ul>

<div class="table-responsive">
  <table class="table table-hover align-middle">
    <thead><tr><th>ID</th><th>Title</th><th>Category</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
    <tbody>
      <?php if (!$posts) { ?>
        <tr><td colspan="6" class="text-center text-muted">No lessons yet.</td></tr>
      <?php } ?>
      <?php foreach ($posts as $p) { ?>
        <tr>
          <td><?= (int)$p['id'] ?></td>
          <td><?= htmlspecialchars($p['title']) ?></td>
          <td><?= htmlspecialchars($p['cat']) ?></td>
          <td>
            <?php if ($p['status'] == 'published') { ?>
              <span class="badge bg-teal">Published</span>
            <?php } else { ?>
              <span class="badge bg-amber">Draft</span>
            <?php } ?>
          </td>
          <td class="text-nowrap"><?= htmlspecialchars(date('M j, Y', strtotime($p['created_at']))) ?></td>
          <td class="text-nowrap">
            <a href="edit_post.php?id=<?= (int)$p['id'] ?>" class="btn btn-sm btn-outline-teal">Edit</a>
            <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#del<?= (int)$p['id'] ?>">Delete</button>

            <div class="modal fade" id="del<?= (int)$p['id'] ?>" tabindex="-1" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                  <div class="modal-body text-center p-4">
                    <h5 class="mb-2">Delete this lesson?</h5>
                    <p class="small text-muted"><?= htmlspecialchars($p['title']) ?></p>
                    <form method="post" action="delete_post.php">
                      <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                      <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                      <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
</div>
<?php include(__DIR__ . "/../includes/footer.php"); ?>
