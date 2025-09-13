<?php
require_once 'db.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: index.php?msg=' . urlencode('Invalid id'));
    exit;
}
$mysqli = get_mysqli();
$sql = 'DELETE FROM contacts WHERE id = ?';
if ($stmt = $mysqli->prepare($sql)) {
    $stmt->bind_param('i', $id);
    if ($stmt->execute()) {
        $stmt->close();
        header('Location: index.php?msg=' . urlencode('Contact deleted successfully'));
        exit;
    } else {
        $err = 'Delete failed: ' . $stmt->error;
        $stmt->close();
        header('Location: index.php?msg=' . urlencode($err));
        exit;
    }
} else {
    header('Location: index.php?msg=' . urlencode('Prepare failed: ' . $mysqli->error));
    exit;
}
