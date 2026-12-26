<?php // Lesson page: shows one published lesson
include(__DIR__ . "/config/database.php");
$base = '';
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
$p = false;
if ($id) {
    $q = $pdo->prepare("SELECT p.*, c.name AS cat FROM posts p
        JOIN categories c ON c.id = p.category_id
        WHERE p.id = ? AND p.status = 'published'");
    $q->execute([$id]);
    $p = $q->fetch();
}
$title = $p ? $p['title'] : 'Lesson not found';
include(__DIR__ . "/includes/header.php");
?>
<div class="row">
  <div class="col-lg-7 mx-auto">
    <?php if (!$p) { ?>
      <div class="alert alert-danger">Lesson not found.</div>
      <a href="index.php" class="btn btn-outline-teal"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Back to all lessons</a>
    <?php } else { ?>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item"><?= htmlspecialchars($p['cat']) ?></li>
          <li class="breadcrumb-item active"><?= htmlspecialchars($p['title']) ?></li>
        </ol>
      </nav>
      <h1 class="display-5 fw-bold mb-3"><?= htmlspecialchars($p['title']) ?></h1>
      <p class="mb-4">
        <span class="pill"><?= htmlspecialchars($p['cat']) ?></span>
        <small class="text-muted ms-2"><i class="bi bi-calendar3 me-1" aria-hidden="true"></i><?= htmlspecialchars(date('M j, Y', strtotime($p['created_at']))) ?></small>
      </p>
      <div class="read mb-5"><?= nl2br(htmlspecialchars($p['content'])) ?></div>
    <?php } ?>
  </div>
</div>
<?php include(__DIR__ . "/includes/footer.php"); ?>
