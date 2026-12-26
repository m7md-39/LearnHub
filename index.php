<?php // Home page: published lessons only
include(__DIR__ . "/config/database.php");
$base = '';
$q = $pdo->prepare("SELECT p.id, p.title, p.content, p.created_at, c.name AS cat
    FROM posts p JOIN categories c ON c.id = p.category_id
    WHERE p.status = 'published' ORDER BY p.created_at DESC, p.id DESC");
$q->execute();
$posts = $q->fetchAll();
$q = $pdo->prepare("SELECT c.id, c.name, COUNT(p.id) AS n FROM categories c
    LEFT JOIN posts p ON p.category_id = c.id AND p.status = 'published'
    GROUP BY c.id, c.name ORDER BY c.name");
$q->execute();
$cats = $q->fetchAll();
include(__DIR__ . "/includes/header.php");
?>
<div class="py-4 mb-3">
  <h1 class="display-4 fw-bold"><span class="underline">Learn something new today</span></h1>
  <p class="lead mt-3 col-lg-7 px-0">Short and simple lessons in Math, Science and Programming, written for students like you.</p>
</div>

<div class="row g-4">
  <div class="col-lg-8">
    <?php if (!$posts) { ?>
      <div class="alert alert-warning"><i class="bi bi-journal-bookmark me-1" aria-hidden="true"></i>No lessons yet. Please come back soon!</div>
    <?php } ?>
    <?php $i = 1; foreach ($posts as $p) { ?>
      <div class="lesson d-flex gap-3 py-3">
        <div class="num"><?= $i++ ?></div>
        <div>
          <h2 class="h4 mb-1"><?= htmlspecialchars($p['title']) ?></h2>
          <span class="pill mb-2"><?= htmlspecialchars($p['cat']) ?></span>
          <p class="excerpt mb-1"><?= htmlspecialchars($p['content']) ?></p>
          <small class="text-muted"><i class="bi bi-calendar3 me-1" aria-hidden="true"></i><?= htmlspecialchars(date('M j, Y', strtotime($p['created_at']))) ?></small>
          &nbsp;<a class="fw-semibold text-decoration-none" href="post.php?id=<?= (int)$p['id'] ?>">Start lesson <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
        </div>
      </div>
    <?php } ?>
  </div>

  <div class="col-lg-4">
    <div class="box rounded-3 overflow-hidden mb-4">
      <h2 class="h5 p-3 mb-0 border-bottom"><i class="bi bi-book me-2" aria-hidden="true"></i>Subjects</h2>
      <ul class="list-group list-group-flush">
        <?php foreach ($cats as $c) { ?>
          <li class="list-group-item d-flex justify-content-between align-items-center">
            <?= htmlspecialchars($c['name']) ?>
            <span class="badge bg-teal rounded-pill"><?= (int)$c['n'] ?></span>
          </li>
        <?php } ?>
      </ul>
    </div>
    <div class="about rounded-3 p-3">
      <h2 class="h5">About LearnHub</h2>
      <p class="small mb-0">LearnHub is a small student learning hub. Teachers publish short lessons, and students read them anytime.</p>
    </div>
  </div>
</div>
<?php include(__DIR__ . "/includes/footer.php"); ?>
