<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();

$error = '';
$success = '';

// លុបមុខវិជ្ជា
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $id = (int) ($_POST['id'] ?? 0);
    if ($id > 0) {
        try {
            $stmt = $pdo->prepare('DELETE FROM subjects WHERE id = ?');
            $stmt->execute([$id]);
            $success = 'បានលុបមុខវិជ្ជាដោយជោគជ័យ!';
        } catch (PDOException $e) {
            $error = 'មិនអាចលុបទិន្នន័យបានទេ៖ ' . $e->getMessage();
        }
    }
}

// បន្ថែមមុខវិជ្ជា
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? 'add') === 'add') {
    $subject_code = trim($_POST['subject_code'] ?? '');
    $subject_name = trim($_POST['subject_name'] ?? '');

    if ($subject_code === '' || $subject_name === '') {
        $error = 'សូមបំពេញ Subject Code និង Subject Name ឱ្យបានពេញលេញ។';
    } else {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO subjects (subject_code, subject_name) VALUES (?, ?)'
            );
            $stmt->execute([$subject_code, $subject_name]);
            $success = 'បានបន្ថែមមុខវិជ្ជាដោយជោគជ័យ!';
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $error = 'Subject Code នេះមានរួចហើយក្នុងប្រព័ន្ធ (ហាមជាន់គ្នា)។';
            } else {
                $error = 'មានបញ្ហាក្នុងការរក្សាទុកទិន្នន័យ៖ ' . $e->getMessage();
            }
        }
    }
}

$rows = $pdo->query('SELECT * FROM subjects ORDER BY id DESC')->fetchAll();
$page_title = 'Subjects';
require __DIR__ . '/../includes/top.php';
?>

<h1>Subjects</h1>
<p class="muted">បន្ថែម និងគ្រប់គ្រងបញ្ជីមុខវិជ្ជានៅក្នុងប្រព័ន្ធ។</p>

<?php if ($error !== ''): ?>
    <div class="alert error"><?= h($error) ?></div>
<?php endif; ?>

<?php if ($success !== ''): ?>
    <div class="alert success"><?= h($success) ?></div>
<?php endif; ?>

<div class="panel" style="margin-bottom: 16px; padding: 16px;">
    <form method="POST" action="">
        <input type="hidden" name="action" value="add">
        <div style="display: flex; flex-wrap: wrap; gap: 10px; align-items: end;">
            <div>
                <label>Subject Code *</label><br>
                <input type="text" name="subject_code" placeholder="SUB01" required>
            </div>
            <div>
                <label>Subject Name *</label><br>
                <input type="text" name="subject_name" placeholder="Mathematics" required>
            </div>
            <div>
                <button type="submit">Add Subject</button>
            </div>
        </div>
    </form>
</div>

<div class="panel tablewrap">
    <table>
        <tr>
            <th>Subject Code</th>
            <th>Subject Name</th>
            <th>Action</th>
        </tr>
        <?php foreach ($rows as $r): ?>
            <tr>
                <td><?= h($r['subject_code'] ?? '') ?></td>
                <td><?= h($r['subject_name'] ?? '') ?></td>
                <td>
                    <form method="POST" action="" style="display:inline;"
                        onsubmit="return confirm('តើអ្នកពិតជាចង់លុបមុខវិជ្ជានេះមែនទេ?');">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>

<?php require __DIR__ . '/../includes/bottom.php'; ?>