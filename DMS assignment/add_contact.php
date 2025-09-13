<?php
require_once 'db.php';
$name = '';
$phone = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if ($name === '' || $phone === '') {
        $error = 'Please provide both name and phone number.';
    } else {
        $mysqli = get_mysqli();
        $sql = 'INSERT INTO contacts (name, phone) VALUES (?, ?)';
        if ($stmt = $mysqli->prepare($sql)) {
            $stmt->bind_param('ss', $name, $phone);
            if ($stmt->execute()) {
                $stmt->close();
                header('Location: index.php?msg=' . urlencode('Contact added successfully'));
                exit;
            } else {
                $error = 'Insert failed: ' . $stmt->error;
                $stmt->close();
            }
        } else {
            $error = 'Prepare failed: ' . $mysqli->error;
        }
    }
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Add Contact</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
    <h1>Add Contact</h1>
    <?php if ($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="post" action="add_contact.php">
        <label>Name
            <input type="text" name="name" value="<?= htmlspecialchars($name) ?>">
        </label>
        <label>Phone Number
            <input type="text" name="phone" value="<?= htmlspecialchars($phone) ?>">
        </label>
        <div style="margin-top:12px;">
            <button type="submit" class="button">Add</button>
            <a href="index.php" class="button" style="background:#6c757d;">Cancel</a>
        </div>
    </form>
</div>
</body>
</html>
