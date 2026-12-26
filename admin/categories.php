<?php // Admin: add a category and list all categories
include(__DIR__ . "/../config/database.php");
$base = '../';
$err = ''; $n = ''; $d = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $n = trim($_POST['name'] ?? '');
    $d = trim($_POST['description'] ?? '');
    if ($n == '' || $d == '') {
        $err = 'Please fill in all fields.';
    } else {
        $q = $pdo->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
        $q->execute([$n, $d]);
        header("Location: categories.php");
        exit;
    }
}
$q = $pdo->prepare("SELECT * FROM categories ORDER BY id");
$q->execute();
$cats = $q->fetchAll();
$title = "Categories - Teacher's Desk";
include(__DIR__ . "/../includes/header.php");
?>
<h1 class="h2 mb-3">Teacher's Desk</h1>
<ul class="nav nav-pills mb-4">
  <li class="nav-item"><a class="nav-link" href="index.php">Dashboard</a></li>
  <li class="nav-item"><a class="nav-link active" href="categories.php">Categories</a></li>
  <li class="nav-item"><a class="nav-link" href="add_post.php">Add Post</a></li>
  <li class="nav-item"><a class="nav-link" href="posts.php">All Posts</a></li>
</ul>

<?php if ($err) { ?><div class="alert alert-danger"><?= htmlspecialchars($err) ?></div><?php } ?>

<div class="row g-4">
  <div class="col-md-4">
    <form method="post" class="box rounded-3 p-3">
      <h2 class="h5 mb-3"><i class="bi bi-folder-plus me-2" aria-hidden="true"></i>New category</h2>
      <label class="form-label" for="name">Name</label>
      <input type="text" id="name" name="name" class="form-control mb-3" maxlength="100" value="<?= htmlspecialchars($n) ?>">
      <label class="form-label" for="description">Description</label>
      <textarea id="description" name="description" rows="3" class="form-control mb-3" maxlength="255"><?= htmlspecialchars($d) ?></textarea>
      <button type="submit" class="btn btn-teal">Add category</button>
    </form>
  </div>
  <div class="col-md-8">
    <div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead><tr><th>ID</th><th>Name</th><th>Description</th></tr></thead>
        <tbody>
          <?php foreach ($cats as $c) { ?>
            <tr>
              <td><?= (int)$c['id'] ?></td>
              <td><?= htmlspecialchars($c['name']) ?></td>
              <td><?= htmlspecialchars($c['description']) ?></td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php include(__DIR__ . "/../includes/footer.php"); ?>
