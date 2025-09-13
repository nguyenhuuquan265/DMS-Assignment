<?php
require_once 'db.php';
$mysqli = get_mysqli();

// Fetch contacts
$contacts = [];
$sql = "SELECT id, name, phone, created_at FROM contacts ORDER BY id DESC";
if ($stmt = $mysqli->prepare($sql)) {
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $contacts[] = $row;
    }
    $stmt->close();
} else {
    $error = 'Failed to prepare statement: ' . $mysqli->error;
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Phone Book - Contacts</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
    <h1>Phone Book</h1>
    <?php if (!empty($_GET['msg'])): ?>
        <div class="msg"><?= htmlspecialchars($_GET['msg']) ?></div>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <a href="add_contact.php" class="button">Add New Contact</a>

    <table>
        <thead>
            <tr><th>ID</th><th>Name</th><th>Phone</th><th>Created</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php if (count($contacts) === 0): ?>
            <tr><td colspan="5">No contacts found.</td></tr>
        <?php else: ?>
            <?php foreach ($contacts as $c): ?>
                <tr>
                    <td><?= htmlspecialchars($c['id']) ?></td>
                    <td><?= htmlspecialchars($c['name']) ?></td>
                    <td><?= htmlspecialchars($c['phone']) ?></td>
                    <td><?= htmlspecialchars($c['created_at']) ?></td>
                    <td class="actions">
                        <a class="button" href="edit_contact.php?id=<?= urlencode($c['id']) ?>">Edit</a>
                        <a class="button danger" href="delete_contact.php?id=<?= urlencode($c['id']) ?>" onclick="return confirm('Delete contact <?= addslashes(htmlspecialchars($c['name'])) ?>?')">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
