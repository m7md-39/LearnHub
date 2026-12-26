<?php // Shared header: head, Bootstrap, CSS and navbar ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($title ?? 'LearnHub - Student Learning Hub') ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
:root{--bg:#fdf8f0;--tx:#1f2937;--teal:#0f766e;--soft:#ccfbf1;--amber:#f59e0b;--line:#e5dfd3}
body{background:var(--bg);color:var(--tx);font-family:system-ui,sans-serif}
h1,h2,h3,h4,h5,.navbar-brand,.stat{font-family:Georgia,'Times New Roman',serif}
a{color:var(--teal)}
.navbar{background:var(--bg);border-bottom:3px solid var(--teal)}
.navbar-brand{color:var(--teal);font-weight:bold;font-size:1.5rem}
.navbar .nav-link{color:var(--tx)}
.btn-teal{background:var(--teal);color:#fff;border:1px solid var(--teal)}
.btn-teal:hover{background:#0b5f58;color:#fff}
.btn-outline-teal{color:var(--teal);border:1px solid var(--teal)}
.btn-outline-teal:hover{background:var(--teal);color:#fff}
.pill{background:var(--soft);color:var(--teal);border-radius:50rem;padding:2px 12px;font-size:.85rem;display:inline-block}
.box{background:#fff;border:1px solid var(--line)}
.about{background:#fef3c7;border:1px solid var(--amber)}
.underline{border-bottom:5px solid var(--amber);display:inline-block}
.num{width:44px;height:44px;border-radius:50%;background:var(--teal);color:#fff;font-weight:bold;flex-shrink:0;display:flex;align-items:center;justify-content:center}
.lesson{border-bottom:1px solid var(--line)}
.excerpt{display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.read{line-height:1.9}
.stat{font-size:2.5rem;color:var(--teal)}
.bg-teal{background:var(--teal)}
.bg-amber{background:var(--amber);color:var(--tx)}
.nav-pills .nav-link{color:var(--teal)}
.nav-pills .nav-link.active{background:var(--teal);color:#fff}
.form-control:focus,.form-select:focus{border-color:var(--teal);box-shadow:none}
.bi{vertical-align:-.125em}
</style>
</head>
<body>
<nav class="navbar navbar-expand-md">
  <div class="container">
    <a class="navbar-brand" href="<?= $base ?>index.php"><i class="bi bi-mortarboard-fill me-1" aria-hidden="true"></i>LearnHub</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="<?= $base ?>index.php"><i class="bi bi-house-door-fill me-1" aria-hidden="true"></i>Home</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= $base ?>admin/index.php"><i class="bi bi-person-workspace me-1" aria-hidden="true"></i>Teacher's Desk</a></li>
      </ul>
    </div>
  </div>
</nav>
<main class="container py-4">
