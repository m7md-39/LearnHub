<?php // Admin: delete a post by POST id, then go back to the list
include(__DIR__ . "/../config/database.php");
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
    if ($id) {
        $q = $pdo->prepare("DELETE FROM posts WHERE id = ?");
        $q->execute([$id]);
    }
}
header("Location: posts.php");
exit;
