<?php require_once __DIR__ . '/../includes/auth.php';
require_login();
$id = (int) ($_GET['id'] ?? 0);
$s = $pdo->prepare('SELECT * FROM students WHERE id=?');
$s->execute([$id]);
$r = $s->fetch();
if (!$r)
    exit('Student not found');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $v = [trim($_POST['student_code'] ?? ''), trim($_POST['full_name'] ?? ''), $_POST['gender'] ?? '', ($_POST['date_of_birth'] ?: null), trim($_POST['phone'] ?? ''), trim($_POST['email'] ?? ''), trim($_POST['class_name'] ?? ''), $id];
    try {
        $u = $pdo->prepare('UPDATE students SET student_code=?,full_name=?,gender=?,date_of_birth=?,phone=?,email=?,class_name=? WHERE id=?');
        $u->execute($v);
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        $error = 'Could not update; check duplicate ID/email.';
    }
}
$page_title = 'Edit student';
require __DIR__ . '/../includes/top.php'; ?>
<h1>Edit student</h1><?php if ($error): ?>
    <p class="error"><?= h($error) ?></p><?php endif; ?>
<form class="panel formgrid" method="post"><input type="hidden" name="csrf_token"
        value="<?= h(csrf_token()) ?>"><label>Student ID<input name="student_code" value="<?= h($r['student_code']) ?>"
            required></label><label>Full name<input name="full_name" value="<?= h($r['full_name']) ?>"
            required></label><label>Gender<select name="gender"><?php foreach (['Male', 'Female', 'Other'] as $g): ?>
                <option <?= $r['gender'] === $g ? 'selected' : '' ?>><?= $g ?></option><?php endforeach; ?>
        </select></label><label>Date of birth<input type="date" name="date_of_birth"
            value="<?= h($r['date_of_birth']) ?>"></label><label>Phone<input name="phone"
            value="<?= h($r['phone']) ?>"></label><label>Email<input name="email"
            value="<?= h($r['email']) ?>"></label><label>Class<input name="class_name"
            value="<?= h($r['class_name']) ?>"></label><button>Update</button></form>
<?php require __DIR__ . '/../includes/bottom.php'; ?>