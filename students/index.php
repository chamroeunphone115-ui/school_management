<?php require_once __DIR__ . '/../includes/auth.php';
require_login();
$q = trim($_GET['q'] ?? '');
$sql = 'SELECT * FROM students';
$a = [];
if ($q !== '') {
    $sql .= ' WHERE student_code LIKE ? OR full_name LIKE ? OR class_name LIKE ?';
    $v = "%$q%";
    $a = [$v, $v, $v];
}
$sql .= ' ORDER BY id DESC';
$s = $pdo->prepare($sql);
$s->execute($a);
$rows = $s->fetchAll();
$page_title = 'Students';
require __DIR__ . '/../includes/top.php'; ?>
<div class="heading">
    <h1>Students</h1><a class="button" href="add.php">+ Add student</a>
</div>
<form class="search"><input name="q" value="<?= h($q) ?>" placeholder="Search students"><button>Search</button></form>
<div class="panel tablewrap">
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Gender</th>
            <th>Phone</th>
            <th>Class</th>
            <th>Action</th>
        </tr><?php foreach ($rows as $r): ?>
            <tr>
                <td><?= h($r['student_code']) ?></td>
                <td><?= h($r['full_name']) ?></td>
                <td><?= h($r['gender']) ?></td>
                <td><?= h($r['phone']) ?></td>
                <td><?= h($r['class_name']) ?></td>
                <td><a href="edit.php?id=<?= $r['id'] ?>">Edit</a>
                    <form class="inline" method="post" action="delete.php" data-confirm="Delete student?"><input
                            type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>"><input type="hidden" name="id"
                            value="<?= $r['id'] ?>"><button class="link">Delete</button></form>
                </td>
            </tr><?php endforeach; ?>
    </table>
</div><?php require __DIR__ . '/../includes/bottom.php'; ?>