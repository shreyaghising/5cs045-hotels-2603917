<?php
require __DIR__ . '/connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('INSERT INTO exam_hotels (title, price) VALUES (?, ?)');
    $stmt->execute([$_POST['title'], $_POST['price']]);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Hotels</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Add Hotels</h1>

    <form method="post">
        <label>Title: <input type="text" name="title" required></label>
        <label>Price: <input type="number" name="price" required></label>
        <button type="submit">Add</button>
    </form>

    <p><a href="index.php">Back</a></p>
</body>
</html>