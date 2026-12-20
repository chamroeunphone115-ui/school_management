<?php require_once __DIR__ . '/../includes/auth.php';
require_login();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $v = [trim($_POST['student_code'] ?? ''), trim($_POST['full_name'] ?? ''), $_POST['gender'] ?? '', ($_POST['date_of_birth'] ?: null), trim($_POST['phone'] ?? ''), trim($_POST['email'] ?? ''), trim($_POST['class_name'] ?? '')];
    if (!$v[0] || !$v[1] || !in_array($v[2], ['Male', 'Female', 'Other'], true))
        $error = 'Complete required fields.';
    else {
        try {
            $s = $pdo->prepare('INSERT INTO students(student_code,full_name,gender,date_of_birth,phone,email,class_name) VALUES(?,?,?,?,?,?,?)');
            $s->execute($v);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            $error = 'Duplicate student ID or email.';
        }
    }
}
$page_title = 'Add student';
require __DIR__ . '/../includes/top.php'; ?>
<h1>Add student</h1><?php if ($error): ?>
    <p class="error"><?= h($error) ?></p><?php endif; ?>
<form class="panel formgrid" method="post"><input type="hidden" name="csrf_token"
        value="<?= h(csrf_token()) ?>"><label>Student ID<input name="student_code" required></label><label>Full name<input
            name="full_name" required></label><label>Gender<select name="gender">
            <option>Male</option>
            <option>Female</option>
            <option>Other</option>
        </select></label><label>Date of birth<input type="date" name="date_of_birth"></label><label>Phone<input
            name="phone"></label><label>Email<input type="email" name="email"></label><label>Class<input
            name="class_name"></label><button>Save</button></form><?php require __DIR__ . '/../includes/bottom.php'; ?>