<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();

$error = '';
$success = '';

// លុបថ្នាក់រៀន
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $id = (int) ($_POST['id'] ?? 0);
    if ($id > 0) {
        try {
            $stmt = $pdo->prepare('DELETE FROM classes WHERE id = ?');
            $stmt->execute([$id]);
            $success = 'បានលុបថ្នាក់រៀនដោយជោគជ័យ!';
        } catch (PDOException $e) {
            $error = 'មិនអាចលុបទិន្នន័យបានទេ៖ ' . $e->getMessage();
        }
    }
}

// បន្ថែមថ្នាក់រៀន
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? 'add') === 'add') {
    $class_name = trim($_POST['class_name'] ?? '');
    $grade_level = trim($_POST['grade_level'] ?? '');
    $room = trim($_POST['room'] ?? '');

    if ($class_name === '' || $grade_level === '') {
        $error = 'សូមបំពេញ Class Name និង Grade Level ឱ្យបានពេញលេញ។';
    } else {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO classes (class_name, grade_level, room) VALUES (?, ?, ?)'
            );
            $stmt->execute([$class_name, $grade_level, $room]);
            $success = 'បានបន្ថែមថ្នាក់រៀនដោយជោគជ័យ!';
        } catch (PDOException $e) {
            $error = 'មានបញ្ហាក្នុងការរក្សាទុកទិន្នន័យ៖ ' . $e->getMessage();
        }
    }
}

$rows = $pdo->query('SELECT * FROM classes ORDER BY id DESC')->fetchAll();
$page_title = 'Classes';
require __DIR__ . '/../includes/top.php';
?>

<h1>Classes</h1>
<p class="muted">បន្ថែម និងគ្រប់គ្រងបញ្ជីថ្នាក់រៀននៅក្នុងប្រព័ន្ធ។</p>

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
                <label>Class Name *</label><br>
                <input type="text" name="class_name" placeholder="Grade 10A" required>
            </div>
            <div>
                <label>Grade Level *</label><br>
                <input type="text" name="grade_level" placeholder="Grade 10" required>
            </div>
            <div>
                <label>Room</label><br>
                <input type="text" name="room" placeholder="Room 101">
            </div>
            <div>
                <button type="submit">Add Class</button>
            </div>
        </div>
    </form>
</div>

<div class="panel tablewrap">
    <table>
        <tr>
            <th>Class Name</th>
            <th>Grade Level</th>
            <th>Room</th>
            <th>Action</th>
        </tr>
        <?php foreach ($rows as $r): ?>
            <tr>
                <td><?= h($r['class_name'] ?? '') ?></td>
                <td><?= h($r['grade_level'] ?? '') ?></td>
                <td><?= h($r['room'] ?? '') ?></td>
                <td>
                    <form method="POST" action="" style="display:inline;"
                        onsubmit="return confirm('តើអ្នកពិតជាចង់លុបថ្នាក់រៀននេះមែនទេ?');">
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