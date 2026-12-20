<?php require_once __DIR__ . '/../includes/auth.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST')
    exit('Method not allowed');
verify_csrf();
$id = (int) ($_POST['id'] ?? 0);
$s = $pdo->prepare('DELETE FROM students WHERE id=?');
$s->execute([$id]);
header('Location: index.php');
exit;