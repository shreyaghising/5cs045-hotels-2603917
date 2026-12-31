<?php
require __DIR__ . '/connect.php';

// POST only, so a link or crawler can't delete rows
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('DELETE FROM exam_hotels WHERE hote;ID = ?');
    $stmt->execute([$_POST['hotelID']]);
}

header('Location: index.php');
exit;