<?php
require_once 'db.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$error = '';
$name = '';
$phone = '';

$mysqli = get_mysqli();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if ($id <= 0 || $name === '' || $phone === '') {
        $error = 'Invalid input. Make sure all fields are filled.';
    } else {
        $sql = 'UPDATE contacts SET name = ?, phone = ? WHERE id = ?';
        if ($stmt = $mysqli->prepare($sql)) {
            $stmt->bind_param('ssi', $name, $phone, $id);
            if ($stmt->execute()) {
                $stmt->close();
                header('Location: index.php?msg=' . urlencode('Contact updated successfully'));
                exit;
            } else {
                $error = 'Update failed: ' . $stmt->error;
                $stmt->close();
            }
        } else {
            $error = 'Prepare failed: ' . $mysqli->error;
        }
    }
} else {
    // Load existing contact
    if ($id <= 0) {
        die('Invalid contact id');
    }
    $sql = 'SELECT id, name, phone FROM contacts WHERE id = ? LIMIT 1';
    if ($stmt = $mysqli->prepare($sql)) {
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($row = $res->fetch_assoc()) {
            $name = $row['name'];
            $phone = $row['phone'];
        } else {
            die('Contact not found');
        }
        $stmt->close();
    } else {
        die('Prepare failed: ' . $mysqli->error);
    }
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Contact</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
    <h1>Edit Contact</h1>
    <?php if ($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="post" action="edit_contact.php">
        <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">
        <label>Name
            <input type="text" name="name" value="<?= htmlspecialchars($name) ?>">
        </label>
        <label>Phone Number
            <input type="text" name="phone" value="<?= htmlspecialchars($phone) ?>">
        </label>
        <div style="margin-top:12px;">
            <button type="submit" class="button">Save</button>
            <a href="index.php" class="button" style="background:#6c757d;">Cancel</a>
        </div>
    </form>
</div>
</body>
</html>
