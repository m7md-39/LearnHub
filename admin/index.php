<?php // Admin dashboard: stat tiles and shortcuts
include(__DIR__ . "/../config/database.php");
$base = '../';
$q = $pdo->prepare("SELECT (SELECT COUNT(*) FROM categories) AS cats,
    COUNT(*) AS total,
    COALESCE(SUM(status = 'published'), 0) AS pub,
    COALESCE(SUM(status = 'draft'), 0) AS dra
    FROM posts");
$q->execute();
$s = $q->fetch();
$title = "Dashboard - Teacher's Desk";
include(__DIR__ . "/../includes/header.php");
?>
<h1 class="h2 mb-3">Teacher's Desk</h1>
<ul class="nav nav-pills mb-4">
  <li class="nav-item"><a class="nav-link active" href="index.php">Dashboard</a></li>
  <li class="nav-item"><a class="nav-link" href="categories.php">Categories</a></li>
  <li class="nav-item"><a class="nav-link" href="add_post.php">Add Post</a></li>
  <li class="nav-item"><a class="nav-link" href="posts.php">All Posts</a></li>
</ul>

<div class="row g-3 mb-4">
  <div class="col-6 col-md-3"><div class="box rounded-3 p-3 text-center"><div class="stat"><?= (int)$s['cats'] ?></div><i class="bi bi-folder2-open me-1" aria-hidden="true"></i>Categories</div></div>
  <div class="col-6 col-md-3"><div class="box rounded-3 p-3 text-center"><div class="stat"><?= (int)$s['total'] ?></div><i class="bi bi-file-earmark-text me-1" aria-hidden="true"></i>Total posts</div></div>
  <div class="col-6 col-md-3"><div class="box rounded-3 p-3 text-center"><div class="stat"><?= (int)$s['pub'] ?></div><i class="bi bi-check-circle me-1" aria-hidden="true"></i>Published</div></div>
  <div class="col-6 col-md-3"><div class="box rounded-3 p-3 text-center"><div class="stat"><?= (int)$s['dra'] ?></div><i class="bi bi-clock me-1" aria-hidden="true"></i>Drafts</div></div>
</div>

<a class="btn btn-teal" href="add_post.php"><i class="bi bi-pencil-square me-1" aria-hidden="true"></i>Add Post</a>
<a class="btn btn-outline-teal" href="categories.php"><i class="bi bi-folder2-open me-1" aria-hidden="true"></i>Categories</a>
<a class="btn btn-outline-teal" href="posts.php"><i class="bi bi-list-ul me-1" aria-hidden="true"></i>All Posts</a>
<?php include(__DIR__ . "/../includes/footer.php"); ?>
