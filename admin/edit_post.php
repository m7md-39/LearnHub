<?php // Admin: edit an existing lesson
include(__DIR__ . "/../config/database.php");
$base = '../';
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
$post = false;
if ($id) {
    $q = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
    $q->execute([$id]);
    $post = $q->fetch();
}
$q = $pdo->prepare("SELECT id, name FROM categories ORDER BY name");
$q->execute();
$cats = $q->fetchAll();
$err = '';
if ($post) {
    $t = $post['title']; $b = $post['content']; $cid = $post['category_id']; $st = $post['status'];
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $t = trim($_POST['title'] ?? '');
        $b = trim($_POST['content'] ?? '');
        $cid = (int)($_POST['category_id'] ?? 0);
        $st = $_POST['status'] ?? '';
        if ($t == '' || $b == '' || !in_array($cid, array_column($cats, 'id')) || !in_array($st, ['published', 'draft'])) {
            $err = 'Please fill in all fields.';
        } else {
            $q = $pdo->prepare("UPDATE posts SET title = ?, content = ?, category_id = ?, status = ? WHERE id = ?");
            $q->execute([$t, $b, $cid, $st, $id]);
            header("Location: posts.php");
            exit;
        }
    }
}
$title = "Edit Post - Teacher's Desk";
include(__DIR__ . "/../includes/header.php");
?>
<h1 class="h2 mb-3">Teacher's Desk</h1>
<ul class="nav nav-pills mb-4">
  <li class="nav-item"><a class="nav-link" href="index.php">Dashboard</a></li>
  <li class="nav-item"><a class="nav-link" href="categories.php">Categories</a></li>
  <li class="nav-item"><a class="nav-link" href="add_post.php">Add Post</a></li>
  <li class="nav-item"><a class="nav-link active" href="posts.php">All Posts</a></li>
</ul>

<?php if (!$post) { ?>
  <div class="alert alert-danger">Lesson not found.</div>
  <a href="posts.php" class="btn btn-outline-teal"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Back to all posts</a>
<?php } else { ?>
  <?php if ($err) { ?><div class="alert alert-danger"><?= htmlspecialchars($err) ?></div><?php } ?>
  <form method="post" action="edit_post.php?id=<?= (int)$id ?>">
    <div class="row g-4">
      <div class="col-md-8">
        <label class="form-label" for="title">Title</label>
        <input type="text" id="title" name="title" class="form-control mb-3" maxlength="150" value="<?= htmlspecialchars($t) ?>">
        <label class="form-label" for="content">Content</label>
        <textarea id="content" name="content" rows="10" class="form-control"><?= htmlspecialchars($b) ?></textarea>
      </div>
      <div class="col-md-4">
        <div class="box rounded-3 p-3">
          <label class="form-label" for="category_id">Category</label>
          <select id="category_id" name="category_id" class="form-select mb-3">
            <?php foreach ($cats as $k) { ?>
              <option value="<?= (int)$k['id'] ?>" <?= $k['id'] == $cid ? 'selected' : '' ?>><?= htmlspecialchars($k['name']) ?></option>
            <?php } ?>
          </select>
          <label class="form-label" for="status">Status</label>
          <select id="status" name="status" class="form-select mb-3">
            <option value="published" <?= $st == 'published' ? 'selected' : '' ?>>Published</option>
            <option value="draft" <?= $st == 'draft' ? 'selected' : '' ?>>Draft</option>
          </select>
          <button type="submit" class="btn btn-teal w-100"><i class="bi bi-floppy me-1" aria-hidden="true"></i>Save</button>
        </div>
      </div>
    </div>
  </form>
<?php } ?>
<?php include(__DIR__ . "/../includes/footer.php"); ?>
