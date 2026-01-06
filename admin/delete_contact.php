<?php
require_once 'layouts/config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']);
    $stmt = $conn->prepare("DELETE FROM contacts WHERE id = ?");
    $stmt->bind_param('i', $id);
    $success = $stmt->execute();
    $stmt->close();
    $conn->close();
    header('Location: index.php?contact_deleted=' . ($success ? '1' : '0'));
    exit;
} else {
    header('Location: index.php?contact_deleted=0');
    exit;
} 