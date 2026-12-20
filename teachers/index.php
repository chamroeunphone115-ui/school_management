<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();

$error = '';
$success = '';

// លុបទិន្នន័យគ្រូបង្រៀន
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $id = (int) ($_POST['id'] ?? 0);
    if ($id > 0) {
        try {
            $stmt = $pdo->prepare('DELETE FROM teachers WHERE id = ?');
            $stmt->execute([$id]);
            $success = 'បានលុបទិន្នន័យគ្រូបង្រៀនដោយជោគជ័យ!';
        } catch (PDOException $e) {
            $error = 'មិនអាចលុបទិន្នន័យបានទេ៖ ' . $e->getMessage();
        }
    }
}

// បន្ថែមទិន្នន័យគ្រូបង្រៀន
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? 'add') === 'add') {
    $teacher_code = trim($_POST['teacher_code'] ?? '');
    $full_name    = trim($_POST['full_name'] ?? '');
    $email        = trim($_POST['email'] ?? '');
    $phone        = trim($_POST['phone'] ?? '');

    if ($teacher_code === '' || $full_name === '' || $email === '') {
        $error = 'សូមបំពេញ Teacher ID, Name និង Email ឱ្យបានពេញលេញ។';
    } else {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO teachers (teacher_code, full_name, email, phone) VALUES (?, ?, ?, ?)'
            );
            $stmt->execute([$teacher_code, $full_name, $email, $phone]);
            $success = 'បានបន្ថែមគ្រូបង្រៀនដោយជោគជ័យ!';
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $error = 'Teacher ID ឬ Email នេះមានរួចហើយក្នុងប្រព័ន្ធ (ហាមជាន់គ្នា)។';
            } else {
                $error = 'មានបញ្ហាក្នុងការរក្សាទុកទិន្នន័យ៖ ' . $e->getMessage();
            }
        }
    }
}

$rows = $pdo->query('SELECT * FROM teachers ORDER BY id DESC')->fetchAll();
$page_title = 'Teachers';
require __DIR__ . '/../includes/top.php';
?>

<h1>Teachers</h1>
<p class="muted">បន្ថែម និងគ្រប់គ្រងទិន្នន័យគ្រូបង្រៀននៅក្នុងប្រព័ន្ធ។</p>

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
                <label>Teacher ID *</label><br>
                <input type="text" name="teacher_code" placeholder="T001" required>
            </div>
            <div>
                <label>Name *</label><br>
                <input type="text" name="full_name" placeholder="Sok Dara" required>
            </div>
            <div>
                <label>Email *</label><br>
                <input type="email" name="email" placeholder="dara@school.com" required>
            </div>
            <div>
                <label>Phone</label><br>
                <input type="text" name="phone" placeholder="012345678">
            </div>
            <div>
                <button type="submit">Add Teacher</button>
            </div>
        </div>
    </form>
</div>

<div class="panel tablewrap">
    <table>
        <tr>
            <th>Teacher ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Action</th>
        </tr>
        <?php foreach ($rows as $r): ?>
            <tr>
                <td><?= h($r['teacher_code']) ?></td>
                <td><?= h($r['full_name']) ?></td>
                <td><?= h($r['email']) ?></td>
                <td><?= h($r['phone']) ?></td>
                <td>
                    <form method="POST" action="" style="display:inline;" onsubmit="return confirm('តើអ្នកពិតជាចង់លុបគ្រូបង្រៀននេះមែនទេ?');">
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